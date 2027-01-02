<?php
declare(strict_types=1);

const WHOIS_SERVER_LIST = 'https://data.iana.org/rdap/dns.json'; // the official list of registries

// The registries' older text lookups, used when the modern one does not answer.
const WHOIS_BACKUP = ['ng' => 'whois.nic.net.ng:43'];

// What the registries call each status, and what we call it.
const DOMAIN_STATUS = [
    'active'                     => 'Active',
    'ok'                         => 'Active',
    'locked'                     => 'Locked',
    'client transfer prohibited' => 'Locked against transfer',
    'server transfer prohibited' => 'Locked against transfer by the registry',
    'client delete prohibited'   => 'Protected from deletion',
    'server delete prohibited'   => 'Protected from deletion by the registry',
    'client update prohibited'   => 'Protected from changes',
    'server update prohibited'   => 'Protected from changes by the registry',
    'client renew prohibited'    => 'Renewal blocked',
    'server renew prohibited'    => 'Renewal blocked by the registry',
    'client hold'                => 'On hold, so it does not work online',
    'server hold'                => 'On hold by the registry, so it does not work online',
    'inactive'                   => 'No nameservers set',
    'add period'                 => 'Newly registered',
    'auto renew period'          => 'Recently renewed',
    'renew period'               => 'Recently renewed',
    'transfer period'            => 'Recently transferred',
    'pending transfer'           => 'Being transferred',
    'redemption period'          => 'Expired, and only the owner can recover it',
    'pending delete'             => 'Expired and about to be released',
];

/**
 * Finds the public record of one domain, on any extension.
 * Returns ['error' => text] or ['domain' => ..., 'status' => available|taken|unknown, 'record' => array or null].
 */
function whois(string $input): array
{
    $domain = tidy_domain($input);
    if ($domain === '') {
        return ['error' => 'Type a full domain name, such as yourbusiness.com.ng.'];
    }
    if (!str_contains($domain, '.')) {
        return ['error' => 'Add the ending too, such as ' . (preg_match('~^[a-z0-9-]{1,40}$~', $domain) ? $domain : 'yourbusiness') . '.com.ng.'];
    }
    if (strlen($domain) > 253 || !preg_match('~^([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z][a-z0-9-]*[a-z0-9]$~', $domain)) {
        return ['error' => 'That does not look like a domain name. Use letters, numbers and hyphens, such as yourbusiness.com.ng.'];
    }

    $tld = substr($domain, strrpos($domain, '.') + 1);
    $server = query('SELECT rdap_url FROM domain_extensions WHERE ext = ?', [$tld])->fetchColumn() ?: whois_server($tld);
    if (!$server) {
        return ['error' => "We can't look up .$tld names at the moment."];
    }
    $found = look_up([$domain => $server . 'domain/' . $domain]);
    if ($found === null) {
        return TOO_MANY_SEARCHES;
    }
    // "mail.example.com" has no record of its own, and that does not make it free.
    $endings = array_column(domain_extensions(), 'ext');
    $ending = substr($domain, strpos($domain, '.') + 1);
    if ($found[$domain]['status'] === 'available' && $ending !== $tld && !in_array($ending, $endings, true)) {
        return ['error' => "There is no record for $domain. Search the main name only, without the part before it."];
    }
    return ['domain' => $domain, 'sold' => in_array($ending, $endings, true)] + $found[$domain];
}

/** The lookup address for an extension we don't sell. The list is fetched again once a week. */
function whois_server(string $tld): ?string
{
    $saved = query('SELECT MAX(checked_at) FROM whois_servers')->fetchColumn();
    if ((!$saved || $saved < date('Y-m-d H:i:s', time() - 7 * 86400)) && within_limit('servers', 3, 1)) {
        $h = curl_init(WHOIS_SERVER_LIST);
        curl_setopt_array($h, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5]);
        save_whois_servers(json_decode((string) curl_exec($h), true)['services'] ?? []);
    }
    return query('SELECT rdap_url FROM whois_servers WHERE tld = ?', [$tld])->fetchColumn() ?: null;
}

