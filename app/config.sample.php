<?php
// Copy this file to app/config.php and fill in your details.
// config.php is never uploaded to GitHub, because the repository is public.
return [
    'db' => [
        'host' => 'localhost',
        'name' => 'webplay',
        'user' => 'webplay',
        'pass' => '',
    ],
    // Any long random text. It protects visitor addresses in the rate limit table.
    'secret' => '',
    // New enquiries are always saved in MySQL. Add an address to get them by email too.
    'notify_email' => '',
    // Dollar prices use a daily exchange rate. Put a number here, such as 1400, to set your own rate instead.
    'naira_per_dollar' => null,
    // true shows errors on screen. Keep it false on the live site.
    'debug' => false,
];
