<?php
require "/var/www/msoft/app/bootstrap.php";
$db = rar_banco('CONV');
echo "base: $db\n";
$cols = query("SELECT c.name FROM sys.columns c
    WHERE c.object_id = OBJECT_ID('dbo.Pedido_Item') ORDER BY c.column_id", [], $db);
echo implode(',', array_column($cols,'name')) . "\n";
$rs = query("SELECT * FROM dbo.Pedido_Item WHERE Pedido_CentroNumero = 1059
    ORDER BY PedItem_Numero", [], $db);
echo "itens: " . count($rs) . "\n";
foreach ($rs as $r) {
    $desc = '';
    foreach (['Insumo_Cod','Item_Cod','PedItem_Insumo','PedItem_Item'] as $c) {
        if (!empty($r[$c])) { $desc = $c.'='.$r[$c]; break; }
    }
    printf("#%s %s qtd=%s un=%s vu=%s tot=%s | %s\n",
        $r['PedItem_Numero'] ?? '?', $desc,
        $r['PedItem_Qtde'] ?? $r['PedItem_Quantidade'] ?? '?',
        $r['PedItem_Unidade'] ?? '?',
        $r['PedItem_VlrUnitario'] ?? $r['PedItem_PrecoUnitario'] ?? '?',
        $r['PedItem_Total'] ?? $r['PedItem_VlrTotal'] ?? '?',
        trim((string)($r['PedItem_Especificacao'] ?? $r['PedItem_Descricao'] ?? '')));
}
