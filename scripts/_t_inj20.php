<?php
require "/var/www/msoft/app/bootstrap.php";
$j = json_decode(file_get_contents("/root/n1050.json"), true);
if (!$j || empty($j['data'])) { die("invalido\n"); }
$xml = $j['data'];
$ch = af_xml_chave($xml);
echo "chave=$ch\n";
af_blob_salvar(20, 'NF_Xml', $xml);
execute("UPDATE msoft.AR_Temp SET NF_Chave=?, ErroImp=NULL WHERE AR_Temp_Id=?", [$ch, 20]);
$r = af_importar(20);
echo json_encode($r, JSON_UNESCAPED_UTF8| JSON_PRETTY_PRINT), "\n";
