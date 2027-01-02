<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Google Workspace',
    'text'  => 'Tell us how many people need an account and we will send you a quote.',
    'need'  => 'email', // what the contact form selects
]);
