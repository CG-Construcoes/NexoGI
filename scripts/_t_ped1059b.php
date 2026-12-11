<?php
require "/var/www/msoft/app/bootstrap.php";
$db = rar_banco('CONV');
$p = query("SELECT Pedido_Numero, Pedido_CentroNumero, Centro_Cod
    FROM dbo.Pedido WHERE Pedido_CentroNumero = 1059", [], $db);
print_r($p);
if ($p) {
    $n = $p[0]['Pedido_Numero'];
    $rs = query("SELECT i.PedItem_Numero, i.PedItem_Item, i.PedItem_Quantidade,
            i.PedItem_PrecoInsumo, i.PedItem_PrecoDig, i.PedItem_Situacao,
            i.PedItem_EspecificacaoCpto, i.PedItem_Marca,
            s.SolicItem_Especificacao
        FROM dbo.Pedido_Item i
        LEFT JOIN dbo.Solic_Item s ON s.Solic_Numero = i.Solic_Numero
            AND s.SolicItem_Numero = i.SolicItem_Numero
        WHERE i.Pedido_Numero = ? ORDER BY i.PedItem_Item", [$n], $db);
    foreach ($rs as $r) {
        printf("item %s | %s | qtd %s | R$ %s | sit %s\n  esp: %s\n",
            $r['PedItem_Item'], trim((string)$r['PedItem_Marca']),
            $r['PedItem_Quantidade'], $r['PedItem_PrecoInsumo'],
            trim((string)$r['PedItem_Situacao']),
            trim((string)($r['SolicItem_Especificacao'] ?: $r['PedItem_EspecificacaoCpto'])));
    }
}
