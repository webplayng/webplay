<div class="money" role="group" aria-label="Show prices in">
  <?php foreach (CURRENCIES as $c): ?><a href="?currency=<?= $c ?>" data-currency-pick="<?= $c ?>"<?= $c === currency() ? ' aria-current="true"' : '' ?>><?= $c ?></a><?php endforeach ?>
</div>
