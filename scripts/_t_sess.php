<?php
session_name('MSOFTSESS');
session_id('shot' . bin2hex(random_bytes(8)));
session_start();
$_SESSION['usuario'] = 'misrain@cgconstrucoes.com';
$_SESSION['nome'] = 'Misrain Carvalho';
$_SESSION['admin'] = true;
session_write_close();
echo session_id(), "\n";
