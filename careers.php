<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Careers',
    'text'  => 'This page is on the way. Until then, send us a message about working with us.',
    'need'  => 'other', // what the contact form selects
]);
