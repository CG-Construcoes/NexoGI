<?php
require "/var/www/msoft/app/bootstrap.php";
$k = "31241097538425000190550010000012811202470558";
[$c,$b] = meudanfe_req("GET","get/xml/".$k);
echo "GET xml: $c ".substr($b,0,300)."\n";
[$c,$b] = meudanfe_req("PUT","add/".$k);
echo "PUT add: $c ".substr($b,0,400)."\n";
