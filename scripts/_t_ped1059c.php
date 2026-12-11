<?php
require "/var/www/msoft/app/bootstrap.php";
$db = rar_banco('CONV');
echo "-- por centro+numero:\n";
print_r(query("SELECT Pedido_Numero, Pedido_CentroNumero, Centro_Cod
    FROM dbo.Pedido WHERE Pedido_CentroNumero = 1059
    AND Centro_Cod LIKE 'CVPC10008%'", [], $db));
echo "-- qualquer 1059:\n";
print_r(query("SELECT Pedido_Numero, Pedido_CentroNumero, Centro_Cod
    FROM dbo.Pedido WHERE Pedido_CentroNumero LIKE '%1059%'", [], $db));
echo "-- ultimos do centro:\n";
print_r(query("SELECT TOP 8 Pedido_Numero, Pedido_CentroNumero, Centro_Cod
    FROM dbo.Pedido WHERE Centro_Cod LIKE 'CVPC10008%'
    ORDER BY Pedido_Numero DESC", [], $db));
