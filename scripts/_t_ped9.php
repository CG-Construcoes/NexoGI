<?php
require "/var/www/msoft/app/bootstrap.php";
foreach (['9','10','11','1057'] as $num) {
    $d = pedido_detalhe('CONV', $num, rar_banco('CONV'), 'CVP010008');
    if (!$d) { echo "== pedido $num: nao encontrado\n"; continue; }
    $c = $d['cab'];
    echo "== pedido $num (global {$c['Pedido_Numero']}, "
        . substr((string)$c['Pedido_Data'],0,10) . ", Cre {$c['Cre_Cod']} "
        . trim((string)$c['Fornecedor']) . ")\n";
    $tot = 0;
    foreach ($d['itens'] as $i) {
        $tot += (float)($i['Total_Item'] ?? 0);
        printf("  %3s %-10s %6s x %10s = %10s  %s\n",
            $i['PedItem_Item'], $i['Unid_Cod'] ?? '',
            number_format((float)$i['PedItem_Quantidade'],2,',','.'),
            number_format((float)($i['PedItem_PrecoDig'] ?? 0),2,',','.'),
            number_format((float)($i['Total_Item'] ?? 0),2,',','.'),
            mb_substr(trim((string)($i['Especificacao'] ?? '')),0,60));
    }
    echo "  TOTAL R$ " . number_format($tot,2,',','.') . "\n\n";
}
