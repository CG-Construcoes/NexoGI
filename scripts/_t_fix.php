<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
execute("DELETE FROM Documentos_Digitalizados WHERE DocDig_Numero=27048", [], $bb);
echo "DocDig 27048 removido\n";
