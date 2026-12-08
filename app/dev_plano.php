<?php
declare(strict_types=1);

/**
 * Plano de Suprimento (dev) — saldo orcado x solicitado por insumo dentro
 * do orcamento de cada obra (Projeto). A composicao insumo x item de
 * orcamento vem de Projeto_ItemOrcPlanIns + Projeto_ItemOrcPlan; o
 * solicitado vem de Solicitacao_de_Compra_Itens (Proj_Cod/Orc_Cod).
 * Saldo "a realizar" = orcado - solicitado (visao de compras).
 */

/** Projetos que tem composicao de insumos no orcamento. */
function dev_plano_projetos(string $base): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    return query("SELECT pr.Proj_Cod, RTRIM(pr.Proj_Nome) Proj_Nome,
            pr.Empresa_Cod, pr.Filial_Cod, pr.Centro_Cod
        FROM [$db].dbo.Projeto pr
        WHERE EXISTS (SELECT 1 FROM [$db].dbo.Projeto_ItemOrcPlan p
                      JOIN [$db].dbo.Projeto_ItemOrcPlanIns i
                        ON i.OrcPlan_Cod = p.OrcPlan_Cod AND i.ItemOrcPlan_Cod = p.ItemOrcPlan_Cod
                      WHERE p.Proj_Cod = pr.Proj_Cod)
        ORDER BY pr.Empresa_Cod, pr.Filial_Cod, pr.Centro_Cod");
}

/**
 * Resumo por projeto + insumo: qtd orcada, solicitada e saldo.
 * $f: projeto (int|0), espec, classe, grupo, caract, sodsaldo (bool)
 */
