<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = "dbTREINO_CV";
$r = query("SELECT TABLE_NAME, COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE COLUMN_NAME IN ('Assunto_Origem','Assunto_Cod','GO_Cod','SubGO_Cod') ORDER BY TABLE_NAME", [], $bb);
echo "ASSUNTO_EM: " . json_encode($r), "\n";
// pedido 2571 existe na treino? qual o assunto do item?
$r = query("SELECT TOP 3 pi.PedItem_Item, pi.Solic_Numero, pi.SolicItem_Numero, sci.Insumo_Cod FROM Pedido_Item pi LEFT JOIN Solicitacao_de_Compra_Itens sci ON sci.Solic_Numero=pi.Solic_Numero AND sci.SolicItem_Numero=pi.SolicItem_Numero WHERE pi.Pedido_Numero=2571", [], $bb);
echo "P2571: " . json_encode($r), "\n";
$r = query("SELECT TOP 1 * FROM Solicitacao_de_Compra_Itens WHERE Solic_Numero=2489", [], $bb);
if ($r) { $cols = array_filter(array_keys($r[0]), fn($c)=>str_contains($c,'Assunto')||str_contains($c,'GO')||str_contains($c,'ClaIns')); echo "S2489_ASSUNTO: " . json_encode(array_intersect_key($r[0], array_flip($cols))); }
echo "\n";
