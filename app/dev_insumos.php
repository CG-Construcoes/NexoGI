<?php
declare(strict_types=1);

/**
 * Consulta de Insumos (dev) — replica a consulta de insumos do ERP:
 * filtros por especificacao, codigo, classe/grupo/caracterizacao, unidade,
 * NCM, flags (obsoleto/essencial/patrimonio/executivo/licitatorio/credito
 * PIS-COFINS), utilizacao (docs de entrada / solicitacoes) e periodo de
 * cadastro. Detalhe: ficha completa + sub-insumos.
 */

const DEV_INS_FLAGS = [
    'obs' => 'INSUMO_ITEMOBSOLETO',
    'ess' => 'Insumo_Essenciais',
    'pat' => 'Insumo_GeraPatrimonio',
    'exe' => 'Insumo_Executivo',
    'lic' => 'Insumo_Licitatorio',
    'pis' => 'CRED_PIS_COFINS',
];

function dev_insumos_unidades(string $base): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    return query("SELECT Unid_Cod, RTRIM(Unid_Titulo) Unid_Titulo
        FROM [$db].dbo.Unidade ORDER BY Unid_Cod");
}

/** Filtros lidos do GET da consulta de insumos. */
function dev_insumos_filtros(): array
{
    $f = [
        'espec'  => trim((string) ($_GET['espec'] ?? '')),
        'codigo' => trim((string) ($_GET['codigo'] ?? '')),
        'classe' => trim((string) ($_GET['classe'] ?? '')),
        'grupo'  => trim((string) ($_GET['grupo'] ?? '')),
        'caract' => trim((string) ($_GET['caract'] ?? '')),
        'unid'   => trim((string) ($_GET['unid'] ?? '')),
        'ncm'    => trim((string) ($_GET['ncm'] ?? '')),
        'util'   => trim((string) ($_GET['util'] ?? '')),
        'di'     => dev_data((string) ($_GET['di'] ?? '')),
        'df'     => dev_data((string) ($_GET['df'] ?? '')),
    ];
    foreach (array_keys(DEV_INS_FLAGS) as $k) {
        $f[$k] = in_array($_GET[$k] ?? '', ['S', 'N'], true) ? (string) $_GET[$k] : '';
    }
    return $f;
}

