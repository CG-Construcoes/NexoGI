<?php
require "/var/www/msoft/app/bootstrap.php";
$rows = query("SELECT TOP 8 * FROM msoft.AR_Temp ORDER BY AR_Temp_Id DESC", []);
foreach ($rows as $r) {
    echo $r['AR_Temp_Id'], ' | ', $cName = ($r['Pedido'] ?? '?'), ' | chave=', ($r['NF_Chave'] ?? '(null)'), "\n";
}
