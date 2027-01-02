<?php /* The same rows are drawn by site.js when a search runs without reloading the page. */ ?>
<?php if (isset($search['error'])): ?>
  <p class="note bad"><?= e($search['error']) ?></p>
<?php else: ?>
  <ul class="rows">
  <?php foreach ($search['results'] as $r): ?>
    <li class="<?= e($r['status']) ?>">
      <span class="what"><b><?= e($r['domain']) ?></b><span class="state"><?= ['available' => 'Available', 'taken' => 'Already taken', 'unknown' => 'Could not check just now'][$r['status']] ?></span></span>
      <?php if ($r['price'] && $r['status'] !== 'taken'): ?><span class="price"><span class="ngn"><?= e($r['price']['ngn']) ?></span><span class="usd"><?= e($r['price']['usd']) ?></span><small>/year</small></span><?php endif ?>
      <?php if ($r['status'] !== 'taken'): ?><a class="btn small" data-need="domain" data-domain="<?= e($r['domain']) ?>" href="/?need=domain&amp;for=<?= e(urlencode($r['domain'])) ?>#contact"><?= $r['status'] === 'available' ? 'Get it' : 'Ask us' ?></a><?php endif ?>
    </li>
  <?php endforeach ?>
  </ul>
<?php endif ?>
