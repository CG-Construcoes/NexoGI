<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = "dbTREINO_CV";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Solic_Associado_Pedido' ORDER BY ORDINAL_POSITION", [], $bb);
echo "SAP_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT * FROM Cronograma_Previsao_Pedido_Parcela_Cla c JOIN Cronograma_Previsao_Pedido_Parcela p ON p.CronPrevPedParc_Id=c.CronPrevPedParc_Id JOIN Cronograma_Previsao_Pedido_Item i ON i.CronPrevPedItem_Id=p.CronPrevPedItem_Id JOIN Cronograma_Previsao_Pedido h ON h.CronPrevPed_Id=i.CronPrevPed_Id WHERE h.Pedido_Numero=2571", [], $bb);
echo "CRON: " . json_encode($r), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Cronograma_Previsao_Pedido_Parcela_Cla' ORDER BY ORDINAL_POSITION", [], $bb);
echo "CRON_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Documento_de_Entrada_Avaliacao' ORDER BY ORDINAL_POSITION", [], $bb);
echo "AVAL_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Documentos_Digitalizados' ORDER BY ORDINAL_POSITION", [], $bb);
echo "DD_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Documentos_Digitalizados_Item' ORDER BY ORDINAL_POSITION", [], $bb);
echo "DDI_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Auditoria_LogEventos' ORDER BY ORDINAL_POSITION", [], $bb);
echo "AUD_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
