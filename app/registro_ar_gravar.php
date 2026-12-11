<?php
declare(strict_types=1);

/* ============================================================
 *  GRAVACAO REAL DO AR -- port do trace "Inclusão de AR nfs.trc".
 *
 *  A base treino (dbTREINO_CV/MGA) NAO tem as spGera* e spProc* da
 *  producao -- a logica foi reproduzida em SQL direto:
 *   - Sequencias: Sequenciais / SequenciaisRange (UPDLOCK+HOLDLOCK)
 *   - Aviso_de_Recebimento (16 cols)
 *   - Documento_de_Entrada (188 cols) + doc OE p/ ISS retido (45 cols)
 *   - Documento_de_Entrada_Item (135 cols / 19 cols OE) + Item_Apl (8)
 *   - Titulos_a_Pagar (35 cols principal / 27 cols ISS)
 *   - Documento_de_Entrada_Avaliacao (5 cols × itens de avaliacao)
 *   - Solic_Item_Situacao 'AR' (port do sp_executesql do trace)
 *   - Titulos_a_Pagar_Classificacao + FatDir (port das spGeraCla*)
 *   - Ent_Natureza (port de spGeraNaturezaDocumentodeEntrada)
 *   - Documentos_Digitalizados(+Item) com o PDF da fila + DocDig_Numero
 *   - Auditoria_LogEventos
 *  PENDENTE de porte (sem fonte no trace): spProcBaixaPrevisaoPedido
 *  (baixa nas previsoes do pedido) -- registrado em $avisos.
 * ============================================================ */

