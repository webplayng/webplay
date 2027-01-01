<?php view('head', ['title' => 'Back shortly | Webplay']) ?>
<body class="plain">
<main class="band"><div class="wrap">
  <a class="brand" href="/"><?php view('logo') ?></a>
  <h1>We'll be right back.</h1>
  <p>The website has a problem and we are on it. You can still call us.</p>
  <p><a class="btn lime" href="/">Go to the home page</a> <a class="btn ghost" href="<?= COMPANY['sales_link'] ?>"><?= icon('phone') ?>Call <?= COMPANY['sales'] ?></a></p>
</div></main>
</body>
</html>
