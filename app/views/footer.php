<footer class="foot">
  <div class="wrap">
    <div class="foot-grid">
      <div><a class="brand" href="/"><?php view('logo') ?></a><p>Domain names, web hosting and websites for businesses in Nigeria.</p></div>
      <nav aria-label="Services"><b>Services</b><a href="/#hosting">Web hosting</a><a href="/#find">Domain names</a><a href="/#design">Web design</a></nav>
      <nav aria-label="More"><b>More</b><a href="/#reseller">Reseller hosting</a><a href="/#vpn">VPN</a><a href="/#questions">Common questions</a></nav>
      <div><b>Visit us</b><p><?= e(COMPANY['address']) ?></p></div>
    </div>
    <div class="foot-end"><p>© <?= date('Y') ?> <?= e(COMPANY['name']) ?></p><button class="theme" type="button" id="theme" hidden><?= icon('moon') ?><span>Dark mode</span></button></div>
  </div>
</footer>
