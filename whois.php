<?php
require __DIR__ . '/app/bootstrap.php';

$typed = typed('domain');
$search = $typed === '' ? null : whois($typed);
$faqs = faqs('whois');
$contact = ['interests' => interests(plans()), 'form' => ['interest' => 'domain'], 'errors' => [], 'sent' => false];

view('head', [
    'title'       => 'Whois search for .ng, .com.ng, .com and other domains | Webplay',
    'description' => 'Look up any domain name to see the company that manages it, when it was registered, when it expires and which nameservers it uses.',
]);
?>
<body id="top">
<a class="skip" href="#find">Skip to whois search</a>
<?php view('header') ?>

<main>
<section class="intro" id="find">
  <div class="wrap">
    <div class="intro-text">
      <h1>See who is behind a domain name</h1>
      <p>Look up the public record of any domain, from .ng and .com.ng to .com and hundreds of others. See who manages it, when it was registered and when it expires.</p>
      <?php view('finder', ['action' => 'whois.php', 'lookup' => 'whois', 'results' => 'whois-results', 'hint' => 'Example: yourbusiness.com.ng', 'button' => 'Look up', 'typed' => $typed, 'search' => $search]) ?>
    </div>
    <img src="<?= asset('img/whois-large.webp') ?>" width="960" height="780" alt="">
  </div>
</section>

<section class="band">
  <div class="wrap pair">
    <div>
      <h2>What a whois record can tell you</h2>
      <p class="lead">It helps when you want to buy a name someone else has, check a company before you pay it, or see when your own domain is due for renewal.</p>
      <a class="btn" href="domains.php">Find a free name</a>
    </div>
    <ul class="aims">
      <li><?= icon('building') ?><div><h3>Who manages it</h3><p>The registrar is the company that looks after the domain. The owner's name appears only when it is public.</p></div></li>
      <li><?= icon('clock') ?><div><h3>How old it is and when it ends</h3><p>A shop that claims ten years in business but registered its name last week deserves a closer look.</p></div></li>
      <li><?= icon('lock') ?><div><h3>Whether it is protected</h3><p>The status shows if the domain is locked against unwanted moves, on hold or about to be released.</p></div></li>
    </ul>
  </div>
</section>

<section class="band flush">
  <div class="wrap pair top">
    <div><h2>Questions about whois</h2><p class="lead">Want to bring your domain to us? <a class="text" href="domain-transfer.php">Check if it is ready to move</a>.</p></div>
    <?php view('faqs', ['faqs' => $faqs]) ?>
  </div>
</section>

<?php view('contact', $contact + [
    'heading' => 'Need help with a domain name?',
    'lead'    => 'Tell us which name you are looking at and what you want to do with it.',
]) ?>
</main>

<?php view('footer') ?>

</body>
</html>
