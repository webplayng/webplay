<?php
require __DIR__ . '/app/bootstrap.php';

$typed = typed('domain');
$search = $typed === '' ? null : transfer_check($typed);
$faqs = faqs('transfer');
$contact = ['interests' => interests(plans()), 'form' => ['interest' => 'transfer'], 'errors' => [], 'sent' => false];

view('head', [
    'title'       => 'Move your domain to Webplay | Domain transfer',
    'description' => 'Move your .com, .ng, .com.ng, .co.uk or other domain to Webplay. Check whether it is ready to transfer and see what to do next.',
]);
?>
<body id="top">
<a class="skip" href="#find">Skip to transfer check</a>
<?php view('header') ?>

<main>
<section class="intro" id="find">
  <div class="wrap">
    <div class="intro-text">
      <h1>Move your domain to Webplay</h1>
      <p>Keep your domain, hosting and email in one place, with people you can call when you need help. Type your domain and we will check whether it is ready to move.</p>
      <?php view('finder', ['action' => 'domain-transfer.php', 'lookup' => 'transfer', 'results' => 'transfer-results', 'hint' => 'Example: yourbusiness.com', 'button' => 'Check it', 'typed' => $typed, 'search' => $search]) ?>
    </div>
    <img src="<?= asset('img/transfer-large.webp') ?>" width="960" height="780" alt="">
  </div>
</section>

<section class="band">
  <div class="wrap">
    <div class="head">
      <h2>Moving takes four steps, and we guide you through each one</h2>
      <p>You do the first two in your account with your current company. If you get stuck, call us and we will talk you through it.</p>
    </div>
    <ol class="steps four">
      <li><h3>Unlock it</h3><p>Turn off the transfer lock, sometimes called registrar lock or domain lock.</p></li>
      <li><h3>Get the code</h3><p>Ask for the transfer code, also called an EPP or authorisation code.</p></li>
      <li><h3>Tell us</h3><p>Send the form below. Leave the code out, and we will tell you how to share it safely.</p></li>
      <li><h3>Approve the move</h3><p>Watch your email and approve the request if you are asked to. We will tell you when it is done.</p></li>
    </ol>
  </div>
</section>

<section class="band grey">
  <div class="wrap pair">
    <div>
      <h2>Three things to check before you start</h2>
      <p class="lead">Most failed transfers come down to one of these. Our check at the top of the page looks at the lock and the dates for you.</p>
      <a class="btn" data-focus="domain-box" href="#find">Check my domain</a>
    </div>
    <ul class="aims">
      <li><?= icon('mail') ?><div><h3>Your email address still works</h3><p>Approval messages go to the owner's email on the domain. Correct it well before you move, because changing it can lock the domain for 60 days.</p></div></li>
      <li><?= icon('clock') ?><div><h3>There is time left</h3><p>Start at least a month before it expires. If it is about to run out, renew it first.</p></div></li>
      <li><?= icon('key') ?><div><h3>You know where the website lives</h3><p>If your current company also hosts your site or email, tell us, so that we can plan the whole move.</p></div></li>
    </ul>
  </div>
</section>

<section class="band">
  <div class="wrap pair top">
    <div><h2>Questions about moving a domain</h2><p class="lead">Not sure who manages your domain today? <a class="text" href="whois.php">Look it up with Whois Search</a>.</p></div>
    <?php view('faqs', ['faqs' => $faqs]) ?>
  </div>
</section>

<?php view('contact', $contact + [
    'heading' => 'Start your transfer',
    'lead'    => 'Send us the name of your domain and we will confirm the price and take it from there. Please do not include your transfer code.',
]) ?>
</main>

<?php view('footer') ?>

</body>
</html>
