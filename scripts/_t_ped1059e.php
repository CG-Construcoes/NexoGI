<?php
require "/var/www/msoft/app/bootstrap.php";
$db = rar_banco('CONV');
echo "-- centros Mahay:\n";
print_r(query("SELECT Empresa_Cod, Filial_Cod, Centro_Cod, Centro_Nome
    FROM dbo.Centro_de_Custo WHERE Centro_Nome LIKE '%Mahay%'", [], $db));
echo "-- pedidos desse centro (composto CVPC10008):\n";
print_r(query("SELECT TOP 10 Pedido_CentroNumero, Pedido_Numero, Pedido_Data
    FROM dbo.Pedido p
    WHERE RTRIM(p.Empresa_Cod)+RTRIM(p.Filial_Cod)+RTRIM(p.Centro_Cod) = 'CVPC10008'
    ORDER BY Pedido_Numero DESC", [], $db));
echo "-- pedidos proximos do 1059 em qq centro:\n";
print_r(query("SELECT TOP 10 Pedido_CentroNumero,
        RTRIM(p.Empresa_Cod)+RTRIM(p.Filial_Cod)+RTRIM(p.Centro_Cod) CentroC,
        Pedido_Numero, Pedido_Data
    FROM dbo.Pedido p WHERE Pedido_CentroNumero BETWEEN 1055 AND 1065
    ORDER BY Pedido_CentroNumero", [], $db));
