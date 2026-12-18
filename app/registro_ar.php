<?php
declare(strict_types=1);

/** BETA (2026-11-25): Registro de AR restrito ao ADMIN_EMAIL + beta testers
 *  abaixo; demais usuarios recebem a tela vermelha de aviso.
 *  Chamar no inicio de TODAS as rotas do AR. */
const RAR_BETA_EMAILS = ['fulano@cgconstrucoes.com'];

function rar_beta_gate(): void
{
    $u = strtolower((string) ($_SESSION['usuario'] ?? ''));
    $adm = strtolower(trim((string) env('ADMIN_EMAIL')));
    if (($adm !== '' && $u === $adm) || in_array($u, RAR_BETA_EMAILS, true)) {
        return;
    }
    http_response_code(403);
    echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Registro de AR — Em testes</title><style>'
        . 'body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;'
        . 'background:#b91c1c;font-family:Segoe UI,Arial,sans-serif;color:#fff}'
        . '.box{background:#7f1d1d;border:6px solid #fecaca;border-radius:16px;'
        . 'padding:48px 56px;max-width:620px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.4)}'
        . 'h1{margin:0 0 14px;font-size:34px;letter-spacing:1px}'
        . '.selo{display:inline-block;background:#fecaca;color:#7f1d1d;font-weight:800;'
        . 'font-size:15px;letter-spacing:2px;padding:6px 16px;border-radius:20px;margin-bottom:18px}'
        . 'p{margin:10px 0;font-size:17px;line-height:1.5}'
        . 'a{display:inline-block;margin-top:22px;background:#fff;color:#7f1d1d;'
        . 'font-weight:700;padding:10px 26px;border-radius:8px;text-decoration:none}'
        . 'a:hover{background:#fee2e2}</style></head><body><div class="box">'
        . '<span class="selo">EM FASE DE TESTES</span>'
        . '<h1>&#9888; REGISTRO DE AR</h1>'
        . '<p><strong>Esta tela está em beta e não deve ser utilizada '
        . 'fora deste ambiente.</strong></p>'
        . '<p>Os dados exibidos podem estar incompletos ou divergentes '
        . 'do sistema oficial. O acesso está restrito ao desenvolvedor '
        . 'nesta etapa.</p>'
        . '<a href="' . e(url('menu')) . '">Voltar ao Menu</a>'
        . '</div></body></html>';
    exit;
}

function rar_banco(string $base): string
{
    if (!in_array($base, ['CONV', 'MGA'], true)) {
        throw new InvalidArgumentException('[AR-401] Selecione a base de origem do registro.');
    }
    // Enquanto o AR esta em desenvolvimento/beta, SEMPRE usa as bases de
    // treino — independente do ambiente (mesmo quando o sistema aponta
    // para producao nas demais telas). Trocar para env() ao liberar.
    return $base === 'MGA' ? 'dbTREINO_MGA' : 'dbTREINO_CV';
}

function rar_reunir(string $base, callable $buscar, bool $porData = false): array
{
    $rows = [];
    foreach ($base === 'TODAS' ? ['CONV', 'MGA'] : [$base] as $origem) {
        foreach ($buscar($origem) as $r) {
            $r['base'] = $origem;
            $rows[] = $r;
        }
    }
    usort($rows, $porData
        ? static fn($a, $b) => strcmp((string) $b['AR_Data'], (string) $a['AR_Data'])
            ?: ((int) $b['AR_Numero'] <=> (int) $a['AR_Numero']) ?: strcmp($a['base'], $b['base'])
        : static fn($a, $b) => strcasecmp($a['nome'], $b['nome'])
            ?: strcmp($a['codigo'], $b['codigo']) ?: strcmp($a['base'], $b['base']));
    return array_slice($rows, 0, 200);
}

function rar_opcoes(string $base, string $tipo, string $termo): array
{
    return rar_reunir($base, static fn($origem) => rar_opcoes_base($origem, $tipo, $termo));
}

