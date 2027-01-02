<?php
declare(strict_types=1);

const COMPANY = [
    'name'          => 'Webplay Technologies Ltd',
    'phone'         => '+234 805 593 8262',
    'phone_link'    => 'tel:+2348055938262',
    'whatsapp'      => '2348055938262', // without the plus sign
    'email'         => 'info@webplayng.net',
    'address'       => '61 Upper Adesuwa Road, Water Resources, G.R.A., Benin City, Edo State, Nigeria',
    'hours'         => 'Monday to Saturday, 8am to 5pm Nigerian time',
];

date_default_timezone_set('Africa/Lagos');

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    header('Location: setup.php');
    exit;
}
$config = require $configFile;
ini_set('display_errors', empty($config['debug']) ? '0' : '1');

require __DIR__ . '/pages.php';
require __DIR__ . '/lib/helpers.php';
require __DIR__ . '/lib/data.php';
require __DIR__ . '/lib/currency.php';
require __DIR__ . '/lib/domains.php';
require __DIR__ . '/lib/whois.php';
require __DIR__ . '/lib/enquiries.php';

header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

// When the database has a problem, show a friendly page and keep the details in the error log.
set_exception_handler(function (Throwable $problem): void {
    error_log((string) $problem);
    while (ob_get_level()) {
        ob_end_clean();
    }
    if (wants_json()) {
        json_out(['error' => 'Something went wrong on our side. Please try again shortly.', 'errors' => ['form' => 'We could not save your message. Please call us on ' . COMPANY['phone'] . '.']], 503);
    }
    http_response_code(503);
    view('unavailable');
});

// The NGN / USD switch, for visitors without JavaScript.
if (in_array(typed('currency'), CURRENCIES, true)) {
    setcookie('currency', typed('currency'), ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
    header('Location: ' . basename($_SERVER['SCRIPT_NAME']), true, 303);
    exit;
}
