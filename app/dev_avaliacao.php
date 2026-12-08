<?php
declare(strict_types=1);

/**
 * Avaliacao de Fornecedores (dev) — replica a tela "Qualidade" do AR do
 * ERP: cada Documento de Entrada recebe pontuacao por criterio
 * (catalogo AR_ItensAvaliacao: itens M = materiais, S = servicos) gravada
 * em Documento_de_Entrada_Avaliacao + nota final em
 * Documento_de_Entrada.Ent_PontuacaoAvaliacao.
 */

function dev_aval_filtros(): array
{
    return [
        'di'     => dev_data((string) ($_GET['di'] ?? '')),
        'df'     => dev_data((string) ($_GET['df'] ?? '')),
        'forn'   => trim((string) ($_GET['forn'] ?? '')),
        'centro' => trim((string) ($_GET['centro'] ?? '')),
        'doc'    => trim((string) ($_GET['doc'] ?? '')),
        'ar'     => (int) ($_GET['ar'] ?? 0),
        'aba'    => in_array($_GET['aba'] ?? '', ['avaliadas', 'pendentes', 'ranking'], true)
                    ? (string) $_GET['aba'] : 'avaliadas',
    ];
}

function dev_aval_where(array $f, string $extra): array
{
    $w = [$extra];
    $p = [];
    if ($f['di'] !== '') {
        $w[] = 'e.Ent_DataEntrada >= ?';
        $p[] = $f['di'] . ' 00:00:00';
    }
    if ($f['df'] !== '') {
        $w[] = 'e.Ent_DataEntrada <= ?';
        $p[] = $f['df'] . ' 23:59:59';
    }
    if ($f['forn'] !== '') {
        if (preg_match('/^\d+$/', $f['forn'])) {
            // Cre_Cod e char(6) com zeros a esquerda — comparar como char.
            $w[] = 'e.Cre_Cod = ?';
            $p[] = str_pad($f['forn'], 6, '0', STR_PAD_LEFT);
        } else {
            $w[] = '(CONVERT(varchar(80), c.Cre_RazSoc) LIKE ? OR CONVERT(varchar(80), c.Cre_Fantasia) LIKE ?)';
            $p[] = "%{$f['forn']}%";
            $p[] = "%{$f['forn']}%";
        }
    }
    if ($f['centro'] !== '') {
        $w[] = '(e.Centro_Cod LIKE ? OR CONVERT(varchar(80), cen.Centro_Nome) LIKE ?)';
        $p[] = "%{$f['centro']}%";
        $p[] = "%{$f['centro']}%";
    }
    if ($f['doc'] !== '') {
        $w[] = 'CONVERT(varchar(30), e.Ent_DocNumero) LIKE ?';
        $p[] = "%{$f['doc']}%";
    }
    if ($f['ar'] > 0) {
        $w[] = 'e.AR_Numero = ?';
        $p[] = $f['ar'];
    }
    return [implode(' AND ', $w), $p];
}

/**
 * Documentos avaliados: uma linha por criterio de cada doc; a view agrupa
 * por Ent_Numero e exibe os criterios lado a lado.
 */
