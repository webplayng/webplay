<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Client Login',
    'text'  => 'The client area is not open yet. For anything about your account, call us or send a message.',
    'need'  => 'account', // what the contact form selects
]);
