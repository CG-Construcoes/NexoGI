<?php
declare(strict_types=1);
/*
 * Cadastro de Projetos (Engenharia > Projeto) — ficha somente leitura,
 * replica da tela frEngProjetos do ERP legado.
 * Fonte das queries: traces/Tela de Projetos/Trace - Cadastro de Projetos.trc
 * Codigos de erro deste modulo: prefixo [PRJ-xxx].
 */

/** Rotulo do Tipo de Projeto (char(1); 'P' = Propria). */
function proj_tipo(?string $t): string
{
    return match (strtoupper(trim((string) $t))) {
        'P' => 'Própria',
        '' => '',
        default => trim((string) $t),
    };
}

/** Empresas da base (filtro "Empresa" da Consulta de Projetos). */
function proj_empresas(string $db): array
{
    return query(
        "SELECT RTRIM(Empresa_Cod) cod, RTRIM(CONVERT(varchar(100), Empresa_Nome)) nome
         FROM dbo.Empresa ORDER BY Empresa_Cod", [], $db);
}

/**
 * Consulta padrao de Projetos — replica o SELECT do dialogo de consulta
 * (frEngProjetos_S): centro de negocio principal via LEFT JOIN + cliente.
 * $f: empresa, nome (prefixo), codigo. Ordem: Empresa_Cod, Proj_Nome.
 */
function proj_buscar(string $db, array $f): array
{
    $w = ['1=1'];
    $p = [];
    if (($f['empresa'] ?? '') !== '') {
        $w[] = 'P.Empresa_Cod = ?';
        $p[] = $f['empresa'];
    }
    if (($f['nome'] ?? '') !== '') {
        $w[] = 'P.Proj_Nome LIKE ?';
        $p[] = $f['nome'] . '%';
    }
    if (($f['codigo'] ?? '') !== '') {
        $w[] = 'P.Proj_Cod = ?';
        $p[] = (int) $f['codigo'];
    }
    return query("SELECT
        P.Proj_Cod,
        RTRIM(CONVERT(varchar(60), P.Proj_Nome)) Proj_Nome,
        RTRIM(P.Proj_Tipo) Proj_Tipo,
        RTRIM(CONVERT(varchar(40), P.Proj_Edital)) Proj_Edital,
        RTRIM(ProjCen.Empresa_Cod) Empresa_Cod,
        RTRIM(ProjCen.Filial_Cod) Filial_Cod,
        RTRIM(ProjCen.Centro_Cod) Centro_Cod,
        RTRIM(P.Cli_Cod) Cli_Cod,
        RTRIM(CONVERT(varchar(50), Cliente.Cli_Nome)) Cli_Nome,
        RTRIM(CONVERT(varchar(100), Centro.Centro_Nome)) Centro_Nome,
        RTRIM(ISNULL(P.Proj_Ativo, 'N')) Proj_Ativo
        FROM dbo.Projeto P
        LEFT JOIN (SELECT Proj_Cod, Empresa_Cod, Filial_Cod, Centro_Cod
                   FROM dbo.Projeto_CentrodeCusto
                   WHERE ProjCentro_Principal = 'S') ProjCen
            ON ProjCen.Proj_Cod = P.Proj_Cod
        LEFT JOIN dbo.Centro_de_Custo Centro
            ON ProjCen.Filial_Cod = Centro.Filial_Cod
           AND ProjCen.Empresa_Cod = Centro.Empresa_Cod
           AND ProjCen.Centro_Cod = Centro.Centro_Cod
        LEFT JOIN dbo.Cliente Cliente ON P.Cli_Cod = Cliente.Cli_Cod
        WHERE " . implode(' AND ', $w) . "
        ORDER BY P.Empresa_Cod, P.Proj_Nome", $p, $db);
}

/**
 * Ficha do projeto (tela /projetos): cabecalho + lookups do trace
 * (Filial, Cliente, Centro_de_Custo_Ativo, Composicao_Origem, Pais, Estado,
 * moeda) + grids Elementos / Centros de Negocios / BaseLines.
 */
function proj_ficha(string $db, int $cod): ?array
{
    $r = query("SELECT
        Proj_Cod,
        RTRIM(CONVERT(varchar(60), Proj_Nome)) Proj_Nome,
        RTRIM(Proj_Tipo) Proj_Tipo,
        RTRIM(CONVERT(varchar(40), Proj_Edital)) Proj_Edital,
        RTRIM(Empresa_Cod) Empresa_Cod,
        RTRIM(Filial_Cod) Filial_Cod,
        RTRIM(Centro_Cod) Centro_Cod,
        RTRIM(Cli_Cod) Cli_Cod,
        RTRIM(CONVERT(varchar(50), Proj_ClienteResponsavel)) Proj_ClienteResponsavel,
        RTRIM(CONVERT(varchar(240), Proj_Objeto)) Proj_Objeto,
        RTRIM(CONVERT(varchar(30), Proj_Cidade)) Proj_Cidade,
        RTRIM(Pais_Cod) Pais_Cod,
        RTRIM(UF_Sigla) UF_Sigla,
        RTRIM(ISNULL(Proj_Ativo, 'N')) Proj_Ativo,
        ISNULL(obj_locked, 'N') obj_locked,
        RTRIM(ISNULL(lock_username, '')) lock_username,
        lock_datelocked,
        RTRIM(ISNULL(obj_locktype, '')) obj_locktype,
        Proj_ValorBL,
        RTRIM(Moe_Cod_BL) Moe_Cod_BL,
        Moe_Deslocamento_BL,
        DataBase_BL,
        RTRIM(CONVERT(varchar(32), NumerodoContrato_BL)) NumerodoContrato_BL,
        CompOrig_Cod,
        RTRIM(ISNULL(LNK_Estoque, 'N')) LNK_Estoque,
        RTRIM(ISNULL(LNK_EstoqueUCLP, 'N')) LNK_EstoqueUCLP,
        RTRIM(PCPFuncionario_MesAno) PCPFuncionario_MesAno,
        PercAjuste_PrUnit,
        RTRIM(ISNULL(Proj_ControleAlteracao, 'N')) Proj_ControleAlteracao,
        Proj_DecimaisComposicao,
        Proj_DecimaisPrUnit,
        RTRIM(Proj_TipoPlanoSup) Proj_TipoPlanoSup,
        ISNULL(Proj_DistribuiPlanoAltCrono, 'N') Proj_DistribuiPlanoAltCrono,
        ISNULL(Proj_DistribuiPlanoGerArvore, 'N') Proj_DistribuiPlanoGerArvore,
        ISNULL(Proj_CronoAtuQtd, 'N') Proj_CronoAtuQtd,
        ISNULL(Proj_CronoAtuQtdEPerc, 'N') Proj_CronoAtuQtdEPerc,
        RTRIM(CONVERT(varchar(40), Proj_ContaCtb_Cod_Custo)) Proj_ContaCtb_Cod_Custo,
        RTRIM(CONVERT(varchar(40), Proj_ContaCtb_Cod_Despesa)) Proj_ContaCtb_Cod_Despesa,
        RTRIM(CONVERT(varchar(6), Proj_VisaoContaCtb)) Proj_VisaoContaCtb,
        RTRIM(ISNULL(Proj_DuplicadoNaPrimConta, 'N')) Proj_DuplicadoNaPrimConta,
        RTRIM(ISNULL(Audit_Insert_UserName, '')) CriadoPor,
        Audit_Insert_Date,
        RTRIM(ISNULL(Audit_UserName, '')) AlteradoPor,
        Audit_LastChange
        FROM dbo.Projeto WHERE Proj_Cod = ?", [$cod], $db);
    if (!$r) {
        return null;
    }
    $h = $r[0];
    $h['EmpresaFilial_CodC'] = $h['Empresa_Cod'] . '.' . $h['Filial_Cod'];
    $h['Centro_CodC'] = $h['Centro_Cod'] !== ''
        ? $h['Empresa_Cod'] . '.' . $h['Filial_Cod'] . '.' . $h['Centro_Cod'] : '';

    $fil = query("SELECT RTRIM(CONVERT(varchar(100), Filial_Nome)) n
        FROM dbo.Filial WHERE Empresa_Cod = ? AND Filial_Cod = ?",
        [$h['Empresa_Cod'], $h['Filial_Cod']], $db);
    $h['Filial_Nome'] = $fil[0]['n'] ?? '';

    $cli = query("SELECT RTRIM(Cli_Cod) c, RTRIM(CONVERT(varchar(50), Cli_Nome)) n,
            RTRIM(Esp_Cod) e2, RTRIM(CliTipo_Cod) t
        FROM dbo.cliente WHERE Cli_Cod = ?", [$h['Cli_Cod']], $db);
    $h['Cli_Nome'] = $cli[0]['n'] ?? '';

    $h['Centro_Nome'] = '';
    $h['Nucleo_Cod'] = '';
    if ($h['Centro_Cod'] !== '') {
        $cen = query("SELECT RTRIM(Nucleo_Cod) nuc,
                RTRIM(CONVERT(varchar(100), Centro_Nome)) n
            FROM dbo.Centro_de_Custo_Ativo
            WHERE Empresa_Cod = ? AND Filial_Cod = ? AND Centro_Cod = ?",
            [$h['Empresa_Cod'], $h['Filial_Cod'], $h['Centro_Cod']], $db);
        $h['Centro_Nome'] = $cen[0]['n'] ?? '';
        $h['Nucleo_Cod'] = $cen[0]['nuc'] ?? '';
    }

    $co = query("SELECT RTRIM(CONVERT(varchar(64), CompOrig_Titulo)) n
        FROM dbo.Composicao_Origem WHERE CompOrig_Cod = ?",
        [(int) ($h['CompOrig_Cod'] ?? 0)], $db);
    $h['Origem_Titulo'] = $co[0]['n'] ?? '';

    $h['Pais_Nome'] = '';
    if (trim((string) $h['Pais_Cod']) !== '') {
        $pa = query("SELECT RTRIM(CONVERT(varchar(35), Pais_Nome)) n
            FROM dbo.Pais WHERE Pais_Cod = ?", [$h['Pais_Cod']], $db);
        $h['Pais_Nome'] = $pa[0]['n'] ?? '';
    }

    $h['UF_Nome'] = '';
    if (trim((string) $h['UF_Sigla']) !== '') {
        $uf = query("SELECT RTRIM(CONVERT(varchar(35), UF_Nome)) n
            FROM dbo.Estado WHERE UF_Sigla = ?", [$h['UF_Sigla']], $db);
        $h['UF_Nome'] = $uf[0]['n'] ?? '';
    }

    $h['Moe_Nome_BL'] = '';
    if (trim((string) $h['Moe_Cod_BL']) !== '') {
        $mo = query("SELECT RTRIM(CONVERT(varchar(25), Moe_Nome)) n
            FROM dbo.moeda WHERE Moe_Cod = ?", [$h['Moe_Cod_BL']], $db);
        $h['Moe_Nome_BL'] = $mo[0]['n'] ?? '';
    }

    $h['elementos'] = query("SELECT PE_Item,
            RTRIM(CONVERT(varchar(40), PE_Titulo)) PE_Titulo,
            PE_NumerodeUnidades
        FROM dbo.Projeto_Elemento WHERE Proj_Cod = ? ORDER BY PE_Item",
        [$cod], $db);

    $h['centros'] = query("SELECT ProjCen.ProjCentro_Numero,
            RTRIM(ProjCen.Empresa_Cod) Empresa_Cod,
            RTRIM(ProjCen.Filial_Cod) Filial_Cod,
            RTRIM(ProjCen.Centro_Cod) Centro_Cod,
            CASE WHEN ProjCen.Centro_Cod <> ''
                 THEN RTRIM(ProjCen.Empresa_Cod) + '.' + RTRIM(ProjCen.Filial_Cod)
                      + '.' + RTRIM(ProjCen.Centro_Cod)
                 ELSE '' END Centro_CodC,
            RTRIM(CONVERT(varchar(100), Cen.Centro_Nome)) Centro_Nome,
            RTRIM(ISNULL(ProjCen.ProjCentro_Principal, '')) ProjCentro_Principal
        FROM dbo.Projeto_CentrodeCusto ProjCen
        JOIN dbo.Centro_de_Custo Cen
          ON Cen.Empresa_Cod = ProjCen.Empresa_Cod
         AND Cen.Filial_Cod = ProjCen.Filial_Cod
         AND Cen.Centro_Cod = ProjCen.Centro_Cod
        WHERE ProjCen.Proj_Cod = ? ORDER BY ProjCen.ProjCentro_Numero",
        [$cod], $db);

    $h['baselines'] = query("SELECT ProjBaseLine_Numero, ProjBaseLine_Valor,
            ProjBaseLine_DataBase, RTRIM(Moe_Cod) Moe_Cod,
            ProjBaseLine_Deslocamento
        FROM dbo.Projeto_BaseLine WHERE Proj_Cod = ?
        ORDER BY ProjBaseLine_Numero", [$cod], $db);

    return $h;
}
