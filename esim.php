<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'eSIM',
    'text'  => 'Tell us where you are going and we will let you know what we can offer.',
    'need'  => 'esim', // what the contact form selects
]);
