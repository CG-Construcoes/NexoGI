<?php
require "/var/www/msoft/app/bootstrap.php";
$bb = "dbTREINO_CV";
$r = query("SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Sequenciais' ORDER BY ORDINAL_POSITION", [], $bb);
echo "SEQ_COLS:\n"; foreach ($r as $c) echo "  {$c['COLUMN_NAME']} {$c['DATA_TYPE']}({$c['CHARACTER_MAXIMUM_LENGTH']})\n";
$r = query("SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='SequenciaisRange' ORDER BY ORDINAL_POSITION", [], $bb);
echo "SEQRANGE_COLS:\n"; foreach ($r as $c) echo "  {$c['COLUMN_NAME']} {$c['DATA_TYPE']}({$c['CHARACTER_MAXIMUM_LENGTH']})\n";
$r = query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='SequenciaisRangeLiberados' ORDER BY ORDINAL_POSITION", [], $bb);
echo "SEQLIB_COLS: " . json_encode(array_column($r,'COLUMN_NAME')), "\n";
$r = query("SELECT * FROM Sequenciais WHERE 1=1", [], $bb);
echo "SEQ_ROWS(" . count($r) . "): " . json_encode(array_slice($r,0,25)), "\n";
$r = query("SELECT * FROM SequenciaisRange", [], $bb);
echo "SEQRANGE_ROWS(" . count($r) . "): " . json_encode(array_slice($r,0,25)), "\n";
