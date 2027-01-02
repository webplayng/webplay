<div class="faqs">
<?php foreach ($faqs as $i => $f): ?>
  <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['question']) ?><?= icon('plus') ?></summary><p><?= $f['html'] ?></p></details>
<?php endforeach ?>
</div>
