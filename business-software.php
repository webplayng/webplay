<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Business Management Software',
    'text'  => 'Tell us how your business runs today and what you want to improve.',
    'need'  => 'software', // what the contact form selects
]);
