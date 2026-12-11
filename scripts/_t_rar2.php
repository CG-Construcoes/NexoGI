<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = "dbTREINO_CV";
$r = query("SELECT name FROM sys.procedures ORDER BY name", [], $bb);
echo "PROCS:\n" . implode("\n", array_column($r, "name")), "\n";
$r = query("SELECT name FROM sys.tables WHERE name LIKE '%equenc%' OR name LIKE '%AR_Temp%' OR name LIKE '%Contador%' ORDER BY name", [], $bb);
echo "TABS_SEQ: " . json_encode(array_column($r, "name")), "\n";
// na base real, como existe a tabela de sequencia?
$r = query("SELECT name FROM dbCONV.sys.tables WHERE name LIKE '%equenc%' ORDER BY name");
echo "SEQ_DBCONV: " . json_encode(array_column($r, "name")), "\n";
$r = query("SELECT name FROM dbCONV.sys.procedures WHERE name LIKE 'spGeraSequencia%' OR name LIKE 'spGeraNatureza%' OR name LIKE 'spGeraCla%' OR name LIKE 'spProcBaixa%' OR name LIKE 'spGeraTitulos%' OR name LIKE 'spGeraDocumento%' ORDER BY name");
echo "PROCS_DBCONV: " . json_encode(array_column($r, "name")), "\n";
