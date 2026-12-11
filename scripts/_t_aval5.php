<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
foreach (['S','M'] as $f) {
    echo "== flag_servmat='$f' ==\n";
    $r = query("SELECT item,itemtxt,tiporecord,peso FROM AR_ItensAvaliacao WHERE flag_servmat='$f' ORDER BY item", [], $bb);
    foreach ($r as $x) echo "{$x['item']} | {$x['tiporecord']} | " . trim($x['itemtxt']) . " | peso=" . trim($x['peso']) . "\n";
}
