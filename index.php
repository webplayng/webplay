<?php
require __DIR__ . '/app/bootstrap.php';

$plans = plans();
$interests = interests($plans);
$errors = [];
$form = ['interest' => typed('need'), 'domain' => typed('for')];

// The contact form on every page is sent here.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = save_enquiry($_POST, $interests);
    if (wants_json()) {
        json_out(['ok' => !$errors, 'errors' => $errors], $errors ? 422 : 200);
    }
    if (!$errors) {
        header('Location: ./?sent=1#contact', true, 303);
        exit;
    }
    $form = array_filter($_POST, 'is_string');
}

$extensions = domain_extensions();
$faqs = faqs();
$clients = clients();
$sent = typed('sent') === '1';
$typed = typed('domain');
$search = $typed === '' ? null : search_domains($typed);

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
      <?php view('finder', ['action' => './#find', 'typed' => $typed, 'search' => $search, 'extensions' => $extensions]) ?>
    </div>
  </div>
</section>

<section class="services">
  <div class="wrap tiles">
    <a href="domains.php"><img src="<?= asset('img/domains.webp') ?>" width="400" height="325" alt=""><b>Domains</b><span>Find and register the right name for your business</span></a>
    <a href="#hosting"><img src="<?= asset('img/hosting.webp') ?>" width="400" height="325" alt=""><b>Hosting</b><span><?= $plans ? 'From ' . price(min(array_map('monthly', $plans))) . ' a month, with a free .com.ng domain' : 'A home for your website and email' ?></span></a>
    <a href="professional-email.php"><img src="<?= asset('img/email.webp') ?>" width="400" height="325" alt=""><b>Email</b><span>Look professional with email on your own name</span></a>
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
        <a class="btn<?= $p['is_recommended'] ? '' : ' line' ?>" data-need="<?= e($p['slug']) ?>" href="./?need=<?= e($p['slug']) ?>#contact">Choose <?= e($p['name']) ?></a>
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
      <p class="lead">Tell us about your business and we will create a website around it, from <?= price(280000) ?>. It comes with everything customers expect to see, and you can update it yourself whenever something changes.</p>
      <ul class="ticks"><li><?= icon('check') ?>Company email addresses</li><li><?= icon('check') ?>Contact form</li><li><?= icon('check') ?>Facebook page</li><li><?= icon('check') ?>Basic SEO</li></ul>
      <a class="btn" data-need="design" href="./?need=design#contact">Start my website</a>
    </div>
  </div>
</section>

<section class="band flush" id="reseller">
  <div class="wrap pair flip">
    <img class="photo" src="<?= asset('img/reseller-photo.webp') ?>" width="1000" height="750" alt="Someone on a call while working at a laptop" loading="lazy">
    <div>
      <h2>Start your own hosting business and sell under your own name</h2>
      <p class="lead">Ideal for web designers, agencies and anyone who already looks after websites for other people. You get your own cPanel reseller account, choose your plans, set your prices and keep your own customers, while we look after the servers.</p>
      <a class="btn" data-need="reseller" href="./?need=reseller#contact">Ask about reselling</a>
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
    <?php view('faqs', ['faqs' => $faqs]) ?>
  </div>
</section>

<?php view('contact', [
    'heading'   => 'Talk to us about your website, domain or email',
    'lead'      => 'Tell us what you want to do and we will recommend the right option for your budget.',
    'interests' => $interests,
    'form'      => $form,
    'errors'    => $errors,
    'sent'      => $sent,
]) ?>
</main>

<?php view('footer') ?>

</body>
</html>