function dev_insumos_listar(string $base, array $f): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    $w = [];
    $p = [];
    if ($f['espec'] !== '') {
        $w[] = "(CONVERT(varchar(120), i.Insumo_Especificacao) LIKE ? OR EXISTS (
            SELECT 1 FROM [$db].dbo.InsumoSub s WHERE s.Insumo_Cod = i.Insumo_Cod
            AND CONVERT(varchar(100), s.SubInsumo_Especificacao) LIKE ?))";
        $p[] = "%{$f['espec']}%";
        $p[] = "%{$f['espec']}%";
    }
    if ($f['codigo'] !== '') {
        $w[] = '(i.Insumo_Cod = ? OR CONVERT(varchar(20), i.CODMAT) LIKE ? OR i.Insumo_Cod_Ref = ?)';
        $p[] = (int) $f['codigo'];
        $p[] = '%' . preg_replace('/\D/', '', $f['codigo']) . '%';
        $p[] = (int) $f['codigo'];
    }
    if ($f['classe'] !== '') {
        $w[] = '(i.ClaIns_Cod LIKE ? OR CONVERT(varchar(80), cl.ClaIns_Titulo) LIKE ?)';
        $p[] = "%{$f['classe']}%";
        $p[] = "%{$f['classe']}%";
    }
    if ($f['grupo'] !== '') {
        $w[] = '(i.GruIns_Cod LIKE ? OR CONVERT(varchar(80), gr.GruIns_Titulo) LIKE ?)';
        $p[] = "%{$f['grupo']}%";
        $p[] = "%{$f['grupo']}%";
    }
    if ($f['caract'] !== '') {
        $w[] = '(i.CarIns_Cod LIKE ? OR CONVERT(varchar(80), ca.CarIns_Titulo) LIKE ?)';
        $p[] = "%{$f['caract']}%";
        $p[] = "%{$f['caract']}%";
    }
    if ($f['unid'] !== '') {
        $w[] = 'i.Unid_Cod = ?';
        $p[] = $f['unid'];
    }
    if ($f['ncm'] !== '') {
        $w[] = 'CONVERT(varchar(20), i.COD_NCM) LIKE ?';
        $p[] = "%{$f['ncm']}%";
    }
    foreach (DEV_INS_FLAGS as $k => $col) {
        if ($f[$k] !== '') {
            $w[] = "RTRIM(ISNULL($col, 'N')) = ?";
            $p[] = $f[$k];
        }
    }
    $temDoc  = "EXISTS (SELECT 1 FROM [$db].dbo.Documento_de_Entrada_Item x WHERE x.Insumo_Cod = i.Insumo_Cod)";
    $temSol  = "EXISTS (SELECT 1 FROM [$db].dbo.Solicitacao_de_Compra_Itens x WHERE x.Insumo_Cod = i.Insumo_Cod)";
    match ($f['util']) {
        'docs'  => $w[] = $temDoc,
        'solic' => $w[] = $temSol,
        'ambos' => $w[] = "$temDoc AND $temSol",
        'nada'  => $w[] = "NOT $temDoc AND NOT $temSol",
        default => null,
    };
    if ($f['di'] !== '') {
        $w[] = 'i.Audit_Insert_Date >= ?';
        $p[] = $f['di'] . ' 00:00:00';
    }
    if ($f['df'] !== '') {
        $w[] = 'i.Audit_Insert_Date <= ?';
        $p[] = $f['df'] . ' 23:59:59';
    }
    $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
    $sql = "SELECT TOP 500
        i.Insumo_Cod,
        RTRIM(CONVERT(varchar(120), i.Insumo_Especificacao)) Especificacao,
        i.Unid_Cod, i.ClaIns_Cod, i.GruIns_Cod, i.CarIns_Cod,
        RTRIM(CONVERT(varchar(80), cl.ClaIns_Titulo)) Classe_Titulo,
        RTRIM(CONVERT(varchar(80), gr.GruIns_Titulo)) Grupo_Titulo,
        RTRIM(CONVERT(varchar(80), ca.CarIns_Titulo)) Caract_Titulo,
        i.INSUMO_ITEMOBSOLETO, i.Insumo_Essenciais, i.Insumo_GeraPatrimonio,
        i.Insumo_Executivo, i.Insumo_Licitatorio, i.CRED_PIS_COFINS,
        i.Insumo_Direto, CONVERT(varchar(20), i.COD_NCM) COD_NCM,
        CONVERT(varchar(20), i.gtin) gtin,
        (SELECT COUNT(*) FROM [$db].dbo.InsumoSub s WHERE s.Insumo_Cod = i.Insumo_Cod) QtdSubs,
        CASE WHEN $temDoc THEN 1 ELSE 0 END TemDoc,
        CASE WHEN $temSol THEN 1 ELSE 0 END TemSolic,
        i.Audit_Insert_UserName, i.Audit_Insert_Date,
        i.Audit_UserName, i.Audit_LastChange
        FROM [$db].dbo.Insumo i
        LEFT JOIN [$db].dbo.Classe_de_Insumos cl ON cl.ClaIns_Cod = i.ClaIns_Cod
        LEFT JOIN [$db].dbo.Grupo_de_Insumos gr
            ON gr.ClaIns_Cod = i.ClaIns_Cod AND gr.GruIns_Cod = i.GruIns_Cod
        LEFT JOIN [$db].dbo.Caracterizacao_de_Insumos ca
            ON ca.ClaIns_Cod = i.ClaIns_Cod AND ca.GruIns_Cod = i.GruIns_Cod
            AND ca.CarIns_Cod = i.CarIns_Cod
        $where
        ORDER BY i.Insumo_Cod";
    return query($sql, $p);
}

/** Ficha completa de um insumo (todos os campos + titulos dos lookups). */
function dev_insumo_detalhe(string $base, int $cod): ?array
{
    $db = dev_db($base);
    if ($db === '') { return null; }
    $sql = "SELECT i.*,
        RTRIM(CONVERT(varchar(80), cl.ClaIns_Titulo)) Classe_Titulo,
        RTRIM(CONVERT(varchar(80), gr.GruIns_Titulo)) Grupo_Titulo,
        RTRIM(CONVERT(varchar(80), ca.CarIns_Titulo)) Caract_Titulo,
        RTRIM(u.Unid_Titulo) Unid_Titulo,
        RTRIM(CONVERT(varchar(60), sol.Solicitante_Nome)) Solicitante_Nome
        FROM [$db].dbo.Insumo i
        LEFT JOIN [$db].dbo.Classe_de_Insumos cl ON cl.ClaIns_Cod = i.ClaIns_Cod
        LEFT JOIN [$db].dbo.Grupo_de_Insumos gr
            ON gr.ClaIns_Cod = i.ClaIns_Cod AND gr.GruIns_Cod = i.GruIns_Cod
        LEFT JOIN [$db].dbo.Caracterizacao_de_Insumos ca
            ON ca.ClaIns_Cod = i.ClaIns_Cod AND ca.GruIns_Cod = i.GruIns_Cod
            AND ca.CarIns_Cod = i.CarIns_Cod
        LEFT JOIN [$db].dbo.Unidade u ON u.Unid_Cod = i.Unid_Cod
        LEFT JOIN [$db].dbo.Solicitante sol ON sol.Solicitante_Cod = i.Solicitante_Cod
        WHERE i.Insumo_Cod = ?";
    $r = query($sql, [$cod]);
    return $r[0] ?? null;
}

function dev_insumo_subs(string $base, int $cod): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    return query("SELECT s.SubInsumo_Cod,
            RTRIM(CONVERT(varchar(100), s.SubInsumo_Especificacao)) Especificacao
        FROM [$db].dbo.InsumoSub s
        WHERE s.Insumo_Cod = ?
        ORDER BY s.SubInsumo_Cod", [$cod]);
}
