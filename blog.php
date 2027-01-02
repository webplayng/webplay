<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Blog & Guides',
    'text'  => 'Our first articles are on the way. Join the newsletter below to hear about them.',
    'need'  => 'other', // what the contact form selects
]);
