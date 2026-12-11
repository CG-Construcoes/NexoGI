<?php
require "/var/www/msoft/app/bootstrap.php";
// leitura direta na base REAL (só SELECT — gravacao continua proibida)
$d = pedido_detalhe('CONV', '1059', 'dbCONV', 'CVP010008');
if (!$d) { exit("pedido 1059 nao existe na dbCONV real\n"); }
$c = $d['cab'];
echo "Pedido 1059 (global {$c['Pedido_Numero']}) — "
    . trim((string)$c['Centro_Nome']) . "\n";
echo "Fornecedor: {$c['Cre_Cod']} " . trim((string)$c['Fornecedor'])
    . " | Data: " . substr((string)$c['Pedido_Data'],0,10) . "\n\n";
$tot = 0;
foreach ($d['itens'] as $i) {
    $tot += (float)($i['Total_Item'] ?? 0);
    printf("%3s %-10s %8s x %10s = %10s  %s\n",
        $i['PedItem_Item'], $i['Unid_Cod'] ?? '',
        number_format((float)$i['PedItem_Quantidade'],2,',','.'),
        number_format((float)($i['PedItem_PrecoDig'] ?? 0),2,',','.'),
        number_format((float)($i['Total_Item'] ?? 0),2,',','.'),
        mb_substr(trim((string)($i['Especificacao'] ?? '')),0,65));
}
echo "\nTOTAL R$ " . number_format($tot,2,',','.') . "\n";
