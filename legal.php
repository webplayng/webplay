<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Legal & Policies',
    'text'  => 'This page is on the way. Send us a message if you need a copy of our policies.',
    'need'  => 'other', // what the contact form selects
]);