function dev_plano_resumo(string $base, array $f): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    $w = [];
    $p = [];
    if ($f['projeto'] > 0) {
        $w[] = 'pr.Proj_Cod = ?';
        $p[] = $f['projeto'];
    }
    if ($f['espec'] !== '') {
        $w[] = 'CONVERT(varchar(120), ins.Insumo_Especificacao) LIKE ?';
        $p[] = "%{$f['espec']}%";
    }
    if ($f['classe'] !== '') {
        $w[] = '(ins.ClaIns_Cod LIKE ? OR CONVERT(varchar(80), cl.ClaIns_Titulo) LIKE ?)';
        $p[] = "%{$f['classe']}%";
        $p[] = "%{$f['classe']}%";
    }
    if ($f['grupo'] !== '') {
        $w[] = '(ins.GruIns_Cod LIKE ? OR CONVERT(varchar(80), gr.GruIns_Titulo) LIKE ?)';
        $p[] = "%{$f['grupo']}%";
        $p[] = "%{$f['grupo']}%";
    }
    if ($f['caract'] !== '') {
        $w[] = '(ins.CarIns_Cod LIKE ? OR CONVERT(varchar(80), ca.CarIns_Titulo) LIKE ?)';
        $p[] = "%{$f['caract']}%";
        $p[] = "%{$f['caract']}%";
    }
    $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
    $sql = "SELECT pr.Proj_Cod, RTRIM(pr.Proj_Nome) Proj_Nome,
        pr.Empresa_Cod, pr.Filial_Cod, pr.Centro_Cod,
        i.Insumo_Cod,
        RTRIM(CONVERT(varchar(120), ins.Insumo_Especificacao)) Especificacao,
        ins.Unid_Cod, ins.ClaIns_Cod, ins.GruIns_Cod, ins.CarIns_Cod,
        RTRIM(CONVERT(varchar(80), cl.ClaIns_Titulo)) Classe_Titulo,
        RTRIM(CONVERT(varchar(80), gr.GruIns_Titulo)) Grupo_Titulo,
        RTRIM(CONVERT(varchar(80), ca.CarIns_Titulo)) Caract_Titulo,
        SUM(p.ItemOrcPlan_OCQtd * i.ItemOrcPlanIns_Coef) QtdOrcada,
        SUM(p.ItemOrcPlan_OCQtd * i.ItemOrcPlanIns_Coef * i.ItemOrcPlanIns_Prunit) VlrOrcado,
        CASE WHEN SUM(p.ItemOrcPlan_OCQtd * i.ItemOrcPlanIns_Coef) <> 0
             THEN SUM(p.ItemOrcPlan_OCQtd * i.ItemOrcPlanIns_Coef * i.ItemOrcPlanIns_Prunit)
                  / SUM(p.ItemOrcPlan_OCQtd * i.ItemOrcPlanIns_Coef)
             ELSE 0 END PrUnitOrcado
        FROM [$db].dbo.Projeto_ItemOrcPlanIns i
        JOIN [$db].dbo.Projeto_ItemOrcPlan p
            ON p.OrcPlan_Cod = i.OrcPlan_Cod AND p.ItemOrcPlan_Cod = i.ItemOrcPlan_Cod
        JOIN [$db].dbo.Projeto pr ON pr.Proj_Cod = p.Proj_Cod
        JOIN [$db].dbo.Insumo ins ON ins.Insumo_Cod = i.Insumo_Cod
        LEFT JOIN [$db].dbo.Classe_de_Insumos cl ON cl.ClaIns_Cod = ins.ClaIns_Cod
        LEFT JOIN [$db].dbo.Grupo_de_Insumos gr
            ON gr.ClaIns_Cod = ins.ClaIns_Cod AND gr.GruIns_Cod = ins.GruIns_Cod
        LEFT JOIN [$db].dbo.Caracterizacao_de_Insumos ca
            ON ca.ClaIns_Cod = ins.ClaIns_Cod AND ca.GruIns_Cod = ins.GruIns_Cod
            AND ca.CarIns_Cod = ins.CarIns_Cod
        $where
        GROUP BY pr.Proj_Cod, pr.Proj_Nome, pr.Empresa_Cod, pr.Filial_Cod, pr.Centro_Cod,
                 i.Insumo_Cod, ins.Insumo_Especificacao, ins.Unid_Cod,
                 ins.ClaIns_Cod, ins.GruIns_Cod, ins.CarIns_Cod,
                 cl.ClaIns_Titulo, gr.GruIns_Titulo, ca.CarIns_Titulo";
    $linhas = query($sql, $p);
    if (!$linhas) { return []; }

    // solicitado por projeto + insumo
    $projs = array_unique(array_column($linhas, 'Proj_Cod'));
    $ins = array_unique(array_column($linhas, 'Insumo_Cod'));
    $inP = implode(',', array_map('intval', $projs));
    $inI = implode(',', array_map('intval', $ins));
    $sol = query("SELECT si.Proj_Cod, si.Insumo_Cod, SUM(si.SolicItem_Quantidade) Qtd
        FROM [$db].dbo.Solicitacao_de_Compra_Itens si
        WHERE si.Proj_Cod IN ($inP) AND si.Insumo_Cod IN ($inI)
        GROUP BY si.Proj_Cod, si.Insumo_Cod");
    $mapa = [];
    foreach ($sol as $s) {
        $mapa[$s['Proj_Cod'] . '|' . $s['Insumo_Cod']] = (float) $s['Qtd'];
    }
    $out = [];
    foreach ($linhas as $l) {
        $k = $l['Proj_Cod'] . '|' . $l['Insumo_Cod'];
        $l['QtdSolicitada'] = $mapa[$k] ?? 0.0;
        $l['QtdSaldo'] = (float) $l['QtdOrcada'] - $l['QtdSolicitada'];
        if ($f['sodsaldo'] && abs($l['QtdSaldo']) < 0.0001) { continue; }
        $out[] = $l;
    }
    usort($out, function ($a, $b) {
        $k = [$a['Empresa_Cod'], $a['Filial_Cod'], $a['Centro_Cod']]
            <=> [$b['Empresa_Cod'], $b['Filial_Cod'], $b['Centro_Cod']];
        if ($k !== 0) { return $k; }
        $k = $b['QtdSaldo'] <=> $a['QtdSaldo'];
        return $k !== 0 ? $k : ($a['Insumo_Cod'] <=> $b['Insumo_Cod']);
    });
    return array_slice($out, 0, 800);
}

/** Em quais itens de orcamento o insumo aparece (drill-down do resumo). */
function dev_plano_itens(string $base, int $proj, int $insumo): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    return query("SELECT
        RTRIM(CONVERT(varchar(30), p.ItemOrcPlan_Ordem)) ItemOrdem,
        RTRIM(CONVERT(varchar(120), p.ItemOrcPlan_Discriminacao)) Discriminacao,
        p.Unid_Cod, p.ItemOrcPlan_OCQtd QtdItem,
        i.ItemOrcPlanIns_Coef Coef,
        p.ItemOrcPlan_OCQtd * i.ItemOrcPlanIns_Coef QtdInsumo,
        i.ItemOrcPlanIns_Prunit PrUnit,
        p.ItemOrcPlan_OCQtd * i.ItemOrcPlanIns_Coef * i.ItemOrcPlanIns_Prunit VlrTotal
        FROM [$db].dbo.Projeto_ItemOrcPlanIns i
        JOIN [$db].dbo.Projeto_ItemOrcPlan p
            ON p.OrcPlan_Cod = i.OrcPlan_Cod AND p.ItemOrcPlan_Cod = i.ItemOrcPlan_Cod
        WHERE p.Proj_Cod = ? AND i.Insumo_Cod = ?
        ORDER BY p.ItemOrcPlan_Ordem", [$proj, $insumo]);
}
