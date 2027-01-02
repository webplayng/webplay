<footer class="foot">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="brand" href="/"><?php view('logo') ?></a>
        <ul>
          <li><?= icon('phone') ?><a href="<?= COMPANY['sales_link'] ?>"><?= COMPANY['sales'] ?></a></li>
          <li><?= icon('mail') ?><a href="mailto:<?= COMPANY['email'] ?>"><?= COMPANY['email'] ?></a></li>
          <li><?= icon('pin') ?><span><?= e(COMPANY['address']) ?></span></li>
        </ul>
      </div>
      <?php foreach (FOOTER_MENU as $group => $items): ?>
      <nav aria-label="<?= e($group) ?>"><b><?= e($group) ?></b><?php foreach ($items as $label => $href): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?></nav>
      <?php endforeach ?>
      <div class="news" id="newsletter">
        <b>Newsletter</b>
        <p>Tips and offers for your website, by email. Leave whenever you like.</p>
        <form id="news" action="/newsletter" method="post">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <span class="trap" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off" aria-label="Leave this empty"></span>
          <input id="news-email" name="email" type="email" placeholder="Your email address" aria-label="Your email address" maxlength="190" autocomplete="email" required>
          <button class="btn">Subscribe</button>
        </form>
        <p id="news-note" role="status"><?= ['ok' => 'Thank you. You are on the list.', 'bad' => 'That did not work. Check the address and try again.'][$_GET['news'] ?? ''] ?? '' ?></p>
      </div>
    </div>
    <div class="foot-end"><p>© <?= date('Y') ?> <?= e(COMPANY['name']) ?>. All rights reserved.</p><button class="theme" type="button" id="theme" hidden><?= icon('moon') ?><span>Dark mode</span></button></div>
  </div>
</footer>
