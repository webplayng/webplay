<?php
declare(strict_types=1);

const COMPANY = [
    'name'          => 'Webplay Technologies Ltd',
    'sales'         => '0813 909 7050',
    'sales_link'    => 'tel:+2348139097050',
    'support'       => '0805 593 8262',
    'support_link'  => 'tel:+2348055938262',
    'email'         => 'info@webplayng.net',
    'address'       => '61 Upper Adesuwa Road, Water Resources, G.R.A., Benin City, Edo State',
    'hours'         => 'Monday to Saturday, 8am to 5pm',
];

date_default_timezone_set('Africa/Lagos');

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('Setup needed: copy app/config.sample.php to app/config.php and fill it in.');
}
$config = require $configFile;
ini_set('display_errors', empty($config['debug']) ? '0' : '1');

require __DIR__ . '/lib/helpers.php';
require __DIR__ . '/lib/data.php';
require __DIR__ . '/lib/domains.php';
require __DIR__ . '/lib/enquiries.php';