function rar_opcoes_base(string $base, string $tipo, string $termo): array
{
    $db = rar_banco($base);
    $par = ['%' . $termo . '%', '%' . $termo . '%'];
    if ($tipo === 'centro') {
        return query('SELECT TOP 200 Empresa_Cod + Filial_Cod + Centro_Cod codigo,
            CONVERT(varchar(200), Centro_Nome) nome
            FROM dbo.Centro_de_Custo
            WHERE Empresa_Cod + Filial_Cod + Centro_Cod LIKE ? OR Centro_Nome LIKE ?
            ORDER BY Empresa_Cod, Filial_Cod, Centro_Cod', $par, $db);
    }
    if ($tipo === 'fornecedor') {
        return query('SELECT TOP 200 RTRIM(Cre_Cod) codigo,
            CONVERT(varchar(200), Cre_RazSoc) nome, Cre_CGCCPF documento
            FROM dbo.Credor WHERE Cre_Cod LIKE ? OR Cre_RazSoc LIKE ?
            ORDER BY Cre_RazSoc, Cre_Cod', $par, $db);
    }
    throw new InvalidArgumentException('[AR-402] Consulta inválida.');
}

/** Resolve a descricao (nome) dos codigos digitados nos filtros, para
 *  exibir ao lado do campo mesmo sem um AR carregado. */
function rar_descrever_filtros(string $base, array $f): array
{
    $desc = ['centro' => '', 'fornecedor' => ''];
    foreach ($base === 'TODAS' ? ['CONV', 'MGA'] : [$base] as $origem) {
        try {
            $db = rar_banco($origem);
        } catch (Throwable) {
            continue;
        }
        if ($desc['centro'] === '' && trim((string) $f['centro']) !== '') {
            $r = query('SELECT TOP 1 CONVERT(varchar(200), Centro_Nome) nome
                FROM dbo.Centro_de_Custo
                WHERE Empresa_Cod + Filial_Cod + Centro_Cod = ?',
                [trim($f['centro'])], $db)[0] ?? null;
            if ($r) { $desc['centro'] = $r['nome']; }
        }
        if ($desc['fornecedor'] === '' && trim((string) $f['fornecedor']) !== '') {
            $r = query('SELECT TOP 1 CONVERT(varchar(200), Cre_RazSoc) nome,
                Cre_CGCCPF doc FROM dbo.Credor
                WHERE Cre_Cod = ? OR Cre_RazSoc = ?',
                [trim($f['fornecedor']), trim($f['fornecedor'])], $db)[0] ?? null;
            if ($r) {
                $desc['fornecedor'] = trim($r['nome'])
                    . (trim((string) $r['doc']) !== '' ? ' — ' . trim((string) $r['doc']) : '');
            }
        }
        if ($desc['centro'] !== '' && $desc['fornecedor'] !== '') { break; }
    }
    return $desc;
}

function rar_buscar(string $base, array $f): array
{
    return rar_reunir($base, static fn($origem) => rar_buscar_base($origem, $f), true);
}

function rar_buscar_base(string $base, array $f): array
{
    $where = ['1 = 1'];
    $params = [];
    foreach (['numero' => 'a.AR_CentroNumero', 'centro' => 'a.Empresa_Cod + a.Filial_Cod + a.Centro_Cod'] as $key => $col) {
        if ($f[$key] !== '') {
            $where[] = "$col = ?";
            $params[] = $f[$key];
        }
    }
    if ($f['fornecedor'] !== '') {
        $where[] = '(c.Cre_RazSoc LIKE ? OR a.Cre_Cod = ?)';
        $params[] = '%' . $f['fornecedor'] . '%';
        $params[] = $f['fornecedor'];
    }
    foreach (['ini' => '>=', 'fim' => '<='] as $key => $op) {
        if ($f[$key] !== '') {
            $where[] = "CAST(a.AR_Data AS date) $op CAST(? AS date)";
            $params[] = $f[$key];
        }
    }
    return query('SELECT TOP 200 a.AR_Numero, a.AR_CentroNumero, a.AR_Data,
        a.Empresa_Cod + a.Filial_Cod + a.Centro_Cod Centro_CodC,
        CONVERT(varchar(200), cc.Centro_Nome) Centro_Nome,
        a.Cre_Cod, CONVERT(varchar(200), c.Cre_RazSoc) Cre_RazSoc
        FROM dbo.Aviso_de_Recebimento a
        LEFT JOIN dbo.Credor c ON c.Cre_Cod = a.Cre_Cod
        LEFT JOIN dbo.Centro_de_Custo cc ON cc.Empresa_Cod = a.Empresa_Cod
            AND cc.Filial_Cod = a.Filial_Cod AND cc.Centro_Cod = a.Centro_Cod
        WHERE ' . implode(' AND ', $where) . '
        ORDER BY a.AR_Data DESC, a.AR_Numero DESC', $params, rar_banco($base));
}

function rar_consultar(string $base, int $id): ?array
{
    $db = rar_banco($base);
    $cab = query('SELECT a.*, CONVERT(varchar(200), c.Cre_RazSoc) Cre_RazSoc,
        c.Cre_CGCCPF, CONVERT(varchar(200), cc.Centro_Nome) Centro_Nome,
        o.Obra_CNO, o.Obra_CIB
        FROM dbo.Aviso_de_Recebimento a
        LEFT JOIN dbo.Cadastro_de_Obras o ON o.Obra_Numero = a.Obra_Numero
        LEFT JOIN dbo.Credor c ON c.Cre_Cod = a.Cre_Cod
        LEFT JOIN dbo.Centro_de_Custo cc ON cc.Empresa_Cod = a.Empresa_Cod
            AND cc.Filial_Cod = a.Filial_Cod AND cc.Centro_Cod = a.Centro_Cod
        WHERE a.AR_Numero = ?', [$id], $db)[0] ?? null;
    if (!$cab) {
        return null;
    }
    $docs = query('SELECT d.Ent_Numero, d.Ent_Item, d.EntDocTipo_Cod, d.Ent_DocNumero,
        d.Ent_DocNumero_COMPL, d.Ent_DocSerie, d.Ent_DocData, d.Ent_DocUFOrigem,
        d.Ent_DocValor, d.Ent_DataEntrada, d.Entrada_Numero, d.Ficha_Numero,
        d.Ent_DocCTR, d.Nop_Cod, d.Ent_CFOP, d.Sped_CHV_NFE, d.Ent_ValorDivergencia,
        d.Ent_ValorIPI, d.Ent_DescontoProduto, d.Ent_ValorAcrescimos, d.Ent_ValorDescontos,
        d.Ent_ValorINSS, d.Ent_ValorISS, d.Ent_ValorIRRF, d.Ent_ValorPIS,
        d.Ent_ValorCOFINS, d.Ent_ValorCSSL, d.Audit_Insert_UserName, d.Audit_Insert_Date,
        d.Audit_UserName, d.Audit_LastChange, CONVERT(varchar(4000), d.Ent_Observacao) Ent_Observacao,
        d.DocDig_Numero, d.Ent_PontuacaoAvaliacao,
        (SELECT RTRIM(CONVERT(varchar(128), av.EntAval_ItemObs))
            FROM dbo.Documento_de_Entrada_Avaliacao av
            WHERE av.Ent_Numero = d.Ent_Numero
              AND av.EntAval_Pontuacao IS NULL) avalObs,
        CASE WHEN d.Ent_XML IS NULL THEN 0 ELSE 1 END temXml,
        (SELECT COUNT(*) FROM dbo.Documentos_Digitalizados_Item di
            WHERE di.DocDig_Numero = d.DocDig_Numero
              AND di.DocDigItem_Descricao LIKE \'BOLETO%\') qtdBol,
        (SELECT COUNT(*) FROM dbo.Documentos_Digitalizados_Item di
            WHERE di.DocDig_Numero = d.DocDig_Numero) qtdAnx
        FROM dbo.Documento_de_Entrada d WHERE d.AR_Numero = ?
        ORDER BY d.Ent_Item, d.Ent_Numero', [$id], $db);
    $itens = query('SELECT i.Ent_Numero, i.EntItem_Numero, i.EntItem_Item,
        i.Insumo_Cod, i.SubInsumo_Cod,
        CONVERT(varchar(300), s.SubInsumo_Especificacao) Insumo_Descricao,
        CONVERT(varchar(300), i.EntItem_Especificacao) EntItem_Especificacao,
        i.EntItem_Unidade, i.EntItem_Quantidade, i.EntItem_QuantidadeRecebida,
        i.EntItem_PrecoUnitario_E, i.EntItem_TotalItem_E, i.EntItem_ValorIPI_E,
        i.EntItem_TotalItemcomIPI_E, i.EntItem_DescontoProduto, i.EntItem_TotalItemProduto,
        i.Pedido_Numero, i.PedItem_Numero, i.Solic_Numero, i.SolicItem_Numero
        FROM dbo.Documento_de_Entrada_Item i
        JOIN dbo.Documento_de_Entrada d ON d.Ent_Numero = i.Ent_Numero
        LEFT JOIN dbo.InsumoSub s ON s.Insumo_Cod = i.Insumo_Cod AND s.SubInsumo_Cod = i.SubInsumo_Cod
        WHERE d.AR_Numero = ? ORDER BY i.Ent_Numero, i.EntItem_Item', [$id], $db);
    $parcelas = query('SELECT t.Ent_Numero, t.TitaPag_ParNumero, t.TitaPag_SParNumero,
        t.TitaPag_Situacao, CONVERT(varchar(200), e.EspTit_Titulo) EspTit_Titulo,
        t.TitaPag_DocNumero, t.TitaPag_DataVencimento, t.TitaPag_Valor, t.TitaPag_CodigoBarras
        FROM dbo.Titulos_a_Pagar t
        JOIN dbo.Documento_de_Entrada d ON d.Ent_Numero = t.Ent_Numero
        LEFT JOIN dbo.Especie_de_Titulos_Apagar e ON e.EspTit_Cod = t.EspTit_Cod
        WHERE d.AR_Numero = ? ORDER BY t.Ent_Numero, t.TitaPag_ParNumero, t.TitaPag_SParNumero', [$id], $db);
    foreach ($docs as &$doc) {
        $doc['avalObs'] = trim((string) ($doc['avalObs'] ?? ''));
        if ($doc['avalObs'] === 'OBSERVAÇÃO') { $doc['avalObs'] = ''; }
    }
    unset($doc);
    $avals = [];
    foreach (query('SELECT a.Ent_Numero, RTRIM(a.EntAval_ItemCod) cod,
        RTRIM(m.itemtxt) txt, RTRIM(CONVERT(varchar(192), m.itemdescr)) descr,
        m.peso, a.EntAval_Pontuacao pont
        FROM dbo.Documento_de_Entrada_Avaliacao a
        JOIN dbo.Documento_de_Entrada d ON d.Ent_Numero = a.Ent_Numero
        LEFT JOIN dbo.AR_ItensAvaliacao m ON m.item = a.EntAval_ItemCod
        WHERE d.AR_Numero = ? AND a.EntAval_Pontuacao IS NOT NULL
        ORDER BY a.Ent_Numero, a.EntAval_ItemCod', [$id], $db) as $r) {
        $avals[(int) $r['Ent_Numero']][] = $r;
    }
    $anexos = [];
    foreach ($docs as $doc) {
        if (empty($doc['DocDig_Numero'])) { continue; }
        $anexos[(int) $doc['Ent_Numero']] = query(
            'SELECT DocDigItem_Numero, RTRIM(DocDigItem_Classname) cl,
                RTRIM(DocDigItem_Descricao) ds, DocDigItem_Imagem_Tamanho tm
             FROM dbo.Documentos_Digitalizados_Item
             WHERE DocDig_Numero = ? ORDER BY DocDigItem_Numero',
            [$doc['DocDig_Numero']], $db);
    }
    return ['cab' => $cab, 'docs' => $docs, 'itens' => $itens,
            'parcelas' => $parcelas, 'anexos' => $anexos, 'avals' => $avals];
}

/** Extrai a chave de acesso da NF-e (44 digitos) de um texto de DANFE.
 *  Aceita 44 digitos continuos ou grupos com separadores variados
 *  (tolerante a OCR). Valida modelo (55/65) e digito verificador. */
function ar_extrair_chave(string $txt): ?string
{
    $cands = [];
    if (preg_match_all('/\d{44}/', $txt, $m)) {
        $cands = $m[0];
    }
    if (preg_match_all('/\d[\d\s.\-]{42,70}\d/', $txt, $m)) {
        foreach ($m[0] as $seg) {
            $d = preg_replace('/\D/', '', $seg);
            if (strlen($d) === 44) { $cands[] = $d; }
        }
    }
    foreach (array_unique($cands) as $d) {
        if (in_array(substr($d, 20, 2), ['55', '65'], true)
            && ar_chave_dv_ok($d)) {
            return $d;
        }
    }
    return null;
}

/** Digito verificador (mod 11) da chave de acesso de 44 digitos. */
function ar_chave_dv_ok(string $k): bool
{
    if (strlen($k) !== 44 || !ctype_digit($k)) { return false; }
    $soma = 0; $peso = 2;
    for ($i = 42; $i >= 0; $i--) {
        $soma += (int) $k[$i] * $peso;
        $peso = $peso === 9 ? 2 : $peso + 1;
    }
    $dv = 11 - ($soma % 11);
    if ($dv >= 10) { $dv = 0; }
    return $dv === (int) $k[43];
}

/** Chave pronta para consulta: NF-e 44 digitos exige modelo 55/65,
 *  ano/mes (AAMM) com mes 01-12 e DV mod-11 — barra leituras de OCR
 *  corrompidas antes de queimar chamada SEFAZ/meudanfe. NFS-e
 *  nacional (50 digitos) passa so pelo tamanho (DV proprio). */
function ar_chave_valida(string $k): bool
{
    if (strlen($k) === 50 && ctype_digit($k)) { return true; }
    if (strlen($k) !== 44 || !ctype_digit($k)) { return false; }
    $mm = (int) substr($k, 4, 2);
    return $mm >= 1 && $mm <= 12
        && in_array(substr($k, 20, 2), ['55', '65'], true)
        && ar_chave_dv_ok($k);
}

/** Normaliza foto para o OCR: corrige rotacao EXIF e limita a largura.
 *  Devolve um arquivo temporario novo (ou o original se o gd nao leu). */
function ar_prepara_imagem(string $src): string
{
    $img = @imagecreatefromstring((string) @file_get_contents($src));
    if (!$img) { return $src; }
    if (function_exists('exif_read_data')) {
        $ex = @exif_read_data($src);
        $ang = [3 => 180, 6 => -90, 8 => 90][$ex['Orientation'] ?? 0] ?? 0;
        if ($ang) { $img = imagerotate($img, $ang, 0); }
    }
    if (imagesx($img) > 2400) {
        $img = imagescale($img, 2400);
    }
    $dst = tempnam(sys_get_temp_dir(), 'nfimg_') . '.png';
    imagepng($img, $dst);
    imagedestroy($img);
    return $dst;
}

/** Realce para fotos escuras (DANFE fotografado): cinza + contraste
 *  forte + brilho via GD. Devolve um arquivo temporario novo (ou o
 *  original se o gd nao leu). */
function ar_realca_imagem(string $src): string
{
    $img = @imagecreatefromstring((string) @file_get_contents($src));
    if (!$img) { return $src; }
    imagefilter($img, IMG_FILTER_GRAYSCALE);
    imagefilter($img, IMG_FILTER_CONTRAST, -80);
    imagefilter($img, IMG_FILTER_BRIGHTNESS, 40);
    $dst = tempnam(sys_get_temp_dir(), 'nfenh_') . '.png';
    imagepng($img, $dst);
    imagedestroy($img);
    return $dst;
}

/** OCR de imagem com tesseract; duas segmentacoes para cobrir a linha
 *  da chave impressa em bloco ou dispersa. Se nada sair, repete na
 *  versao realcada (foto escura do DANFE falha sem o realce). */
function ar_texto_imagem(string $img): string
{
    $prep = ar_prepara_imagem($img);
    $alvo = escapeshellarg($prep);
    $txt = (string) shell_exec("tesseract $alvo stdout -l por 2>/dev/null");
    if (ar_extrair_chave($txt) === null) {
        $txt .= "\n" . (string) shell_exec(
            "tesseract $alvo stdout -l por --psm 11 2>/dev/null");
    }
    if (ar_extrair_chave($txt) === null) {
        $enh = ar_realca_imagem($prep);
        $al = escapeshellarg($enh);
        $txt .= "\n" . (string) shell_exec(
            "tesseract $al stdout -l por 2>/dev/null");
        if (ar_extrair_chave($txt) === null) {
            $txt .= "\n" . (string) shell_exec(
                "tesseract $al stdout -l por --psm 11 2>/dev/null");
        }
        if ($enh !== $prep) { @unlink($enh); }
    }
    if ($prep !== $img) { @unlink($prep); }
    return $txt;
}

/** Texto de PDF: pdftotext direto; se vazio (PDF escaneado) rasteriza
 *  com pdftoppm e faz OCR pagina a pagina. */
function ar_texto_pdf(string $pdf): string
{
    $txt = (string) shell_exec(
        'pdftotext -layout ' . escapeshellarg($pdf) . ' - 2>/dev/null');
    // pdftotext devolve \x0c (form feed) por pagina em pdf sem texto —
    // o trim() padrao nao remove \x0c, entao testa com ele incluso
    if (trim($txt, " \t\n\r\0\x0B\x0C") !== '') { return $txt; }
    $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'nfpdf_' . uniqid();
    @mkdir($dir);
    shell_exec('pdftoppm -r 300 -png ' . escapeshellarg($pdf) . ' '
        . escapeshellarg($dir . DIRECTORY_SEPARATOR . 'p') . ' 2>/dev/null');
    foreach (glob($dir . DIRECTORY_SEPARATOR . 'p-*.png') ?: [] as $pg) {
        $txt .= "\n" . ar_texto_imagem($pg);
        @unlink($pg);
    }
    @rmdir($dir);
    return $txt;
}

/** Usuario da sessao p/ auditoria (mesma regra do rarg_incluir). */
function rar_user(): string
{
    return substr((string) ($_SESSION['nome'] ?? '')
        ?: (string) strtok((string) ($_SESSION['usuario'] ?? 'nexogi'), '@')
        ?: 'nexogi', 0, 24);
}

/** Itens + observacao da avaliacao do fornecedor do documento (botao
 *  "Qualidade" da consulta). Modelo em AR_ItensAvaliacao: o registro de
 *  grupo (2100=materiais / 5000=servicos, pontuacao NULL) carrega a
 *  observacao; os demais itens tem peso e pontuacao 0-10. */
function rar_aval_get(string $base, int $ent): array
{
    if ($ent <= 0) {
        throw new InvalidArgumentException('[AR-408] Documento inválido.');
    }
    $rows = query("SELECT RTRIM(a.EntAval_ItemCod) cod,
        RTRIM(m.itemtxt) txt, RTRIM(CONVERT(varchar(192), m.itemdescr)) descr,
        m.peso, CASE WHEN a.EntAval_Pontuacao IS NULL THEN 1 ELSE 0 END grp,
        a.EntAval_Pontuacao pont,
        RTRIM(CONVERT(varchar(128), a.EntAval_ItemObs)) obs
        FROM dbo.Documento_de_Entrada_Avaliacao a
        LEFT JOIN dbo.AR_ItensAvaliacao m ON m.item = a.EntAval_ItemCod
        WHERE a.Ent_Numero = ? ORDER BY a.EntAval_ItemCod", [$ent], rar_banco($base));
    $obs = '';
    $itens = [];
    foreach ($rows as $r) {
        if ((int) $r['grp'] === 1) {
            $obs = trim($r['obs']) === 'OBSERVAÇÃO' ? '' : trim($r['obs']);
            continue;
        }
        $itens[] = $r;
    }
    return ['itens' => $itens, 'obs' => $obs];
}

/** Inclui/altera a observacao do AR (botao "Obs. AR" da consulta). */
function rar_obs_salvar(string $base, int $ar, string $obs): void
{
    if ($ar <= 0) {
        throw new InvalidArgumentException('[AR-406] AR inválido.');
    }
    $pdo = conexao(rar_banco($base));
    $pdo->beginTransaction();
    try {
        $af = $pdo->prepare('UPDATE dbo.Aviso_de_Recebimento
            SET AR_Observacao = ? WHERE AR_Numero = ?');
        $af->execute([mb_substr(trim($obs), 0, 4000), $ar]);
        if ($af->rowCount() < 1) {
            throw new RuntimeException("[AR-406] AR {$ar} não encontrado na base {$base}.");
        }
        $user = rar_user();
        $pdo->prepare('INSERT INTO dbo.Auditoria_LogEventos
            (AuditObj_ID, AuditLog_Operacao, UserName, AuditLog_Descricao)
            VALUES (27, 2, ?, ?)')
            ->execute([$user, "AR {$ar}: observação do AR alterada via NexoGI por {$user}"]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        throw $e;
    }
}

/** Inclui/altera a avaliacao do fornecedor do documento (botao
 *  "Qualidade"). Grava a observacao no registro do grupo, a pontuacao
 *  de cada item (0-10) e recalcula Ent_PontuacaoAvaliacao (media
 *  ponderada pelo peso do modelo AR_ItensAvaliacao). */
function rar_aval_salvar(string $base, int $ent, string $obs, array $ponts): void
{
    if ($ent <= 0) {
        throw new InvalidArgumentException('[AR-407] Documento inválido.');
    }
    $pdo = conexao(rar_banco($base));
    $pdo->beginTransaction();
    try {
        $obs = mb_substr(trim($obs), 0, 128);
        $af = $pdo->prepare("UPDATE dbo.Documento_de_Entrada_Avaliacao
            SET EntAval_ItemObs = ? WHERE Ent_Numero = ?
              AND EntAval_Pontuacao IS NULL");
        $af->execute([$obs === '' ? '           OBSERVAÇÃO' : $obs, $ent]);
        if ($af->rowCount() < 1) {
            throw new RuntimeException("[AR-407] Documento {$ent} sem avaliação registrada.");
        }
        $upd = $pdo->prepare('UPDATE dbo.Documento_de_Entrada_Avaliacao
            SET EntAval_Pontuacao = ? WHERE Ent_Numero = ?
              AND EntAval_ItemCod = ? AND EntAval_Pontuacao IS NOT NULL');
        foreach ($ponts as $cod => $p) {
            if (!is_numeric($p)) { continue; }
            $upd->execute([max(0, min(10, (float) $p)), $ent, trim((string) $cod)]);
        }
        $st = $pdo->prepare("SELECT SUM(a.EntAval_Pontuacao * m.peso)
            / NULLIF(SUM(m.peso), 0)
            FROM dbo.Documento_de_Entrada_Avaliacao a
            JOIN dbo.AR_ItensAvaliacao m ON m.item = a.EntAval_ItemCod
              AND m.peso IS NOT NULL
            WHERE a.Ent_Numero = ? AND a.EntAval_Pontuacao IS NOT NULL");
        $st->execute([$ent]);
        $nota = $st->fetchColumn();
        if ($nota !== false && $nota !== null) {
            $pdo->prepare('UPDATE dbo.Documento_de_Entrada
                SET Ent_PontuacaoAvaliacao = ? WHERE Ent_Numero = ?')
                ->execute([round((float) $nota, 2), $ent]);
        }
        $user = rar_user();
        $pdo->prepare('INSERT INTO dbo.Auditoria_LogEventos
            (AuditObj_ID, AuditLog_Operacao, UserName, AuditLog_Descricao)
            VALUES (61, 2, ?, ?)')
            ->execute([$user, "Doc {$ent}: avaliação do fornecedor alterada via NexoGI por {$user}"]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        throw $e;
    }
}

/** Classificacao orcamentaria dos itens do documento (botao
 *  "Classificação" da consulta). Assunto/GO/SubGO ficam em
 *  Documento_de_Entrada_Item; o rateio por centro fica em
 *  Documento_de_Entrada_Item_Apl. Devolve os itens + rateio e as
 *  listas de opcoes (assuntos, GOs, SubGOs, centros). */
function rar_classif_get(string $base, int $ent): array
{
    if ($ent <= 0) {
        throw new InvalidArgumentException('[AR-409] Documento inválido.');
    }
    $db = rar_banco($base);
    $itens = query('SELECT i.EntItem_Numero, i.EntItem_Item,
        RTRIM(CONVERT(varchar(200), i.EntItem_Especificacao)) espec,
        RTRIM(i.Assunto_Cod) assunto, RTRIM(i.GO_Cod) go,
        RTRIM(i.SubGO_Cod) subgo, i.EntItem_TotalItem_E total
        FROM dbo.Documento_de_Entrada_Item i WHERE i.Ent_Numero = ?
        ORDER BY i.EntItem_Item', [$ent], $db);
    $apls = [];
    foreach (query("SELECT a.EntItem_Numero, RTRIM(a.EntItemApl_Item) seq,
        RTRIM(a.Empresa_Cod) emp, RTRIM(a.Filial_Cod) fil, RTRIM(a.Centro_Cod) cc,
        RTRIM(a.Empresa_Cod)+'.'+RTRIM(a.Filial_Cod)+'.'+RTRIM(a.Centro_Cod) codc,
        RTRIM(CONVERT(varchar(200), c.Centro_Nome)) nome,
        a.EntItemApl_Percentual perc, a.EntItemApl_Valor valor
        FROM dbo.Documento_de_Entrada_Item_Apl a
        LEFT JOIN dbo.Centro_de_Custo c ON c.Empresa_Cod = a.Empresa_Cod
            AND c.Filial_Cod = a.Filial_Cod AND c.Centro_Cod = a.Centro_Cod
        WHERE a.Ent_Numero = ? ORDER BY a.EntItem_Numero, a.EntItemApl_Item",
        [$ent], $db) as $r) {
        $apls[(int) $r['EntItem_Numero']][] = $r;
    }
    foreach ($itens as &$i) {
        $i['apl'] = $apls[(int) $i['EntItem_Numero']] ?? [];
    }
    unset($i);
    return [
        'itens' => $itens,
        'assuntos' => query('SELECT RTRIM(Assunto_Cod) cod,
            RTRIM(Assunto_Titulo) titulo FROM dbo.Assunto
            ORDER BY Assunto_Cod', [], $db),
        'gos' => query('SELECT RTRIM(Assunto_Cod) assunto, RTRIM(GO_Cod) cod,
            RTRIM(GO_Titulo) titulo FROM dbo.Grupo_Orcamentario
            ORDER BY Assunto_Cod, GO_Cod', [], $db),
        'subgos' => query('SELECT RTRIM(Assunto_Cod) assunto, RTRIM(GO_Cod) go,
            RTRIM(SubGO_Cod) cod, RTRIM(SubGO_Titulo) titulo
            FROM dbo.SubGrupo_Orcamentario
            ORDER BY Assunto_Cod, GO_Cod, SubGO_Cod', [], $db),
        'centros' => query("SELECT RTRIM(Empresa_Cod) emp, RTRIM(Filial_Cod) fil,
            RTRIM(Centro_Cod) cc,
            RTRIM(Empresa_Cod)+'.'+RTRIM(Filial_Cod)+'.'+RTRIM(Centro_Cod) codc,
            RTRIM(CONVERT(varchar(200), Centro_Nome)) nome
            FROM dbo.Centro_de_Custo ORDER BY codc", [], $db),
    ];
}

/** Inclui/altera a classificacao orcamentaria dos itens do documento
 *  (botao "Classificação" da consulta). Grava Assunto/GO/SubGO no item
 *  e refaz o rateio por centro em Documento_de_Entrada_Item_Apl;
 *  cada item precisa fechar 100%. */
function rar_classif_salvar(string $base, int $ent, array $itens): void
{
    if ($ent <= 0) {
        throw new InvalidArgumentException('[AR-409] Documento inválido.');
    }
    $db = rar_banco($base);
    $okSub = [];
    foreach (query('SELECT RTRIM(Assunto_Cod) a, RTRIM(GO_Cod) g,
        RTRIM(SubGO_Cod) s FROM dbo.SubGrupo_Orcamentario', [], $db) as $r) {
        $okSub[$r['a'] . '|' . $r['g'] . '|' . $r['s']] = true;
    }
    $okCen = [];
    foreach (query("SELECT RTRIM(Empresa_Cod)+'.'+RTRIM(Filial_Cod)
        +'.'+RTRIM(Centro_Cod) k FROM dbo.Centro_de_Custo", [], $db) as $r) {
        $okCen[$r['k']] = true;
    }
    $pdo = conexao($db);
    $pdo->beginTransaction();
    try {
        $upd = $pdo->prepare('UPDATE dbo.Documento_de_Entrada_Item
            SET Assunto_Cod = ?, GO_Cod = ?, SubGO_Cod = ?
            WHERE Ent_Numero = ? AND EntItem_Numero = ?');
        $del = $pdo->prepare('DELETE FROM dbo.Documento_de_Entrada_Item_Apl
            WHERE Ent_Numero = ? AND EntItem_Numero = ?');
        $ins = $pdo->prepare('INSERT INTO dbo.Documento_de_Entrada_Item_Apl
            (Ent_Numero, EntItem_Numero, EntItemApl_Item, Empresa_Cod,
             Filial_Cod, Centro_Cod, EntItemApl_Percentual, EntItemApl_Valor)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($itens as $it) {
            $eit = (int) ($it['entItem'] ?? 0);
            $a = str_pad(trim((string) ($it['assunto'] ?? '')), 2, '0', STR_PAD_LEFT);
            $g = str_pad(trim((string) ($it['go'] ?? '')), 4, '0', STR_PAD_LEFT);
            $s = str_pad(trim((string) ($it['subgo'] ?? '')), 6, '0', STR_PAD_LEFT);
            if (!isset($okSub["{$a}|{$g}|{$s}"])) {
                throw new InvalidArgumentException("[AR-410] Classificação {$a}/{$g}/{$s} inexistente (item {$eit}).");
            }
            $upd->execute([$a, $g, $s, $ent, $eit]);
            if ($upd->rowCount() < 1) {
                throw new RuntimeException("[AR-410] Item {$eit} não encontrado no documento {$ent}.");
            }
            $del->execute([$ent, $eit]);
            $seq = 0;
            $soma = 0.0;
            foreach ((array) ($it['apl'] ?? []) as $ap) {
                $emp = strtoupper(trim((string) ($ap['emp'] ?? '')));
                $fil = str_pad(trim((string) ($ap['fil'] ?? '')), 2, '0', STR_PAD_LEFT);
                $cc = str_pad(trim((string) ($ap['cc'] ?? '')), 4, '0', STR_PAD_LEFT);
                if (!isset($okCen["{$emp}.{$fil}.{$cc}"])) {
                    throw new InvalidArgumentException("[AR-410] Centro {$emp}.{$fil}.{$cc} inexistente (item {$eit}).");
                }
                $perc = (float) ($ap['perc'] ?? 0);
                $soma += $perc;
                $seq++;
                $ins->execute([$ent, $eit,
                    str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
                    $emp, $fil, $cc, $perc, (float) ($ap['valor'] ?? 0)]);
            }
            if ($seq < 1) {
                throw new InvalidArgumentException("[AR-410] Item {$eit} sem rateio por centro.");
            }
            if (abs($soma - 100) > 0.01) {
                throw new InvalidArgumentException("[AR-410] Item {$eit}: soma dos percentuais = "
                    . number_format($soma, 2, ',', '') . '% — deve fechar 100%.');
            }
        }
        $user = rar_user();
        $pdo->prepare('INSERT INTO dbo.Auditoria_LogEventos
            (AuditObj_ID, AuditLog_Operacao, UserName, AuditLog_Descricao)
            VALUES (61, 2, ?, ?)')
            ->execute([$user, "Doc {$ent}: classificação de itens alterada via NexoGI por {$user}"]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        throw $e;
    }
}