/** Saves IANA's list: [[["africa", ...], ["https://..."]], ...]. Keeps the old list when the new one is empty. */
function save_whois_servers(array $services): void
{
    $now = date('Y-m-d H:i:s');
    db()->beginTransaction();
    foreach ($services as [$tlds, $urls]) {
        $url = current(array_filter($urls, fn($u) => str_starts_with($u, 'https://')));
        foreach ($url ? $tlds : [] as $tld) {
            query('REPLACE INTO whois_servers (tld, rdap_url, checked_at) VALUES (?,?,?)', [strtolower($tld), rtrim($url, '/') . '/', $now]);
        }
    }
    db()->commit();
}

/** Picks the useful parts out of a registry's answer (RDAP, RFC 9083). */
function read_record(array $rdap): array
{
    $list = fn(mixed $value): array => is_array($value) ? $value : [];
    $dates = [];
    foreach ($list($rdap['events'] ?? null) as $event) {
        $time = strtotime((string) ($event['eventDate'] ?? ''));
        if ($time) {
            $dates[(string) ($event['eventAction'] ?? '')] = $time;
        }
    }

    $people = [];
    foreach ($list($rdap['entities'] ?? null) as $entity) {
        $card = [];
        foreach ($list($entity['vcardArray'][1] ?? null) as $line) {
            $value = $line[3] ?? '';
            if (($line[0] ?? '') === 'adr') {
                $card['country'] = is_array($value) ? ($value[6] ?? '') : '';
                $card['country'] = $card['country'] ?: ($line[1]['cc'] ?? '');
            } elseif (in_array($line[0] ?? '', ['fn', 'org'], true)) {
                $card[$line[0]] = is_array($value) ? implode(', ', array_filter($value, 'is_string')) : $value;
            }
        }
        // Registries write "REDACTED FOR PRIVACY" and similar in place of hidden details.
        $card = array_filter($card, fn($v) => is_string($v) && trim($v) !== '' && !preg_match('~redacted|privacy|not disclosed|withheld|data protected~i', $v));
        foreach ($list($entity['roles'] ?? null) as $role) {
            $people[(string) $role] ??= $card;
        }
    }
    $owner = $people['registrant'] ?? [];

    $names = array_map(fn($n) => rtrim(strtolower((string) ($n['ldhName'] ?? '')), '.'), $list($rdap['nameservers'] ?? null));
    return [
        'registrar'   => $people['registrar']['fn'] ?? $people['registrar']['org'] ?? '',
        'owner'       => implode(', ', array_unique(array_filter([$owner['fn'] ?? '', $owner['org'] ?? '']))),
        'country'     => $owner['country'] ?? '',
        'created'     => $dates['registration'] ?? null,
        'changed'     => $dates['last changed'] ?? null,
        'moved'       => $dates['transfer'] ?? null,
        'expires'     => $dates['expiration'] ?? null,
        'status'      => array_values(array_filter($list($rdap['status'] ?? null), 'is_string')),
        'nameservers' => array_values(array_unique(array_filter($names))),
    ];
}

/** Asks an older whois server about one domain. Returns null when it can't be reached. */
function ask_whois(string $server, string $domain): ?array
{
    $line = @stream_socket_client('tcp://' . $server, $code, $problem, 4);
    if (!$line) {
        return null;
    }
    stream_set_timeout($line, 5);
    fwrite($line, $domain . "\r\n");
    $text = (string) stream_get_contents($line, 65536);
    fclose($line);
    return read_whois($text);
}

