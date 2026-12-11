<?php
require "/var/www/msoft/app/bootstrap.php";
$r = meudanfe_baixar("31241097538425000190550010000012811202470558",
    ["centro"=>"CVPC10008","pedido"=>1059]);
print_r($r);
