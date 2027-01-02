<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Report Abuse',
    'text'  => 'Seen spam, fraud or harmful content on a site we host? Send us the address and what you saw.',
    'need'  => 'abuse', // what the contact form selects
]);
