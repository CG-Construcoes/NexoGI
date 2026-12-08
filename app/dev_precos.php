<?php
declare(strict_types=1);

/**
 * Historico de Precos por Fornecedor (dev) — ultimas entradas
 * (Documento_de_Entrada_Item) de um credor: data, doc, AR, pedido,
 * insumo, quantidade e preco. Replica o botao "Historico de Precos" do
 * ERP aplicado a um fornecedor.
 */

/** Localiza credores por codigo, razao, fantasia ou CNPJ/CPF. */
function dev_precos_fornecedores(string $base, string $termo): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    $termo = trim($termo);
    if ($termo === '') { return []; }
    if (preg_match('/^\d+$/', $termo)) {
        // Cre_Cod e char(6) com zeros a esquerda ('005327') — comparar como char.
        $cod = str_pad($termo, 6, '0', STR_PAD_LEFT);
        return query("SELECT TOP 30 Cre_Cod,
                RTRIM(CONVERT(varchar(80), Cre_RazSoc)) RazSoc,
                RTRIM(CONVERT(varchar(80), Cre_Fantasia)) Fantasia,
                RTRIM(CONVERT(varchar(20), Cre_CGCCPF)) CGCCPF,
                RTRIM(CONVERT(varchar(40), Cre_Cidade)) Cidade, UF_Sigla
            FROM [$db].dbo.Credor WHERE Cre_Cod = ? OR Cre_Cod = ?",
            [$termo, $cod]);
    }
    $t = "%$termo%";
    $doc = preg_replace('/\D/', '', $termo);
    $w = 'CONVERT(varchar(80), Cre_RazSoc) LIKE ? OR CONVERT(varchar(80), Cre_Fantasia) LIKE ?';
    $p = [$t, $t];
    if ($doc !== '') {
        $w .= ' OR CONVERT(varchar(20), Cre_CGCCPF) LIKE ?';
        $p[] = "%$doc%";
    }
    return query("SELECT TOP 30 Cre_Cod,
            RTRIM(CONVERT(varchar(80), Cre_RazSoc)) RazSoc,
            RTRIM(CONVERT(varchar(80), Cre_Fantasia)) Fantasia,
            RTRIM(CONVERT(varchar(20), Cre_CGCCPF)) CGCCPF,
            RTRIM(CONVERT(varchar(40), Cre_Cidade)) Cidade, UF_Sigla
        FROM [$db].dbo.Credor WHERE $w ORDER BY Cre_RazSoc", $p);
}

/**
 * Entradas do credor. $f: cre (cod), di, df, espec, centro.
 * Retorna linhas (itens das NFs entradas) ordenadas da mais recente.
 */
function dev_precos_lista(string $base, array $f): array
{
    $db = dev_db($base);
    if ($db === '') { return []; }
    $w = ['e.Cre_Cod = ?'];
    $p = [str_pad((string) $f['cre'], 6, '0', STR_PAD_LEFT)];
    if ($f['di'] !== '') {
        $w[] = 'e.Ent_DataEntrada >= ?';
        $p[] = $f['di'] . ' 00:00:00';
    }
    if ($f['df'] !== '') {
        $w[] = 'e.Ent_DataEntrada <= ?';
        $p[] = $f['df'] . ' 23:59:59';
    }
    if ($f['espec'] !== '') {
        $w[] = "(CONVERT(varchar(120), ei.EntItem_Especificacao) LIKE ?
            OR EXISTS (SELECT 1 FROM [$db].dbo.InsumoSub s
                WHERE s.Insumo_Cod = ei.Insumo_Cod AND s.SubInsumo_Cod = ei.SubInsumo_Cod
                AND CONVERT(varchar(100), s.SubInsumo_Especificacao) LIKE ?))";
        $p[] = "%{$f['espec']}%";
        $p[] = "%{$f['espec']}%";
    }
    if ($f['centro'] !== '') {
        $w[] = '(e.Centro_Cod LIKE ? OR CONVERT(varchar(60), cen.Centro_Nome) LIKE ?)';
        $p[] = "%{$f['centro']}%";
        $p[] = "%{$f['centro']}%";
    }
    return query("SELECT TOP 500
        e.Ent_Numero, e.AR_Numero,
        CONVERT(varchar(30), e.Ent_DocNumero) DocNumero, e.Ent_DocSerie,
        e.Ent_DocData, e.Ent_DataEntrada, e.Ent_Tipo,
        e.Empresa_Cod, e.Filial_Cod, e.Centro_Cod,
        RTRIM(CONVERT(varchar(60), cen.Centro_Nome)) Centro_Nome,
        ei.Pedido_Numero, ei.EntItem_Item,
        ei.Insumo_Cod, ei.SubInsumo_Cod,
        Insumo_CodC = substring(convert(char(7), ei.Insumo_Cod + 1000000), 2, 6)
                    + '-' + substring(convert(char(4), ISNULL(ei.SubInsumo_Cod,0) + 1000), 2, 3),
        Especificacao = RTRIM(CONVERT(varchar(120),
            ISNULL(NULLIF(ei.EntItem_Especificacao, ''),
                   (SELECT s.SubInsumo_Especificacao FROM [$db].dbo.InsumoSub s
                    WHERE s.Insumo_Cod = ei.Insumo_Cod AND s.SubInsumo_Cod = ei.SubInsumo_Cod)))),
        ei.EntItem_Unidade, ei.EntItem_Quantidade,
        ei.EntItem_PrecoUnitario, ei.EntItem_TotalItem,
        ei.EntItem_ValorIPI, ei.EntItem_TotalItemcomIPI
        FROM [$db].dbo.Documento_de_Entrada_Item ei
        JOIN [$db].dbo.Documento_de_Entrada e ON e.Ent_Numero = ei.Ent_Numero
        LEFT JOIN [$db].dbo.Centro_de_Custo cen
            ON cen.Empresa_Cod = e.Empresa_Cod AND cen.Filial_Cod = e.Filial_Cod
            AND cen.Centro_Cod = e.Centro_Cod
        WHERE " . implode(' AND ', $w) . "
        ORDER BY e.Ent_DataEntrada DESC, e.Ent_Numero DESC, ei.EntItem_Item", $p);
}

/** Credor pontual para o cabecalho. */
function dev_precos_credor(string $base, string $cre): ?array
{
    $db = dev_db($base);
    if ($db === '') { return null; }
    $r = query("SELECT Cre_Cod,
            RTRIM(CONVERT(varchar(80), Cre_RazSoc)) RazSoc,
            RTRIM(CONVERT(varchar(80), Cre_Fantasia)) Fantasia,
            RTRIM(CONVERT(varchar(20), Cre_CGCCPF)) CGCCPF,
            RTRIM(CONVERT(varchar(40), Cre_Cidade)) Cidade, UF_Sigla
        FROM [$db].dbo.Credor WHERE Cre_Cod = ?",
        [str_pad($cre, 6, '0', STR_PAD_LEFT)]);
    return $r[0] ?? null;
}
