<?php
require "/var/www/msoft/app/bootstrap.php";
execute("DELETE FROM msoft.Usuarios WHERE Email='devin.shot@cgconstrucoes.com'");
execute("INSERT INTO msoft.Usuarios (Email, Nome, SenhaHash, Admin, Status, CriadoEm, SenhaHashPHP)
    VALUES ('devin.shot@cgconstrucoes.com','Devin Shot','x',1,'ativo',GETDATE(),?)",
    [password_hash('Shot2026!', PASSWORD_DEFAULT)]);
echo "usuario criado\n";
