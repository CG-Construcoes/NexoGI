<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
print_r(query("SELECT TOP 10 item, itemtxt, tiporecord, modelo FROM AR_ItensAvaliacao WHERE item IN ('5000','5010','2100','2110','2114')", [], $bb));
print_r(query("SELECT COUNT(*) c FROM Credor_Avaliacao_Item", [], $bb));
print_r(query("SELECT TOP 8 * FROM Credor_Avaliacao_Item", [], $bb));
