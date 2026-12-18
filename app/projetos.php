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

/* ================================================================
 * PROJETOS NEXOGI — cadastro editavel gravado em CGGestao (msoft).
 * As bases ERP (dbConv/dbMGA) seguem somente leitura: centros e
 * clientes sao pesquisados nelas, mas a gravacao e so no msoft.
 * ==============================================================*/

/** Rotulo do tipo do cadastro novo: P=Proprio, C=Contratado. */
function proj_tipo_novo(string $t): string
{
    return $t === 'P' ? 'Próprio' : 'Contratado';
}

/** Rotulos das metodologias de controle (coluna dos centros). */
function proj_metodologias(): array
{
    return ['E' => 'Controle Engenharia', 'F' => 'Controle Financeiro', 'A' => 'Ambos'];
}

/**
 * Pesquisa centros de negocio nas DUAS bases ERP (MGA + CONV) para a
 * consulta multi-selecao da tela. Chave Centro_CodC = Empresa+Filial+Centro
 * (9 chars, sem pontos — mesmo formato de mp_centros). Retorna no maximo
 * $limite linhas ordenadas pelo nome; $termo filtra codigo ou nome.
 */
function proj_centros_buscar(string $termo, int $limite = 200): array
{
    $termo = trim($termo);
    $like = '%' . $termo . '%';
    $out = [];
    foreach (['MGA' => env('DB_ERP_MGA'), 'CONV' => env('DB_ERP_CONV')] as $rotulo => $base) {
        if ($base === '') {
            continue;
        }
        try {
            $rows = query("SELECT RTRIM(Empresa_Cod) Empresa_Cod, RTRIM(Filial_Cod) Filial_Cod,
                    RTRIM(Centro_Cod) Centro_Cod,
                    RTRIM(CONVERT(varchar(100), Centro_Nome)) Centro_Nome
                FROM $base.dbo.Centro_de_Custo
                WHERE ISNULL(RTRIM(Centro_Inativo), 'N') <> 'S'
                  AND (RTRIM(Empresa_Cod) + RTRIM(Filial_Cod) + RTRIM(Centro_Cod) LIKE ?
                       OR CONVERT(varchar(100), Centro_Nome) LIKE ?)
                ORDER BY Centro_Nome", [$like, $like], $base);
        } catch (Throwable $e) {
            continue;
        }
        foreach ($rows as $r) {
            $codc = strtoupper($r['Empresa_Cod'] . $r['Filial_Cod'] . $r['Centro_Cod']);
            if (strlen($codc) !== 9 || isset($out[$codc])) {
                continue;
            }
            $out[$codc] = [
                'codc' => $codc,
                'codcFmt' => substr($codc, 0, 3) . '.' . substr($codc, 3, 2) . '.' . substr($codc, 5, 4),
                'nome' => $r['Centro_Nome'],
                'base' => $rotulo,
            ];
        }
    }
    $out = array_values($out);
    usort($out, fn($a, $b) => strnatcasecmp($a['nome'], $b['nome']));
    return array_slice($out, 0, $limite);
}

/** Pesquisa clientes nas duas bases ERP (lupa do campo Cliente). */
function proj_clientes_buscar(string $termo, int $limite = 100): array
{
    $termo = trim($termo);
    $like = '%' . $termo . '%';
    $out = [];
    foreach (['MGA' => env('DB_ERP_MGA'), 'CONV' => env('DB_ERP_CONV')] as $rotulo => $base) {
        if ($base === '') {
            continue;
        }
        try {
            $rows = query("SELECT RTRIM(Cli_Cod) cod, RTRIM(CONVERT(varchar(50), Cli_Nome)) nome
                FROM $base.dbo.cliente
                WHERE RTRIM(Cli_Cod) LIKE ? OR CONVERT(varchar(50), Cli_Nome) LIKE ?
                ORDER BY Cli_Nome", [$like, $like], $base);
        } catch (Throwable $e) {
            continue;
        }
        foreach ($rows as $r) {
            $out[$rotulo . '|' . $r['cod']] = [
                'cod' => $r['cod'], 'nome' => $r['nome'], 'base' => $rotulo,
            ];
        }
    }
    $out = array_values($out);
    usort($out, fn($a, $b) => strnatcasecmp($a['nome'], $b['nome']));
    return array_slice($out, 0, $limite);
}

/**
 * Opcoes dos selects da ficha editavel — tabelas de referencia do ERP
 * (iguais nas duas bases; UNION DISTINCT de MGA+CONV, ignorando base fora do ar).
 * Chaves: paises, estados, origens, moedas.
 */
function proj_opcoes_ficha(): array
{
    $res = ['paises' => [], 'estados' => [], 'origens' => [], 'moedas' => []];
    foreach ([env('DB_ERP_CONV'), env('DB_ERP_MGA')] as $base) {
        if ($base === '') {
            continue;
        }
        try {
            foreach ($res['paises'] ? [] : query("SELECT RTRIM(Pais_Cod) cod,
                    RTRIM(CONVERT(varchar(35), Pais_Nome)) nome
                FROM $base.dbo.Pais ORDER BY Pais_Nome", [], $base) as $r) {
                $res['paises'][] = $r;
            }
            foreach ($res['estados'] ? [] : query("SELECT RTRIM(UF_Sigla) cod,
                    RTRIM(CONVERT(varchar(35), UF_Nome)) nome
                FROM $base.dbo.Estado ORDER BY UF_Sigla", [], $base) as $r) {
                $res['estados'][] = $r;
            }
            foreach ($res['origens'] ? [] : query("SELECT CompOrig_Cod cod,
                    RTRIM(CONVERT(varchar(64), CompOrig_Titulo)) nome
                FROM $base.dbo.Composicao_Origem ORDER BY CompOrig_Cod", [], $base) as $r) {
                $res['origens'][] = $r;
            }
            foreach ($res['moedas'] ? [] : query("SELECT RTRIM(Moe_Cod) cod,
                    RTRIM(CONVERT(varchar(25), Moe_Nome)) nome
                FROM $base.dbo.moeda ORDER BY Moe_Cod", [], $base) as $r) {
                $res['moedas'][] = $r;
            }
        } catch (Throwable $e) {
            continue;
        }
        if ($res['paises'] && $res['estados'] && $res['origens'] && $res['moedas']) {
            break;
        }
    }
    return $res;
}

/** Projeto NexoGI (CGGestao) completo: cabecalho + centros + elementos + baselines. */
function proj_novo_get(int $id): ?array
{
    $r = query("SELECT * FROM msoft.Projeto WHERE Proj_Id = ?", [$id]);
    if (!$r) {
        return null;
    }
    $h = [];
    foreach ($r[0] as $k => $v) {
        $h[$k] = is_string($v) ? rtrim($v) : $v;
    }
    $h['centros'] = query("SELECT ProjCentro_Grupo Grupo, RTRIM(Centro_CodC) codc,
            RTRIM(CONVERT(varchar(100), Centro_Nome)) nome,
            RTRIM(ProjCentro_Selecionado) sel,
            RTRIM(ProjCentro_Metodologia) met
        FROM msoft.ProjetoCentro WHERE Proj_Id = ?
        ORDER BY ProjCentro_Grupo, ProjCentro_Ordem, ProjCentro_Id", [$id]);
    foreach ($h['centros'] as $i => $c) {
        $h['centros'][$i]['codcFmt'] = strlen($c['codc']) === 9
            ? substr($c['codc'], 0, 3) . '.' . substr($c['codc'], 3, 2) . '.' . substr($c['codc'], 5, 4)
            : $c['codc'];
    }
    $h['elementos'] = query("SELECT PE_Item, RTRIM(CONVERT(varchar(40), PE_Titulo)) PE_Titulo,
            PE_NumerodeUnidades
        FROM msoft.ProjetoElemento WHERE Proj_Id = ? ORDER BY PE_Item", [$id]);
    $h['baselines'] = query("SELECT ProjBaseLine_Numero, ProjBaseLine_Valor,
            CONVERT(varchar(10), ProjBaseLine_DataBase, 120) ProjBaseLine_DataBase,
            RTRIM(Moe_Cod) Moe_Cod, ProjBaseLine_Deslocamento
        FROM msoft.ProjetoBaseLine WHERE Proj_Id = ?
        ORDER BY ProjBaseLine_Numero", [$id]);
    return $h;
}

/** Consulta dos projetos NexoGI (CGGestao) para a lista unificada. */
function proj_novo_buscar(array $f): array
{
    $w = ['1=1'];
    $p = [];
    if (($f['nome'] ?? '') !== '') {
        $w[] = 'Proj_Nome LIKE ?';
        $p[] = $f['nome'] . '%';
    }
    if (($f['codigo'] ?? '') !== '') {
        $w[] = 'Proj_Id = ?';
        $p[] = (int) $f['codigo'];
    }
    return query("SELECT Proj_Id, RTRIM(CONVERT(varchar(60), Proj_Nome)) Proj_Nome,
            RTRIM(Proj_Tipo) Proj_Tipo, RTRIM(CONVERT(varchar(40), Proj_Edital)) Proj_Edital,
            RTRIM(Cli_Cod) Cli_Cod, RTRIM(ISNULL(CONVERT(varchar(50), Cli_Nome), '')) Cli_Nome,
            RTRIM(Proj_Ativo) Proj_Ativo
        FROM msoft.Projeto
        WHERE " . implode(' AND ', $w) . "
        ORDER BY Proj_Nome", $p);
}

/** Valida/normaliza um centro vindo do POST. Retorna null se invalido. */
function proj_centro_valido(array $c): ?array
{
    $codc = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($c['codc'] ?? '')));
    if (strlen($codc) !== 9) {
        return null;
    }
    $met = strtoupper(trim((string) ($c['met'] ?? '')));
    if (!in_array($met, ['', 'E', 'F', 'A'], true)) {
        $met = '';
    }
    $grupo = strtoupper(trim((string) ($c['grupo'] ?? 'U')));
    if (!in_array($grupo, ['U', 'I', 'O'], true)) {
        $grupo = 'U';
    }
    return [
        'grupo' => $grupo,
        'codc' => $codc,
        'nome' => mb_substr(trim((string) ($c['nome'] ?? '')), 0, 100),
        'sel' => (($c['sel'] ?? 'N') === 'S') ? 'S' : 'N',
        'met' => $met,
    ];
}

/**
 * Grava o projeto NexoGI em CGGestao (insert quando $d['id'] vazio).
 * $d: campos do formulario + arrays centros/elementos/baselines.
 * Lanca InvalidArgumentException com [PRJ-xxx] em erro de validacao.
 * Retorna o Proj_Id.
 */
function proj_salvar(array $d, string $usuario): int
{
    $nome = mb_substr(trim((string) ($d['Proj_Nome'] ?? '')), 0, 60);
    if ($nome === '') {
        throw new InvalidArgumentException('[PRJ-101] Informe o Nome do Projeto.');
    }
    $tipo = strtoupper(trim((string) ($d['Proj_Tipo'] ?? 'C')));
    if (!in_array($tipo, ['P', 'C'], true)) {
        throw new InvalidArgumentException('[PRJ-102] Tipo de Projeto inválido.');
    }
    $id = (int) ($d['id'] ?? 0);

    $centros = [];
    foreach ((array) ($d['centros'] ?? []) as $c) {
        $v = proj_centro_valido((array) $c);
        if ($v !== null) {
            $chave = $v['grupo'] . '|' . $v['codc'];
            if (!isset($centros[$chave])) {
                $centros[$chave] = $v;
            }
        }
    }
    $elementos = [];
    foreach ((array) ($d['elementos'] ?? []) as $el) {
        $tit = mb_substr(trim((string) ($el['titulo'] ?? '')), 0, 40);
        if ($tit === '') {
            continue;
        }
        $elementos[] = ['titulo' => $tit, 'unid' => max(0, (int) ($el['unid'] ?? 0))];
    }
    $baselines = [];
    foreach ((array) ($d['baselines'] ?? []) as $bl) {
        $num = (int) ($bl['numero'] ?? 0);
        if ($num <= 0) {
            continue;
        }
        $baselines[] = [
            'numero' => $num,
            'valor' => ($bl['valor'] ?? '') !== '' ? (float) str_replace(',', '.', (string) $bl['valor']) : null,
            'data' => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($bl['data'] ?? '')) ? $bl['data'] : null,
            'moeda' => mb_substr(trim((string) ($bl['moeda'] ?? '')), 0, 4),
            'desl' => ($bl['desl'] ?? '') !== '' ? (int) $bl['desl'] : null,
        ];
    }

    $sn = fn($v) => (strtoupper((string) $v) === 'S') ? 'S' : 'N';
    $txt = fn($v, int $max) => ($v === null || trim((string) $v) === '')
        ? null : mb_substr(trim((string) $v), 0, $max);
    $num = fn($v) => ($v === null || $v === '') ? null : (float) str_replace(',', '.', (string) $v);
    $int = fn($v) => ($v === null || $v === '') ? null : (int) $v;
    $dat = fn($v) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? $v : null;

    $campos = [
        'Proj_Nome' => $nome,
        'Proj_Tipo' => $tipo,
        'Proj_Edital' => $txt($d['Proj_Edital'] ?? null, 40),
        'Cli_Cod' => $txt($d['Cli_Cod'] ?? null, 10),
        'Cli_Nome' => $txt($d['Cli_Nome'] ?? null, 50),
        'Proj_ClienteResponsavel' => $txt($d['Proj_ClienteResponsavel'] ?? null, 50),
        'Proj_Objeto' => $txt($d['Proj_Objeto'] ?? null, 240),
        'Proj_Cidade' => $txt($d['Proj_Cidade'] ?? null, 30),
        'Pais_Cod' => $txt($d['Pais_Cod'] ?? null, 6),
        'UF_Sigla' => $txt($d['UF_Sigla'] ?? null, 2),
        'Proj_Ativo' => isset($d['Proj_Ativo']) ? $sn($d['Proj_Ativo']) : 'N',
        'CompOrig_Cod' => $int($d['CompOrig_Cod'] ?? null),
        'Proj_ValorBL' => $num($d['Proj_ValorBL'] ?? null),
        'Moe_Cod_BL' => $txt($d['Moe_Cod_BL'] ?? null, 4),
        'Moe_Deslocamento_BL' => $int($d['Moe_Deslocamento_BL'] ?? null),
        'DataBase_BL' => $dat($d['DataBase_BL'] ?? null),
        'NumerodoContrato_BL' => $txt($d['NumerodoContrato_BL'] ?? null, 32),
        'Proj_TipoPlanoSup' => $txt($d['Proj_TipoPlanoSup'] ?? null, 20),
        'Proj_DecimaisComposicao' => $int($d['Proj_DecimaisComposicao'] ?? null),
        'Proj_DecimaisPrUnit' => $int($d['Proj_DecimaisPrUnit'] ?? null),
        'Proj_ContaCtb_Cod_Custo' => $txt($d['Proj_ContaCtb_Cod_Custo'] ?? null, 40),
        'Proj_ContaCtb_Cod_Despesa' => $txt($d['Proj_ContaCtb_Cod_Despesa'] ?? null, 40),
        'LNK_Estoque' => isset($d['LNK_Estoque']) ? $sn($d['LNK_Estoque']) : null,
        'LNK_EstoqueUCLP' => isset($d['LNK_EstoqueUCLP']) ? $sn($d['LNK_EstoqueUCLP']) : null,
        'PCPFuncionario_MesAno' => $txt($d['PCPFuncionario_MesAno'] ?? null, 7),
        'PercAjuste_PrUnit' => $num($d['PercAjuste_PrUnit'] ?? null),
        'Proj_ControleAlteracao' => isset($d['Proj_ControleAlteracao']) ? $sn($d['Proj_ControleAlteracao']) : null,
        'Proj_DistribuiPlanoAltCrono' => isset($d['Proj_DistribuiPlanoAltCrono']) ? $sn($d['Proj_DistribuiPlanoAltCrono']) : null,
        'Proj_DistribuiPlanoGerArvore' => isset($d['Proj_DistribuiPlanoGerArvore']) ? $sn($d['Proj_DistribuiPlanoGerArvore']) : null,
        'Proj_CronoAtuQtd' => isset($d['Proj_CronoAtuQtd']) ? $sn($d['Proj_CronoAtuQtd']) : null,
        'Proj_CronoAtuQtdEPerc' => isset($d['Proj_CronoAtuQtdEPerc']) ? $sn($d['Proj_CronoAtuQtdEPerc']) : null,
        'Proj_VisaoContaCtb' => $txt($d['Proj_VisaoContaCtb'] ?? null, 6),
        'Proj_DuplicadoNaPrimConta' => isset($d['Proj_DuplicadoNaPrimConta']) ? $sn($d['Proj_DuplicadoNaPrimConta']) : null,
    ];

    if ($id > 0) {
        if (!proj_novo_get($id)) {
            throw new InvalidArgumentException('[PRJ-103] Projeto não encontrado.');
        }
        $sets = [];
        $vals = [];
        foreach ($campos as $col => $v) {
            $sets[] = "$col = ?";
            $vals[] = $v;
        }
        $vals[] = $usuario;
        $vals[] = $id;
        execute('UPDATE msoft.Projeto SET ' . implode(', ', $sets)
            . ', AlteradoPor = ?, AlteradoEm = GETDATE() WHERE Proj_Id = ?', $vals);
    } else {
        $cols = implode(', ', array_keys($campos));
        $marks = implode(', ', array_fill(0, count($campos), '?'));
        $vals = array_values($campos);
        $vals[] = $usuario;
        execute("INSERT INTO msoft.Projeto ($cols, CriadoPor, CriadoEm)
                 VALUES ($marks, ?, GETDATE())", $vals);
        $id = (int) (query('SELECT MAX(Proj_Id) id FROM msoft.Projeto')[0]['id'] ?? 0);
        if ($id <= 0) {
            throw new RuntimeException('[PRJ-104] Falha ao gravar o projeto.');
        }
    }

    execute('DELETE FROM msoft.ProjetoCentro WHERE Proj_Id = ?', [$id]);
    $ord = 0;
    foreach ($centros as $c) {
        execute('INSERT INTO msoft.ProjetoCentro
            (Proj_Id, ProjCentro_Grupo, Centro_CodC, Centro_Nome,
             ProjCentro_Selecionado, ProjCentro_Metodologia, ProjCentro_Ordem)
            VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$id, $c['grupo'], $c['codc'], $c['nome'], $c['sel'], $c['met'], ++$ord]);
    }
    execute('DELETE FROM msoft.ProjetoElemento WHERE Proj_Id = ?', [$id]);
    $item = 0;
    foreach ($elementos as $el) {
        execute('INSERT INTO msoft.ProjetoElemento (Proj_Id, PE_Item, PE_Titulo, PE_NumerodeUnidades)
            VALUES (?, ?, ?, ?)', [$id, ++$item, $el['titulo'], $el['unid']]);
    }
    execute('DELETE FROM msoft.ProjetoBaseLine WHERE Proj_Id = ?', [$id]);
    foreach ($baselines as $bl) {
        execute('INSERT INTO msoft.ProjetoBaseLine
            (Proj_Id, ProjBaseLine_Numero, ProjBaseLine_Valor, ProjBaseLine_DataBase,
             Moe_Cod, ProjBaseLine_Deslocamento)
            VALUES (?, ?, ?, ?, ?, ?)',
            [$id, $bl['numero'], $bl['valor'], $bl['data'], $bl['moeda'], $bl['desl']]);
    }
    return $id;
}
