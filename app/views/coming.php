<?php view('head', ['title' => $title . ' | Webplay', 'noindex' => true]) ?>
<body id="top">
<?php view('header') ?>
<main class="band plain">
  <div class="wrap">
    <h1><?= e($title) ?></h1>
    <p><?= e($text) ?></p>
    <p><a class="btn" href="./?need=<?= e($need) ?>#contact">Send us a message</a> <a class="btn line" href="./">Back to home</a></p>
  </div>
</main>
<?php view('footer') ?>
</body>
</html>
