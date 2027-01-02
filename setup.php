<?php
// Run this once after uploading the site: open yourdomain/setup.php in a browser.
// It creates the tables and writes app/config.php. Once that file exists, this page does nothing.
$folder = __DIR__ . '/app';
$configFile = $folder . '/config.php';
$missing = [];
foreach (['pdo_mysql', 'curl', 'mbstring'] as $extension) {
    if (!extension_loaded($extension)) {
        $missing[] = $extension;
    }
}
$done = is_file($configFile);
$finished = false;
$problem = '';
$checks = [];
$value = function ($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
};

if (version_compare(PHP_VERSION, '8.2', '<')) {
    $problem = 'This website needs PHP 8.2 or newer, and this folder uses PHP ' . PHP_VERSION . '. Change it in cPanel under "MultiPHP Manager", then reload this page.';
} elseif ($missing) {
    $problem = 'Turn on these PHP extensions in cPanel, then reload this page: ' . implode(', ', $missing) . '.';
} elseif (!$done && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Only a database on this same server is accepted.
        $name = preg_replace('~[^A-Za-z0-9_-]~', '', $value('name'));
        $password = isset($_POST['pass']) && is_string($_POST['pass']) ? $_POST['pass'] : '';
        $pdo = new PDO('mysql:host=localhost;dbname=' . $name . ';charset=utf8mb4', $value('user'), $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        foreach (['schema.sql', 'seed.sql'] as $file) {
            foreach (preg_split('~;\s*\n~', file_get_contents(__DIR__ . '/database/' . $file)) as $sql) {
                if (trim(preg_replace('~^--.*$~m', '', $sql)) !== '') {
                    $pdo->exec($sql);
                }
            }
        }
        $config = [
            'db' => ['host' => 'localhost', 'name' => $name, 'user' => $value('user'), 'pass' => $password],
            'secret' => bin2hex(random_bytes(32)),
            'notify_email' => filter_var($value('email'), FILTER_VALIDATE_EMAIL) ?: '',
            'naira_per_dollar' => null,
            'debug' => false,
        ];
        $text = "<?php\n// Made by setup.php. app/config.sample.php explains each line.\nreturn " . var_export($config, true) . ";\n";
        if (@file_put_contents($configFile, $text) === false) {
            $problem = 'The tables are ready, but the app folder can\'t be written to. Set its permissions to 755 in File Manager and press the button again.';
        } else {
            @chmod($configFile, 0600);
            $finished = true;
            require $folder . '/lib/domains.php';
            require $folder . '/lib/whois.php';
            $urls = [];
            foreach ($pdo->query('SELECT ext, rdap_url FROM domain_extensions ORDER BY sort_order') as $row) {
                $urls['google.' . $row['ext']] = $row['rdap_url'] . 'domain/google.' . $row['ext'];
            }
            foreach (ask_registries($urls) as $domain => $answer) {
                $checks['.' . substr($domain, 7)] = $answer['status'] === 'taken';
            }
        }
    } catch (PDOException $e) {
        $problem = 'MySQL said: ' . $e->getMessage();
    }
}
$safe = function ($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Set up the Webplay website</title>
<link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
<main class="band setup">
  <div class="card">
  <?php if ($finished): ?>
    <h1>The website is ready</h1>
    <p>The tables are in place and your settings are saved. Please delete <b>setup.php</b> now.</p>
    <h3>Do the domain registries answer this server?</h3>
    <ul class="checks">
      <?php foreach ($checks as $ending => $works): ?><li><b><?= $safe($ending) ?></b> <?= $works ? 'Yes' : 'No answer' ?></li><?php endforeach ?>
    </ul>
    <p><a class="btn" href="./">Open the website</a> <a class="btn line" href="domains.php">Try the domain checker</a></p>
  <?php elseif ($done): ?>
    <h1>Already set up</h1>
    <p>Nothing was changed. Please delete <b>setup.php</b> from the server.</p>
    <p><a class="btn" href="./">Open the website</a></p>
  <?php else: ?>
    <h1>Set up the Webplay website</h1>
    <p>In cPanel, open "MySQL Databases". Create a database and a user, then add the user to the database with all privileges. Type the same details here.</p>
    <?php if ($problem !== ''): ?><p class="note bad"><?= $safe($problem) ?></p><?php endif ?>
    <form id="enquiry" method="post" autocomplete="off">
      <label>Database name<input name="name" value="<?= $safe($value('name')) ?>" placeholder="youraccount_webplay" required></label>
      <label>Database user<input name="user" value="<?= $safe($value('user')) ?>" placeholder="youraccount_webplay" required></label>
      <label>Database password<input name="pass" type="password" autocomplete="new-password"></label>
      <label>Email new enquiries to (optional)<input name="email" type="email" value="<?= $safe($value('email')) ?>"></label>
      <button class="btn">Set up the website</button>
    </form>
  <?php endif ?>
  </div>
</main>
</body>
</html>
