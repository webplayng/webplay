<?php
declare(strict_types=1);

/** Make text safe to print inside HTML. */
function e(string|int|null $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function naira(int $amount): string
{
    return "₦\u{200A}" . number_format($amount); // a hair space stops the sign touching the number
}

/** 200 becomes "200 MB", 3000 becomes "3 GB". */
function disk_size(int $mb): string
{
    return $mb < 1000 ? $mb . ' MB' : rtrim(rtrim(number_format($mb / 1000, 1), '0'), '.') . ' GB';
}

/** Address of a file in public/assets, with a version so browsers fetch changes. */
function asset(string $path): string
{
    $file = dirname(__DIR__, 2) . '/public/assets/' . $path;
    // On cPanel the public folder is usually called public_html.
    $file = is_file($file) ? $file : ($_SERVER['DOCUMENT_ROOT'] ?? '') . '/assets/' . $path;
    return '/assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require dirname(__DIR__) . '/views/' . $name . '.php';
}

/** Icons from Lucide (lucide.dev, ISC licence). */
function icon(string $name): string
{
    static $paths = [
        'search'  => '<path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/>',
        'check'   => '<path d="M20 6 9 17l-5-5"/>',
        'phone'   => '<path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>',
        'moon'    => '<path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401"/>',
        'menu'    => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
        'plus'    => '<path d="M5 12h14"/><path d="M12 5v14"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
}

/** A secret token that proves a form was sent from our own page. */
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
}

function json_out(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    exit(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}
