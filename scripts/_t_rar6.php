<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = "dbTREINO_CV";
$r = query("SELECT * FROM Pedido_Item_Cla_FatDir WHERE Pedido_Numero=2571", [], $bb);
echo "FD: " . json_encode($r), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Pedido_Item_Cla_FatDir' ORDER BY ORDINAL_POSITION", [], $bb);
echo "FD_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Titulos_a_Pagar_Classificacao' ORDER BY ORDINAL_POSITION", [], $bb);
echo "TPC_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Documento_de_Entrada_Item_Cla_FatDir' ORDER BY ORDINAL_POSITION", [], $bb);
echo "DIFD_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
