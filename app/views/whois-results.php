<?php
$r = $search['record'] ?? null;
$domain = $search['domain'] ?? '';
$day = fn(?int $time): string => $time ? date('j F Y', $time) : 'Not published';
?>
<?php if (isset($search['error'])): ?>
  <p class="note bad"><?= e($search['error']) ?></p>
<?php elseif ($search['status'] === 'available'): ?>
  <div class="answer">
    <div class="answer-top"><div><h2><?= e($domain) ?></h2><p>Nobody has registered this name yet.</p></div>
      <a class="btn" data-need="domain" data-domain="<?= e($domain) ?>" href="./?need=domain&amp;for=<?= e(urlencode($domain)) ?>#contact"><?= $search['sold'] ? 'Get it' : 'Ask us about it' ?></a></div>
  </div>
<?php elseif (!$r): ?>
  <p class="note"><?= $search['status'] === 'taken' ? 'This domain is registered, but its registry did not send the details.' : 'The registry did not answer just now. Please try again in a minute.' ?></p>
<?php else: ?>
  <div class="answer">
    <div class="answer-top"><div><h2><?= e($domain) ?></h2><p>This name is registered.</p></div></div>
    <dl class="facts">
      <div><dt>Registered with</dt><dd><?= e($r['registrar'] ?: 'Not published') ?></dd></div>
      <div><dt>Owner</dt><dd><?= e(($r['owner'] ?: 'Name hidden') . ($r['country'] ? ', ' . $r['country'] : '')) ?></dd></div>
      <div><dt>Registered on</dt><dd><?= $day($r['created']) ?></dd></div>
      <div><dt>Expires on</dt><dd><?= $day($r['expires']) ?></dd></div>
      <div><dt>Last changed</dt><dd><?= $day($r['changed']) ?></dd></div>
      <div><dt>Nameservers</dt><dd><?= $r['nameservers'] ? implode('<br>', array_map('e', $r['nameservers'])) : 'None' ?></dd></div>
      <div class="wide"><dt>Status</dt><dd class="exts"><?php foreach (array_unique($r['status']) ?: ['Not published'] as $s): ?><span><?= e(DOMAIN_STATUS[strtolower($s)] ?? ucfirst($s)) ?></span><?php endforeach ?></dd></div>
    </dl>
  </div>
<?php endif ?>
