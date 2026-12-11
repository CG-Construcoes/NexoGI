<?php
require "/var/www/msoft/app/bootstrap.php";
$r = af_listar_tudo(20);
foreach ($r as $x) {
    echo "#{$x['AR_Temp_Id']} {$x['Base']} {$x['Centro_Cod']} pedido {$x['Pedido_CentroNumero']} chave=" . substr((string)$x['NF_Chave'],0,20) . " imp=" . ($x['temImp'] ?? '?') . " err=" . substr((string)$x['ErroImp'],0,40) . "\n";
}