/** Reads a text whois answer. Gives the same kind of answer as ask_registries(). */
function read_whois(string $text): array
{
    if (preg_match('~no object found|^\s*domain status:\s*available|^\s*(domain )?not found~im', $text)) {
        return ['status' => 'available', 'record' => null];
    }
    $found = [];
    preg_match_all('~^[ \t]*([A-Za-z/ ]+?):[ \t]*(\S[^\r\n]*?)[ \t]*\r?$~m', $text, $lines, PREG_SET_ORDER);
    foreach ($lines as [, $label, $value]) {
        $found[strtolower($label)][] = $value;
    }
    $first = function (string ...$labels) use ($found): string {
        foreach ($labels as $label) {
            if (isset($found[$label])) {
                return $found[$label][0];
            }
        }
        return '';
    };
    if ($first('creation date', 'registrar', 'sponsoring registrar') === '') {
        return ['status' => 'unknown', 'record' => null];
    }

    // Shaped like a modern answer, so that read_record() hides private details in the same way.
    $person = fn(string $role, string $name, string $company = '', string $country = ''): array => [
        'roles'      => [$role],
        'vcardArray' => ['vcard', [['fn', [], 'text', $name], ['org', [], 'text', $company], ['adr', ['cc' => $country], 'text', []]]],
    ];
    // "clientTransferProhibited https://icann.org/epp" becomes "client transfer prohibited".
    $status = fn(string $s): string => strtolower(preg_replace('~(?<=[a-z])(?=[A-Z])~', ' ', strtok($s, ' ')));
    return ['status' => 'taken', 'record' => read_record([
        'status'      => array_map($status, $found['domain status'] ?? []),
        'nameservers' => array_map(fn($n) => ['ldhName' => $n], $found['name server'] ?? []),
        'events'      => [
            ['eventAction' => 'registration', 'eventDate' => $first('creation date')],
            ['eventAction' => 'last changed', 'eventDate' => $first('updated date')],
            ['eventAction' => 'expiration', 'eventDate' => $first('registry expiry date', 'registrar registration expiration date')],
        ],
        'entities'    => [
            $person('registrar', $first('sponsoring registrar', 'registrar')),
            $person('registrant', $first('registrant name'), $first('registrant organization'), $first('registrant country')),
        ],
    ])];
}

/** Checks whether a domain is ready to move. Adds 'checks' as [passed, title, what to do] to the whois answer. */
function transfer_check(string $input): array
{
    $found = whois($input);
    $r = $found['record'] ?? null;
    if (!$r) {
        return $found;
    }
    $has = fn(string ...$words): bool => (bool) array_intersect($words, $r['status']);
    $day = fn(int $time): string => date('j F Y', $time);
    $checks = [];

    $checks[] = match (true) {
        $has('server transfer prohibited') => [false, 'Locked by the registry', 'Ask your current company to have the registry lock removed.'],
        $has('client transfer prohibited', 'locked') => [false, 'Locked against transfer', 'Unlock it in your account with your current company, or ask them to do it.'],
        $has('pending transfer') => [false, 'Already being transferred', 'Another move is in progress. Wait for it to finish, or ask your current company to cancel it.'],
        default => [true, 'Unlocked', 'Nothing at the registry is blocking a move.'],
    };

    $last = max($r['created'] ?? 0, $r['moved'] ?? 0);
    if ($last && !str_ends_with($found['domain'], '.uk')) { // .uk names have no 60 day rule
        $open = $last + 60 * 86400;
        $checks[] = $open > time()
            ? [false, 'Registered or moved in the last 60 days', 'It can usually move from ' . $day($open) . '.']
            : [true, 'Past the first 60 days', 'It was registered on ' . $day($r['created'] ?? $last) . '.'];
    }

    if ($has('redemption period', 'pending delete')) {
        $checks[] = [false, 'Expired', 'It has to be recovered with your current company before it can move.'];
    } elseif ($r['expires']) {
        $checks[] = match (true) {
            $r['expires'] < time() => [false, 'Expired on ' . $day($r['expires']), 'Renew it with your current company first.'],
            $r['expires'] < time() + 30 * 86400 => [false, 'Expires soon, on ' . $day($r['expires']), 'Renew it first if you can, so that it does not run out during the move.'],
            default => [true, 'Enough time left', 'It expires on ' . $day($r['expires']) . '.'],
        };
    }
    return $found + ['checks' => $checks];
}
