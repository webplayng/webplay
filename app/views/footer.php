<footer class="foot">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="brand" href="./"><?php view('logo') ?></a>
        <ul>
          <li><?= icon('phone') ?><a href="<?= COMPANY['phone_link'] ?>"><?= COMPANY['phone'] ?></a></li>
          <li><?= icon('mail') ?><a href="mailto:<?= COMPANY['email'] ?>"><?= COMPANY['email'] ?></a></li>
          <li><?= icon('pin') ?><span><?= e(COMPANY['address']) ?></span></li>
        </ul>
      </div>
      <?php foreach (FOOTER_MENU as $group => $items): ?>
      <nav aria-label="<?= e($group) ?>"><b><?= e($group) ?></b><?php foreach ($items as $label => $href): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach ?></nav>
      <?php endforeach ?>
      <div class="news" id="newsletter">
        <b>Newsletter</b>
        <p>Practical tips on websites, search and online sales, plus our latest offers. Leave whenever you like.</p>
        <form id="news" action="newsletter.php" method="post">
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
<div class="wa" id="wa">
  <div class="wa-card" id="wa-card" hidden>
    <b>Webplay</b>
    <p>Hi! How can we help with your website, domain or email?</p>
    <a class="btn" href="https://wa.me/<?= COMPANY['whatsapp'] ?>?text=<?= rawurlencode('Hi Webplay, I need help with ') ?>" target="_blank" rel="noopener">Start chat</a>
  </div>
  <a class="wa-btn" id="wa-btn" href="https://wa.me/<?= COMPANY['whatsapp'] ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= whatsapp_icon() ?></a>
</div>
