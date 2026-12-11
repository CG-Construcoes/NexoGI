<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = 'dbTREINO_CV';
$r = query("SELECT USER_NAME() u, SYSTEM_USER su, IS_ROLEMEMBER('db_datawriter') w, IS_ROLEMEMBER('db_datareader') rd, IS_ROLEMEMBER('db_owner') o", [], $bb);
echo json_encode($r), "\n";
$r = query("SELECT permission_name, state_desc FROM fn_my_permissions('Sequenciais','OBJECT') ORDER BY permission_name", [], $bb);
echo json_encode($r), "\n";
