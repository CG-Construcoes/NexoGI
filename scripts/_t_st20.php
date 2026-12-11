<?php
require "/var/www/msoft/app/bootstrap.php";
$r = query("SELECT TOP 1 * FROM msoft.AR_Temp WHERE AR_Temp_Id=20", []);
if (!$r) { die("sem registro\n"); }
foreach ($r[0] as $k => $v) {
    if (is_string($v)) { $v = substr($v, 0, 120); }
    echo $k, "=", $v, "\n";
}
