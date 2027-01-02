<?php
$val = fn(string $key): string => e($form[$key] ?? '');
$bad = fn(string $key): string => '<small class="error" id="error-' . $key . '">' . e($errors[$key] ?? '') . '</small>';
$tags = fn(string $key): string => 'aria-describedby="error-' . $key . '"' . (isset($errors[$key]) ? ' aria-invalid="true"' : '');
view('head', [
    'title'       => 'Webplay | AI-powered web hosting, domains and email',
    'description' => 'Web hosting, domain names, email and websites for businesses and creators in Africa and around the world. Stay online, get found and earn more.',
]);
?>
<body id="top">
<a class="skip" href="#find">Skip to domain search</a>
<?php view('header') ?>

<main>
<section class="hero">
  <picture>
    <source media="(max-width:760px)" srcset="<?= asset('img/hero-phone.webp') ?>">
    <img class="hero-photo" src="<?= asset('img/hero.webp') ?>" width="1920" height="1080" alt="Two engineers checking a laptop beside a row of servers" fetchpriority="high">
  </picture>
  <div class="wrap">
    <div class="hero-text" id="find">
      <h1>Grow your business with AI-powered web hosting</h1>
      <p>Get a website that stays online, shows up when customers search and helps turn visits into sales. Our AI-powered tools handle the technical work, so businesses and creators in Africa and around the world can focus on growing.</p>
      <form class="finder" id="finder" action="/#find" method="get" role="search">
        <?= icon('search') ?>
        <input id="domain-box" name="domain" type="text" value="<?= e($typed) ?>" placeholder="Find your domain name" aria-label="Find your domain name" autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="url" maxlength="253" required>
        <button class="btn">Search</button>
      </form>
      <p class="exts" id="exts"<?= $search ? ' hidden' : '' ?>><?php foreach ($extensions as $x): ?><span>.<?= e($x['ext']) ?></span><?php endforeach ?></p>
      <div id="results" aria-live="polite"><?php if ($search) { view('domain-results', ['search' => $search]); } ?></div>
    </div>
  </div>
</section>

<section class="services">
  <div class="wrap tiles">
    <a href="#find" data-focus="domain-box"><img src="<?= asset('img/domains.webp') ?>" width="400" height="325" alt=""><b>Domains</b><span>Find and register the right name for your business</span></a>
    <a href="#hosting"><img src="<?= asset('img/hosting.webp') ?>" width="400" height="325" alt=""><b>Hosting</b><span><?= $plans ? 'From ' . price(min(array_map('monthly', $plans))) . ' a month, with a free .com.ng domain' : 'A home for your website and email' ?></span></a>
    <a href="/professional-email"><img src="<?= asset('img/email.webp') ?>" width="400" height="325" alt=""><b>Email</b><span>Look professional with email on your own name</span></a>
    <a href="#design"><img src="<?= asset('img/websites.webp') ?>" width="400" height="325" alt=""><b>Websites</b><span>Designed, built and launched for you</span></a>
  </div>
</section>

<section class="band grey" id="intelligence">
  <div class="wrap pair">
    <div>
      <h2>A website that works as hard as you do and helps your business get found</h2>
      <p class="lead">AI monitoring watches over your website and AI-powered SEO helps people discover it, with our team in charge, so you can spend your time on your business.</p>
      <p class="lead">Search engine optimisation (SEO) is the work that helps Google understand your pages. Clear wording, quick pages and the right keywords help you appear when people search for what you sell.</p>
      <a class="btn" href="#hosting">See hosting plans</a>
    </div>
    <ul class="aims">
      <li><?= icon('pulse') ?><div><h3>Always available</h3><p>AI monitoring checks your website day and night and alerts us to trouble early, so it stays open to customers. It is backed by our 99.9% uptime guarantee.</p></div></li>
      <li><?= icon('search') ?><div><h3>Easy to find</h3><p>Our AI-powered SEO help improves your titles, descriptions and content, so search engines can match you with the right customers.</p></div></li>
      <li><?= icon('growth') ?><div><h3>Built to earn</h3><p>Clear pages and smarter marketing guide visitors towards calling, booking or buying from you.</p></div></li>
    </ul>
  </div>
</section>

<?php if ($plans): ?>
<section class="band" id="hosting">
  <div class="wrap">
    <div class="head">
      <h2>Hosting plans that grow with you, from your first website to your busiest</h2>
      <p>Start with the space you need today and move up when you are ready. Every plan includes a free .com.ng domain, WordPress, cPanel and our 99.9% uptime guarantee.</p>
    </div>
    <div class="money-row"><span>Show prices in</span><?php view('currency-switch') ?></div>
    <div class="plans">
    <?php foreach ($plans as $p): ?>
      <article<?= $p['is_recommended'] ? ' class="best"' : '' ?>>
        <h3><?= e($p['name']) ?><?php if ($p['is_recommended']): ?> <em>Recommended</em><?php endif ?></h3>
        <p><?= e($p['tagline']) ?></p>
        <p class="price"><?= price(monthly($p)) ?><small>/month</small></p>
        <p class="billed"><?= price((float) $p['price_naira']) ?> billed yearly</p>
        <ul>
          <li><?= icon('check') ?><span>Free <b>.com.ng</b> domain</span></li>
          <?php if ($p['disk_mb']): ?><li><?= icon('check') ?><span><b><?= disk_size((int) $p['disk_mb']) ?></b> disk space</span></li><?php endif ?>
          <li><?= icon('check') ?><span><b><?= (int) $p['bandwidth_gb'] ?> GB</b> monthly bandwidth</span></li>
          <li><?= icon('check') ?><span><b><?= (int) $p['email_count'] ?></b> email addresses</span></li>
          <li><?= icon('check') ?><span><b><?= (int) $p['db_count'] ?></b> MySQL databases</span></li>
          <li><?= icon('check') ?><span><b>WordPress</b> included</span></li>
          <li><?= icon('check') ?><span><b>cPanel</b> control panel</span></li>
        </ul>
        <a class="btn<?= $p['is_recommended'] ? '' : ' line' ?>" data-need="<?= e($p['slug']) ?>" href="/?need=<?= e($p['slug']) ?>#contact">Choose <?= e($p['name']) ?></a>
      </article>
    <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($clients): ?>
