<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'About Us',
    'text'  => 'This page is on the way. Until then, we are happy to answer your questions.',
    'need'  => 'other', // what the contact form selects
]);
