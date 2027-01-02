<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'VPS',
    'text'  => 'Tell us what you plan to run and we will recommend a virtual server.',
    'need'  => 'vps', // what the contact form selects
]);
