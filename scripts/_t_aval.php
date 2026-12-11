<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
print_r(query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME LIKE '%vali%'", [], $bb));
print_r(query("SELECT TOP 3 Cre_Cod, AvaliEspec_Cod FROM Credor WHERE AvaliEspec_Cod IS NOT NULL AND AvaliEspec_Cod<>''", [], $bb));
