<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';
foreach (query("SELECT t.name FROM sys.tables t
                JOIN sys.schemas s ON s.schema_id = t.schema_id
                WHERE s.name = 'msoft' ORDER BY t.name", [], env('DB_NAME')) as $r) {
    echo $r['name'], "\n";
}
