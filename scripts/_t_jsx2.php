<?php
foreach (['/var/www/msoft/views/ar_foto.php',
          '/var/www/msoft/views/ar_transmitir.php'] as $f) {
    $s = file_get_contents($f);
    $s = preg_replace('/<\?.*?\?>/s', '"0"', $s);
    preg_match_all('/<script[^>]*>(.*?)<\/script>/s', $s, $m);
    $out = '/tmp/' . basename($f, '.php') . '.js';
    file_put_contents($out, implode("\n", $m[1]));
    echo "$f -> $out (" . count($m[1]) . " blocos)\n";
}
