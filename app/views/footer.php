<footer class="foot band">
  <div class="wrap foot-grid">
    <div><a class="brand" href="/"><?php view('logo') ?></a><p>Domain names, web hosting and websites from Benin City, Nigeria.</p></div>
    <nav aria-label="Footer">
      <a href="/#find">Domain names</a><a href="/#hosting">Web hosting</a><a href="/#reseller">Reseller hosting</a>
      <a href="/#vpn">VPN</a><a href="/#design">Web design</a><a href="/#questions">Questions</a>
    </nav>
    <div class="foot-end">
      <button class="theme" type="button" id="theme" hidden><?= icon('moon') ?><span>Dark mode</span></button>
      <p>© <?= date('Y') ?> <?= e(COMPANY['name']) ?></p>
    </div>
  </div>
</footer>
