<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = "dbTREINO_CV";
$r = query("SELECT name FROM sys.tables WHERE name IN ('Aviso_de_Recebimento','Documento_de_Entrada','Documento_de_Entrada_Item','Titulos_a_Pagar','AR_Temp','Sequencia','SEQUENCIAS') ORDER BY name", [], $bb);
echo "TAB: " . json_encode(array_column($r, "name")), "\n";
$r = query("SELECT COUNT(*) n FROM sys.tables", [], $bb);
echo "t_tabelas: " . json_encode($r), "\n";
$r = query("SELECT COUNT(*) n FROM sys.procedures", [], $bb);
echo "t_procs: " . json_encode($r), "\n";
$r = query("SELECT name FROM sys.databases ORDER BY name");
echo "DBS: " . json_encode(array_column($r, "name")), "\n";
