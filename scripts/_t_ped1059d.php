<?php
require "/var/www/msoft/app/bootstrap.php";
$d = pedido_detalhe('CONV', '1059', rar_banco('CONV'), 'CVPC10008');
if (!$d) { exit("pedido nao encontrado\n"); }
$c = $d['cab'];
echo "Pedido {$c['Pedido_CentroNumero']} (global {$c['Pedido_Numero']}) — "
    . trim((string)$c['Centro_Nome']) . "\n";
echo "Fornecedor: {$c['Cre_Cod']} " . trim((string)$c['Fornecedor'])
    . " | Data: {$c['Pedido_Data']}\n\n";
printf("%-4s %-12s %-10s %10s %12s %10s  %s\n",
    'Item','Insumo','Unid','Qtd','Vlr.Unit','Total','Especificação');
$tot = 0.0;
foreach ($d['itens'] as $i) {
    $tot += (float)($i['Total_Item'] ?? 0);
    printf("%-4s %-12s %-10s %10s %12s %10s  %s\n",
        $i['PedItem_Item'], $i['Insumo_CodC'] ?? '',
        $i['Unid_Cod'] ?? '',
        number_format((float)$i['PedItem_Quantidade'],2,',','.'),
        number_format((float)($i['PedItem_PrecoDig'] ?? 0),2,',','.'),
        number_format((float)($i['Total_Item'] ?? 0),2,',','.'),
        mb_substr(trim((string)($i['Especificacao'] ?? '')),0,70));
}
echo "\nTotal do pedido: R$ " . number_format($tot,2,',','.') . "\n";