function dev_aval_lista(string $base, array $f): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    [$where, $p] = dev_aval_where($f, 'e.Ent_PontuacaoAvaliacao IS NOT NULL');
    return query("SELECT TOP 1200
        e.Ent_Numero, e.AR_Numero, e.Cre_Cod,
        RTRIM(CONVERT(varchar(80), c.Cre_RazSoc)) Fornecedor,
        e.Ent_DataEntrada, e.Ent_DocNumero, e.Ent_DocData, e.Ent_Tipo, e.Ent_DocValor,
        e.Empresa_Cod, e.Filial_Cod, e.Centro_Cod,
        RTRIM(CONVERT(varchar(60), cen.Centro_Nome)) Centro_Nome,
        e.Ent_PontuacaoAvaliacao,
        a.EntAval_ItemCod, a.EntAval_Pontuacao,
        RTRIM(CONVERT(varchar(120), a.EntAval_ItemObs)) ItemObs,
        RTRIM(CONVERT(varchar(60), cat.itemtxt)) ItemNome
        FROM [$db].dbo.Documento_de_Entrada e
        JOIN [$db].dbo.Credor c ON c.Cre_Cod = e.Cre_Cod
        JOIN [$db].dbo.Documento_de_Entrada_Avaliacao a ON a.Ent_Numero = e.Ent_Numero
        LEFT JOIN [$db].dbo.AR_ItensAvaliacao cat ON cat.item = a.EntAval_ItemCod
        LEFT JOIN [$db].dbo.Centro_de_Custo cen
            ON cen.Empresa_Cod = e.Empresa_Cod AND cen.Filial_Cod = e.Filial_Cod
            AND cen.Centro_Cod = e.Centro_Cod
        WHERE $where
        ORDER BY e.Ent_DataEntrada DESC, e.Ent_Numero DESC, a.EntAval_ItemCod", $p);
}

/** Docs SM recentes sem avaliacao (fila "avaliacao pendente"). */
function dev_aval_pendentes(string $base, array $f): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    [$where, $p] = dev_aval_where($f, "e.Ent_Tipo = 'SM'
        AND e.Ent_PontuacaoAvaliacao IS NULL
        AND NOT EXISTS (SELECT 1 FROM [$db].dbo.Documento_de_Entrada_Avaliacao a
                        WHERE a.Ent_Numero = e.Ent_Numero)");
    return query("SELECT TOP 300
        e.Ent_Numero, e.AR_Numero, e.Cre_Cod,
        RTRIM(CONVERT(varchar(80), c.Cre_RazSoc)) Fornecedor,
        e.Ent_DataEntrada, e.Ent_DocNumero, e.Ent_DocData, e.Ent_DocValor,
        e.Empresa_Cod, e.Filial_Cod, e.Centro_Cod,
        RTRIM(CONVERT(varchar(60), cen.Centro_Nome)) Centro_Nome
        FROM [$db].dbo.Documento_de_Entrada e
        JOIN [$db].dbo.Credor c ON c.Cre_Cod = e.Cre_Cod
        LEFT JOIN [$db].dbo.Centro_de_Custo cen
            ON cen.Empresa_Cod = e.Empresa_Cod AND cen.Filial_Cod = e.Filial_Cod
            AND cen.Centro_Cod = e.Centro_Cod
        WHERE $where
        ORDER BY e.Ent_DataEntrada DESC", $p);
}

/** Ranking consolidado por fornecedor (media, min, max, n docs). */
function dev_aval_ranking(string $base, array $f): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    [$where, $p] = dev_aval_where($f, 'e.Ent_PontuacaoAvaliacao IS NOT NULL');
    return query("SELECT e.Cre_Cod,
        RTRIM(CONVERT(varchar(80), c.Cre_RazSoc)) Fornecedor,
        COUNT(DISTINCT e.Ent_Numero) Docs,
        AVG(CAST(e.Ent_PontuacaoAvaliacao AS float)) Media,
        MIN(CAST(e.Ent_PontuacaoAvaliacao AS float)) Menor,
        MAX(CAST(e.Ent_PontuacaoAvaliacao AS float)) Maior,
        MAX(e.Ent_DataEntrada) Ultima
        FROM [$db].dbo.Documento_de_Entrada e
        JOIN [$db].dbo.Credor c ON c.Cre_Cod = e.Cre_Cod
        LEFT JOIN [$db].dbo.Centro_de_Custo cen
            ON cen.Empresa_Cod = e.Empresa_Cod AND cen.Filial_Cod = e.Filial_Cod
            AND cen.Centro_Cod = e.Centro_Cod
        WHERE $where
        GROUP BY e.Cre_Cod, c.Cre_RazSoc
        ORDER BY AVG(CAST(e.Ent_PontuacaoAvaliacao AS float)) DESC", $p);
}
