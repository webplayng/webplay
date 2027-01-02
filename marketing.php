<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Marketing',
    'text'  => 'Tell us who you want to reach and we will suggest a plan.',
    'need'  => 'marketing', // what the contact form selects
]);
