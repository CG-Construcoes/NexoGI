<?php
declare(strict_types=1);

/**
 * Consultas padrao compartilhadas (pacote de subconsultas).
 * Fonte: traces do ERP legado (traces/ConsultaCCusto.trc etc.).
 * $db = nome do banco ja resolvido pelo chamador (env() ou rar_banco()).
 */

/**
 * Combos de filtro da Consulta de Centro de Custo
 * (mesmas queries auxiliares do trace).
 */
function cc_opcoes(string $db): array
{
    return [
        'empresas' => query('SELECT RTRIM(Empresa_Cod) cod,
                CONVERT(varchar(120), Empresa_Nome) nome
                FROM dbo.Empresa ORDER BY Empresa_Nome', [], $db),
        'filiais' => query('SELECT RTRIM(Empresa_Cod) emp, RTRIM(Filial_Cod) cod,
                CONVERT(varchar(120), Filial_Nome) nome
                FROM dbo.Filial ORDER BY Filial_Nome', [], $db),
        'gnucleos' => query('SELECT RTRIM(GrupoNucleo_Cod) cod,
                CONVERT(varchar(120), GrupoNucleo_Titulo) nome
                FROM dbo.Grupo_Nucleo_de_Negocio
                ORDER BY GrupoNucleo_Ordem, GrupoNucleo_Cod', [], $db),
        'nucleos' => query('SELECT RTRIM(Nucleo_Cod) cod,
                CONVERT(varchar(120), Nucleo_Nome) nome,
                RTRIM(GrupoNucleo_Cod) gnn
                FROM dbo.Nucleo_de_Negocio ORDER BY Nucleo_Nome', [], $db),
        'especies' => query('SELECT RTRIM(EspCentro_Cod) cod,
                CONVERT(varchar(120), EspCentro_Titulo) nome
                FROM dbo.Especie_de_Centro_de_Custo
                ORDER BY EspCentro_Titulo', [], $db),
        'classes' => query('SELECT RTRIM(ClasseCentro_Cod) cod,
                CONVERT(varchar(120), ClasseCentro_Titulo) nome
                FROM dbo.Classe_Centro_de_Custo
                ORDER BY ClasseCentro_Ordem, ClasseCentro_Cod', [], $db),
        'grupos' => query('SELECT RTRIM(GrupoCentro_Cod) cod,
                CONVERT(varchar(120), GrupoCentro_Titulo) nome,
                RTRIM(ClasseCentro_Cod) classe
                FROM dbo.Grupo_Centro_de_Custo
                ORDER BY GrupoCentro_Titulo', [], $db),
    ];
}

/**
 * Consulta principal de Centro de Custo — replica o SELECT final do trace
 * (JOINs com Empresa, Filial, Nucleo, Grupo_Nucleo, Especie, Grupo e Classe).
 * $f: empresa, filial, gnucleo, nucleo, codigo, nome, especie, classe, grupo,
 *     inativos ('nao'|'sim'), exceto ('1' inverte codigo/nome), agrupar.
 */
function cc_buscar(string $db, array $f): array
{
    $where = ['1 = 1'];
    $par = [];
    if ($f['empresa'] !== '') {
        $where[] = 'Cen.Empresa_Cod = ?';
        $par[] = $f['empresa'];
    }
    if ($f['filial'] !== '') {
        $where[] = 'Cen.Filial_Cod = ?';
        $par[] = $f['filial'];
    }
    if ($f['gnucleo'] !== '') {
        $where[] = 'Nuc.GrupoNucleo_Cod = ?';
        $par[] = $f['gnucleo'];
    }
    if ($f['nucleo'] !== '') {
        $where[] = 'Cen.Nucleo_Cod = ?';
        $par[] = $f['nucleo'];
    }
    if ($f['especie'] !== '') {
        $where[] = 'Cen.EspCentro_Cod = ?';
        $par[] = $f['especie'];
    }
    if ($f['classe'] !== '') {
        $where[] = 'Grupo.ClasseCentro_Cod = ?';
        $par[] = $f['classe'];
    }
    if ($f['grupo'] !== '') {
        $where[] = 'Cen.GrupoCentro_Cod = ?';
        $par[] = $f['grupo'];
    }
    // "Exceto Filtros" inverte a pesquisa por codigo/nome
    $neg = $f['exceto'] === '1' ? 'NOT ' : '';
    if ($f['codigo'] !== '') {
        $where[] = $neg . "(RTRIM(Cen.Empresa_Cod) + RTRIM(Cen.Filial_Cod)
            + RTRIM(Cen.Centro_Cod) LIKE ?)";
        $par[] = '%' . $f['codigo'] . '%';
    }
    if ($f['nome'] !== '') {
        $where[] = $neg . 'Cen.Centro_Nome LIKE ?';
        $par[] = '%' . $f['nome'] . '%';
    }
    // Inativos: 'nao' = somente ativos (padrao do legado); 'sim' = todos
    if ($f['inativos'] !== 'sim') {
        $where[] = "(Cen.Centro_Inativo = 'N' OR Cen.Centro_Inativo IS NULL)";
    }
    $ordem = match ($f['agrupar']) {
        'empresa' => 'Emp.Empresa_Nome, Cen.Filial_Cod, Cen.Centro_Nome',
        'nucleo' => 'Nuc.Nucleo_Nome, Cen.Empresa_Cod, Cen.Filial_Cod, Cen.Centro_Nome',
        default => 'Cen.Empresa_Cod, Cen.Filial_Cod, Cen.Centro_Nome',
    };
    return query("SELECT TOP 300
            Centro_CodC = RTRIM(Cen.Empresa_Cod) + RTRIM(Cen.Filial_Cod)
                          + RTRIM(Cen.Centro_Cod),
            CONVERT(varchar(120), Cen.Centro_Nome) Centro_Nome,
            CONVERT(varchar(120), EspCen.EspCentro_Titulo) EspCentro_Titulo,
            CONVERT(varchar(120), Cen.Centro_Finalidade) Centro_Finalidade,
            RTRIM(Cen.Empresa_Cod) Empresa_Cod,
            CONVERT(varchar(120), Emp.Empresa_Nome) Empresa_Nome,
            RTRIM(Cen.Filial_Cod) Filial_Cod,
            CONVERT(varchar(120), Fil.Filial_Nome) Filial_Nome,
            Fil.Filial_CGC,
            RTRIM(Cen.Nucleo_Cod) Nucleo_Cod,
            CONVERT(varchar(120), Nuc.Nucleo_Nome) Nucleo_Nome,
            SCP = CASE WHEN EXISTS (
                SELECT TOP 1 1 FROM dbo.Empresa_CentrodeCusto_SCP SCP
                WHERE RTRIM(SCP.Empresa_Cod) + RTRIM(SCP.Filial_Cod)
                      + RTRIM(SCP.Centro_Cod)
                      = RTRIM(Cen.Empresa_Cod) + RTRIM(Cen.Filial_Cod)
                      + RTRIM(Cen.Centro_Cod)) THEN 'S' ELSE 'N' END,
            SCP_CGC = (SELECT TOP 1 SCP_CGC FROM dbo.Empresa_CentrodeCusto_SCP SCP
                WHERE RTRIM(SCP.Empresa_Cod) + RTRIM(SCP.Filial_Cod)
                      + RTRIM(SCP.Centro_Cod)
                      = RTRIM(Cen.Empresa_Cod) + RTRIM(Cen.Filial_Cod)
                      + RTRIM(Cen.Centro_Cod)),
            Cen.Centro_Inativo,
            CONVERT(varchar(120), Classe.ClasseCentro_Titulo) ClasseCentro_Titulo,
            CONVERT(varchar(120), Grupo.GrupoCentro_Titulo) GrupoCentro_Titulo
        FROM dbo.Centro_de_Custo Cen
        INNER JOIN dbo.Empresa Emp ON (Cen.Empresa_Cod = Emp.Empresa_Cod)
        INNER JOIN dbo.Filial Fil ON (Cen.Empresa_Cod = Fil.Empresa_Cod
            AND Cen.Filial_Cod = Fil.Filial_Cod)
        INNER JOIN dbo.Nucleo_de_Negocio Nuc ON (Cen.Nucleo_Cod = Nuc.Nucleo_Cod)
        INNER JOIN dbo.Grupo_Nucleo_de_Negocio GNN ON
            (Nuc.GrupoNucleo_Cod = GNN.GrupoNucleo_Cod)
        INNER JOIN dbo.Especie_de_Centro_de_Custo EspCen ON
            (Cen.EspCentro_Cod = EspCen.EspCentro_Cod)
        LEFT JOIN dbo.Grupo_Centro_de_Custo Grupo ON
            (Grupo.GrupoCentro_Cod = Cen.GrupoCentro_Cod)
        LEFT JOIN dbo.Classe_Centro_de_Custo Classe ON
            (Classe.ClasseCentro_Cod = Grupo.ClasseCentro_Cod)
        WHERE " . implode(' AND ', $where) . "
        ORDER BY $ordem", $par, $db);
}

/**
 * Combos de filtro da Consulta de Fornecedor ("Consulta Credores" no legado).
 * Fonte: traces/ConsultaFornecedor.trc.
 */
function fo_opcoes(string $db): array
{
    return [
        'especies' => query('SELECT RTRIM(Esp_Cod) cod,
                CONVERT(varchar(120), Esp_Titulo) nome
                FROM dbo.Especie_de_Credor ORDER BY Esp_Titulo', [], $db),
    ];
}

/**
 * Consulta principal de Fornecedor — replica o SELECT do trace
 * (Credor + Especie_de_Credor + especificidade QAvaliacao).
 * $f: codigo, razao, fantasia, cpfcnpj, inscricao, especie.
 */
function fo_buscar(string $db, array $f): array
{
    $where = ['1 = 1'];
    $par = [];
    if ($f['codigo'] !== '') {
        $where[] = 'Credor.Cre_Cod LIKE ?';
        $par[] = '%' . $f['codigo'] . '%';
    }
    if ($f['razao'] !== '') {
        $where[] = 'Credor.Cre_RazSoc LIKE ?';
        $par[] = '%' . $f['razao'] . '%';
    }
    if ($f['fantasia'] !== '') {
        $where[] = 'Credor.Cre_Fantasia LIKE ?';
        $par[] = '%' . $f['fantasia'] . '%';
    }
    if ($f['cpfcnpj'] !== '') {
        $where[] = 'Credor.Cre_CGCCPF LIKE ?';
        $par[] = '%' . $f['cpfcnpj'] . '%';
    }
    if ($f['inscricao'] !== '') {
        $where[] = 'Credor.Cre_InscricaoEstadual LIKE ?';
        $par[] = '%' . $f['inscricao'] . '%';
    }
    if ($f['especie'] !== '') {
        $where[] = 'Credor.Esp_Cod = ?';
        $par[] = $f['especie'];
    }
    return query('SELECT TOP 300
            RTRIM(Credor.Cre_Cod) Cre_Cod,
            CONVERT(varchar(200), Credor.Cre_RazSoc) Cre_RazSoc,
            CONVERT(varchar(200), Credor.Cre_Fantasia) Cre_Fantasia,
            CONVERT(varchar(120), EspCredor.Esp_Titulo) Esp_Titulo,
            Credor.Pais_Cod,
            Credor.UF_Sigla,
            Credor.Cre_CGCCPF,
            Credor.Cre_InscricaoEstadual,
            Credor.Municipio_Cod,
            (SELECT CONVERT(varchar(200), Quali.AvaliEspec_descricao)
             FROM dbo.QAvaliacao_Especificidade Quali
             WHERE Quali.AvaliEspec_Cod = Credor.AvaliEspec_Cod) Especificidade
        FROM dbo.Credor Credor
        INNER JOIN dbo.Especie_de_Credor EspCredor ON (Credor.Esp_Cod = EspCredor.Esp_Cod)
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY Credor.Cre_RazSoc', $par, $db);
}

/**
 * Consulta padrao de Natureza da Operacao (Natureza_Fiscal).
 * Replica o SELECT do trace da tela de AR:
 *   SUBSTRING(Nop_Cod,1,1) = origem AND Nop_Opcoes LIKE ? AND Nop_ES = ?
 * $f: origem ('' | '1' dentro estado | '2' fora | '3' exterior),
 *     codigo, nome, es ('E'/'S'), opcoes (padrao like, ex. '%SM/%').
 */
function nf_buscar(string $db, array $f): array
{
    $where = ['NatOpe.Nop_Opcoes LIKE ?', 'NatOpe.Nop_ES = ?'];
    $par = [
        $f['opcoes'] !== '' ? $f['opcoes'] : '%SM/%',
        $f['es'] !== '' ? $f['es'] : 'E',
    ];
    if ($f['origem'] !== '') {
        $where[] = 'SUBSTRING(NatOpe.Nop_Cod,1,1) = ?';
        $par[] = $f['origem'];
    }
    if ($f['codigo'] !== '') {
        $where[] = 'NatOpe.Nop_Cod LIKE ?';
        $par[] = '%' . $f['codigo'] . '%';
    }
    if ($f['nome'] !== '') {
        $where[] = 'NatOpe.Nop_Titulo LIKE ?';
        $par[] = '%' . $f['nome'] . '%';
    }
    return query('SELECT TOP 300
            RTRIM(NatOpe.Nop_Cod) Nop_Cod,
            CONVERT(varchar(200), NatOpe.Nop_Titulo) Nop_Titulo,
            NatOpe.Nop_Opcoes,
            NatOpe.Nop_ES,
            SUBSTRING(NatOpe.Nop_Cod,1,1) Nop_Origem
        FROM dbo.Natureza_Fiscal NatOpe
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY NatOpe.Nop_Cod', $par, $db);
}

/**
 * Lista de Municipios (cadastro do ERP) para o combo "Municipio de Consumo".
 * Retorna [{cod, nome}] ordenado por nome.
 */
function mu_opcoes(string $db): array
{
    return query('SELECT RTRIM(Municipio_Cod) cod,
            CONVERT(varchar(80), Municipio_Nome) nome,
            CONVERT(varchar(2), UF_Sigla) uf,
            CONVERT(varchar(10), Municipio_CodigoSefaz) ibge
        FROM dbo.Municipios
        ORDER BY Municipio_Nome', [], $db);
}

/**
 * Consulta padrao de Insumos — replica o SELECT do legado
 * (traces/Consulta_Insumo.trc). Padroes do ERP:
 * - especificacao por PREFIXO (LIKE 'x%') no insumo OU no sub-insumo;
 * - exclui classe '00' e itens obsoletos (inativos='sim' reabre);
 * - codigo aceita '008994', '8994' ou '008994.000' (insumo.sub).
 * $f: espec, codigo, inativos. Limite TOP 500, ordem alfabetica.
 */
/**
 * Combos da Consulta de Insumos (classes, grupos, caracterizacoes,
 * origens, grupos de origem, unidades).
 */
function ins_opcoes(string $db): array
{
    return [
        'classes' => query('SELECT RTRIM(ClaIns_Cod) cod,
                RTRIM(CONVERT(varchar(80), ClaIns_Titulo)) nome
                FROM dbo.Classe_de_Insumos ORDER BY ClaIns_Titulo', [], $db),
        'grupos' => query('SELECT RTRIM(ClaIns_Cod) cla, RTRIM(GruIns_Cod) cod,
                RTRIM(CONVERT(varchar(80), GruIns_Titulo)) nome
                FROM dbo.Grupo_de_Insumos ORDER BY GruIns_Titulo', [], $db),
        'caracts' => query('SELECT RTRIM(ClaIns_Cod) cla, RTRIM(GruIns_Cod) gru,
                RTRIM(CarIns_Cod) cod,
                RTRIM(CONVERT(varchar(80), CarIns_Titulo)) nome
                FROM dbo.Caracterizacao_de_Insumos ORDER BY CarIns_Titulo', [], $db),
        'origens' => query('SELECT CompOrig_Cod cod,
                RTRIM(CONVERT(varchar(80), CompOrig_Titulo)) nome
                FROM dbo.Composicao_Origem ORDER BY CompOrig_Titulo', [], $db),
        'gruorigens' => query('SELECT CompOrig_Cod co, RTRIM(CompOrigGru_Cod) cod,
                RTRIM(CONVERT(varchar(80), CompOrigGru_Titulo)) nome
                FROM dbo.Composicao_Origem_Grupo ORDER BY CompOrigGru_Titulo', [], $db),
        'unidades' => query('SELECT RTRIM(Unid_Cod) cod,
                RTRIM(CONVERT(varchar(80), Unid_Titulo)) nome
                FROM dbo.Unidade ORDER BY Unid_Cod', [], $db),
    ];
}

/**
 * Consulta padrao de Insumos — replica o SELECT do legado
 * (traces/Consulta_Insumo.trc). Padroes do ERP:
 * - especificacao por PREFIXO (LIKE 'x%') no insumo OU no sub-insumo;
 * - exclui classe '00' e itens obsoletos (obs='A' apenas, 'E' exceto=padrao);
 * - codigo aceita '008994', '8994' ou '008994.000' (insumo.sub);
 * - sub=1 inclui linhas de sub-insumos (coluna Sb);
 * - utilizacao: ucomp/ucompj/udoc/usol checkboxes OR; unus=nao usado.
 * $f: espec, codigo, inativos, sub, classe, grupo, caract, unid, ncm,
 *     pis, obs, mig, ess, pat, exe, lic, ucomp, ucompj, udoc, usol, unus,
 *     di, df, origem, gruorigem, ref.
 * Limite TOP 500, ordem alfabetica da especificacao.
 */
function ins_buscar(string $db, array $f): array
{
    $w = ["(Ins.ClaIns_Cod <> '00' OR Ins.ClaIns_Cod IS NULL)"];
    $p = [];
    // obsoleto: 'A' apenas; 'E' exceto; inativos='sim' inclui todos (legado)
    if (($f['obs'] ?? '') === 'A') {
        $w[] = "RTRIM(ISNULL(Ins.INSUMO_ITEMOBSOLETO, 'N')) = 'S'";
    } elseif (($f['obs'] ?? '') === 'E' || ($f['inativos'] ?? '') !== 'sim') {
        $w[] = "(Ins.INSUMO_ITEMOBSOLETO <> 'S' OR Ins.INSUMO_ITEMOBSOLETO IS NULL)";
    }
    foreach (['ess' => 'Ins.Insumo_Essenciais',
              'pat' => 'Ins.Insumo_GeraPatrimonio'] as $k => $col) {
        $v = $f[$k] ?? '';
        if ($v === 'A') { $w[] = "RTRIM(ISNULL($col, 'N')) = 'S'"; }
        elseif ($v === 'E') { $w[] = "RTRIM(ISNULL($col, 'N')) <> 'S'"; }
    }
    if (($f['mig'] ?? '') === 'A') { $w[] = 'Ins.INSUMO_COD_ANTIGO IS NOT NULL'; }
    elseif (($f['mig'] ?? '') === 'E') { $w[] = 'Ins.INSUMO_COD_ANTIGO IS NULL'; }
    if (($f['exe'] ?? '') === 'S') { $w[] = "RTRIM(ISNULL(Ins.Insumo_Executivo,'N')) = 'S'"; }
    if (($f['lic'] ?? '') === 'S') { $w[] = "RTRIM(ISNULL(Ins.Insumo_Licitatorio,'N')) = 'S'"; }
    if (($f['pis'] ?? '') !== '') {
        $w[] = "RTRIM(ISNULL(Ins.CRED_PIS_COFINS,'N')) = ?";
        $p[] = $f['pis'];
    }
    if (($f['espec'] ?? '') !== '') {
        $w[] = "(Ins.Insumo_Especificacao LIKE ? OR EXISTS (
            SELECT 1 FROM dbo.InsumoSub s WHERE s.Insumo_Cod = Ins.Insumo_Cod
              AND s.SubInsumo_Especificacao LIKE ?))";
        $p[] = $f['espec'] . '%';
        $p[] = $f['espec'] . '%';
    }
    if (($f['codigo'] ?? '') !== '') {
        $dig = preg_replace('/\D/', '', $f['codigo']);
        $dig = strlen($dig) > 6 ? substr($dig, 0, strlen($dig) - 3) : $dig;
        if ($dig !== '') {
            $w[] = 'Ins.Insumo_Cod = ?';
            $p[] = (int) $dig;
        }
    }
    foreach (['classe' => 'Ins.ClaIns_Cod', 'grupo' => 'Ins.GruIns_Cod',
              'caract' => 'Ins.CarIns_Cod', 'unid' => 'Ins.Unid_Cod'] as $k => $col) {
        if (($f[$k] ?? '') !== '') { $w[] = "$col = ?"; $p[] = $f[$k]; }
    }
    if (($f['ncm'] ?? '') !== '') {
        $w[] = 'CONVERT(varchar(20), Ins.COD_NCM) LIKE ?';
        $p[] = '%' . $f['ncm'] . '%';
    }
    if (($f['origem'] ?? '') !== '') {
        $w[] = 'Ins.CompOrig_Cod = ?';
        $p[] = (int) $f['origem'];
    }
    if (($f['gruorigem'] ?? '') !== '') {
        $w[] = 'RTRIM(Ins.CompOrigGru_Cod) = ?';
        $p[] = $f['gruorigem'];
    }
    if (($f['ref'] ?? '') !== '') {
        $w[] = 'RTRIM(Ins.CompOrigRef_Cod) LIKE ?';
        $p[] = $f['ref'] . '%';
    }
    if (($f['di'] ?? '') !== '') { $w[] = 'Ins.Audit_Insert_Date >= ?'; $p[] = $f['di'] . ' 00:00:00'; }
    if (($f['df'] ?? '') !== '') { $w[] = 'Ins.Audit_Insert_Date <= ?'; $p[] = $f['df'] . ' 23:59:59'; }
    $exComp  = "EXISTS (SELECT 1 FROM dbo.Composicao_Unitaria_Itens x WHERE x.ClaInsOrc_Cod <> 'C' AND x.CompItem_Cod = Ins.Insumo_Cod)";
    $exCompP = "EXISTS (SELECT 1 FROM dbo.Composicao_Unitaria_Projeto_Itens x WHERE x.ClaInsOrc_Cod <> 'C' AND x.CompProjItem_Cod = Ins.Insumo_Cod)";
    $exDoc   = "EXISTS (SELECT 1 FROM dbo.Documento_de_Entrada_Item x WHERE x.Insumo_Cod = Ins.Insumo_Cod)";
    $exSol   = "EXISTS (SELECT 1 FROM dbo.Solicitacao_de_Compra_Itens x WHERE x.Insumo_Cod = Ins.Insumo_Cod)";
    $util = [];
    if (($f['ucomp'] ?? '') === 'S') { $util[] = $exComp; }
    if (($f['ucompj'] ?? '') === 'S') { $util[] = $exCompP; }
    if (($f['udoc'] ?? '') === 'S') { $util[] = $exDoc; }
    if (($f['usol'] ?? '') === 'S') { $util[] = $exSol; }
    if (($f['unus'] ?? '') === 'S') { $util[] = "(NOT $exComp AND NOT $exCompP AND NOT $exDoc AND NOT $exSol)"; }
    if ($util) { $w[] = '(' . implode(' OR ', $util) . ')'; }
    $where = 'WHERE ' . implode(' AND ', $w);
    $selTpl = "
        Ins.Insumo_Cod,
        SUBSTRING(CONVERT(char(7), Ins.Insumo_Cod + 1000000), 2, 6) Insumo_CodC,
        RTRIM(Ins.CompOrigRef_Cod) Referencia,
        %ESPEC% Especificacao,
        RTRIM(Ins.Unid_Cod) Unid_Cod,
        RTRIM(CONVERT(varchar(80), CarIns.CarIns_Titulo)) Carac_Titulo,
        RTRIM(CONVERT(varchar(80), GruIns.GruIns_Titulo)) Grupo_Titulo,
        RTRIM(CONVERT(varchar(80), ClaIns.ClaIns_Titulo)) Classe_Titulo,
        RTRIM(ISNULL(Ins.INSUMO_ITEMOBSOLETO, 'N')) Obsoleto,
        RTRIM(ISNULL(Ins.CRED_PIS_COFINS, 'N')) PisCofins,
        CASE WHEN $exComp THEN 'S' ELSE 'N' END JACOMP,
        CASE WHEN $exCompP THEN 'S' ELSE 'N' END JACOMPPROJ,
        CASE WHEN $exDoc THEN 'S' ELSE 'N' END JADOC,
        CASE WHEN $exSol THEN 'S' ELSE 'N' END JASOLI,
        RTRIM(ISNULL(Ins.Audit_UserName, '')) Alterado_Por";
    $from = "FROM dbo.Insumo Ins
        INNER JOIN dbo.Caracterizacao_de_Insumos CarIns
            ON CarIns.ClaIns_Cod = Ins.ClaIns_Cod AND CarIns.GruIns_Cod = Ins.GruIns_Cod
            AND CarIns.CarIns_Cod = Ins.CarIns_Cod
        INNER JOIN dbo.Classe_de_Insumos ClaIns ON ClaIns.ClaIns_Cod = Ins.ClaIns_Cod
        INNER JOIN dbo.Grupo_de_Insumos GruIns
            ON GruIns.ClaIns_Cod = Ins.ClaIns_Cod AND GruIns.GruIns_Cod = Ins.GruIns_Cod";
    $selIns = str_replace('%ESPEC%',
        'RTRIM(CONVERT(varchar(120), Ins.Insumo_Especificacao))', $selTpl);
    if (($f['sub'] ?? '') === '1' || ($f['sub'] ?? '') === 'sim') {
        $selSub = str_replace('%ESPEC%',
            'RTRIM(CONVERT(varchar(120), Sub.SubInsumo_Especificacao))', $selTpl);
        $sql = "SELECT TOP 500 * FROM (
            SELECT CAST(NULL AS int) SubInsumo_Cod, $selIns $from $where
            UNION ALL
            SELECT Sub.SubInsumo_Cod, $selSub $from
            JOIN dbo.InsumoSub Sub ON Sub.Insumo_Cod = Ins.Insumo_Cod
            $where
        ) u ORDER BY u.Especificacao, u.Insumo_CodC, u.SubInsumo_Cod";
        $p = array_merge($p, $p);
    } else {
        $sql = "SELECT TOP 500 CAST(NULL AS int) SubInsumo_Cod, $selIns $from $where
            ORDER BY Ins.Insumo_Especificacao";
    }
    return query($sql, $p, $db);
}

/** Ficha do insumo (tela /insumos): cabecalho + titulos + flags de uso
 *  + sub-insumos + anexos digitalizados. */
function ins_ficha(string $db, int $cod): ?array
{
    $exComp  = "EXISTS (SELECT 1 FROM dbo.Composicao_Unitaria_Itens x WHERE x.ClaInsOrc_Cod <> 'C' AND x.CompItem_Cod = i.Insumo_Cod)";
    $exCompP = "EXISTS (SELECT 1 FROM dbo.Composicao_Unitaria_Projeto_Itens x WHERE x.ClaInsOrc_Cod <> 'C' AND x.CompProjItem_Cod = i.Insumo_Cod)";
    $exDoc   = "EXISTS (SELECT 1 FROM dbo.Documento_de_Entrada_Item x WHERE x.Insumo_Cod = i.Insumo_Cod)";
    $exSol   = "EXISTS (SELECT 1 FROM dbo.Solicitacao_de_Compra_Itens x WHERE x.Insumo_Cod = i.Insumo_Cod)";
    $r = query("SELECT i.Insumo_Cod,
        SUBSTRING(CONVERT(char(7), i.Insumo_Cod + 1000000), 2, 6) Insumo_CodC,
        RTRIM(CONVERT(varchar(255), i.Insumo_Especificacao)) Especificacao,
        RTRIM(CONVERT(varchar(255), i.Insumo_EspecificacaoOrcamento)) EspecOrcamento,
        RTRIM(i.Unid_Cod) Unid_Cod, RTRIM(u.Unid_Titulo) Unid_Titulo,
        i.ClaIns_Cod, RTRIM(CONVERT(varchar(80), cl.ClaIns_Titulo)) Classe_Titulo,
        i.GruIns_Cod, RTRIM(CONVERT(varchar(80), gr.GruIns_Titulo)) Grupo_Titulo,
        i.CarIns_Cod, RTRIM(CONVERT(varchar(80), ca.CarIns_Titulo)) Caract_Titulo,
        RTRIM(i.COD_NCM) NCM, RTRIM(i.gtin) GTIN,
        RTRIM(CONVERT(varchar(255), i.Insumo_FormadeUso)) FormaUso,
        RTRIM(ISNULL(i.CRED_PIS_COFINS, 'N')) PisCofins,
        RTRIM(ISNULL(i.Insumo_Executivo, 'N')) Executivo,
        RTRIM(ISNULL(i.Insumo_Licitatorio, 'N')) Licitatorio,
        RTRIM(ISNULL(i.Insumo_Essenciais, 'N')) Essenciais,
        RTRIM(ISNULL(i.Insumo_GeraPatrimonio, 'N')) GeraPatrimonio,
        RTRIM(ISNULL(i.INSUMO_ITEMOBSOLETO, 'N')) Obsoleto,
        i.INSUMO_COD_ANTIGO,
        RTRIM(ISNULL(i.Insumo_Ref_Cod, '')) RefExecutivo,
        RTRIM(ISNULL(i.Insumo_Referencia, '')) Referencia,
        i.CompOrig_Cod, RTRIM(CONVERT(varchar(80), co.CompOrig_Titulo)) Origem_Titulo,
        RTRIM(ISNULL(i.CompOrigGru_Cod, '')) GruOrigem_Cod,
        RTRIM(CONVERT(varchar(80), cog.CompOrigGru_Titulo)) GruOrigem_Titulo,
        RTRIM(ISNULL(i.CompOrigRef_Cod, '')) CodReferencia,
        i.DocDig_Numero, i.Solicitante_Cod,
        RTRIM(ISNULL(sol.Solicitante_Nome, '')) Solicitante_Nome,
        RTRIM(ISNULL(i.Audit_Insert_UserName, '')) CriadoPor, i.Audit_Insert_Date,
        RTRIM(ISNULL(i.Audit_UserName, '')) AlteradoPor, i.Audit_LastChange,
        CASE WHEN $exComp THEN 'S' ELSE 'N' END JACOMP,
        CASE WHEN $exCompP THEN 'S' ELSE 'N' END JACOMPPROJ,
        CASE WHEN $exDoc THEN 'S' ELSE 'N' END JADOC,
        CASE WHEN $exSol THEN 'S' ELSE 'N' END JASOLI
        FROM dbo.Insumo i
        LEFT JOIN dbo.Unidade u ON u.Unid_Cod = i.Unid_Cod
        LEFT JOIN dbo.Classe_de_Insumos cl ON cl.ClaIns_Cod = i.ClaIns_Cod
        LEFT JOIN dbo.Grupo_de_Insumos gr ON gr.ClaIns_Cod = i.ClaIns_Cod
            AND gr.GruIns_Cod = i.GruIns_Cod
        LEFT JOIN dbo.Caracterizacao_de_Insumos ca ON ca.ClaIns_Cod = i.ClaIns_Cod
            AND ca.GruIns_Cod = i.GruIns_Cod AND ca.CarIns_Cod = i.CarIns_Cod
        LEFT JOIN dbo.Composicao_Origem co ON co.CompOrig_Cod = i.CompOrig_Cod
        LEFT JOIN dbo.Composicao_Origem_Grupo cog ON cog.CompOrig_Cod = i.CompOrig_Cod
            AND cog.CompOrigGru_Cod = i.CompOrigGru_Cod
        LEFT JOIN dbo.Solicitante sol ON sol.Solicitante_Cod = i.Solicitante_Cod
        WHERE i.Insumo_Cod = ?", [$cod], $db);
    if (!$r) { return null; }
    $h = $r[0];
    $h['subs'] = query('SELECT SubInsumo_Cod,
        RTRIM(CONVERT(varchar(100), SubInsumo_Especificacao)) Especificacao
        FROM dbo.InsumoSub WHERE Insumo_Cod = ? ORDER BY SubInsumo_Cod',
        [$cod], $db);
    $h['anexos'] = $h['DocDig_Numero']
        ? query('SELECT DocDigItem_Numero n, RTRIM(DocDigItem_Classname) cl,
            RTRIM(DocDigItem_Descricao) ds
            FROM dbo.Documentos_Digitalizados_Item
            WHERE DocDig_Numero = ? ORDER BY DocDigItem_Numero',
            [$h['DocDig_Numero']], $db)
        : [];
    return $h;
}