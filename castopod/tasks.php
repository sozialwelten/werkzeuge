<?php
$php = 'php';
foreach (['/usr/bin/php84', '/usr/bin/php83', '/usr/bin/php'] as $k) {
    if (@is_executable($k)) { $php = $k; break; }
}
$basis = dirname(__DIR__, 2);
exec(escapeshellarg($php) . ' -v 2>&1', $v);
exec(escapeshellarg($php) . ' ' . escapeshellarg($basis . '/spark') . ' tasks:run 2>&1', $out, $rc);
$status = date('c') . ' rc=' . $rc . ' ' . ($v[0] ?? '?') . "\n";
if ($rc !== 0) { $status .= implode("\n", $out) . "\n"; }
@file_put_contents($basis . '/writable/cron-status.txt', $status);
http_response_code($rc === 0 ? 200 : 500);
header('Content-Type: text/plain; charset=utf-8');
echo $php . ': ' . ($v[0] ?? '?') . "\n";
echo 'Rueckgabewert: ' . $rc . "\n";
echo implode("\n", $out) . "\n";
