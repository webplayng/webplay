<?php $here = fn(string $href): string => $href === parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ? ' aria-current="page"' : '' ?>
<header class="bar" id="bar">
  <div class="wrap">
    <a class="brand" href="/"><?php view('logo') ?></a>
    <nav class="links" aria-label="Main">
    <?php foreach (MENU as $group => $items): ?>
      <div class="drop">
        <button type="button" aria-expanded="false"><?= e($group) ?><?= icon('down') ?></button>
        <div class="panel"><?php foreach ($items as $label => $href): ?><a href="<?= e($href) ?>"<?= $here($href) ?>><?= e($label) ?></a><?php endforeach ?></div>
      </div>
    <?php endforeach ?>
    </nav>
    <?php view('currency-switch') ?>
    <a class="btn" href="/client-login">Client Login</a>
    <details class="menu" id="menu">
      <summary aria-label="Menu"><?= icon('menu') ?></summary>
      <nav aria-label="Phone menu">
        <div class="money-row"><span>Show prices in</span><?php view('currency-switch') ?></div>
      <?php foreach (MENU as $group => $items): ?>
        <details name="menu-group"><summary><?= e($group) ?><?= icon('down') ?></summary><?php foreach ($items as $label => $href): ?><a href="<?= e($href) ?>"<?= $here($href) ?>><?= e($label) ?></a><?php endforeach ?></details>
      <?php endforeach ?>
      </nav>
    </details>
  </div>
</header>
