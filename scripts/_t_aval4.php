<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
print_r(query("SELECT TOP 5 COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='QAvaliacao_Especificidade'", [], $bb));
print_r(query("SELECT * FROM QAvaliacao_Especificidade", [], $bb));
print_r(query("SELECT Cre_Cod, AvaliEspec_Cod FROM Credor WHERE Cre_Cod IN ('007743','007368','006818','007773')", [], $bb));
print_r(query("SELECT DISTINCT modelo, versao, flag_servmat FROM AR_ItensAvaliacao", [], $bb));
print_r(query("SELECT item,itemtxt,tiporecord FROM AR_ItensAvaliacao WHERE item LIKE '21%' ORDER BY item", [], $bb));
print_r(query("SELECT item,itemtxt,tiporecord FROM AR_ItensAvaliacao WHERE item LIKE '50%' ORDER BY item", [], $bb));
