<?php
$pick = null;
foreach ($plans as $p) {
    if ($p['is_recommended']) {
        $pick = $p['slug'];
    }
}
$pick ??= $plans[0]['slug'] ?? null;
$val = fn(string $key): string => e($form[$key] ?? '');
$bad = fn(string $key): string => '<small class="error" id="error-' . $key . '">' . e($errors[$key] ?? '') . '</small>';
$tags = fn(string $key): string => 'aria-describedby="error-' . $key . '"' . (isset($errors[$key]) ? ' aria-invalid="true"' : '');
view('head', [
    'title'       => 'Webplay | Domain names and web hosting in Nigeria',
    'description' => 'Find your domain name and host your website with Webplay. Web hosting, reseller hosting, VPN and web design for businesses in Nigeria since 2010.',
]);
?>
<body id="top">
<a class="skip" href="#find">Skip to domain search</a>

<header class="hero">
  <div class="wrap bar">
    <a class="brand" href="/"><?php view('logo') ?></a>
    <nav aria-label="Main">
      <a href="#find">Domains</a><a href="#hosting">Hosting</a><a href="#reseller">Reseller</a>
      <a href="#vpn">VPN</a><a href="#design">Web design</a><a href="#questions">Help</a>
    </nav>
    <a class="btn lime call" href="<?= COMPANY['sales_link'] ?>"><?= icon('phone') ?><span><?= COMPANY['sales'] ?></span></a>
  </div>
  <div class="wrap hero-in">
    <div class="hero-text">
      <h1>Get your business online.</h1>
      <p>Domain names, web hosting and websites for businesses in Nigeria. One company, and a real person to call.</p>
    </div>
    <img src="<?= asset('img/hero.webp') ?>" width="1364" height="921" alt="" fetchpriority="high">
  </div>
</header>

<main>
<section class="sheet" id="find" data-tab="find">
  <div class="wrap">
    <h2 class="small-title" id="find-title">Find your domain</h2>
    <form class="finder" id="finder" action="/#find" method="get" role="search">
      <?= icon('search') ?>
      <input id="domain-box" name="domain" type="text" value="<?= e($typed) ?>" placeholder="yourbusiness" aria-labelledby="find-title" autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="url" maxlength="253" required>
      <button class="btn"><span>Search</span><?= icon('arrow') ?></button>
    </form>
    <div id="results" aria-live="polite"><?php if ($search) { view('domain-results', ['search' => $search]); } ?></div>
    <p class="exts" id="exts"<?= $search ? ' hidden' : '' ?>>We check
      <?php foreach ($extensions as $x): ?><b>.<?= e($x['ext']) ?></b> <?php endforeach ?></p>

    <div class="tiles">
      <a href="#hosting"><img src="<?= asset('img/hosting.webp') ?>" width="640" height="520" alt=""><b>Web hosting</b><span><?= $plans ? 'From ' . naira((int) min(array_column($plans, 'price_naira'))) . ' a year' : 'Space for your website' ?></span></a>
      <a href="#find" data-focus="domain-box"><img src="<?= asset('img/domains.webp') ?>" width="640" height="520" alt=""><b>Domains</b><span>Claim your name</span></a>
      <a href="#reseller"><img src="<?= asset('img/reseller.webp') ?>" width="640" height="520" alt=""><b>Reseller</b><span>Sell hosting yourself</span></a>
      <a href="#vpn"><img src="<?= asset('img/vpn.webp') ?>" width="640" height="520" alt=""><b>VPN</b><span>Browse privately</span></a>
    </div>
  </div>
</section>

<?php if ($plans): ?>
<section class="band" id="hosting" data-tab="hosting">
  <div class="wrap">
    <h2>Pick your hosting.</h2>
    <p class="lead">Every plan comes with a free domain name, cPanel and email on your own address.</p>
    <div class="picker">
      <div class="options" role="radiogroup" aria-label="Hosting plans">
      <?php foreach ($plans as $i => $p): ?>
        <label>
          <input type="radio" name="plan" value="<?= e($p['slug']) ?>"<?= $p['slug'] === $pick ? ' checked' : '' ?>>
          <img src="<?= asset('img/plan' . min($i + 1, 3) . '.webp') ?>" width="420" height="340" alt="">
          <span class="what"><b><?= e($p['name']) ?></b><span><?= e($p['tagline']) ?></span><?php if ($p['is_recommended']): ?><em>Recommended</em><?php endif ?></span>
          <span class="price"><?= naira((int) $p['price_naira']) ?><small>/year</small></span>
        </label>
      <?php endforeach ?>
      </div>
      <div class="details">
      <?php foreach ($plans as $p): ?>
        <div class="detail<?= $p['slug'] === $pick ? ' on' : '' ?>" id="plan-<?= e($p['slug']) ?>">
          <h3><?= e($p['name']) ?></h3>
          <dl>
            <div><dd><?= disk_size((int) $p['disk_mb']) ?></dd><dt>Disk space</dt></div>
            <div><dd><?= (int) $p['bandwidth_gb'] ?> GB</dd><dt>Monthly traffic</dt></div>
            <div><dd><?= (int) $p['email_count'] ?></dd><dt>Email addresses</dt></div>
            <div><dd><?= (int) $p['db_count'] ?></dd><dt>MySQL databases</dt></div>
          </dl>
          <ul><li><?= icon('check') ?>Free domain name</li><li><?= icon('check') ?>cPanel control panel</li><li><?= icon('check') ?>99.9% uptime guarantee</li></ul>
          <a class="btn lime wide" data-need="<?= e($p['slug']) ?>" href="/?need=<?= e($p['slug']) ?>#contact">Select <?= e($p['name']) ?></a>
        </div>
      <?php endforeach ?>
      </div>
    </div>
  </div>
