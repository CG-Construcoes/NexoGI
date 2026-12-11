<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
print_r(query("SELECT EspTit_Cod, EspTit_Titulo FROM Especie_de_Titulos_APagar WHERE EspTit_Cod IN ('BL','CA','TI','BO','CH','DP') OR EspTit_Titulo LIKE '%adiant%' OR EspTit_Titulo LIKE '%olet%'", [], $bb));
