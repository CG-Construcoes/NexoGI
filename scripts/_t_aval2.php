<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
print_r(query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='AR_ItensAvaliacao'", [], $bb));
print_r(query("SELECT TOP 10 * FROM AR_ItensAvaliacao", [], $bb));
print_r(query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Credor_Avaliacao_Item'", [], $bb));
print_r(query("SELECT TOP 5 Cre_Cod, AvaliEspec_Cod FROM Credor WHERE Cre_Cod IN ('007743','007368','006818')", [], $bb));
