<?php
require "/var/www/msoft/app/bootstrap.php";
$r = meudanfe_baixar('31241097538425000190550010000012811202470558',
    ['centro' => 'CVP010008', 'pedido' => 1059]);
echo "xml: " . ($r['xml'] ? strlen($r['xml']) . ' bytes' : 'null') . "\n";
echo "msg: {$r['msg']}\n";
