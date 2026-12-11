<?php
require "/var/www/msoft/app/bootstrap.php";
$r = query("SELECT AR_Temp_Id, NF_Chave, LEN(NF_Chave) Tam, ErroImp FROM msoft.AR_Temp WHERE AR_Temp_Id=21");
print_r($r);
