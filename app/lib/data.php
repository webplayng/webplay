<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = $GLOBALS['config']['db'];
        $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function query(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}

function plans(): array
{
    return query('SELECT * FROM plans WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
}

/** Plans are billed yearly and shown per month. */
function monthly(array $plan): float
{
    return $plan['price_naira'] / 12;
}

function domain_extensions(): array
{
    return query('SELECT * FROM domain_extensions WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
}

/** Write a price in an answer as {25000}. It is shown in the visitor's currency. */
function faqs(string $page = 'home'): array
{
    $faqs = query('SELECT question, answer FROM faqs WHERE is_active = 1 AND page = ? ORDER BY sort_order', [$page])->fetchAll();
    foreach ($faqs as &$f) {
        $f['html'] = preg_replace_callback('~\{(\d+)\}~', fn($m) => price((float) $m[1]), e($f['answer']));
    }
    return $faqs;
}

function clients(): array
{
    return query('SELECT name, logo FROM clients WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
}

/** Counts this visit and returns false when the visitor has gone over the limit. */
function within_limit(string $kind, int $max, int $minutes): bool
{
    $visitor = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', $GLOBALS['config']['secret']);
    $since = date('Y-m-d H:i:s', time() - $minutes * 60);
    query('DELETE FROM rate_hits WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    $count = (int) query(
        'SELECT COUNT(*) FROM rate_hits WHERE visitor = ? AND kind = ? AND created_at >= ?',
        [$visitor, $kind, $since]
    )->fetchColumn();
    if ($count >= $max) {
        return false;
    }
    query('INSERT INTO rate_hits (visitor, kind, created_at) VALUES (?,?,?)', [$visitor, $kind, date('Y-m-d H:i:s')]);
    return true;
}
