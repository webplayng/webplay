<?php view('head', ['title' => 'Page not found | Webplay']) ?>
<body class="plain">
<main class="band"><div class="wrap">
  <a class="brand" href="/"><?php view('logo') ?></a>
  <h1>We can't find that page.</h1>
  <p>It may have moved. The home page has everything we offer.</p>
  <p><a class="btn" href="/">Go to the home page</a> <a class="btn line" href="<?= COMPANY['phone_link'] ?>"><?= icon('phone') ?>Call <?= COMPANY['phone'] ?></a></p>
</div></main>
</body>
</html>
