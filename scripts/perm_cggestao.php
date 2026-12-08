<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
$b = env('DB_NAME');
echo "banco=$b login=" . (query('SELECT SUSER_SNAME() s', [], $b)[0]['s'] ?? '?') . "\n\n";
echo "-- permissoes no banco --\n";
print_r(query("SELECT p.permission_name, p.state_desc,
                      COALESCE(OBJECT_SCHEMA_NAME(p.major_id) + '.' + OBJECT_NAME(p.major_id), 'database') alvo
               FROM sys.database_permissions p
               WHERE p.grantee_principal_id = USER_ID('claudeai')
               ORDER BY alvo, p.permission_name", [], $b));
echo "-- roles --\n";
print_r(query("SELECT r.name FROM sys.database_role_members m
               JOIN sys.database_principals r ON r.principal_id = m.role_principal_id
               WHERE m.member_principal_id = USER_ID('claudeai')", [], $b));
