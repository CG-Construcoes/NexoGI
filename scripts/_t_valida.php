<?php
require "/var/www/msoft/app/bootstrap.php";
$rs = query("SELECT AR_Temp_Id, NF_Chave FROM msoft.AR_Temp WHERE NF_Chave IS NOT NULL");
foreach ($rs as $r) {
    $k = $r['NF_Chave'];
    printf("id=%d len=%d mod=%s mm=%s dv=%s valida=%s  %s\n",
        $r['AR_Temp_Id'], strlen($k), substr($k,20,2), substr($k,4,2),
        strlen($k)===44 ? (ar_chave_dv_ok($k)?'ok':'X') : '-',
        ar_chave_valida($k)?'SIM':'NAO', $k);
}
$rs2 = query("SELECT TOP 5 NF_Chave FROM msoft.AR_Imp WHERE NF_Chave IS NOT NULL");
foreach ($rs2 as $r) {
    $k = $r['NF_Chave'];
    printf("imp len=%d mod=%s valida=%s  %s\n", strlen($k), substr($k,20,2),
        ar_chave_valida($k)?'SIM':'NAO', $k);
}
