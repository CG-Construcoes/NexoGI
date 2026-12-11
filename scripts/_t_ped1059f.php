<?php
require "/var/www/msoft/app/bootstrap.php";
print_r(query("SELECT AR_Temp_Id, Centro_Cod, Pedido_CentroNumero FROM msoft.AR_Temp WHERE AR_Temp_Id=21"));
$db = rar_banco('CONV');
echo "-- pedidos do centro CVP010008 (Mahay Obra):\n";
print_r(query("SELECT Pedido_CentroNumero, Pedido_Numero,
        CONVERT(varchar(10),Pedido_Data,103) Data, Cre_Cod
    FROM dbo.Pedido p
    WHERE RTRIM(p.Empresa_Cod)+RTRIM(p.Filial_Cod)+RTRIM(p.Centro_Cod)='CVP010008'
    ORDER BY Pedido_CentroNumero DESC", [], $db));
