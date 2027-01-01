<?php
// Schreibt die Datenbank von WordPress nach sicherung/daten/datenbank.sql.gz
// Liegt im Ordner sicherung/ der WordPress-Installation, geschützt durch die .htaccess daneben.
header('Content-Type: text/plain; charset=utf-8');
set_time_limit(300);
function fehler($t) { http_response_code(500); exit('FEHLER: ' . $t . "\n"); }
define('SHORTINIT', true);   // nur Zugangsdaten und Datenbank, keine Plugins und kein Theme
require dirname(__DIR__) . '/wp-load.php';
$ordner = __DIR__ . '/daten';
if (! is_dir($ordner) && ! mkdir($ordner, 0700)) { fehler('Ordner nicht anlegbar'); }
// Ohne diese Sperre läge die Datenbank offen im Netz.
if (! is_file("$ordner/.htaccess") && file_put_contents("$ordner/.htaccess", "Require all denied\n") === false) { fehler('Sperre nicht anlegbar'); }
$ziel = $ordner . '/datenbank.sql.gz';
$befehl = ['/usr/bin/mariadb-dump', '--user=' . DB_USER, '--single-transaction', '--quick', '--skip-lock-tables',
    '--no-tablespaces', '--default-character-set=utf8mb4'];
[$host, $port] = array_pad(explode(':', DB_HOST, 2), 2, '');
$befehl[] = '--host=' . $host;
if ($port !== '') { $befehl[] = (ctype_digit($port) ? '--port=' : '--socket=') . $port; }
$befehl[] = DB_NAME;
$p = proc_open($befehl, [1 => ['pipe', 'w'], 2 => ['file', $ordner . '/meldungen.txt', 'w']], $rohre, null,
    ['MYSQL_PWD' => DB_PASSWORD, 'PATH' => '/usr/bin:/bin']);
if (! is_resource($p)) { fehler('mariadb-dump startet nicht'); }
$gz = gzopen($ziel . '.neu', 'wb6');
$ende = ''; $bytes = 0;
while (! feof($rohre[1])) {
    $stueck = (string) fread($rohre[1], 262144);
    gzwrite($gz, $stueck); $bytes += strlen($stueck); $ende = substr($ende . $stueck, -300);
}
fclose($rohre[1]); gzclose($gz);
$rc = proc_close($p);
if ($rc !== 0 || ! str_contains($ende, 'Dump completed')) {
    @unlink($ziel . '.neu');
    fehler("Rueckgabewert $rc, " . trim((string) file_get_contents($ordner . '/meldungen.txt')));
}
chmod($ziel . '.neu', 0600); rename($ziel . '.neu', $ziel); @unlink($ordner . '/meldungen.txt');
echo 'OK ' . date('c') . " $bytes Bytes, gepackt " . filesize($ziel) . "\n";
