<?php
require __DIR__ . '/app/bootstrap.php';

$typed = typed('domain');
$search = $typed === '' ? null : search_domains($typed);
$faqs = faqs('domains');
$contact = ['interests' => interests(plans()), 'form' => ['interest' => 'domain'], 'errors' => [], 'sent' => false];
$extensions = domain_extensions();

view('head', [
    'title'       => 'Domain registration, including .ng and .com.ng | Webplay',
    'description' => 'Search for a domain name and register .com, .com.ng, .ng, .co.uk, .org and more. See at once which names are free and who owns the ones that are taken.',
]);
?>
<body id="top">
<a class="skip" href="#find">Skip to domain search</a>
<?php view('header') ?>

<main>
<section class="intro" id="find">
  <div class="wrap">
    <div class="intro-text">
      <h1>Find the right domain name for your business</h1>
      <p>Your name online is how customers find you, remember you and trust your email. Search once to check every ending we offer, including .ng and .com.ng.</p>
      <?php view('finder', ['action' => 'domains.php', 'typed' => $typed, 'search' => $search, 'extensions' => $extensions]) ?>
    </div>
    <img src="<?= asset('img/domains-large.webp') ?>" width="960" height="780" alt="">
  </div>
</section>

<section class="band" id="endings">
  <div class="wrap">
    <div class="head">
      <h2>The ending says something too, so choose one that fits you</h2>
      <p>It can tell people where you are or what you do. Many businesses keep two or three, so that nobody else can use their name.</p>
    </div>
    <ul class="endings">
    <?php foreach ($extensions as $x): ?>
      <li>
        <h3>.<?= e($x['ext']) ?></h3>
        <p><?= e($x['tagline']) ?></p>
        <?php if ($x['price_naira'] !== null): ?><p class="price"><?= price((float) $x['price_naira']) ?><small>/year</small></p><?php endif ?>
        <a class="text" data-ending="<?= e($x['ext']) ?>" href="#find">Search .<?= e($x['ext']) ?> names</a>
      </li>
    <?php endforeach ?>
      <li class="offer">
        <h3>Free with hosting</h3>
        <p>Every hosting plan includes a .com.ng domain, so you can get your name and your website together.</p>
        <a class="text" href="./#hosting">See hosting plans</a>
      </li>
    </ul>
    <p class="lead">Want a different ending? We can register most of them. Type the full name in the search, such as yourname.africa, or <a class="text" href="#contact">ask us for a price</a>.</p>
  </div>
</section>

<section class="band grey">
  <div class="wrap">
    <div class="head"><h2>From an idea to a name of your own in three steps</h2></div>
    <ol class="steps">
      <li><h3>Search</h3><p>Type the name you want. We ask the registries directly, so you see what is really free.</p></li>
      <li><h3>Choose</h3><p>Pick the name and send us your details. We will confirm the price and how to pay.</p></li>
      <li><h3>Go live</h3><p>We register it for you. Then connect it to a website, to email, or keep it safe for later.</p></li>
    </ol>
  </div>
</section>

<section class="band">
  <div class="wrap pair">
    <div>
      <h2>A good name is easy to say, spell and remember</h2>
      <p class="lead">People will hear it on the phone, see it on a signboard and type it from memory. A little thought now saves a lot of correcting later.</p>
      <a class="btn" data-focus="domain-box" href="#find">Search for a name</a>
    </div>
    <ul class="aims">
      <li><?= icon('phone') ?><div><h3>Say it out loud</h3><p>If someone can write it down after hearing it once, you have a good one.</p></div></li>
      <li><?= icon('check') ?><div><h3>Keep it short and simple</h3><p>Leave out numbers, hyphens and unusual spellings when you can.</p></div></li>
      <li><?= icon('growth') ?><div><h3>Leave room to grow</h3><p>Use your brand name instead of one product or street, so that it still fits in ten years.</p></div></li>
    </ul>
  </div>
</section>

<section class="band flush">
  <div class="wrap pair top">
    <div><h2>Questions about registering a domain</h2><p class="lead">Already have a domain with another company? <a class="text" href="domain-transfer.php">Move it to Webplay</a>.</p></div>
    <?php view('faqs', ['faqs' => $faqs]) ?>
  </div>
</section>

<?php view('contact', $contact + [
    'heading' => 'Tell us which name you want',
    'lead'    => 'Send your details and we will confirm the price and register it for you.',
]) ?>
</main>

<?php view('footer') ?>

</body>
</html>
