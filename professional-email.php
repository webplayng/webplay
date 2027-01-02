<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Professional Email',
    'text'  => 'Get email on your own domain. Tell us how many people need an address.',
    'need'  => 'email', // what the contact form selects
]);
