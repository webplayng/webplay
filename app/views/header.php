<?php $links = ['hosting' => 'Hosting', 'find' => 'Domains', 'design' => 'Web design', 'reseller' => 'Reseller', 'vpn' => 'VPN', 'questions' => 'Help']; ?>
<header class="bar">
  <div class="wrap">
    <a class="brand" href="/"><?php view('logo') ?></a>
    <nav class="links" aria-label="Main"><?php foreach ($links as $id => $label): ?><a href="/#<?= $id ?>"><?= $label ?></a><?php endforeach ?></nav>
    <a class="call" href="<?= COMPANY['sales_link'] ?>"><?= icon('phone') ?><span><?= COMPANY['sales'] ?></span></a>
    <a class="btn" href="/#contact">Get started</a>
    <details class="menu" id="menu">
      <summary aria-label="Menu"><?= icon('menu') ?></summary>
      <nav aria-label="Phone menu"><?php foreach ($links as $id => $label): ?><a href="/#<?= $id ?>"><?= $label ?></a><?php endforeach ?><a href="<?= COMPANY['sales_link'] ?>"><?= icon('phone') ?>Call <?= COMPANY['sales'] ?></a></nav>
    </details>
  </div>
</header>
