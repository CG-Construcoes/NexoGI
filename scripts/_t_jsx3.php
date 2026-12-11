<?php
$s = file_get_contents('/var/www/msoft/views/ar_fila.php');
$s = preg_replace('/<\?.*?\?>/s', '"0"', $s);
preg_match_all('/<script[^>]*>(.*?)<\/script>/s', $s, $m);
file_put_contents('/tmp/ar_fila.js', implode("\n", $m[1]));
echo "blocos: " . count($m[1]) . "\n";
