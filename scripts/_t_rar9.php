<?php
require "/var/www/msoft/app/bootstrap.php";
$_SESSION['usuario'] = 'misrain@teste';
$r = rarg_incluir(20);
echo json_encode($r, JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