<section class="band grey" id="clients">
  <div class="wrap">
    <div class="head center">
      <h2>Trusted by organizations &amp; companies worldwide</h2>
      <p>Banks, schools, ministries, lounges and travel companies are among the organizations that choose Webplay for their presence online.</p>
    </div>
    <ul class="clients">
    <?php foreach ($clients as $c): ?>
      <li><?php if ($c['logo']): ?><img src="<?= asset('img/clients/' . $c['logo']) ?>" alt="<?= e($c['name']) ?>" loading="lazy"><?php else: /* placeholder until there is a logo file */ ?><i aria-hidden="true"><?= e(initials($c['name'])) ?></i><span><?= e($c['name']) ?></span><?php endif ?></li>
    <?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>

<section class="band" id="design">
  <div class="wrap pair">
    <img class="photo" src="<?= asset('img/web-design.webp') ?>" width="1000" height="750" alt="A shop owner working on a laptop" loading="lazy">
    <div>
      <h2>No website yet? We will design, build and launch it for you</h2>
      <p class="lead">Tell us about your business and we will create a 5 to 7 page website in about 3 days, for <?= price(25000) ?>. It comes with everything customers expect to see, and you can update it yourself whenever something changes.</p>
      <ul class="ticks"><li><?= icon('check') ?>Company email addresses</li><li><?= icon('check') ?>Contact form</li><li><?= icon('check') ?>Facebook page</li><li><?= icon('check') ?>Basic SEO</li></ul>
      <a class="btn" data-need="design" href="/?need=design#contact">Start my website</a>
    </div>
  </div>
</section>

<section class="band flush" id="reseller">
  <div class="wrap pair flip">
    <img class="photo" src="<?= asset('img/reseller-photo.webp') ?>" width="1000" height="750" alt="Someone on a call while working at a laptop" loading="lazy">
    <div>
      <h2>Start your own hosting business and sell under your own name</h2>
      <p class="lead">Ideal for web designers, agencies and anyone who already looks after websites for other people. You get your own cPanel reseller account, choose your plans, set your prices and keep your own customers, while we look after the servers.</p>
      <a class="btn" data-need="reseller" href="/?need=reseller#contact">Ask about reselling</a>
    </div>
  </div>
</section>

<section class="band dark">
  <div class="wrap pair">
    <div>
      <h2>AI-powered hosting, backed by real people you can call</h2>
      <p class="lead">Technology does a lot of the work, but some things need a conversation. If something goes wrong with your website, domain or email, call our support line and talk to a person who can help.</p>
      <a class="btn" href="<?= COMPANY['phone_link'] ?>"><?= icon('phone') ?><?= COMPANY['phone'] ?></a>
    </div>
    <dl>
      <div><dd>2010</dd><dt>Hosting websites since</dt></div>
      <div><dd>99.9%</dd><dt>Uptime guarantee</dt></div>
      <div><dd>Mon to Sat</dd><dt>Phone support</dt></div>
      <div><dd>8am to 5pm</dd><dt>Office hours</dt></div>
    </dl>
  </div>
</section>

<section class="band" id="questions">
  <div class="wrap pair top">
    <div><h2>Common questions about domains, hosting and getting started</h2><p class="lead">New to all this? These answers cover what most people ask before they buy. If yours is not here, <a class="text" href="#contact">send us a message</a>.</p></div>
    <div class="faqs">
    <?php foreach ($faqs as $i => $f): ?>
      <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['question']) ?><?= icon('plus') ?></summary><p><?= $f['html'] ?></p></details>
    <?php endforeach ?>
    </div>
  </div>
</section>

<section class="band grey" id="contact">
  <div class="wrap pair top">
    <div>
      <h2>Talk to us about your website, domain or email</h2>
      <p class="lead">Tell us what you want to do and we will recommend the right option for your budget. We are here <?= COMPANY['hours'] ?>.</p>
      <ul class="lines">
        <li><span>Phone</span><a href="<?= COMPANY['phone_link'] ?>"><?= COMPANY['phone'] ?></a></li>
        <li><span>Chat</span><a href="https://wa.me/<?= COMPANY['whatsapp'] ?>" target="_blank" rel="noopener">WhatsApp</a></li>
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
        <button class="btn">Send message</button>
      </form>
    </div>
  </div>
</section>
</main>

<?php view('footer') ?>

</body>
</html>
