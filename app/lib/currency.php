<?php
declare(strict_types=1);

const CURRENCIES = ['NGN', 'USD'];
const DOLLAR_MARKUP = 1.10; // dollar prices are the naira price plus 10%, then converted
const RATE_SOURCES = [
    'https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies/usd.min.json',
    'https://latest.currency-api.pages.dev/v1/currencies/usd.min.json',
];

/** What this visitor sees: their own choice first, then naira in Nigeria and dollars elsewhere. */
function currency(): string
{
    static $currency = null;
    if ($currency === null) {
        $chosen = $_COOKIE['currency'] ?? '';
        $currency = in_array($chosen, CURRENCIES, true) ? $chosen : (is_in_nigeria() ? 'NGN' : 'USD');
    }
    return $currency;
}

function is_in_nigeria(): bool
{
    // Cloudflare tells us the country, if the site is ever put behind it.
    if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
        return strtoupper($_SERVER['HTTP_CF_IPCOUNTRY']) === 'NG';
    }
    return ip_in_nigeria($_SERVER['REMOTE_ADDR'] ?? '');
}

function ip_in_nigeria(string $ip): bool
{
    $packed = @inet_pton($ip);
    if ($packed === false || $ip === '::1') {
        return true;
    }
    $hex = bin2hex($packed);
    if (strlen($hex) === 32 && str_starts_with($hex, str_repeat('0', 20) . 'ffff')) {
        $hex = substr($hex, 24); // an IPv4 address written the IPv6 way
    }
    if (strlen($hex) === 8 && !filter_var(long2ip(hexdec($hex)), FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return true; // a local test computer
    }

    // The ranges are sorted, so halve the list until the right place is found.
    $ranges = (require dirname(__DIR__) . '/data/nigeria-ips.php')[strlen($hex) === 8 ? 'v4' : 'v6'];
    $low = 0;
    $high = count($ranges) - 1;
    while ($low <= $high) {
        $middle = intdiv($low + $high, 2);
        if (strcmp($hex, $ranges[$middle][0]) < 0) {
            $high = $middle - 1;
        } elseif (strcmp($hex, $ranges[$middle][1]) > 0) {
            $low = $middle + 1;
        } else {
            return true;
        }
    }
    return false;
}

/** Naira for one dollar. Refreshed once a day; the last good rate is kept if that fails. */
function naira_per_dollar(): float
{
    static $rate = null;
    if ($rate !== null) {
        return $rate;
    }
    $fixed = (float) ($GLOBALS['config']['naira_per_dollar'] ?? 0);
    if ($fixed > 0) {
        return $rate = $fixed;
    }
    $saved = query("SELECT rate, checked_at FROM exchange_rate WHERE id = 1")->fetch();
    $rate = (float) $saved['rate'];

    // Only the first visitor of the day claims the refresh, so nobody else waits for it.
    $claimed = query(
        'UPDATE exchange_rate SET checked_at = ? WHERE id = 1 AND checked_at < ?',
        [date('Y-m-d H:i:s'), date('Y-m-d H:i:s', time() - 86400)]
    )->rowCount();
    if ($claimed) {
        $new = fetch_rate();
        // A sudden jump of more than a quarter is more likely a mistake than a real change.
        if ($new > $rate * 0.75 && $new < $rate * 1.25) {
            query('UPDATE exchange_rate SET rate = ? WHERE id = 1', [$new]);
            $rate = $new;
        } else {
            error_log("Exchange rate not updated: got $new, keeping $rate");
        }
    }
    return $rate;
}

function fetch_rate(): float
{
    foreach ($GLOBALS['config']['rate_sources'] ?? RATE_SOURCES as $url) {
        $h = curl_init($url);
        curl_setopt_array($h, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 2, CURLOPT_TIMEOUT => 3]);
        $body = curl_exec($h);
        $rate = is_string($body) ? (json_decode($body, true)['usd']['ngn'] ?? 0) : 0;
        if (is_numeric($rate) && $rate > 0) {
            return (float) $rate;
        }
    }
    return 0.0;
}

function dollars(float $naira): string
{
    return '$' . number_format($naira * DOLLAR_MARKUP / naira_per_dollar(), 2);
}

/** Both prices for the page. The styles show the one that matches the visitor's currency. */
function price(float $naira): string
{
    return '<span class="ngn">' . naira((int) round($naira)) . '</span><span class="usd">' . dollars($naira) . '</span>';
}
