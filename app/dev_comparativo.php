<?php
declare(strict_types=1);

/**
 * Comparativo de Precos da Coleta (dev) — matriz insumo x fornecedor com
 * o preco final cotado de cada um, destacando o menor preco por item.
 * Diferente da tela Coleta (abas por fornecedor): aqui todos os
 * fornecedores lado a lado.
 */

/** Busca de coletas (para achar o numero): periodo, n°, fornecedor, insumo, concluida. */
function dev_comp_buscar(string $base, array $f): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    $w = [];
    $p = [];
    if ($f['numero'] > 0) {
        $w[] = 'c.Coleta_Numero = ?';
        $p[] = $f['numero'];
    }
    if ($f['di'] !== '') {
        $w[] = 'c.Coleta_Data >= ?';
        $p[] = $f['di'] . ' 00:00:00';
    }
    if ($f['df'] !== '') {
        $w[] = 'c.Coleta_Data <= ?';
        $p[] = $f['df'] . ' 23:59:59';
    }
    if ($f['concl'] !== '') {
        $w[] = "RTRIM(ISNULL(c.Coleta_Concluido, 'N')) = ?";
        $p[] = $f['concl'];
    }
    if ($f['forn'] !== '') {
        $w[] = "EXISTS (SELECT 1 FROM [$db].dbo.Coleta_de_Preco_Fornecedores cf
            JOIN [$db].dbo.Credor cr ON cr.Cre_Cod = cf.Cre_Cod
            WHERE cf.Coleta_Numero = c.Coleta_Numero
            AND (CONVERT(varchar(80), cr.Cre_RazSoc) LIKE ? OR CONVERT(varchar(80), cr.Cre_Fantasia) LIKE ?))";
        $p[] = "%{$f['forn']}%";
        $p[] = "%{$f['forn']}%";
    }
    if ($f['espec'] !== '') {
        $w[] = "EXISTS (SELECT 1 FROM [$db].dbo.Coleta_de_Preco_Itens ci
            JOIN [$db].dbo.Solicitacao_de_Compra_Itens si
              ON si.Solic_Numero = ci.Solic_Numero AND si.SolicItem_Numero = ci.SolicItem_Numero
            JOIN [$db].dbo.InsumoSub s
              ON s.Insumo_Cod = si.Insumo_Cod AND s.SubInsumo_Cod = si.SubInsumo_Cod
            WHERE ci.Coleta_Numero = c.Coleta_Numero
            AND CONVERT(varchar(100), s.SubInsumo_Especificacao) LIKE ?)";
        $p[] = "%{$f['espec']}%";
    }
    $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
    return query("SELECT TOP 200
        c.Coleta_Numero, c.Coleta_Data, c.Coleta_Concluido,
        (SELECT COUNT(*) FROM [$db].dbo.Coleta_de_Preco_Itens ci WHERE ci.Coleta_Numero = c.Coleta_Numero) QtdItens,
        (SELECT COUNT(*) FROM [$db].dbo.Coleta_de_Preco_Fornecedores cf WHERE cf.Coleta_Numero = c.Coleta_Numero) QtdForns,
        c.Audit_Insert_UserName
        FROM [$db].dbo.Coleta_de_Preco c
        $where
        ORDER BY c.Coleta_Data DESC, c.Coleta_Numero DESC", $p);
}

/**
 * Matriz do comparativo:
 * retorna ['cab'=>..., 'forns'=>[ColForn=>...], 'itens'=>[key=>['info'=>..., 'precos'=>[ColForn=>...]]],
 *          'totais'=>[ColForn=>total]]
 */
function dev_comp_matriz(string $base, int $n): array
{
    $db = dev_db($base);
    if ($db === '') { return ['cab' => null, 'forns' => [], 'itens' => [], 'totais' => []]; }
    $cab = col_cabecalho($base, $n);
    $forns = [];
    foreach (col_fornecedores($base, $n) as $fn) {
        $forns[(int) $fn['ColForn_Numero']] = $fn;
    }
    $rows = query("SELECT
        ci.Insumo_Cod, ci.SubInsumo_Cod,
        CONVERT(varchar(200), ci.SolicItem_EspecificacaoCpto) EspecCpto,
        Insumo_CodC = substring(convert(char(7), ci.Insumo_Cod + 1000000), 2, 6)
                    + '-' + substring(convert(char(4), ci.SubInsumo_Cod + 1000), 2, 3),
        Especificacao = RTRIM((SELECT RTRIM(s.SubInsumo_Especificacao) FROM [$db].dbo.InsumoSub s
            WHERE s.Insumo_Cod = ci.Insumo_Cod AND s.SubInsumo_Cod = ci.SubInsumo_Cod))
            + ' ' + RTRIM(CONVERT(varchar(200), ci.SolicItem_EspecificacaoCpto)),
        ins.Unid_Cod, ci.Coleta_Quantidade,
        cp.ColForn_Numero, cp.ColInsForn_Preco, cp.ColInsForn_PercDesc,
        cp.ColInsForn_PrecoInsumo, cp.ColInsForn_PrecoInsumoComIPI,
        cp.ColInsForn_PrecoFrete, cp.ColInsForn_PrecoFinal,
        CONVERT(varchar(100), cp.ColInsForn_Marca) Marca,
        CONVERT(varchar(200), cp.ColInsForn_Obs) Obs
        FROM [$db].dbo.Coleta_de_Preco_Insumos ci
        INNER JOIN [$db].dbo.Insumo ins ON ins.Insumo_Cod = ci.Insumo_Cod
        LEFT JOIN [$db].dbo.Coleta_de_Preco_Precos cp
            ON ci.SubInsumo_Cod = cp.SubInsumo_Cod
            AND ci.Coleta_Numero = cp.Coleta_Numero
            AND ci.Insumo_Cod = cp.Insumo_Cod
            AND ci.SolicItem_EspecificacaoCpto = cp.SolicItem_EspecificacaoCpto
        WHERE ci.Coleta_Numero = ?
        ORDER BY Especificacao", [$n]);
    $itens = [];
    foreach ($rows as $r) {
        $k = $r['Insumo_Cod'] . '|' . $r['SubInsumo_Cod'] . '|' . trim((string) $r['EspecCpto']);
        if (!isset($itens[$k])) {
            $itens[$k] = [
                'codc'  => $r['Insumo_CodC'],
                'espec' => trim((string) $r['Especificacao']),
                'unid'  => $r['Unid_Cod'],
                'qtd'   => (float) $r['Coleta_Quantidade'],
                'precos' => [],
            ];
        }
        if ($r['ColForn_Numero'] !== null) {
            $itens[$k]['precos'][(int) $r['ColForn_Numero']] = $r;
        }
    }
    $totais = [];
    foreach (array_keys($forns) as $cf) {
        $totais[$cf] = 0.0;
        foreach ($itens as $it) {
            $pr = $it['precos'][$cf] ?? null;
            if ($pr && $pr['ColInsForn_PrecoFinal'] !== null) {
                $totais[$cf] += (float) $pr['ColInsForn_PrecoFinal'] * $it['qtd'];
            }
        }
    }
    return ['cab' => $cab, 'forns' => $forns, 'itens' => $itens, 'totais' => $totais];
}
