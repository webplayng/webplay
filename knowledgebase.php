<?php
require __DIR__ . '/app/bootstrap.php';

// This page is not built yet, so it shows a short message and a contact button.
view('coming', [
    'title' => 'Knowledgebase',
    'text'  => 'Our guides are on the way. Until then, ask us your question directly.',
    'need'  => 'other', // what the contact form selects
]);
