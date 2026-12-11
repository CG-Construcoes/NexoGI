<?php
require __DIR__ . '/../app/bootstrap.php';
foreach ([15, 16, 17] as $id) {
    execute('UPDATE msoft.AR_Temp SET ErroImp = NULL WHERE AR_Temp_Id = ?', [$id]);
    $r = af_importar($id);
    echo "#$id => " . json_encode($r, JSON_UNESCAPED_UNICODE) . "\n";
}
