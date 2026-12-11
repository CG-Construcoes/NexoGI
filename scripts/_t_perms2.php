<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = 'dbTREINO_CV';
$r = query("SELECT dp.name, p.class_desc, p.state_desc, p.permission_name,
        OBJECT_NAME(p.major_id) obj
    FROM sys.database_permissions p
    JOIN sys.database_principals dp ON dp.principal_id = p.grantee_principal_id
    WHERE p.state = 'D' AND (dp.name = 'claudeai' OR dp.name LIKE 'public%')
    ORDER BY p.class_desc, obj, p.permission_name", [], $bb);
echo "DENYS: " . json_encode($r), "\n";
$r = query("SELECT permission_name FROM fn_my_permissions('Sequenciais','OBJECT') ORDER BY permission_name", [], $bb);
echo "EFF: " . json_encode(array_column($r,'permission_name')), "\n";
