<?php
$val = fn(string $key): string => e($form[$key] ?? '');
$bad = fn(string $key): string => '<small class="error" id="error-' . $key . '">' . e($errors[$key] ?? '') . '</small>';
$tags = fn(string $key): string => 'aria-describedby="error-' . $key . '"' . (isset($errors[$key]) ? ' aria-invalid="true"' : '');
?>
<section class="band grey" id="contact">
  <div class="wrap pair top">
    <div>
      <h2><?= e($heading) ?></h2>
      <p class="lead"><?= e($lead) ?> We are here <?= COMPANY['hours'] ?>.</p>
      <ul class="lines">
        <li><span>Phone</span><a href="<?= COMPANY['phone_link'] ?>"><?= COMPANY['phone'] ?></a></li>
        <li><span>Chat</span><a href="https://wa.me/<?= COMPANY['whatsapp'] ?>" target="_blank" rel="noopener">WhatsApp</a></li>
        <li><span>Email</span><a href="mailto:<?= COMPANY['email'] ?>"><?= COMPANY['email'] ?></a></li>
        <li><span>Office</span><p><?= e(COMPANY['address']) ?></p></li>
      </ul>
    </div>
    <div class="card">
      <div id="sent" tabindex="-1"<?= $sent ? '' : ' hidden' ?>><span class="tick"><?= icon('check') ?></span><h3>We have your message.</h3><p>Someone will reply by email or phone during office hours.</p></div>
      <form id="enquiry" action="./#contact" method="post"<?= $sent ? ' hidden' : '' ?>>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <p class="trap" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></p>
        <p class="note bad" id="error-form" role="alert"<?= isset($errors['form']) ? '' : ' hidden' ?>><?= e($errors['form'] ?? '') ?></p>
        <label>I need<select name="interest" id="interest" <?= $tags('interest') ?>>
          <?php foreach ($interests as $value => $label): ?><option value="<?= e($value) ?>"<?= ($form['interest'] ?? '') === (string) $value ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach ?>
        </select><?= $bad('interest') ?></label>
        <label>Domain name (optional)<input name="domain" id="domain" value="<?= $val('domain') ?>" maxlength="253" autocapitalize="none" spellcheck="false" <?= $tags('domain') ?>><?= $bad('domain') ?></label>
        <div class="two">
          <label>Your name<input name="name" id="name" value="<?= $val('name') ?>" maxlength="100" autocomplete="name" required <?= $tags('name') ?>><?= $bad('name') ?></label>
          <label>Phone (optional)<input name="phone" id="phone" type="tel" value="<?= $val('phone') ?>" maxlength="40" autocomplete="tel" <?= $tags('phone') ?>><?= $bad('phone') ?></label>
        </div>
        <label>Email<input name="email" id="email" type="email" value="<?= $val('email') ?>" maxlength="190" autocomplete="email" required <?= $tags('email') ?>><?= $bad('email') ?></label>
        <label>Anything else? (optional)<textarea name="message" id="message" rows="3" maxlength="3000" <?= $tags('message') ?>><?= $val('message') ?></textarea><?= $bad('message') ?></label>
        <button class="btn">Send message</button>
      </form>
    </div>
  </div>
</section>
