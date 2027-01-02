<?php
// site.js asks this file for search results: search.php?type=whois&domain=example.com
// It answers with finished HTML to place in the page.
require __DIR__ . '/app/bootstrap.php';

session_write_close(); // let other requests from this visitor run meanwhile

[$search, $template] = match (typed('type')) {
    'whois'    => ['whois', 'whois-results'],
    'transfer' => ['transfer_check', 'transfer-results'],
    default    => ['search_domains', 'domain-results'],
};
$found = $search(typed('domain'));

ob_start();
view($template, ['search' => $found]);
json_out(['html' => ob_get_clean()], isset($found['limited']) ? 429 : (isset($found['error']) ? 422 : 200));
