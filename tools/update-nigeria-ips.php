<?php
// Refreshes app/data/nigeria-ips.php, the list of internet addresses used in Nigeria.
// Run it once or twice a year. Download the free package (public domain data) first:
//   npm pack @ip-location-db/geo-whois-asn-country   and unpack it, then:
//   php tools/update-nigeria-ips.php path/to/package
declare(strict_types=1);

$folder = $argv[1] ?? exit("Give the folder that holds the CSV files.\n");
$ranges = ['4' => [], '6' => []];
foreach ($ranges as $version => $_) {
    $file = fopen("$folder/geo-whois-asn-country-ipv$version.csv", 'r') ?: exit("CSV file missing.\n");
    while ($row = fgetcsv($file, escape: '')) {
        if (($row[2] ?? '') === 'NG') {
            $ranges[$version][] = [bin2hex(inet_pton($row[0])), bin2hex(inet_pton($row[1]))];
        }
    }
    usort($ranges[$version], fn($a, $b) => strcmp($a[0], $b[0])); // plain sort() would read some hex as numbers
}
if (count($ranges['4']) < 100) {
    exit("That list looks too short, so nothing was changed.\n");
}
$out = "<?php\n// Made by tools/update-nigeria-ips.php on " . date('Y-m-d') . ". First and last address of each range, in hex.\nreturn [\n";
foreach ($ranges as $version => $list) {
    $out .= "    'v$version' => [\n" . implode('', array_map(fn($r) => "        ['$r[0]', '$r[1]'],\n", $list)) . "    ],\n";
}
file_put_contents(dirname(__DIR__) . '/app/data/nigeria-ips.php', $out . "];\n");
echo count($ranges['4']), ' + ', count($ranges['6']), " ranges saved.\n";
