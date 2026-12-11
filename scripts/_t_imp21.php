<?php
require "/var/www/msoft/app/bootstrap.php";
$k = query('SELECT NF_Chave FROM msoft.AR_Temp WHERE AR_Temp_Id=21')[0]['NF_Chave'];
echo "chave: $k | valida: " . (ar_chave_valida($k) ? 'SIM' : 'NAO') . "\n";
$r = af_importar(21);
print_r($r);
