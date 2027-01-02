<?php
declare(strict_types=1);

const DOMAIN_CACHE_MINUTES = 10;
const TOO_MANY_SEARCHES = ['error' => 'That was a lot of searches. Please wait a minute and try again.', 'limited' => true];

/**
 * Checks a name against every extension we sell.
 * Returns ['error' => text] or ['name' => ..., 'results' => [[domain, status, price], ...]].
 * Status is "available", "taken", or "unknown" when a registry does not answer.
 */
function search_domains(string $input): array
{
    $extensions = domain_extensions();
    $parsed = parse_domain($input, array_column($extensions, 'ext'));
    if (isset($parsed['error'])) {
        return $parsed;
    }
    ['name' => $name, 'ext' => $typed] = $parsed;
    // Someone typed an ending that is not in our list, such as .africa: check that one too, without a price.
    $other = substr(strrchr(tidy_domain($input), '.') ?: '', 1);
    if ($typed === null && tidy_domain($input) === "$name.$other" && ($server = whois_server($other))) {
        $extensions[] = ['ext' => $other, 'rdap_url' => $server, 'price_naira' => null, 'sort_order' => 0];
        $typed = $other;
    }

    // The extension the visitor typed goes first.
    usort($extensions, fn($a, $b) => ($b['ext'] === $typed) <=> ($a['ext'] === $typed) ?: $a['sort_order'] <=> $b['sort_order']);

    $urls = [];
    foreach ($extensions as $x) {
        $urls[$name . '.' . $x['ext']] = $x['rdap_url'] . 'domain/' . $name . '.' . $x['ext'];
    }
    $known = look_up($urls);
    if ($known === null) {
        return TOO_MANY_SEARCHES;
    }

    $results = [];
    foreach ($extensions as $x) {
        $domain = $name . '.' . $x['ext'];
        $results[] = [
            'domain' => $domain,
            'status' => $known[$domain]['status'],
            'price'  => $x['price_naira'] === null ? null : ['ngn' => naira((int) $x['price_naira']), 'usd' => dollars((float) $x['price_naira'])],
        ];
    }
    return ['name' => $name, 'results' => $results];
}

/** Turns "https://www.My-Shop.com.ng/page" into "my-shop.com.ng". */
function tidy_domain(string $input): string
{
    $text = preg_replace('~\s+~', '', strtolower($input));
    $text = preg_replace('~^[a-z]+://~', '', $text);
    $text = preg_replace('~[/?#:].*$~s', '', $text);
    return preg_replace('~^www\.~', '', rtrim($text, '.'));
}

/** Turns "https://www.My-Shop.com.ng/page" into name "my-shop" and ext "com.ng". */
function parse_domain(string $input, array $extensions): array
{
    $text = tidy_domain($input);

    $ext = null;
    usort($extensions, fn($a, $b) => strlen($b) <=> strlen($a)); // try com.ng before ng
    foreach ($extensions as $candidate) {
        if (str_ends_with($text, '.' . $candidate)) {
            $ext = $candidate;
            $text = substr($text, 0, -strlen('.' . $candidate));
            break;
        }
    }
    // An extension that is not in our list: search the name on the ones that are.
    if ($ext === null && str_contains($text, '.')) {
        $text = strstr($text, '.', true);
    }

    if ($text === '') {
        return ['error' => 'Type the name you want, such as yourbusiness.'];
    }
    if (str_contains($text, '.')) {
        return ['error' => 'Search the main name only, without the part before it.'];
    }
    if (strlen($text) < 2 || strlen($text) > 63) {
        return ['error' => 'A domain name needs 2 to 63 characters.'];
    }
    if (!preg_match('~^[a-z0-9]([a-z0-9-]*[a-z0-9])?$~', $text)) {
        return ['error' => 'Use letters, numbers and hyphens only, and don\'t start or end with a hyphen.'];
    }
    return ['name' => $text, 'ext' => $ext];
}

/** Asks the public registries all at once. They answer 404 for a name nobody owns. */
function ask_registries(array $urls): array
{
    $multi = curl_multi_init();
    $handles = [];
    foreach ($urls as $domain => $url) {
        $h = curl_init($url);
        curl_setopt_array($h, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT        => 7,
            CURLOPT_HTTPHEADER     => ['Accept: application/rdap+json'],
        ]);
        curl_multi_add_handle($multi, $h);
        $handles[$domain] = $h;
    }
    do {
        $state = curl_multi_exec($multi, $running);
        if ($running) {
            curl_multi_select($multi, 1.0);
        }
    } while ($running && $state === CURLM_OK);

    $answers = [];
    foreach ($handles as $domain => $h) {
        $record = json_decode((string) curl_multi_getcontent($h), true);
        $answers[$domain] = match (curl_getinfo($h, CURLINFO_RESPONSE_CODE)) {
            200     => ['status' => 'taken', 'record' => is_array($record) ? read_record($record) : null],
            404     => ['status' => 'available', 'record' => null],
            default => ['status' => 'unknown', 'record' => null],
        };
        curl_multi_remove_handle($multi, $h);
    }

    // Try the older service for anything still unknown, but stop if it can't be reached either.
    $silent = [];
    foreach ($answers as $domain => $answer) {
        $backup = WHOIS_BACKUP[substr(strrchr($domain, '.'), 1)] ?? null;
        if ($answer['status'] === 'unknown' && $backup && !isset($silent[$backup])) {
            $second = ask_whois($backup, $domain);
            $silent += $second ? [] : [$backup => true];
            $answers[$domain] = $second ?? $answer;
        }
    }
    return $answers;
}

/**
 * Status and public record of each domain, from the saved answers or the registries.
 * Takes domain => lookup address. Returns null when the visitor has searched too often.
 */
function look_up(array $urls): ?array
{
    $fresh = date('Y-m-d H:i:s', time() - DOMAIN_CACHE_MINUTES * 60);
    $known = [];
    foreach ($urls as $domain => $url) {
        $saved = query('SELECT status, record FROM domain_cache WHERE domain = ? AND checked_at >= ?', [$domain, $fresh])->fetch();
        if ($saved) {
            $known[$domain] = ['status' => $saved['status'], 'record' => json_decode($saved['record'] ?? 'null', true)];
            unset($urls[$domain]);
        }
    }
    if (!$urls) {
        return $known;
    }
    if (!within_limit('domain', 15, 1)) {
        return null;
    }
    foreach (ask_registries($urls) as $domain => $answer) {
        $known[$domain] = $answer;
        if ($answer['status'] !== 'unknown') {
            query('REPLACE INTO domain_cache (domain, status, record, checked_at) VALUES (?,?,?,?)', [
                $domain, $answer['status'], $answer['record'] ? json_encode($answer['record'], JSON_INVALID_UTF8_SUBSTITUTE) : null, date('Y-m-d H:i:s'),
            ]);
        }
    }
    query('DELETE FROM domain_cache WHERE checked_at < ?', [$fresh]);
    return $known;
}
