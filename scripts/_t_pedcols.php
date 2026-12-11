<?php
require "/var/www/msoft/app/bootstrap.php";
$db = rar_banco('CONV');
$cols = query("SELECT c.name FROM sys.columns c
    WHERE c.object_id = OBJECT_ID('dbo.Pedido')
    AND (c.name LIKE '%Numero%' OR c.name LIKE '%Centro%' OR c.name LIKE '%Situac%')
    ORDER BY c.column_id", [], $db);
print_r(array_column($cols,'name'));
