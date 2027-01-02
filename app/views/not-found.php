<?php view('head', ['title' => 'Page not found | Webplay', 'noindex' => true]) ?>
<body id="top">
<?php view('header') ?>
<main class="band plain">
  <div class="wrap">
    <h1>We can't find that page.</h1>
    <p>It may have moved. The home page has everything we offer.</p>
    <p><a class="btn" href="/">Go to the home page</a> <a class="btn line" href="<?= COMPANY['phone_link'] ?>"><?= icon('phone') ?>Call <?= COMPANY['phone'] ?></a></p>
  </div>
</main>
<?php view('footer') ?>
</body>
</html>
