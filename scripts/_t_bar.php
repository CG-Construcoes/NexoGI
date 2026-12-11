<?php
require __DIR__ . '/../app/bootstrap.php';
shell_exec('pdftoppm -r 300 -png -f 1 -l 1 /root/n15.pdf /root/n15_300');
$im = imagecreatefrompng('/root/n15_300-1.png');
imagefilter($im, IMG_FILTER_GRAYSCALE);
imagefilter($im, IMG_FILTER_CONTRAST, -80);
imagefilter($im, IMG_FILTER_BRIGHTNESS, 40);
imagepng($im, '/root/n15_gd300.png');
$t = (string) shell_exec('tesseract /root/n15_gd300.png stdout -l por 2>/dev/null');
echo "300dpi+gd: " . var_export(ar_extrair_chave($t), true) . "\n";
