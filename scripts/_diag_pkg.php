<?php
require __DIR__ . '/../app/bootstrap.php';
$r = query('SELECT NF_Pdf FROM msoft.AR_Temp WHERE AR_Temp_Id = 15');
file_put_contents('/root/n15.pdf', af_blob_str($r[0]['NF_Pdf']));
echo "gravado /root/n15.pdf\n";
echo shell_exec('pdftotext -layout /root/n15.pdf - 2>/dev/null | head -40');
echo "=== fim texto ===\n";
