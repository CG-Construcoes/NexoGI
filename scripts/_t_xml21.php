<?php
require "/var/www/msoft/app/bootstrap.php";
$b64 = trim(file_get_contents("/mnt/c/Users/Usuario/AppData/Local/Temp/devin.exe-overflows/cb4ae9a7/content.txt"));
$b64 = trim($b64, '"');          // o retorno vem entre aspas (JSON)
$xml = base64_decode($b64, true);
if ($xml === false || !str_contains($xml, '<nfeProc')) {
    exit("base64 invalido\n");
}
echo "xml ok: " . strlen($xml) . " bytes | chave: "
    . (af_xml_chave($xml) ?? '?') . "\n";
af_xml_atualizar(21, $xml);
$r = af_importar(21, true);
print_r($r);
