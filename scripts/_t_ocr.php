<?php
require __DIR__ . '/../app/bootstrap.php';
$t = ar_texto_imagem('/tmp/nfpdf_dbg/p-1.png');
echo 'p-1: len=' . strlen($t) . ' chave=' . var_export(ar_extrair_chave($t), true) . "\n";
// o prepara funciona nesse arquivo?
$prep = ar_prepara_imagem('/tmp/nfpdf_dbg/p-1.png');
echo 'prep=' . $prep . ' exists=' . (int) is_file($prep)
   . ' size=' . (int) @filesize($prep) . "\n";
