<?php
require '/var/www/msoft/app/bootstrap.php';
try {
    execute("ALTER TABLE msoft.AR_Temp ADD ErroImp NVARCHAR(2000) NULL");
    echo "coluna criada\n";
} catch (Throwable $t) { echo "ERRO: ", $t->getMessage(), "\n"; }