</section>
<?php endif ?>

<section class="band more" data-tab="hosting">
  <div class="wrap bento">
    <article class="reseller" id="reseller">
      <div><h2>Sell hosting under your own name.</h2>
      <p>Get your own cPanel reseller account. Set your own prices and look after your own customers.</p>
      <a class="btn lime" data-need="reseller" href="/?need=reseller#contact">Ask about reselling</a></div>
      <img src="<?= asset('img/reseller.webp') ?>" width="640" height="520" alt="" loading="lazy">
    </article>
    <article class="vpn" id="vpn">
      <div><h2>Browse in private.</h2>
      <p>A VPN encrypts your connection at home, at work and on public Wi-Fi.</p>
      <a class="btn dark" data-need="vpn" href="/?need=vpn#contact">Ask about VPN</a></div>
      <img src="<?= asset('img/vpn-card.webp') ?>" width="640" height="520" alt="" loading="lazy">
    </article>
    <article class="design" id="design">
      <img src="<?= asset('img/design.webp') ?>" width="663" height="529" alt="" loading="lazy">
      <div><h2>We build your website for <span class="nowrap"><?= naira(25000) ?>.</span></h2>
      <p>You get 5 to 7 pages in about 3 days, ready for you to update yourself.</p>
      <ul><li><?= icon('check') ?>Company email addresses</li><li><?= icon('check') ?>Contact form</li><li><?= icon('check') ?>Facebook page</li><li><?= icon('check') ?>Basic SEO</li></ul>
      <a class="btn" data-need="design" href="/?need=design#contact">Start my website</a></div>
    </article>
  </div>
</section>

<section class="band trust">
  <div class="wrap">
    <h2>Hosting with people you can call.</h2>
    <dl>
      <div><dd>2010</dd><dt>The year we started hosting websites</dt></div>
      <div><dd>99.9%</dd><dt>Uptime guarantee on every hosting plan</dt></div>
      <div><dd>6 days</dd><dt>A week on the phone, 8am to 5pm</dt></div>
    </dl>
  </div>
</section>

<section class="band" id="questions" data-tab="contact">
  <div class="wrap split">
    <h2>Good questions.</h2>
    <div class="faqs">
    <?php foreach ($faqs as $i => $f): ?>
      <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['question']) ?><?= icon('plus') ?></summary><p><?= e($f['answer']) ?></p></details>
    <?php endforeach ?>
    </div>
  </div>
</section>

<section class="band contact" id="contact" data-tab="contact">
  <div class="wrap split">
    <div>
      <h2>Tell us what you need.</h2>
      <p class="lead">Send the form or call. We are here <?= COMPANY['hours'] ?>.</p>
      <ul class="lines">
        <li><span>Sales</span><a href="<?= COMPANY['sales_link'] ?>"><?= COMPANY['sales'] ?></a></li>
        <li><span>Support</span><a href="<?= COMPANY['support_link'] ?>"><?= COMPANY['support'] ?></a></li>
        <li><span>Email</span><a href="mailto:<?= COMPANY['email'] ?>"><?= COMPANY['email'] ?></a></li>
        <li><span>Office</span><p><?= e(COMPANY['address']) ?></p></li>
      </ul>
    </div>
    <div class="card">
      <div id="sent" tabindex="-1"<?= $sent ? '' : ' hidden' ?>><span class="tick"><?= icon('check') ?></span><h3>We have your message.</h3><p>Someone will reply by email or phone during office hours.</p></div>
      <form id="enquiry" action="/#contact" method="post"<?= $sent ? ' hidden' : '' ?>>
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
        <button class="btn wide">Send message</button>
      </form>
    </div>
  </div>
</section>
</main>

<?php view('footer') ?>

<nav class="dock" aria-label="Quick links">
  <a href="#top" class="on" data-for="top"><?= icon('home') ?>Home</a>
  <a href="#find" data-for="find"><?= icon('globe') ?>Domains</a>
  <a href="#hosting" data-for="hosting"><?= icon('server') ?>Hosting</a>
  <a href="#contact" data-for="contact"><?= icon('message') ?>Contact</a>
</nav>
</body>
</html>
