<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = "dbTREINO_CV";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Pedido_Item' AND (COLUMN_NAME LIKE '%Assunto%' OR COLUMN_NAME LIKE '%GO%' OR COLUMN_NAME LIKE '%Solic%' OR COLUMN_NAME LIKE '%Insumo%' OR COLUMN_NAME LIKE '%ClaIns%')", [], $bb);
echo "PEDITEM: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Solicitacao_de_Compra_Itens' AND (COLUMN_NAME LIKE '%Assunto%' OR COLUMN_NAME LIKE '%GO%' OR COLUMN_NAME LIKE '%Insumo%' OR COLUMN_NAME LIKE '%ClaIns%' OR COLUMN_NAME LIKE '%Situacao%')", [], $bb);
echo "SOLICITEM: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT name FROM sys.tables WHERE name LIKE '%rev%' OR name LIKE '%Cla_Tit%' OR name LIKE '%FatDir%' OR name LIKE '%Cla_Doc%' ORDER BY name", [], $bb);
echo "TABS: " . json_encode(array_column($r,'name')), "\n";
$r = query("SELECT Cre_Cod, Cre_RazSoc FROM Credor WHERE Cre_Cod IN ('000005','007368')", [], $bb);
echo "CRE: " . json_encode($r), "\n";
$r = query("SELECT name FROM sys.tables WHERE name LIKE 'Cla_%' OR name LIKE '%_Cla' ORDER BY name", [], $bb);
echo "CLA: " . json_encode(array_column($r,'name')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Aviso_de_Recebimento' ORDER BY ORDINAL_POSITION", [], $bb);
echo "AR_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
