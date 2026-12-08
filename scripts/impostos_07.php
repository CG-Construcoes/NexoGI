<?php
declare(strict_types=1);
// Extracao autorizada (3 confirmacoes do usuario): leitura em dbMGA producao,
// classe 07 - Impostos sobre Vendas, 6 centros, 2014-01-01..2050-12-31.
require dirname(__DIR__) . '/app/bootstrap.php';
set_time_limit(0);

$pdo = new PDO(
    'sqlsrv:Server=' . env('DB_SERVER') . ';Database=dbMGA;Encrypt=yes;TrustServerCertificate=yes;LoginTimeout=15',
    env('DB_USER'), env('DB_PASSWORD'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
     PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8]);

$centros = ['0079', '0109', '0110', '0111', '0112', '0118'];
$out = [];
foreach ($centros as $cc) {
    $st = $pdo->prepare("EXEC spMovEconomicoDetalhe ?, ?, ?, NULL, NULL, ?, ?, NULL, NULL, NULL,
                   NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'S', ?, NULL, ?");
    $st->execute(['CGC', '2014-01-01', '2050-12-31', $cc, null, 'S', 'N']);
    $n = 0;
    do {
        if ($st->columnCount() > 0) {
            while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                if (trim((string) ($r['Classe_Cod'] ?? '')) === '07') {
                    $out[] = $r;
                    $n++;
                }
            }
        }
    } while ($st->nextRowset());
    $st->closeCursor();
    echo "centro $cc: $n linhas classe 07\n";
    flush();
}

if (!$out) { echo "sem linhas\n"; exit; }

$csv = fopen('/tmp/impostos_07.csv', 'w');
// BOM UTF-8 p/ Excel reconhecer acentos; separador ';' (Excel pt-BR)
fwrite($csv, "\xEF\xBB\xBF");
$cols = ['Base', 'Centro_CodC', 'Centro_Nome', 'Classe', 'Assunto_Cod', 'Assunto_Titulo',
         'GO_Cod', 'GO_Titulo', 'Data', 'Historico', 'Mvto', 'Valor'];
fputcsv($csv, $cols, ';');
$tot = 0.0;
foreach ($out as $r) {
    $v = (float) ($r['EntItemApl_Valor'] ?? 0);
    $tot += $v;
    fputcsv($csv, [
        'dbMGA',
        trim((string) ($r['Centro_CodC'] ?? '')),
        trim((string) ($r['Centro_Nome'] ?? '')),
        trim((string) ($r['Classe_Cod'] ?? '')) . ' - ' . trim((string) ($r['Classe_Titulo'] ?? '')),
        trim((string) ($r['Assunto_Cod'] ?? '')),
        trim((string) ($r['Assunto_Titulo'] ?? '')),
        trim((string) ($r['GO_Cod'] ?? '')),
        trim((string) ($r['GO_Titulo'] ?? '')),
        substr((string) ($r['Ent_DataEntrada'] ?? ''), 0, 10),
        trim((string) ($r['Ent_Historico'] ?? $r['MovFin_Historico'] ?? '')),
        trim((string) ($r['Ent_Numero'] ?? $r['MovFin_Numero'] ?? '')),
        number_format($v, 2, ',', '.'),
    ], ';');
}
fputcsv($csv, []);
fputcsv($csv, ['', '', '', '', '', '', '', '', '', '', 'TOTAL', number_format($tot, 2, ',', '.')], ';');
fclose($csv);
echo "TOTAL: " . number_format($tot, 2, ',', '.') . " em " . count($out) . " linhas\n";
