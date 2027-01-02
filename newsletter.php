<?php
// The newsletter form in the footer is sent here.
require __DIR__ . '/app/bootstrap.php';

$problem = $_SERVER['REQUEST_METHOD'] === 'POST' ? save_subscriber($_POST) : 'Use the form in the footer.';
if (wants_json()) {
    json_out(['error' => $problem], $problem === '' ? 200 : 422);
}
header('Location: ./?news=' . ($problem === '' ? 'ok' : 'bad') . '#newsletter', true, 303);
