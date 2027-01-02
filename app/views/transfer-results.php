<?php
$domain = $search['domain'] ?? '';
$problems = array_filter($search['checks'] ?? [], fn($c) => !$c[0]);
?>
<?php if (isset($search['error'])): ?>
  <p class="note bad"><?= e($search['error']) ?></p>
<?php elseif ($search['status'] === 'available'): ?>
  <div class="answer">
    <div class="answer-top"><div><h2><?= e($domain) ?></h2><p>Nobody has registered this name, so there is nothing to move. You can register it instead.</p></div>
      <a class="btn" data-need="domain" data-domain="<?= e($domain) ?>" href="./?need=domain&amp;for=<?= e(urlencode($domain)) ?>#contact">Get it</a></div>
  </div>
<?php else: ?>
  <div class="answer">
    <div class="answer-top">
      <div><h2><?= e($domain) ?></h2>
      <p><?php if (empty($search['checks'])): ?>We could not read its record just now. Send us the name and we will check it for you.<?php elseif ($problems): ?>There is something to sort out before this domain moves. We can guide you through it.<?php else: ?>This domain looks ready to move.<?php endif ?></p></div>
      <a class="btn" data-need="transfer" data-domain="<?= e($domain) ?>" href="./?need=transfer&amp;for=<?= e(urlencode($domain)) ?>#contact"><?= $problems ? 'Get help moving it' : 'Start my transfer' ?></a>
    </div>
    <?php if (!empty($search['checks'])): ?>
    <ul class="checks">
      <?php foreach ($search['checks'] as [$passed, $title, $advice]): ?><li class="<?= $passed ? 'yes' : 'no' ?>"><?= icon($passed ? 'check' : 'warn') ?><div><b><?= e($title) ?></b><p><?= e($advice) ?></p></div></li><?php endforeach ?>

    </ul>
    <?php endif ?>
  </div>
<?php endif ?>
