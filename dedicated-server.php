<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Dedicated Server',
    'text'  => 'Tell us what you plan to run and we will recommend a server of your own.',
    'need'  => 'dedicated', // what the contact form selects
]);
