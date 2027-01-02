<?php
declare(strict_types=1);

const DOMAIN_CACHE_MINUTES = 10;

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

    // The extension the visitor typed goes first.
    usort($extensions, fn($a, $b) => ($b['ext'] === $typed) <=> ($a['ext'] === $typed) ?: $a['sort_order'] <=> $b['sort_order']);

    $known = [];
    $lookups = [];
    $fresh = date('Y-m-d H:i:s', time() - DOMAIN_CACHE_MINUTES * 60);
    foreach ($extensions as $x) {
        $domain = $name . '.' . $x['ext'];
        $cached = query('SELECT status FROM domain_cache WHERE domain = ? AND checked_at >= ?', [$domain, $fresh])->fetchColumn();
        if ($cached) {
            $known[$domain] = $cached;
        } else {
            $lookups[$domain] = $x['rdap_url'] . 'domain/' . $domain;
        }
    }

    if ($lookups) {
        if (!within_limit('domain', 15, 1)) {
            return ['error' => 'That was a lot of searches. Please wait a minute and try again.', 'limited' => true];
        }
        foreach (ask_registries($lookups) as $domain => $status) {
            $known[$domain] = $status;
            if ($status !== 'unknown') {
                query('REPLACE INTO domain_cache (domain, status, checked_at) VALUES (?,?,?)', [$domain, $status, date('Y-m-d H:i:s')]);
            }
        }
        query('DELETE FROM domain_cache WHERE checked_at < ?', [$fresh]);
    }

    $results = [];
    foreach ($extensions as $x) {
        $domain = $name . '.' . $x['ext'];
        $results[] = [
            'domain' => $domain,
            'status' => $known[$domain],
            'price'  => $x['price_naira'] === null ? null : ['ngn' => naira((int) $x['price_naira']), 'usd' => dollars((float) $x['price_naira'])],
        ];
    }
    return ['name' => $name, 'results' => $results];
}

/** Turns "https://www.My-Shop.com.ng/page" into name "my-shop" and ext "com.ng". */
function parse_domain(string $input, array $extensions): array
{
    $text = strtolower(trim($input));
    $text = preg_replace('~^[a-z]+://~', '', $text);
    $text = preg_replace('~[/?#].*$~s', '', $text);
    $text = preg_replace('~^www\.~', '', $text);
    $text = preg_replace('~\s+~', '', $text);

    $ext = null;
    usort($extensions, fn($a, $b) => strlen($b) <=> strlen($a)); // try com.ng before ng
    foreach ($extensions as $candidate) {
        if (str_ends_with($text, '.' . $candidate)) {
            $ext = $candidate;
            $text = substr($text, 0, -strlen('.' . $candidate));
            break;
        }
    }
    // An extension we don't sell, such as .xyz: search the name on the ones we do.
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
        $answers[$domain] = match (curl_getinfo($h, CURLINFO_RESPONSE_CODE)) {
            200     => 'taken',
            404     => 'available',
            default => 'unknown',
        };
        curl_multi_remove_handle($multi, $h);
    }
    return $answers;
}
