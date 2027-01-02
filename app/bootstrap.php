<?php
declare(strict_types=1);

const COMPANY = [
    'name'          => 'Webplay Technologies Ltd',
    'sales'         => '+234 813 909 7050',
    'sales_link'    => 'tel:+2348139097050',
    'support'       => '+234 805 593 8262',
    'support_link'  => 'tel:+2348055938262',
    // The number that opens when someone taps the WhatsApp button, without the plus sign.
    'whatsapp'      => '2348139097050',
    'email'         => 'info@webplayng.net',
    'address'       => '61 Upper Adesuwa Road, Water Resources, G.R.A., Benin City, Edo State, Nigeria',
    'hours'         => 'Monday to Saturday, 8am to 5pm Nigerian time',
];

date_default_timezone_set('Africa/Lagos');

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Setup needed: copy app/config.sample.php to app/config.php and fill it in.');
}
$config = require $configFile;
ini_set('display_errors', empty($config['debug']) ? '0' : '1');

require __DIR__ . '/pages.php';
require __DIR__ . '/lib/helpers.php';
require __DIR__ . '/lib/data.php';
require __DIR__ . '/lib/domains.php';
require __DIR__ . '/lib/enquiries.php';
