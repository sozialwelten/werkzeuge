<?php
// Schreibt die Datenbank von Castopod nach writable/sicherung/datenbank.sql.gz
header('Content-Type: text/plain; charset=utf-8');
set_time_limit(300);
function fehler($t) { http_response_code(500); exit('FEHLER: ' . $t . "\n"); }
$basis = dirname(__DIR__, 2);
$db = [];
foreach (file($basis . '/.env') as $zeile) {
    if (preg_match('/^\s*database\.default\.(\w+)\s*=\s*(.*?)\s*$/', $zeile, $m)) {
        $db[$m[1]] = preg_replace('/^(["\'])(.*)\1$/', '$2', $m[2]);
    }
}
foreach (['hostname', 'database', 'username', 'password'] as $k) { if (empty($db[$k])) { fehler("$k fehlt in .env"); } }
$ordner = $basis . '/writable/sicherung';
if (! is_dir($ordner) && ! mkdir($ordner, 0700)) { fehler('Ordner nicht anlegbar'); }
$ziel = $ordner . '/datenbank.sql.gz';
$p = proc_open(
    ['/usr/bin/mariadb-dump', '--host=' . $db['hostname'], '--user=' . $db['username'], '--single-transaction', '--quick',
     '--skip-lock-tables', '--no-tablespaces', '--default-character-set=utf8mb4', $db['database']],
    [1 => ['pipe', 'w'], 2 => ['file', $ordner . '/meldungen.txt', 'w']], $rohre, null,
    ['MYSQL_PWD' => $db['password'], 'PATH' => '/usr/bin:/bin']
);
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