/** spGeraSequencia: incrementa Sequenciais e devolve o novo numero. */
function rarg_seq(PDO $pdo, string $tabela): int
{
    if (rarg_proc_ok($pdo, 'spGeraSequencia')) {
        $r = $pdo->query("DECLARE @n INT; EXEC dbo.spGeraSequencia "
            . $pdo->quote($tabela) . ", @n OUTPUT; SELECT @n");
        return (int) $r->fetchColumn();
    }
    $q = $pdo->prepare("SELECT Seq_Numero FROM Sequenciais WITH (UPDLOCK, HOLDLOCK)
        WHERE RTRIM(Seq_NomeTabela) = ?");
    $q->execute([$tabela]);
    $n = $q->fetchColumn();
    if ($n === false) {
        $pdo->prepare("INSERT INTO Sequenciais (Seq_NomeTabela, Seq_Numero)
            VALUES (?, 1)")->execute([$tabela]);
        return 1;
    }
    $pdo->prepare("UPDATE Sequenciais SET Seq_Numero = Seq_Numero + 1
        WHERE RTRIM(Seq_NomeTabela) = ?")->execute([$tabela]);
    return (int) $n + 1;
}

/** spGeraSequenciaRange: contador por range (ex.: AR por centro). */
function rarg_seq_range(PDO $pdo, string $tabela, string $range): int
{
    if (rarg_proc_ok($pdo, 'spGeraSequenciaRange')) {
        $r = $pdo->query("DECLARE @n INT; EXEC dbo.spGeraSequenciaRange "
            . $pdo->quote($tabela) . ", " . $pdo->quote($range)
            . ", @n OUTPUT; SELECT @n");
        return (int) $r->fetchColumn();
    }
    $q = $pdo->prepare("SELECT Seq_Numero FROM SequenciaisRange WITH (UPDLOCK, HOLDLOCK)
        WHERE RTRIM(Seq_NomeTabela) = ? AND RTRIM(Seq_Range) = ?");
    $q->execute([$tabela, $range]);
    $n = $q->fetchColumn();
    if ($n === false) {
        $pdo->prepare("INSERT INTO SequenciaisRange
            (Seq_NomeTabela, Seq_Range, Seq_Numero) VALUES (?, ?, 1)")
            ->execute([$tabela, $range]);
        return 1;
    }
    $pdo->prepare("UPDATE SequenciaisRange SET Seq_Numero = Seq_Numero + 1
        WHERE RTRIM(Seq_NomeTabela) = ? AND RTRIM(Seq_Range) = ?")
        ->execute([$tabela, $range]);
    return (int) $n + 1;
}

/** spGeraSequenciaRangeEx: consome primeiro numeros liberados
 *  (SequenciaisRangeLiberados), senao o range normal. */
function rarg_seq_range_ex(PDO $pdo, string $tabela, string $range): int
{
    // real: numero liberado so volta a valer se > 1 (1 nunca reutiliza)
    if (rarg_proc_ok($pdo, 'spGeraSequenciaRangeEx')) {
        $r = $pdo->query("DECLARE @n INT; EXEC dbo.spGeraSequenciaRangeEx "
            . $pdo->quote($tabela) . ", " . $pdo->quote($range)
            . ", @n OUTPUT; SELECT @n");
        return (int) $r->fetchColumn();
    }
    $q = $pdo->prepare("SELECT TOP 1 Seq_Numero FROM SequenciaisRangeLiberados
        WITH (UPDLOCK, HOLDLOCK)
        WHERE RTRIM(Seq_NomeTabela) = ? AND RTRIM(Seq_Range) = ?
          AND Seq_Numero > 1
        ORDER BY Seq_Numero");
    $q->execute([$tabela, $range]);
    $n = $q->fetchColumn();
    if ($n !== false) {
        $pdo->prepare("DELETE FROM SequenciaisRangeLiberados
            WHERE RTRIM(Seq_NomeTabela) = ? AND RTRIM(Seq_Range) = ?
              AND Seq_Numero = ?")->execute([$tabela, $range, (int) $n]);
        return (int) $n;
    }
    return rarg_seq_range($pdo, $tabela, $range);
}

/** Procs liberadas do ERP so podem rodar pelo nosso sistema e SOMENTE
 *  nestas bases (regra do usuario, 2026-12-09): gestao + treinos.
 *  Em qualquer outra base (producao ou futura) recusamos a proc real. */
const RARG_BASES_PROCS = ['CGGestao', 'dbTREINO_CV', 'dbTREINO_MGA'];

/** A base conectada tem GRANT EXECUTE na proc E e uma base liberada?
 *  (cache por conexao). Sem isso cai no port PHP equivalente. */
function rarg_proc_ok(PDO $pdo, string $proc): bool
{
    static $ok = [];
    $k = spl_object_id($pdo) . '|' . $proc;
    if (!array_key_exists($k, $ok)) {
        $ok[$k] = in_array($pdo->query('SELECT DB_NAME()')->fetchColumn(),
                RARG_BASES_PROCS, true)
            && (int) $pdo->query(
                "SELECT HAS_PERMS_BY_NAME('dbo.$proc','OBJECT','EXECUTE')")
                ->fetchColumn() === 1;
    }
    return $ok[$k];
}

/** INSERT generico a partir de mapa coluna=>valor. Em erro de
 *  truncamento, re-lanca identificando a(s) coluna(s) excedida(s). */
function rarg_insert(PDO $pdo, string $tabela, array $map): void
{
    $cols = implode(',', array_keys($map));
    $ph = implode(',', array_fill(0, count($map), '?'));
    try {
        $pdo->prepare("INSERT INTO {$tabela} ({$cols}) VALUES ({$ph})")
            ->execute(array_values($map));
    } catch (Throwable $t) {
        if (!str_contains($t->getMessage(), 'truncated')) { throw $t; }
        $lim = $pdo->query("SELECT COLUMN_NAME, CHARACTER_MAXIMUM_LENGTH
            FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = '"
            . addslashes($tabela) . "'")->fetchAll(PDO::FETCH_KEY_PAIR);
        $est = [];
        foreach ($map as $c => $v) {
            $m = (int) ($lim[$c] ?? -1);
            if ($m > 0 && is_string($v) && strlen($v) > $m) {
                $est[] = "$c (" . strlen($v) . " > $m)";
            }
        }
        throw new RuntimeException("[AR-505] $tabela: " . ($est
            ? 'campo(s) excedido(s): ' . implode(', ', $est)
            : 'dado excedeu o tamanho de coluna'), 0, $t);
    }
}

/** Ultima classificacao usada para o insumo (fallback do assunto). */
function rarg_assunto_insumo(PDO $pdo, int $insumo): array
{
    $q = $pdo->prepare("SELECT TOP 1 Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod
        FROM Documento_de_Entrada_Item
        WHERE Insumo_Cod = ? AND Assunto_Cod IS NOT NULL
        ORDER BY Ent_Numero DESC");
    $q->execute([$insumo]);
    $r = $q->fetch(PDO::FETCH_ASSOC);
    return $r ?: ['Assunto_Origem' => 'SUP', 'Assunto_Cod' => null,
                  'GO_Cod' => null, 'SubGO_Cod' => null];
}

/** Nop_Cod padrao: ultimo usado em docs do mesmo tipo; fallback '19901'. */
function rarg_nop_padrao(PDO $pdo, string $tipo): string
{
    $q = $pdo->prepare("SELECT TOP 1 Nop_Cod FROM Documento_de_Entrada
        WHERE EntDocTipo_Cod = ? AND RTRIM(Nop_Cod) <> ''
        ORDER BY Ent_Numero DESC");
    $q->execute([$tipo]);
    $n = trim((string) $q->fetchColumn());
    return $n !== '' ? substr($n, 0, 5) : '19901';
}

/** Credor do ISS retido = prefeitura do municipio de prestacao.
 *  $munCod pode ser IBGE (XML) ou Municipio_Cod do ERP (pedido). */
function rarg_credor_iss(PDO $pdo, ?string $munCod): string
{
    if ($munCod) {
        $q = $pdo->prepare("SELECT TOP 1 Cre_Cod FROM Municipios
            WHERE Municipio_CodigoContribuinte = ? OR Municipio_Cod = ?
            ORDER BY CASE WHEN Municipio_CodigoContribuinte = ? THEN 0 ELSE 1 END");
        $q->execute([$munCod, $munCod, $munCod]);
        $c = $q->fetchColumn();
        if ($c) { return (string) $c; }
    }
    return '000005';
}

/** Port de spGeraNaturezaDocumentodeEntrada. */
function rarg_natureza(PDO $pdo, int $ent, string $extra = ''): void
{
    if ($extra === '' && rarg_proc_ok($pdo, 'spGeraNaturezaDocumentodeEntrada')) {
        $pdo->exec("EXEC dbo.spGeraNaturezaDocumentodeEntrada $ent");
        return;
    }
    $pdo->prepare("UPDATE Documento_de_Entrada SET Ent_Natureza =
        RTRIM(?) + RTRIM(EntDocTipo_Cod) + ' ' + RTRIM(Ent_DocNumero)
        + ' ' + RTRIM(Ent_DocSerie) + ' (' + RTRIM(Cre_Cod) + ')'
        WHERE Ent_Numero = ?")->execute([$extra, $ent]);
}

/** Port de spGeraClaTitulos_a_Pagar + FatDir: replica a classificacao
 *  dos itens do documento para os titulos (rateado pelo valor). */
function rarg_cla_titulos(PDO $pdo, int $ent): void
{
    // regeracao: limpa a classificacao anterior (idem. quando a 'E' da
    // baixa de previsao roda no doc da previsao ja classificado)
    $pdo->prepare("DELETE c FROM Titulos_a_Pagar_Classificacao c
        JOIN Titulos_a_Pagar t ON t.TitaPag_Numero = c.TitaPag_Numero
        WHERE t.Ent_Numero = ?")->execute([$ent]);
    $pdo->prepare("DELETE c FROM Titulos_a_Pagar_Cla_FatDir c
        JOIN Titulos_a_Pagar t ON t.TitaPag_Numero = c.TitaPag_Numero
        WHERE t.Ent_Numero = ?")->execute([$ent]);
    $pdo->prepare("DELETE FROM Documento_de_Entrada_Item_Cla_FatDir
        WHERE Ent_Numero = ?")->execute([$ent]);
    if (rarg_proc_ok($pdo, 'spGeraClaTitulos_a_Pagar')
            && rarg_proc_ok($pdo, 'spGeraDocumento_de_Entrada_Item_Cla_FatDir')
            && rarg_proc_ok($pdo, 'spGeraTitulos_a_Pagar_Cla_FatDir')) {
        $pdo->exec("EXEC dbo.spGeraClaTitulos_a_Pagar $ent, NULL");
        $pdo->exec("EXEC dbo.spGeraTitulos_a_Pagar_Cla_FatDir $ent");
        $pdo->exec("EXEC dbo.spGeraDocumento_de_Entrada_Item_Cla_FatDir $ent");
        return;
    }
    $pdo->prepare("INSERT INTO Titulos_a_Pagar_Classificacao
        (TitaPag_Numero, Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod,
         TitaPagCla_Valor, Empresa_Cod, Filial_Cod, Centro_Cod, TitaPagCla_DC)
        SELECT t.TitaPag_Numero, i.Assunto_Origem, i.Assunto_Cod,
               i.GO_Cod, i.SubGO_Cod,
               t.TitaPag_Valor * i.EntItem_TotalItem
                 / NULLIF(d.Ent_DocValor, 0),
               d.Empresa_Cod, d.Filial_Cod, d.Centro_Cod, 'D'
        FROM Titulos_a_Pagar t
        JOIN Documento_de_Entrada d ON d.Ent_Numero = t.Ent_Numero
        JOIN Documento_de_Entrada_Item i ON i.Ent_Numero = d.Ent_Numero
        WHERE t.Ent_Numero = ?")->execute([$ent]);
    $pdo->prepare("INSERT INTO Titulos_a_Pagar_Cla_FatDir
        (TitaPag_Numero, Empresa_Cod, Filial_Cod, Centro_Cod,
         Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod,
         TitaPagCla_DC, TitaPagCla_Valor)
        SELECT t.TitaPag_Numero, d.Empresa_Cod, d.Filial_Cod, d.Centro_Cod,
               i.Assunto_Origem, i.Assunto_Cod, i.GO_Cod, i.SubGO_Cod,
               'D', t.TitaPag_Valor * i.EntItem_TotalItem
                 / NULLIF(d.Ent_DocValor, 0)
        FROM Titulos_a_Pagar t
        JOIN Documento_de_Entrada d ON d.Ent_Numero = t.Ent_Numero
        JOIN Documento_de_Entrada_Item i ON i.Ent_Numero = d.Ent_Numero
        WHERE t.Ent_Numero = ?")->execute([$ent]);
    $pdo->prepare("INSERT INTO Documento_de_Entrada_Item_Cla_FatDir
        (Ent_Numero, EntItem_Numero, Insumo_Cod, Empresa_Cod, Filial_Cod,
         Centro_Cod, Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod, Valor)
        SELECT i.Ent_Numero, i.EntItem_Numero, i.Insumo_Cod,
               d.Empresa_Cod, d.Filial_Cod, d.Centro_Cod,
               i.Assunto_Origem, i.Assunto_Cod, i.GO_Cod, i.SubGO_Cod,
               i.EntItem_TotalItem
        FROM Documento_de_Entrada_Item i
        JOIN Documento_de_Entrada d ON d.Ent_Numero = i.Ent_Numero
        WHERE i.Ent_Numero = ?")->execute([$ent]);
}

/** Documento OE/DAM do ISS retido (trace 577-591 + seqs). Devolve
 *  o Ent_Numero do doc OE para ligar no doc principal. */
function rarg_doc_iss(PDO $pdo, array $c): int
{
    [$emp, $fil, $cen] = [$c['emp'], $c['fil'], $c['cen']];
    $creIss = rarg_credor_iss($pdo, $c['iss_mun']);
    $titIss = rarg_seq($pdo, 'TITULOSAPAGAR');
    $fichaIss = rarg_seq_range_ex($pdo, 'FICHAFINANCEIRA', $emp);
    $entIss = rarg_seq($pdo, 'DOCUMENTODEENTRADA');
    $iss = $c['iss_valor'];
    $docRef = trim("{$c['tipo']} {$c['docnum']}") . "({$c['cre']})";

    rarg_insert($pdo, 'Titulos_a_Pagar', [
        'TitaPag_Numero' => $titIss, 'Cre_Cod' => $creIss,
        'TitaPag_DataEmissao' => $c['docdata'], 'TitaPag_Valor' => $iss,
        'TitaPag_Acrescimos' => 0, 'TitaPag_Descontos' => 0,
        'TitaPag_DescontoAdiantamento' => 0, 'Ent_Numero' => $entIss,
        'TitaPag_DataVencimento' => $c['iss_venc'],
        'TitaPag_ParNumero' => '001', 'TitaPag_SParNumero' => '',
        'TitaPag_NatPag' => 'c', 'TitaPag_Situacao' => 'A',
        'TitaPag_DocNumero' => $docRef, 'EspTit_Cod' => 'TI',
        'TitaPag_DataEntrada' => $c['entrada'],
        'TitaPag_DataVencimentoOrig' => $c['iss_venc'],
        'TitaPag_ValorOrig' => $iss, 'TitaPagMae_Numero' => $titIss,
        'TitaPag_DiasProrrogados' => 0, 'TitaPag_TaxaJurosMes' => 0,
        'EntDocTipo_Cod' => 'DAM', 'Empresa_Cod' => $emp,
        'TitaPag_EncargosFin' => 0, 'TitaPag_TotalPago' => 0,
        'TitaPag_Multa' => 0, 'TitaPag_TaxaMulta' => 0,
    ]);

    rarg_insert($pdo, 'Documento_de_Entrada', [
        'Ent_Numero' => $entIss, 'Ent_Item' => '01',
        'Empresa_Cod' => $emp, 'Filial_Cod' => $fil, 'Centro_Cod' => $cen,
        'Cre_Cod' => $creIss, 'EntDocTipo_Cod' => 'DAM',
        'Ent_DocNumero' => $c['docnum'], 'Ent_DocSerie' => '',
        'Ent_DocData' => $c['docdata'], 'Ent_DocValor' => $iss,
        'Ent_DocValorRp' => 0, 'Ent_DataEntrada' => $c['entrada'],
        'Nop_Cod' => '', 'Ent_BaseICMS' => 0, 'Ent_ValorICMS' => 0,
        'Ent_BaseICMSSubs' => 0, 'Ent_ValorICMSSubs' => 0,
        'Ent_ValorIPI' => 0, 'Ent_BaseISS' => 0, 'Ent_ValorISS' => 0,
        'Ent_ValorINSS' => 0, 'Ent_ValorIRRF' => 0,
        'Ent_ValorAcrescimos' => 0, 'Ent_ValorRetencao' => 0,
        'Ent_ValorDescontos' => 0, 'Ent_ValorLetraPatrimonial' => 0,
        'Ent_Tipo' => 'OE', 'Ficha_Numero' => (string) $fichaIss,
        'MovFinNatureza_Cod' => 'IP', 'Ent_Rp' => 'N',
        'Ent_ValorDivergencia' => 0, 'Ent_DocValor_BaseRateio' => $iss,
        'Ent_Observacao' => null,
        'Ent_Natureza' => substr("Encargos retidos de terceiros: ISS ref. {$c['tipo']} {$c['docnum']}: {$c['emit_nome']}", 0, 100),
        'Ent_DocNumero_COMPL' => substr("ISS {$c['tipo']} {$c['docnum']} {$c['docserie']} ({$c['cre']})", 0, 50),
        'Ent_ValorSS' => 0, 'Ent_TpTributacaoAROECod' => 0,
        'Ent_INSS_Recolhimento' => 'A', 'Ent_SS_Recolhimento' => 'A',
        'Ent_ISS_Recolhimento' => 'A', 'Ent_IRRF_Recolhimento' => 'A',
        'Ent_PIS_Recolhimento' => 'A', 'Ent_COFINS_Recolhimento' => 'A',
        'Ent_CSSL_Recolhimento' => 'A',
    ]);

    rarg_insert($pdo, 'Documento_de_Entrada_Item', [
        'Ent_Numero' => $entIss, 'EntItem_Numero' => 1,
        'EntItem_Item' => '01',
        'EntItem_Especificacao' => substr("ISS ref. {$c['tipo']} {$c['docnum']}: {$c['emit_nome']}", 0, 69),
        'EntItem_QuantidadeRecebida' => 1, 'EntItem_Quantidade' => 1,
        'EntItem_PrecoUnitario' => $iss, 'EntItem_TotalItem' => $iss,
        'EntItem_TotalItemRp' => 0, 'EntItem_AliqIPI' => 0,
        'EntItem_ValorIPI' => 0, 'EntItem_TotalItemComIPI' => $iss,
        'EntItem_ValorAcrescimos_Rat' => 0, 'EntItem_ValorDescontos_Rat' => 0,
        'Assunto_Origem' => 'SUP', 'Assunto_Cod' => '12',
        'GO_Cod' => '1202', 'SubGO_Cod' => '000001',
        'EntItem_TotalItem_BaseRateio' => $iss,
    ]);

    rarg_insert($pdo, 'Documento_de_Entrada_Item_Apl', [
        'Ent_Numero' => $entIss, 'EntItem_Numero' => 1,
        'EntItemApl_Item' => '001', 'Empresa_Cod' => $emp,
        'Filial_Cod' => $fil, 'Centro_Cod' => $cen,
        'EntItemApl_Percentual' => 100, 'EntItemApl_Valor' => $iss,
    ]);

    rarg_cla_titulos($pdo, $entIss);
    rarg_natureza($pdo, $entIss, 'ISS ');
    return $entIss;
}

/** Template das 188 colunas do Documento_de_Entrada, na ordem do
 *  trace. Valores variaveis sao puxados de $c. */
function rarg_doc_map(array $c): array
{
    return [
        'Ent_Numero' => $c['ent'], 'Ent_Item' => '01',
        'AR_Numero' => $c['ar'], 'Cre_Cod' => $c['cre'],
        'EntDocTipo_Cod' => $c['tipo'], 'Ent_DocNumero' => $c['docnum'],
        'Ent_DocSerie' => $c['docserie'], 'Ent_DocData' => $c['docdata'],
        'Ent_DocUFOrigem' => $c['uf'], 'Ent_DocValor' => $c['valor'],
        'Ent_DataEntrada' => $c['entrada'], 'Nop_Cod' => $c['nop'],
        'Ent_DocCTR' => 'C',
        'Ent_BaseICMS' => $c['icms_base'] ?? 0,
        'Ent_ValorICMS' => $c['icms_valor'] ?? 0,
        'Ent_BaseICMSSubs' => $c['st_base'] ?? 0,
        'Ent_ValorICMSSubs' => $c['st_valor'] ?? 0,
        'Ent_BasePercISS' => $c['iss_perc'] ?? 0,
        'Ent_BaseISS' => $c['iss_base'] ?? 0,
        'Ent_AliqISS' => $c['iss_aliq'] ?? 0,
        'Ent_ValorISS' => $c['iss_valor'] ?? 0,
        'Ent_ValorIPI' => $c['ipi_valor'] ?? 0,
        'Ent_BasePercINSS' => 0, 'Ent_BaseINSS' => 0, 'Ent_AliqINSS' => 0,
        'Ent_CalcINSS' => 0, 'Ent_MinINSS' => 0, 'Ent_ValorINSS' => 0,
        'Ent_BasePercIRRF' => 0, 'Ent_BaseIRRF' => 0, 'Ent_AliqIRRF' => 0,
        'Ent_CalcIRRF' => 0, 'Ent_MinIRRF' => 0, 'Ent_ValorIRRF' => 0,
        'Ent_ValorAcrescimos' => 0, 'Ent_ValorRetencao' => $c['retencao'] ?? 0,
        'Ent_ValorDescontos' => $c['descontos'] ?? 0,
        'Empresa_Cod' => $c['emp'], 'Ent_TipoTransporte' => 'N',
        'Ent_Numero_ConhecimentoFrete' => -1,
        'Filial_Cod' => $c['fil'], 'Centro_Cod' => $c['cen'],
        'Ent_Numero_CTR' => null, 'Ent_ValorLetraPatrimonial' => 0,
        'Ent_ISS_Recolhimento' => ($c['iss_valor'] ?? 0) > 0 ? 'R' : 'A',
        'Ent_INSS_Recolhimento' => 'A', 'Ent_IRRF_Recolhimento' => 'A',
        'Ent_Tipo' => 'SM', 'PrevPag_Numero' => null, 'SP_Numero' => null,
        'Ficha_Numero' => $c['ficha'], 'MovFinNatureza_Cod' => 'SM',
        'Ent_ValorDivergencia' => $c['divergencia'] ?? 0,
        'Entrada_Numero' => null,
        'Empresa_Cod_OrigTransf' => null, 'Filial_Cod_OrigTransf' => null,
        'Centro_Cod_OrigTransf' => null, 'Ent_SRemessaSituacao' => null,
        'Ent_DocValorRp' => 0, 'Ent_DocValor_BaseRateio' => $c['valor'],
        'Ent_ParcelasAlteradas' => 'S', 'Ent_ValorDivergenciaCTB' => 0,
        'Ent_BasePercPIS' => 0, 'Ent_BasePIS' => 0, 'Ent_AliqPIS' => 0,
        'Ent_CalcPIS' => 0, 'Ent_MinPIS' => 0, 'Ent_ValorPIS' => 0,
        'Ent_PIS_Recolhimento' => 'A',
        'Ent_BasePercCOFINS' => 0, 'Ent_BaseCOFINS' => 0, 'Ent_AliqCOFINS' => 0,
        'Ent_CalcCOFINS' => 0, 'Ent_MinCOFINS' => 0, 'Ent_ValorCOFINS' => 0,
        'Ent_COFINS_Recolhimento' => 'A',
        'Ent_BasePercCSSL' => 0, 'Ent_BaseCSSL' => 0, 'Ent_AliqCSSL' => 0,
        'Ent_CalcCSSL' => 0, 'Ent_MinCSSL' => 0, 'Ent_ValorCSSL' => 0,
        'Ent_CSSL_Recolhimento' => 'A',
        'Ent_DescontoProduto' => 0, 'Ent_AcrescimoProduto' => 0,
        'Ent_AliqSS' => 0, 'Ent_BasePercSS' => 0, 'Ent_BaseSS' => 0,
        'Ent_ValorSS' => 0, 'Ent_SS_Recolhimento' => 'A',
        'Ent_Numero_SS' => null,
        'Ent_MedicaoRetencao' => 0, 'Ent_MedicaoRetencaoSobre' => 'ME',
        'Ent_MedicaoDesconto' => 0, 'Ent_MedicaoReajuste' => 0,
        'Ent_Numero_ISS' => $c['ent_iss'] ?? null,
        'Ent_Numero_INSS' => 0, 'Ent_Numero_PIS' => 0,
        'Ent_Numero_COFINS' => 0, 'Ent_Numero_CSLL' => 0,
        'Ent_Numero_IRRF' => 0,
        'Ent_Conforme' => 'N', 'Ent_ListaItensAvaliacao' => null,
        'Ent_ApontaItensAvaliacao' => null,
        'Ent_PontuacaoAvaliacao' => $c['pontuacao'] ?? 10,
        'AcaoCorr01' => null, 'AcaoCorr02' => null, 'AcaoCorr03' => null,
        'AcaoCorr04' => null, 'AcaoCorr05' => null, 'AcaoCorr06' => null,
        'Ent_DataRegistro' => date('Y-m-d H:i:s'),
        'Ent_MaterialFornecido' => 0, 'Ent_MaterialFornecido_C' => 0,
        'Ent_MaterialFornecido_A' => 0, 'Ent_MedicaoReajuste_C' => 0,
        'Ent_MedicaoReajuste_A' => 0, 'Ent_MedicaoDesconto_C' => 0,
        'Ent_MedicaoDesconto_A' => 0, 'Ent_MedicaoRetencao_C' => 0,
        'Ent_MedicaoRetencao_A' => 0, 'Cre_Cod_Ped' => '',
        'Classificacao_IRRF' => null, 'Ent_DocNumero_COMPL' => null,
        'PreMovFin_CreditoNumero' => null, 'MovFin_CreditoNumero' => null,
        'Usuario_Instrucao' => null, 'Instrucao_Data' => null,
        'Instrucao_Cod' => '', 'Audit_UserName' => null,
        'Audit_LastChange' => null, 'PreMovFin_DebitoNumero' => null,
        'MovFin_DebitoNumero' => null, 'SRem_POST_ANT' => null,
        'SREm_Ent_Numero_MaeAnt' => null, 'SRem_Ent_Docume_MaeAnt' => null,
        'CExec_Numero' => null, 'Ent_ValorICMSDAliq' => 0,
        'Ent_TpTributacaoAROECod' => null,
        'Ent_ISS_Municipio_Cod' => $c['iss_mun'] ?? null,
        'Audit_Insert_UserName' => $c['usuario'],
        'Audit_Insert_Date' => date('Y-m-d H:i:s'),
        // chave so em NF-e (trace: NFS-e deixa Sped_CHV_NFE NULL);
        // CHV_NFE_CV = ultimos 10 digitos da chave
        'Sped_CHV_NFE' => $c['tipo'] === 'NF-e' ? ($c['chave'] ?? null) : null,
        'Ent_XML' => $c['xml'] ?? null,
        'CHV_NFE_CV' => $c['tipo'] === 'NF-e' && $c['chave']
            ? substr($c['chave'], -10) : '',
        'Sefaz_CNPJ' => null, 'EntAval_Versao' => '',
        'Ent_CartaoCredito' => '', 'Ent_UtilizaCartao' => 'N',
        'ReInf_Retencao_Agregada' => null, 'ReInf_CodNatRend_Agragada' => null,
        'ReInf_CodNatRend_IRRF' => null, 'ReInf_CodNatRend_PIS' => null,
        'ReInf_CodNatRend_COFINS' => null, 'ReInf_CodNatRend_CSLL' => null,
        'Codigo_de_Receita' => null, 'Codigo_de_Receita_PIS' => null,
        'Codigo_de_Receita_COFINS' => null, 'Codigo_de_Receita_CSLL' => null,
        'Codigo_de_Receita_Agragada' => null, 'inf_adicionais' => null,
        'Imp_Xml_Itens_Automatica' => null, 'Ent_RendimentoPF' => null,
        'Ent_DeducaoIRRF' => 0, 'DCTF_Tributo' => null,
        'DCTF_Codigo_de_Receita' => null, 'Ent_ValorRetAntMes' => 0,
        'importacao_xml' => ($c['xml'] ?? null) !== null ? 1 : 0,
        'imp_xml_sem_certificado' => ($c['xml_fonte'] ?? '') === 'meudanfe' ? 1 : 0,
        'UFPrestacao' => $c['uf_prest'] ?? null,
        'MunicipioPrestacao' => $c['mun_prest'] ?? null,
        'CodigoLocalPrestacao' => $c['cod_local_prest'] ?? null,
        'Ent_IBS_CBS_BaseCalculo' => null, 'Ent_IBS_UF_VALOR' => null,
        'Ent_IBS_MU_VALOR' => null, 'Ent_CBS_VALOR' => null,
        'Ent_IBS_UF_ValorApropriado' => null,
        'Ent_IBS_MU_ValorApropriado' => null,
        'Ent_CBS_ValorApropriado' => null,
        'Obra_Numero' => $c['obra'] ?? 0,
        'Ent_CNPJ_Adquirente' => $c['cnpj_adq'] ?? null,
        'Municipio_Cod_Credor' => $c['cre_mun'] ?? null,
        'UF_Sigla_Credor' => $c['cre_uf'] ?? null,
        'Ent_IRRF_PF_Memoria' => null,
        'Ent_RendimentoTribPF' => $c['valor'],
        'Ent_Aux_IBS_CBS_CST' => null,
        'Ent_Aux_IBS_CBS_CCLASSSTRIB' => null,
        'Ent_Aux_COD_NCM' => null,
    ];
}

/** Template das 135 colunas do Documento_de_Entrada_Item (ordem do
 *  trace). $it = dados do item; $c = contexto do documento. */
function rarg_item_map(array $it, array $c): array
{
    $q = $it['qtd']; $pu = $it['preco']; $tot = $it['total'];
    $ipiA = $it['ipi_aliq'] ?? 0; $ipiV = $it['ipi_valor'] ?? 0;
    $totIpi = $tot + $ipiV;
    return [
        'Ent_Numero' => $c['ent'], 'EntItem_Numero' => $it['entitem_num'],
        'EntItem_Item' => $it['item'], 'Pedido_Numero' => $it['ped_num'],
        'PedItem_Numero' => $it['peditem_num'],
        'Solic_Numero' => $it['solic'], 'SolicItem_Numero' => $it['solic_item'],
        'Insumo_Cod' => $it['insumo'], 'EntItem_Quantidade' => $q,
        'EntItem_PrecoUnitario' => $pu, 'EntItem_TotalItem' => $tot,
        'EntItem_AliqIPI' => $ipiA, 'EntItem_ValorIPI' => $ipiV,
        'EntItem_ValorAcrescimos_Rat' => 0, 'EntItem_ValorDescontos_Rat' => 0,
        'Assunto_Origem' => $it['ass_o'], 'Assunto_Cod' => $it['ass_c'],
        'GO_Cod' => $it['go'], 'SubGO_Cod' => $it['subgo'],
        'EntItem_Especificacao' => $it['espec'],
        'EntItem_Unidade' => $it['unid'],
        'EntItem_TotalItemcomIPI' => $totIpi, 'EntItem_Frete_Rat' => 0,
        'EntItem_PrecoFrete' => 0, 'EntItem_QuantidadeRecebida' => $q,
        'Contrato_Numero' => null, 'Medicao_Numero' => null,
        'BFF_Documento' => null, 'BFF_DataDoc' => null,
        'EntItem_PrecoUnitario_E' => $pu, 'EntItem_TotalItem_E' => $tot,
        'EntItem_AliqIPI_E' => $ipiA, 'EntItem_ValorIPI_E' => $ipiV,
        'EntItem_TotalItemcomIPI_E' => $totIpi,
        'EntItem_ValorDivergencia' => $it['diverg'] ?? 0,
        'EntItem_DivergenciaFrete' => 0,
        'Entrada_Numero' => null, 'EntradaItem_Numero' => null,
        'EntItem_AplicacaoDireta' => null, 'EntItem_ISS' => null,
        'EntItem_PIS_COFINS' => null, 'SRem_Ent_Numero' => null,
        'EntItem_TotalItemRp' => 0, 'EntItem_TotalItem_BaseRateio' => $tot,
        'EntItem_PrecoUnitario_Ped' => $it['preco_ped'] ?? $pu,
        'EntItem_TotalItem_Ped' => $it['total_ped'] ?? $tot,
        'EntItem_AliqIPI_Ped' => $ipiA, 'EntItem_ValorIPI_Ped' => $ipiV,
        'EntItem_TotalItemcomIPI_Ped' => ($it['total_ped'] ?? $tot) + $ipiV,
        'EntItem_DivergenciaCTB_Rat' => 0,
        'EntItem_TotalItem_Final' => $tot,
        'EntItem_PrecoUnitario_Final' => $pu,
        'EntItem_ZeraPrevisao' => 'N', 'EntItem_DescontoProduto' => 0,
        'EntItem_AcrescimoProduto' => 0, 'EntItem_TotalItemProduto' => $tot,
        'EntItem_MedReajuste_Rat' => 0, 'EntItem_MaterialFornecido_Rat' => 0,
        'EntItem_MedReajuste_Rat_A' => 0, 'EntItem_MatFornecido_Rat_A' => 0,
        'EntItem_MedDesconto_Rat' => 0, 'EntItem_MedRetencao_Rat' => 0,
        'EntItem_MedDesconto_Rat_A' => 0, 'EntItem_MedRetencao_Rat_A' => 0,
        'EntItem_TotalItemProduto_C' => $tot,
        'EntItem_TotalItemProduto_A' => 0,
        'EntItem_TotalItemProdutoDig' => $tot,
        'CExecMed_Numero' => null, 'SubInsumo_Cod' => $it['subinsumo'] ?? 0,
        'RemInd_Numero' => null, 'RemIndItem_Numero' => null,
        'EntItem_AI' => 'N', 'EntItem_TIC' => null, 'sped_cfop' => null,
        'EntItem_BasePercINSS' => null, 'EntItem_BaseINSS' => null,
        'EntItem_AliqINSS' => null, 'EntItem_ValorINSS' => null,
        'EntItem_BasePercISS' => null, 'EntItem_BaseISS' => null,
        'EntItem_AliqISS' => null, 'EntItem_ValorISS' => null,
        'EntItem_BasePercIRRF' => null, 'EntItem_BaseIRRF' => null,
        'EntItem_AliqIRRF' => null, 'EntItem_DeducIRRF' => null,
        'EntItem_ValorIRRF' => null, 'EntItem_BasePercPIS' => null,
        'EntItem_BasePIS' => null, 'EntItem_AliqPIS' => null,
        'EntItem_ValorPIS' => null, 'EntItem_BasePercCOFINS' => null,
        'EntItem_BaseCOFINS' => null, 'EntItem_AliqCOFINS' => null,
        'EntItem_ValorCOFINS' => null, 'EntItem_BasePercCSSL' => null,
        'EntItem_BaseCSSL' => null, 'EntItem_AliqCSSL' => null,
        'EntItem_ValorCSSL' => null, 'EntItem_orig' => null,
        'EntItem_CST' => null, 'EntItem_modBC' => null,
        'EntItem_BasePercICMS' => null, 'EntItem_BaseICMS' => null,
        'EntItem_AliqICMS' => null, 'EntItem_ValorICMS' => null,
        'EntItem_BaseICMS_DA' => null, 'EntItem_Aliq_DA' => null,
        'EntItem_ValorICMSDAliq' => null, 'EntItem_BaseICMS_FCP' => null,
        'EntItem_Aliq_FCP' => null, 'EntItem_ValorICMS_FCP' => null,
        'EntItem_modBCST' => null, 'EntItem_pMVAST' => null,
        'EntItem_pRedBCST' => null, 'EntItem_BaseICMSSubs' => null,
        'EntItem_AliqICMSSubs' => null, 'EntItem_ValorICMSSubs' => null,
        'EntItem_BaseICMS_DASubs' => null, 'EntItem_Aliq_DASubs' => null,
        'EntItem_ValorICMSDAliqSubs' => null,
        'EntItem_BaseICMS_FCPSubs' => null, 'EntItem_Aliq_FCPSubs' => null,
        'EntItem_ValorICMS_FCPSubs' => null,
        'COD_NCM' => $it['ncm'] ?? null,
        'Insumo_IBS_CBS_CST' => null, 'Insumo_IBS_CBS_CCLASSSTRIB' => null,
        'EntItem_IBS_CBS_BaseCalculo' => null, 'EntItem_IBS_UF_VALOR' => null,
        'EntItem_IBS_MU_VALOR' => null, 'EntItem_CBS_VALOR' => null,
        'EntItem_IBS_UF_ValorApropriado' => null,
        'EntItem_IBS_MU_ValorApropriado' => null,
        'EntItem_CBS_ValorApropriado' => null,
        'COD_NCM_Cadastro' => $it['ncm'] ?? null,
    ];
}

/** Titulo a pagar (35 cols, ordem do trace) por parcela. */
function rarg_titulo_map(array $p, array $c): array
{
    return [
        'TitaPag_Numero' => $p['num'], 'Cre_Cod' => $c['cre'],
        'EspTit_Cod' => $c['esptit'], 'TitaPag_Valor' => $p['valor'],
        'TitaPag_Acrescimos' => 0, 'TitaPag_Descontos' => 0,
        'TitaPag_DescontoAdiantamento' => 0, 'Ent_Numero' => $c['ent'],
        'TitaPag_DataVencimento' => $p['venc'],
        'TitaPag_ParNumero' => $p['par'], 'TitaPag_SParNumero' => ' ',
        'TitaPag_NatPag' => 'c', 'TitaPag_DocNumero' => $p['par'],
        'AgenteFinanceiroTipo_Cod' => null, 'AgenteFinanceiro_Cod' => null,
        'TitaPag_Situacao' => 'A', 'Pag_Numero' => null,
        'TitaPag_DataEmissao' => $c['docdata'],
        'TitaPag_DataEntrada' => $c['entrada'],
        'TitaPag_DataVencimentoOrig' => $p['venc'],
        'TitaPagMae_Numero' => $p['num'], 'TitaPag_ValorOrig' => $p['valor'],
        'TitaPag_DiasProrrogados' => 0, 'TitaPag_TaxaJurosMes' => 0,
        'EntDocTipo_Cod' => $c['tipo'], 'Empresa_Cod' => $c['emp'],
        'TitaPag_EncargosFin' => 0, 'TitaPag_TotalPago' => 0,
        'TitaPag_TaxaMulta' => 0, 'TitaPag_Multa' => 0,
        'TitaPag_Local_AgeTes' => null, 'TitaPag_CartaoCredito' => null,
        'TitaPag_PagDocTipo' => null, 'Instrucao_Cod' => null,
        'TitaPag_CodigoBarras' => null,
    ];
}

/** Itens de avaliacao — lidos de AR_ItensAvaliacao pela flag
 *  (S=servico/NFS-e, M=material/NF-e). O item de grupo (tiporecord='G')
 *  leva o texto de obs (' OBSERVAÇÃO' no trace) e pontuacao NULL;
 *  cada criterio recebe nota 10 (default = todos marcados). */
/** Port de spProcBaixaPrevisaoPedido: baixa da previsao do pedido.
 *  A previsao do pedido (Previsao_de_Pedidos -> Ent_Numero_PREV) gera
 *  titulos "a vista" que a NF real vai quitando: para cada item, o
 *  total (comIPI+Rp) consome os titulos abertos da previsao por ordem
 *  de vencimento ('L' = liquidado, desconto parcial = valor restante).
 *  'E' desfaz a baixa do item (exclusao/re-processamento); 'I' aplica.
 *  Pedidos sem previsao: cursor vazio -> no-op, como no ERP. */
function rarg_baixa_previsao(PDO $pdo, int $ped, string $op,
        int $ent, int $item): void
{
    if (rarg_proc_ok($pdo, 'spProcBaixaPrevisaoPedido')) {
        $pdo->exec("EXEC dbo.spProcBaixaPrevisaoPedido $ped,'$op',$ent,$item");
        return;
    }
    $qPrev = $pdo->prepare('SELECT Ent_Numero_PREV FROM Previsao_de_Pedidos
        WHERE Pedido_Numero = ?');
    $qPrev->execute([$ped]);
    $entPrev = $qPrev->fetchColumn();

    if ($op === 'E') {
        $pdo->prepare('UPDATE Previsao_de_Pedidos
            SET PrevPed_NumerodeBaixas = PrevPed_NumerodeBaixas - 1
            WHERE Pedido_Numero = ?')->execute([$ped]);
        $bx = $pdo->prepare('SELECT TitaPag_Numero_PREV, TitaPag_Descontos
            FROM PREVISAO_DE_PEDIDOS_BAIXAS
            WHERE ENT_NUMERO = ? AND ENTITEM_NUMERO = ?
              AND PEDIDO_NUMERO = ? AND Ent_Numero_Prev = ?');
        $bx->execute([$ent, $item, $ped, $entPrev]);
        $uDesc = $pdo->prepare('UPDATE TITULOS_A_PAGAR
            SET TITAPAG_DESCONTOS = TITAPAG_DESCONTOS - ISNULL(?, 0)
            WHERE TITAPAG_NUMERO = ?');
        $uSit = $pdo->prepare("UPDATE TITULOS_A_PAGAR
            SET TITAPAG_situacao = CASE
                WHEN titapag_valor - TITAPAG_DESCONTOS <= 0 THEN 'L'
                ELSE 'A' END
            WHERE TITAPAG_NUMERO = ?");
        foreach ($bx->fetchAll(PDO::FETCH_ASSOC) as $b) {
            $uDesc->execute([$b['TitaPag_Descontos'], $b['TitaPag_Numero_PREV']]);
            $uSit->execute([$b['TitaPag_Numero_PREV']]);
        }
        $pdo->prepare('DELETE FROM PREVISAO_DE_PEDIDOS_BAIXAS
            WHERE ENT_NUMERO = ? AND ENTITEM_NUMERO = ?
              AND PEDIDO_NUMERO = ?')->execute([$ent, $item, $ped]);
        if ($entPrev) {
            rarg_cla_titulos($pdo, (int) $entPrev);
            rarg_natureza($pdo, (int) $entPrev);
        }
        return;
    }

    // op 'I'
    $pdo->prepare('UPDATE Previsao_de_Pedidos
        SET PrevPed_NumerodeBaixas = PrevPed_NumerodeBaixas + 1
        WHERE Pedido_Numero = ?')->execute([$ped]);

    $qTot = $pdo->prepare('SELECT SUM(ISNULL(EntItem_TotalItemcomIPI, 0)
            + ISNULL(EntItem_TotalItemRp, 0))
        FROM DOCUMENTO_DE_ENTRADA_ITEM
        WHERE Ent_Numero = ? AND EntItem_Numero = ?');
    $qTot->execute([$ent, $item]);
    $saldo = (float) ($qTot->fetchColumn() ?: 0);

    $qZera = $pdo->prepare("SELECT 1 FROM documento_de_entrada_item
        WHERE Pedido_Numero = ? AND EntItem_ZeraPrevisao = 'S'");
    $qZera->execute([$ped]);
    $modoZera = (bool) $qZera->fetchColumn();

    $qTit = $pdo->prepare("SELECT TitaPag_Numero, TitaPag_Valor,
            TitaPag_Descontos FROM TITULOS_A_PAGAR
        WHERE ENT_NUMERO = ? AND TITAPAG_SITUACAO = 'A'
        ORDER BY TITAPAG_DATAVENCIMENTO");
    $qTit->execute([$entPrev]);
    $tits = $qTit->fetchAll(PDO::FETCH_ASSOC);

    $ins = $pdo->prepare('INSERT INTO PREVISAO_DE_PEDIDOS_BAIXAS
        (Pedido_Numero, Ent_Numero_PREV, TitaPag_Numero_PREV,
         Ent_Numero, EntItem_Numero, TitaPag_Descontos)
        VALUES (?, ?, ?, ?, ?, ?)');
    $liq = $pdo->prepare("UPDATE TITULOS_A_PAGAR
        SET TITAPAG_SITUACAO = 'L' WHERE TITAPAG_NUMERO = ?");
    $desc = $pdo->prepare('UPDATE TITULOS_A_PAGAR
        SET TITAPAG_DESCONTOS = TITAPAG_DESCONTOS + ISNULL(?, 0)
        WHERE TITAPAG_NUMERO = ?');
    $descLiq = $pdo->prepare("UPDATE TITULOS_A_PAGAR
        SET TITAPAG_DESCONTOS = TITAPAG_DESCONTOS + ISNULL(?, 0),
            TitaPag_Situacao = 'L' WHERE TITAPAG_NUMERO = ?");

    if ($modoZera) {
        // item marcado p/ zerar: liquida TODOS os titulos abertos da prev
        foreach ($tits as $t) {
            $d = (float) $t['TitaPag_Valor'] - (float) $t['TitaPag_Descontos'];
            $ins->execute([$ped, $entPrev, $t['TitaPag_Numero'],
                           $ent, $item, $d]);
            $liq->execute([$t['TitaPag_Numero']]);
        }
        return;
    }
    foreach ($tits as $t) {
        if ($saldo <= 0) { break; }
        $livre = (float) $t['TitaPag_Valor'] - (float) $t['TitaPag_Descontos'];
        if ($saldo < $livre) {
            $ins->execute([$ped, $entPrev, $t['TitaPag_Numero'],
                           $ent, $item, $saldo]);
            $desc->execute([$saldo, $t['TitaPag_Numero']]);
            $saldo = 0;
        } else {
            $ins->execute([$ped, $entPrev, $t['TitaPag_Numero'],
                           $ent, $item, $livre]);
            $descLiq->execute([$livre, $t['TitaPag_Numero']]);
            $saldo -= $livre;
        }
    }
}

function rarg_avaliacao(PDO $pdo, int $ent, string $flag = 'M',
                        string $obs = ''): void
{
    $q = $pdo->prepare('SELECT RTRIM(item) item, RTRIM(tiporecord) tpo
        FROM AR_ItensAvaliacao WHERE flag_servmat = ? ORDER BY item');
    $q->execute([$flag]);
    $lista = $q->fetchAll(PDO::FETCH_ASSOC);
    if (!$lista) { $lista = [['item' => '2100', 'tpo' => 'G']]; }
    foreach ($lista as $ia) {
        $g = strtoupper((string) $ia['tpo']) === 'G';
        rarg_insert($pdo, 'Documento_de_Entrada_Avaliacao', [
            'Ent_Numero' => $ent,
            'EntAval_ItemCod' => substr((string) $ia['item'], 0, 4),
            'EntAval_ItemValue' => '',
            'EntAval_ItemObs' => $g ? ($obs !== '' ? substr($obs, 0, 128)
                                     : 'OBSERVAÇÃO') : '',
            'EntAval_Pontuacao' => $g ? null : 10,
        ]);
    }
}

/* ============================================================
 *  rarg_incluir($tempId) -- grava o AR de um registro da fila.
 *  Devolve ['ok'=>true, 'ar'=>, 'ar_cen'=>, 'ent'=>, 'titulos'=>[],
 *           'avisos'=>[]] ou ['ok'=>false, 'erro'=>msg].
 * ============================================================ */
function rarg_incluir(int $tempId): array
{
    $reg = af_get($tempId);
    if (!$reg) { return ['ok' => false, 'erro' => '[AR-502] Registro da fila não encontrado.']; }
    $imp = af_imp_get($tempId);
    if (!$imp) { return ['ok' => false, 'erro' => '[AR-503] Importe o XML antes de incluir.']; }

    // recheca o fechamento no servidor (mesma regra do botao Confirmar):
    // soma itens (prod+ipi-desc) + despesas acessorias = valor da NF, tol 0,09
    $soma = (float) ($imp['Valor_Outras'] ?? 0);
    foreach (($imp['itens'] ?? []) as $ii) {
        $soma += (float) $ii['Vlr_Prod'] + (float) ($ii['Vlr_IPI'] ?? 0)
               - (float) ($ii['Vlr_Desc'] ?? 0);
    }
    if (abs($soma - (float) $imp['Valor_NF']) > 0.09) {
        return ['ok' => false, 'erro' => '[AR-504] AR não fecha: soma dos itens ('
            . number_format($soma, 2, ',', '.')
            . ') não confere com o Valor Doc ('
            . number_format((float) $imp['Valor_NF'], 2, ',', '.') . ').'];
    }

    $banco = rar_banco($reg['Base']);
    $pdo = conexao($banco);
    $avisos = [];

    // centro 'CVP010008' -> emp CVP / fil 01 / cen 0008
    $centroC = preg_replace('/\D/', '', (string) $reg['Centro_Cod']);
    $emp = substr((string) $reg['Centro_Cod'], 0, strlen((string) $reg['Centro_Cod']) - 6);
    $fil = substr($centroC, 0, 2);
    $cen = substr($centroC, 2, 4);
    if ($emp === '' || $fil === '' || $cen === '') {
        return ['ok' => false, 'erro' => '[AR-506] Centro de custo inválido: ' . $reg['Centro_Cod']];
    }
    $centroCodC = $emp . $fil . $cen;

    // pedido (numero por centro) -> cabecalho + itens com refs internas
    $ped = pedido_detalhe($reg['Base'], (string) $reg['Pedido_CentroNumero'],
        $banco, $centroCodC);
    if (!$ped) { return ['ok' => false, 'erro' => '[AR-507] Pedido não encontrado na base ' . $banco]; }
    // regra da fila: pedido sem autorizacao nao gera AR — marca a
    // observacao e registra na auditoria
    if (empty($ped['cab']['Instrucao_Data'])) {
        $obs = 'Pedido ainda não autorizado — a AR só pode ser '
            . 'incluída após a autorização do pedido.';
        execute('UPDATE msoft.AR_Temp SET PedAutObs = ?
            WHERE AR_Temp_Id = ?', [$obs, $tempId]);
        af_auditoria($tempId, $reg, $obs);
        return ['ok' => false, 'erro' => '[AR-508] ' . $obs];
    }
    $pedNum = (int) $ped['cab']['Pedido_Numero'];

    $q = $pdo->prepare("SELECT pi.PedItem_Item, pi.PedItem_Numero,
            pi.Solic_Numero, pi.SolicItem_Numero,
            sci.Insumo_Cod, sci.SubInsumo_Cod,
            pi.PedItem_Quantidade, pi.PedItem_PrecoInsumo,
            RTRIM(i.Unid_Cod) Unid_Cod, i.ClaIns_Cod,
            sci.SolicItem_EspecificacaoCpto, i.Insumo_Especificacao
        FROM Pedido_Item pi
        LEFT JOIN Solicitacao_de_Compra_Itens sci
            ON sci.Solic_Numero = pi.Solic_Numero
           AND sci.SolicItem_Numero = pi.SolicItem_Numero
        LEFT JOIN Insumo i ON i.Insumo_Cod = sci.Insumo_Cod
        WHERE pi.Pedido_Numero = ? ORDER BY pi.PedItem_Numero");
    $q->execute([$pedNum]);
    $pedItens = $q->fetchAll(PDO::FETCH_ASSOC);
    if (!$pedItens) { return ['ok' => false, 'erro' => '[AR-509] Pedido sem itens.']; }

    // credor do documento = credor do pedido (NF confere no import)
    $cre = trim((string) $ped['cab']['Cre_Cod']);
    $cr = query('SELECT Municipio_Cod, UF_Sigla FROM Credor WHERE Cre_Cod = ?',
        [$cre], $banco);
    $creMun = $cr[0]['Municipio_Cod'] ?? null;
    $creUf = $cr[0]['UF_Sigla'] ?? null;

    $usuario = (string) ($_SESSION['usuario'] ?? 'nexogi');
    $usuarioAud = substr((string) ($_SESSION['nome'] ?? '')
        ?: (string) strtok($usuario, '@') ?: 'nexogi', 0, 24);
    $hoje = date('Y-m-d H:i:s');
    $valor = (float) $imp['Valor_NF'];
    $docData = substr((string) $imp['Doc_Data'], 0, 10) . ' 00:00:00';
    $tipo = trim((string) $imp['Tipo']) === 'nfse' ? 'NFS-e' : 'NF-e';

    // impostos do XML (ISS retido entra pelo bloco OE quando existir)
    $iss = (float) ($imp['Valor_ISS'] ?? 0);
    $issAliq = $iss > 0 && $valor > 0 ? round($iss / $valor * 100, 2) : 0;

    $c = [
        'emp' => $emp, 'fil' => $fil, 'cen' => $cen,
        'cre' => $cre, 'tipo' => $tipo,
        'docnum' => trim((string) $imp['Doc_Numero']),
        'docserie' => trim((string) $imp['Doc_Serie']),
        'docdata' => $docData, 'entrada' => $hoje,
        'valor' => $valor, 'uf' => trim((string) $imp['UF']) ?: 'CE',
        // Nop_Cod = codigo de natureza do Msoft (char(5)) — o NatOp do
        // XML e texto livre e nao serve; default como no trace.
        'nop' => rarg_nop_padrao($pdo, $tipo),
        'usuario' => $usuarioAud,
        'chave' => trim((string) $imp['NF_Chave']) ?: null,
        'xml' => (string) ($reg['NF_Xml'] ?? '') !== '' ? $reg['NF_Xml'] : null,
        'xml_fonte' => $imp['XmlFonte'] ?? '',
        'emit_nome' => trim((string) $imp['Emit_Nome']),
        'cnpj_adq' => trim((string) $imp['Dest_Doc']) ?: null,
        'cre_mun' => $creMun, 'cre_uf' => $creUf,
        'uf_prest' => $ped['cab']['UFPrestacao'] ?? null,
        'mun_prest' => $ped['cab']['MunicipioPrestacao'] ?? null,
        'cod_local_prest' => $ped['cab']['CodigoLocalPrestacao'] ?? null,
        'obra' => $ped['cab']['Obra_Numero'] ?? 0,
        'icms_valor' => (float) ($imp['Valor_ICMS'] ?? 0),
        'st_valor' => (float) ($imp['Valor_ST'] ?? 0),
        'ipi_valor' => (float) ($imp['Valor_IPI'] ?? 0),
        'descontos' => (float) ($imp['Valor_Desc'] ?? 0),
        'iss_valor' => $iss, 'iss_base' => $iss > 0 ? $valor : 0,
        'iss_aliq' => $issAliq, 'iss_perc' => $iss > 0 ? 100 : 0,
        'iss_mun' => $ped['cab']['MunicipioPrestacao']
            ?? ($imp['Municipio_Cod'] ?? null),
        'iss_venc' => $imp['parcs'][0]['dVenc'] ?? date('Y-m-d'),
        'esptit' => 'BL',
        'divergencia' => 0,
    ];

    $pdo->beginTransaction();
    try {
        // --- AR (Aviso_de_Recebimento) ---
        $arNum = rarg_seq($pdo, 'AR');
        $arCenNum = rarg_seq_range($pdo, 'AR', $centroCodC);
        rarg_insert($pdo, 'Aviso_de_Recebimento', [
            'Empresa_Cod' => $emp, 'Filial_Cod' => $fil, 'Centro_Cod' => $cen,
            'AR_Numero' => $arNum, 'AR_Data' => $hoje, 'Cre_Cod' => $cre,
            'AR_UltimoAR' => 'N', 'AR_TipoAR' => 'NR',
            'AR_CentroNumero' => $arCenNum, 'AR_Observacao' => null,
            'Ent_Tipo' => 'SM', 'AR_COM_PEDIDO' => 'S',
            'ar_concluido' => 'S', 'data_conclusao_ar' => $hoje,
            'usuario_conclusao_ar' => $usuarioAud, 'Obra_Numero' => $c['obra'],
        ]);
        $c['ar'] = $arNum;

        // --- doc OE do ISS retido (antes do doc principal) ---
        if ($iss > 0) {
            $c['ent_iss'] = rarg_doc_iss($pdo, $c);
        }

        // --- documento principal ---
        $ent = rarg_seq($pdo, 'DOCUMENTODEENTRADA');
        $c['ent'] = $ent;
        $c['ficha'] = str_pad((string) rarg_seq_range($pdo, 'FICHAFINANCEIRA', $emp), 9, '0', STR_PAD_LEFT);
        rarg_insert($pdo, 'Documento_de_Entrada', rarg_doc_map($c));

        // --- itens (um por item do pedido coberto pela NF) ---
        $impItens = [];
        foreach ($imp['itens'] as $ii) {
            $pi = (int) $ii['Ped_Item'];
            $impItens[$pi]['qtd'] = ($impItens[$pi]['qtd'] ?? 0) + (float) $ii['Qtd'];
            $impItens[$pi]['tot'] = ($impItens[$pi]['tot'] ?? 0) + (float) $ii['Vlr_Prod'];
            $impItens[$pi]['ipi'] = ($impItens[$pi]['ipi'] ?? 0) + (float) $ii['Vlr_IPI'];
        }
        // EntItem_Numero comeca em 2 nos dois traces (PedItem 1 -> 2)
        $entItemNum = 1;
        $entItemNums = [];
        foreach ($pedItens as $pi) {
            $pItem = (int) $pi['PedItem_Item'];
            $nf = $impItens[$pItem] ?? null;
            $qtd = $nf['qtd'] ?? (float) $pi['PedItem_Quantidade'];
            $tot = $nf['tot'] ?? round($qtd * (float) $pi['PedItem_PrecoInsumo'], 2);
            $insumo = (int) $pi['Insumo_Cod'];
            $as = rarg_assunto_insumo($pdo, $insumo);
            $as['Assunto_Cod'] = $as['Assunto_Cod'] ?? ($pi['ClaIns_Cod'] ?? null);
            $espec = trim((string) ($pi['Insumo_Especificacao'] ?? ''));
            $cpto = trim((string) ($pi['SolicItem_EspecificacaoCpto'] ?? ''));
            if ($cpto !== '') { $espec = trim($espec . ' ' . $cpto); }
            $entItemNum++;
            $it = [
                'entitem_num' => $entItemNum,
                'item' => str_pad((string) $pItem, 3, '0', STR_PAD_LEFT),
                'ped_num' => $pedNum, 'peditem_num' => (int) $pi['PedItem_Numero'],
                'solic' => (int) $pi['Solic_Numero'] ?: null,
                'solic_item' => (int) $pi['SolicItem_Numero'] ?: null,
                'insumo' => $insumo ?: null,
                'subinsumo' => (int) ($pi['SubInsumo_Cod'] ?? 0),
                'qtd' => $qtd,
                'preco' => $qtd > 0 ? round($tot / $qtd, 4) : $tot,
                'total' => $tot,
                'ipi_aliq' => 0, 'ipi_valor' => $nf['ipi'] ?? 0,
                'ass_o' => $as['Assunto_Origem'], 'ass_c' => $as['Assunto_Cod'],
                'go' => $as['GO_Cod'], 'subgo' => $as['SubGO_Cod'],
                'espec' => $espec !== '' ? substr($espec, 0, 69) : null,
                'unid' => $pi['Unid_Cod'] ?? 'UN',
                'preco_ped' => (float) $pi['PedItem_PrecoInsumo'],
                'total_ped' => round((float) $pi['PedItem_Quantidade']
                    * (float) $pi['PedItem_PrecoInsumo'], 2),
            ];
            $entItemNums[] = $entItemNum;
            rarg_insert($pdo, 'Documento_de_Entrada_Item', rarg_item_map($it, $c));
            rarg_insert($pdo, 'Documento_de_Entrada_Item_Apl', [
                'Ent_Numero' => $ent, 'EntItem_Numero' => $entItemNum,
                'EntItemApl_Item' => '001', 'Empresa_Cod' => $emp,
                'Filial_Cod' => $fil, 'Centro_Cod' => $cen,
                'EntItemApl_Percentual' => 100, 'EntItemApl_Valor' => $tot,
            ]);
            // situacao do item da solicitacao -> 'AR'
            if ($it['solic']) {
                $pdo->prepare("UPDATE dbo.Solicitacao_de_Compra_Itens
                    SET SolicItem_Situacao = 'AR'
                    WHERE Solic_Numero = ? AND SolicItem_Numero = ?")
                    ->execute([$it['solic'], $it['solic_item']]);
            }
        }

        // --- titulos (uma parcela por titulo) ---
        $parcs = $imp['parcs'];
        if (!$parcs) {
            $parcs = [['Seq' => 1, 'nDup' => '001',
                       'dVenc' => date('Y-m-d', strtotime($docData . ' +30 days')),
                       'vDup' => $valor - $iss]];
        }
        $titulos = [];
        foreach ($parcs as $idx => $p) {
            $num = rarg_seq($pdo, 'TITULOSAPAGAR');
            $venc = substr((string) $p['dVenc'], 0, 10);
            $vTit = round((float) $p['vDup'] - ($idx === 0 ? $iss : 0), 2);
            rarg_insert($pdo, 'Titulos_a_Pagar', rarg_titulo_map([
                'num' => $num, 'valor' => $vTit, 'venc' => $venc,
                'par' => str_pad((string) ($p['nDup'] ?: ($idx + 1)), 3, '0', STR_PAD_LEFT),
            ], $c));
            $titulos[] = $num;
        }

        rarg_avaliacao($pdo, $ent, $tipo === 'NFS-e' ? 'S' : 'M');
        rarg_cla_titulos($pdo, $ent);
        // baixa da previsao do pedido (port de spProcBaixaPrevisaoPedido):
        // E + I por item do doc, na ordem do trace
        foreach ($entItemNums as $ei) {
            rarg_baixa_previsao($pdo, $pedNum, 'E', $ent, $ei);
            rarg_baixa_previsao($pdo, $pedNum, 'I', $ent, $ei);
        }
        // doc sem CTE: Ent_Numero_ConhecimentoFrete -1 -> proprio numero
        $pdo->prepare('UPDATE DOCUMENTO_DE_ENTRADA
            SET Ent_Numero_ConhecimentoFrete = ?
            WHERE Ent_Numero_ConhecimentoFrete = -1 AND AR_Numero = ?
              AND Ent_Numero_ConhecimentoFrete <> ?')
            ->execute([$ent, $arNum, $ent]);

        // natureza + digitalizacao + auditoria DENTRO da transacao:
        // qualquer falha cancela a inclusao inteira (rollback) e o
        // registro permanece na fila — a limpeza da fila so ocorre com
        // o processo 100% concluido (regra 2026-12-11).
        rarg_natureza($pdo, $ent);
        // garante PDF real: se a chave veio do app, af_processar nunca
        // rodou e NF_Pdf ainda e o ZIP das fotos — converte agora.
        if (af_pdf($tempId) !== null) { af_processar($tempId); }
        $pdf = af_pdf($tempId);
        if ($pdf !== null && $pdf !== '') {
            // hex literal embutido: pdo_odbc amarraria '0x..' como
            // nvarchar e nvarchar->image e conversao proibida.
            $docDig = rarg_seq($pdo, 'DOCUMENTOSDIGITALIZADOS');
            rarg_insert($pdo, 'Documentos_Digitalizados', [
                'DocDig_Numero' => $docDig,
                'DocDig_Entidade_Informacon' => 'DOCUMENTO DE ENTRADA',
            ]);
            $pdo->prepare("INSERT INTO Documentos_Digitalizados_Item
                (DocDig_Numero, DocDigItem_Numero, DocDigItem_Imagem,
                 DocDigItem_Classname, DocDigItem_Destaque,
                 DocDigItem_Descricao, DocDigItem_Imagem_Nome,
                 DocDigItem_Imagem_Tamanho,
                 Audit_Insert_Date, Audit_Insert_UserName)
                VALUES (?, ?, 0x" . bin2hex($pdf)
                . ", ?, ?, ?, ?, ?, ?, ?)")
                ->execute([$docDig, 1, 'PDF', 'S',
                    "{$tipo} {$c['docnum']}", "nf-{$c['docnum']}.pdf",
                    strlen($pdf), $hoje, $usuarioAud]);
            $bol = (string) ($reg['NF_Bol'] ?? '');
            if ($bol !== '') {
                $pdo->prepare("INSERT INTO Documentos_Digitalizados_Item
                    (DocDig_Numero, DocDigItem_Numero, DocDigItem_Imagem,
                     DocDigItem_Classname, DocDigItem_Destaque,
                     DocDigItem_Descricao, DocDigItem_Imagem_Nome,
                     DocDigItem_Imagem_Tamanho,
                     Audit_Insert_Date, Audit_Insert_UserName)
                    VALUES (?, ?, 0x" . bin2hex($bol)
                    . ", ?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$docDig, 2, 'PDF', 'S',
                        "BOLETO {$c['docnum']}", "boleto-{$c['docnum']}.pdf",
                        strlen($bol), $hoje, $usuarioAud]);
            }
            $pdo->prepare('UPDATE Documento_de_Entrada SET DocDig_Numero = ?
                WHERE Ent_Numero = ?')->execute([$docDig, $ent]);
        }
        rarg_insert($pdo, 'Auditoria_LogEventos', [
            'AuditObj_ID' => 61,
            'AuditLog_Operacao' => 3,
            'UserName' => $usuarioAud,
            'AuditLog_Descricao' => "AR {$arNum} / Doc {$ent} incluído via NexoGI (AR_Temp {$tempId}) por {$usuario}",
        ]);

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        return ['ok' => false, 'erro' => '[AR-510] Falha na gravação: ' . $e->getMessage()];
    }

    // 100% gravado — so agora o registro sai da fila
    af_excluir($tempId);

    return ['ok' => true, 'ar' => $arNum, 'ar_cen' => $arCenNum,
            'ent' => $ent, 'titulos' => $titulos, 'avisos' => $avisos];
}
