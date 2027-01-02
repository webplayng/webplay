<?php
require __DIR__ . '/app/bootstrap.php';

http_response_code(404);
// Lost visitors can be at any address, so tell the browser where the site's files start.
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
view('head', ['title' => 'Page not found | Webplay', 'noindex' => true, 'base' => $base]);
?>
<body id="top">
<?php view('header') ?>
<main class="band plain">
  <div class="wrap">
    <h1>We can't find that page.</h1>
    <p>It may have moved. The home page has everything we offer.</p>
    <p><a class="btn" href="./">Go to the home page</a> <a class="btn line" href="<?= COMPANY['phone_link'] ?>"><?= icon('phone') ?>Call <?= COMPANY['phone'] ?></a></p>
  </div>
</main>
<?php view('footer') ?>
</body>
</html>
