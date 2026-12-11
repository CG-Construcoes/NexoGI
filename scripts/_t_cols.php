<?php
require "/var/www/msoft/app/bootstrap.php";
$r = query("SELECT COLUMN_NAME FROM dbTREINO_CV.INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Documento_de_Entrada' AND COLUMN_NAME LIKE '%Aux%' OR (TABLE_NAME='Documento_de_Entrada' AND COLUMN_NAME LIKE '%COD%') ORDER BY ORDINAL_POSITION");
echo json_encode(array_column($r,'COLUMN_NAME')), "\n";
