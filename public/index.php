<?php
declare(strict_types=1);

// "app" sits beside the public folder, where browsers cannot reach it.
require dirname(__DIR__) . '/app/bootstrap.php';

header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

$path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/', '/') ?: '/';
$get = fn(string $key): string => is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

// The NGN / USD switch, for visitors without JavaScript.
if (in_array($get('currency'), CURRENCIES, true)) {
    setcookie('currency', $get('currency'), ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
    header('Location: ' . ($path === '/' ? '/' : '/' . ltrim($path, '/')), true, 303);
    exit;
}

try {
    // The searches, as finished HTML for site.js to place in the page.
    if (isset(LOOKUPS[$path])) {
        session_write_close(); // let other requests from this visitor run meanwhile
        [$search, $template] = LOOKUPS[$path];
        $found = $search($get('domain'));
        ob_start();
        view($template, ['search' => $found]);
        json_out(['html' => ob_get_clean()], isset($found['limited']) ? 429 : (isset($found['error']) ? 422 : 200));
    }

    if ($path === '/index.php') {
        header('Location: /', true, 301);
        exit;
    }

    if ($path === '/newsletter' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $problem = save_subscriber($_POST);
        if ($wantsJson) {
            json_out(['error' => $problem], $problem === '' ? 200 : 422);
        }
        header('Location: /?news=' . ($problem === '' ? 'ok' : 'bad') . '#newsletter', true, 303);
        exit;
    }

    if (isset(UPCOMING[ltrim($path, '/')])) {
        [$title, $text, $need] = UPCOMING[ltrim($path, '/')];
        view('coming', ['title' => $title, 'text' => $text, 'need' => $need]);
        exit;
    }

    if (isset(DOMAIN_PAGES[$path])) {
        [$name, $search, $need] = DOMAIN_PAGES[$path];
        view($name, [
            'extensions' => domain_extensions(),
            'faqs'       => faqs($name),
            'typed'      => $get('domain'),
            'search'     => $get('domain') === '' ? null : $search($get('domain')),
            'contact'    => ['interests' => interests(plans()), 'form' => ['interest' => $need], 'errors' => [], 'sent' => false],
        ]);
        exit;
    }

    if ($path !== '/') {
        http_response_code(404);
        view('not-found');
        exit;
    }

    $plans = plans();
    $interests = interests($plans);
    $errors = [];
    $form = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $errors = save_enquiry($_POST, $interests);
        if ($wantsJson) {
            json_out(['ok' => !$errors, 'errors' => $errors], $errors ? 422 : 200);
        }
        if (!$errors) {
            header('Location: /?sent=1#contact', true, 303);
            exit;
        }
        $form = array_filter($_POST, 'is_string');
    } else {
        $form = ['interest' => $get('need'), 'domain' => $get('for')];
    }

    view('home', [
        'plans'      => $plans,
        'extensions' => domain_extensions(),
        'faqs'       => faqs(),
        'clients'    => clients(),
        'interests'  => $interests,
        'errors'     => $errors,
        'form'       => $form,
        'sent'       => $get('sent') === '1',
        'typed'      => $get('domain'),
        'search'     => $get('domain') === '' ? null : search_domains($get('domain')),
    ]);
} catch (PDOException $problem) {
    error_log($problem->getMessage());
    if ($wantsJson) {
        json_out(['error' => 'Something went wrong on our side. Please try again shortly.', 'errors' => ['form' => 'We could not save your message. Please call us on ' . COMPANY['phone'] . '.']], 503);
    }
    http_response_code(503);
    view('unavailable');
}
