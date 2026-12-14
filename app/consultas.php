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
function ins_buscar(string $db, array $f): array
{
    $w = ["(Ins.ClaIns_Cod <> '00' OR Ins.ClaIns_Cod IS NULL)"];
    $p = [];
    if (($f['inativos'] ?? '') !== 'sim') {
        $w[] = "(Ins.Insumo_ItemObsoleto <> 'S' OR Ins.Insumo_ItemObsoleto IS NULL)";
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
    $sql = "SELECT TOP 500
        Ins.Insumo_Cod,
        SUBSTRING(CONVERT(char(7), Ins.Insumo_Cod + 1000000), 2, 6) Insumo_CodC,
        RTRIM(CONVERT(varchar(120), Ins.Insumo_Especificacao)) Especificacao,
        RTRIM(Ins.Unid_Cod) Unid_Cod,
        RTRIM(CONVERT(varchar(80), ClaIns.ClaIns_Titulo)) Classe_Titulo,
        RTRIM(CONVERT(varchar(80), GruIns.GruIns_Titulo)) Grupo_Titulo,
        RTRIM(CONVERT(varchar(80), CarIns.CarIns_Titulo)) Carac_Titulo,
        CASE WHEN EXISTS (SELECT TOP 1 1 FROM dbo.InsumoSub s
                WHERE s.Insumo_Cod = Ins.Insumo_Cod AND s.SubInsumo_Cod <> 0)
             THEN 'S' ELSE 'N' END TemSub,
        CASE WHEN EXISTS (SELECT TOP 1 1 FROM dbo.Documento_de_Entrada_Item x
                WHERE x.Insumo_Cod = Ins.Insumo_Cod) THEN 'S' ELSE 'N' END JADOC,
        CASE WHEN EXISTS (SELECT TOP 1 1 FROM dbo.Solicitacao_de_Compra_Itens x
                WHERE x.Insumo_Cod = Ins.Insumo_Cod) THEN 'S' ELSE 'N' END JASOLI
        FROM dbo.Insumo Ins
        INNER JOIN dbo.Caracterizacao_de_Insumos CarIns
            ON CarIns.ClaIns_Cod = Ins.ClaIns_Cod AND CarIns.GruIns_Cod = Ins.GruIns_Cod
            AND CarIns.CarIns_Cod = Ins.CarIns_Cod
        INNER JOIN dbo.Classe_de_Insumos ClaIns ON ClaIns.ClaIns_Cod = Ins.ClaIns_Cod
        INNER JOIN dbo.Grupo_de_Insumos GruIns
            ON GruIns.ClaIns_Cod = Ins.ClaIns_Cod AND GruIns.GruIns_Cod = Ins.GruIns_Cod
        WHERE " . implode(' AND ', $w) . "
        ORDER BY Ins.Insumo_Especificacao";
    return query($sql, $p, $db);
}