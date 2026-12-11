<?php
require "/var/www/msoft/app/registro_ar.php";
$k='42133261081411167000130550010000011461241041';
var_dump(strlen($k), ar_chave_dv_ok($k), substr($k,20,2), substr($k,2,4));
