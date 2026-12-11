<?php
require "/var/www/msoft/app/bootstrap.php";
foreach (['dbTREINO_CV','dbTREINO_MGA'] as $bb) {
    $r = query("SELECT s.name sch, p.state_desc, p.permission_name
        FROM sys.database_permissions p
        JOIN sys.database_principals dp ON dp.principal_id = p.grantee_principal_id
        JOIN sys.schemas s ON s.schema_id = p.major_id
        WHERE p.class_desc = 'SCHEMA' AND dp.name = 'claudeai'", [], $bb);
    echo "$bb: " . json_encode($r), "\n";
}
