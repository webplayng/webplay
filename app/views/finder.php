<?php
// The search box at the top of the home page and the Domains pages.
// $results is the view that shows the answer, and $lookup is the kind of search that search.php runs for site.js.
$lookup ??= 'domains';
$results ??= 'domain-results';
$hint ??= 'Find your domain name';
$button ??= 'Search';
$extensions ??= [];
?>
<form class="finder" id="finder" action="<?= e($action) ?>" data-lookup="<?= e($lookup) ?>" method="get" role="search">
  <?= icon('search') ?>
  <input id="domain-box" name="domain" type="text" value="<?= e($typed) ?>" placeholder="<?= e($hint) ?>" aria-label="<?= e($hint) ?>" autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="url" maxlength="253" required>
  <button class="btn"><?= e($button) ?></button>
</form>
<?php if ($extensions): ?><p class="exts" id="exts"<?= $search ? ' hidden' : '' ?>><?php foreach ($extensions as $x): ?><span>.<?= e($x['ext']) ?></span><?php endforeach ?></p><?php endif ?>

<div id="results" aria-live="polite"><?php if ($search) { view($results, ['search' => $search]); } ?></div>
