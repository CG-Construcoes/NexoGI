<?php
require "/var/www/msoft/app/bootstrap.php";
$r = af_importar(21, true);
print_r($r);
echo "ErroImp gravado: ";
print_r(query('SELECT ErroImp FROM msoft.AR_Temp WHERE AR_Temp_Id=21')[0]['ErroImp']);
