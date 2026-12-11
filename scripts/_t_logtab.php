<?php
require "/var/www/msoft/app/bootstrap.php";
$sql = file_get_contents("/var/www/msoft/scripts/criar_ar_meudanfe_log.sql");
$sql = preg_replace('/^\s*--.*$/m', '', $sql);
foreach (preg_split('/^\s*GO\s*$/mi', $sql) as $lote) {
    if (trim($lote) !== '') { execute($lote); }
}
print_r(query("SELECT name FROM sys.tables t JOIN sys.schemas s ON s.schema_id=t.schema_id
    WHERE s.name='msoft' AND t.name LIKE 'AR_Meudanfe%'"));
print_r(query("SELECT c.name, ty.name tipo, c.max_length
    FROM sys.columns c JOIN sys.types ty ON ty.user_type_id=c.user_type_id
    WHERE c.object_id = OBJECT_ID('msoft.AR_Meudanfe_Log')"));
