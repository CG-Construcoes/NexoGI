<?php
declare(strict_types=1);

/** Registro de AR — tela mobile /ar-foto: fotos/PDF/XML da NF vao para a
 *  fila msoft.AR_Temp (CGGestao) ate serem carregados na inclusao do AR.
 *  Registros NAO sao apagados apos o carregamento (consulta posterior). */

/** Insere o registro (campos escalares) e devolve o AR_Temp_Id. */
function af_salvar(string $base, string $centroCod, string $centroNome,
                   int $pedido, ?string $chave, ?string $campos): int
{
    $rows = query('INSERT INTO msoft.AR_Temp
        (Base, Centro_Cod, Centro_Nome, Pedido_CentroNumero,
         NF_Chave, Campos, Usuario)
        OUTPUT INSERTED.AR_Temp_Id AS id
        VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$base, $centroCod, $centroNome, $pedido, $chave, $campos,
         (string) ($_SESSION['usuario'] ?? '')]);
    return (int) ($rows[0]['id'] ?? 0);
}

/** Grava um blob (NF_Pdf / NF_Xml). Envia como literal hexadecimal com
 *  CONVERT(varbinary(max), '0x..', 1) — funciona nos dois drivers
 *  (pdo_sqlsrv e pdo_odbc, que inlinaria o param como nvarchar e
 *  corromperia os bytes). */
function af_blob_salvar(int $id, string $coluna, string $dados): void
{
    if (!in_array($coluna, ['NF_Pdf', 'NF_Xml', 'NF_Bol'], true)) {
        throw new InvalidArgumentException('[AR-111] Coluna inválida.');
    }
    execute("UPDATE msoft.AR_Temp SET {$coluna}
        = CONVERT(varbinary(max), ?, 1) WHERE AR_Temp_Id = ?",
        ['0x' . bin2hex($dados), $id]);
}

/** Remove da fila todos os envios do pedido — chamado pelo "Confirmar"
 *  da inclusao do AR (a fila e temporaria: depois de incluida a AR,
 *  os registros somem, inclusive os que falharam na importacao).
 *  Apaga antes as importacoes (AR_Imp — itens/parcelas/divergencias
 *  caem em cascade; AR_Imp nao tem FK p/ AR_Temp, ficariam orfas). */
function af_limpar(string $base, string $centro, int $pedido): int
{
    execute('DELETE ai FROM msoft.AR_Imp ai
        JOIN msoft.AR_Temp t ON t.AR_Temp_Id = ai.AR_Temp_Id
        WHERE t.Base = ? AND t.Centro_Cod = ? AND t.Pedido_CentroNumero = ?',
        [$base, $centro, $pedido]);
    return execute('DELETE FROM msoft.AR_Temp
        WHERE Base = ? AND Centro_Cod = ? AND Pedido_CentroNumero = ?',
        [$base, $centro, $pedido]);
}

/** Exclui UM registro da fila (+ AR_Imp — filhas caem em cascade). */
function af_excluir(int $id): int
{
    execute('DELETE FROM msoft.AR_Imp WHERE AR_Temp_Id = ?', [$id]);
    return execute('DELETE FROM msoft.AR_Temp WHERE AR_Temp_Id = ?', [$id]);
}

/** Lista os envios do mobile para o pedido (botao Carregar da inclusao). */
function af_listar(string $base, string $centro, int $pedido): array
{
    return query('SELECT t.AR_Temp_Id, t.NF_Chave, t.ErroImp, t.Campos,
            t.PedAutObs,
            CASE WHEN t.NF_Pdf IS NULL THEN 0 ELSE 1 END temPdf,
            CASE WHEN t.NF_Xml IS NULL THEN 0 ELSE 1 END temXml,
            CASE WHEN ai.AR_Imp_Id IS NULL THEN 0 ELSE 1 END temImp,
            t.Usuario, CONVERT(varchar(19), t.CriadoEm, 120) CriadoEm
        FROM msoft.AR_Temp t
        LEFT JOIN msoft.AR_Imp ai ON ai.AR_Temp_Id = t.AR_Temp_Id
        WHERE t.Base = ? AND t.Centro_Cod = ? AND t.Pedido_CentroNumero = ?
        ORDER BY t.AR_Temp_Id DESC', [$base, $centro, $pedido]);
}

/** Fila inteira p/ a tela de importacao em lote (todos os pedidos
 *  com captura pendente, do mais novo ao mais antigo). */
function af_listar_tudo(int $limite = 500): array
{
    $regs = query('SELECT TOP ' . (int) $limite . '
        t.AR_Temp_Id, t.Base, t.Centro_Cod, t.Centro_Nome,
        t.Pedido_CentroNumero, t.NF_Chave,
        CASE WHEN t.NF_Pdf IS NULL THEN 0 ELSE 1 END temPdf,
        CASE WHEN t.NF_Xml IS NULL THEN 0 ELSE 1 END temXml,
        CONVERT(varchar(19), t.ImportadoEm, 120) ImportadoEm, t.QtdDiv,
        t.ErroImp, t.PedAutObs,
        ai.Ped_Fornecedor, ai.Ped_Valor,
        t.Usuario, CONVERT(varchar(19), t.CriadoEm, 120) CriadoEm
        FROM msoft.AR_Temp t
        LEFT JOIN msoft.AR_Imp ai ON ai.AR_Temp_Id = t.AR_Temp_Id
        ORDER BY t.CriadoEm DESC');
    // mapa centro -> nucleo por base (para o filtro Nucleo da tela)
    $porBase = [];
    foreach ($regs as $r) {
        $porBase[(string) $r['Base']][(string) $r['Centro_Cod']] = true;
    }
    $mapa = [];
    foreach ($porBase as $b => $cs) {
        try {
            $ph = implode(',', array_fill(0, count($cs), '?'));
            foreach (query("SELECT
                    RTRIM(Empresa_Cod)+RTRIM(Filial_Cod)+RTRIM(Centro_Cod) cc,
                    RTRIM(cc.Nucleo_Cod) nuc, RTRIM(n.Nucleo_Nome) nn
                FROM Centro_de_Custo cc
                LEFT JOIN Nucleo_de_Negocio n ON n.Nucleo_Cod = cc.Nucleo_Cod
                WHERE RTRIM(Empresa_Cod)+RTRIM(Filial_Cod)+RTRIM(Centro_Cod)
                    IN ({$ph})", array_keys($cs), rar_banco($b)) as $r) {
                $mapa[$b][$r['cc']] =
                    trim(($r['nuc'] ?? '') . ' ' . ($r['nn'] ?? ''));
            }
        } catch (Throwable) {
            // sem o mapa o filtro de nucleo fica vazio, mas a fila abre
        }
    }
    foreach ($regs as &$r) {
        $r['Nucleo'] = $mapa[$r['Base']][$r['Centro_Cod']] ?? '';
    }
    unset($r);
    return $regs;
}

/** Registros ja existentes na fila para o pedido — usados no aviso
 *  "ja existe nota lancada neste pedido" (pedido pode ter varias NFs). */
function af_existentes(string $base, string $centro, int $pedido): array
{
    return query('SELECT t.AR_Temp_Id, t.NF_Chave, t.ImportadoEm,
            ai.Doc_Numero
        FROM msoft.AR_Temp t
        LEFT JOIN msoft.AR_Imp ai ON ai.AR_Temp_Id = t.AR_Temp_Id
        WHERE t.Base = ? AND t.Centro_Cod = ? AND t.Pedido_CentroNumero = ?
        ORDER BY t.AR_Temp_Id', [$base, $centro, $pedido]);
}

/** Extrai numero e CNPJ do emitente da chave (NF-e 44 / NFS-e 50). */
function af_chave_dados(string $chave): array
{
    if (strlen($chave) === 44) {
        return ['num' => ltrim(substr($chave, 25, 9), '0'),
                'doc' => substr($chave, 6, 14)];
    }
    if (strlen($chave) === 50) {
        return ['num' => ltrim(substr($chave, 23, 13), '0'),
                'doc' => substr($chave, 9, 14)];
    }
    return ['num' => '', 'doc' => ''];
}

/** A nota ja foi registrada? Procura pela chave inteira na fila
 *  (pendente ou importada) e por numero+emitente na AR_Imp. */
function af_nf_duplicada(string $chave): ?array
{
    $d = af_chave_dados($chave);
    $r = query('SELECT t.AR_Temp_Id, ai.Doc_Numero
        FROM msoft.AR_Temp t
        LEFT JOIN msoft.AR_Imp ai ON ai.AR_Temp_Id = t.AR_Temp_Id
        WHERE t.NF_Chave = ?', [$chave]);
    if ($r) {
        return ['temp_id' => (int) $r[0]['AR_Temp_Id'],
                'nf' => $r[0]['Doc_Numero'] ?: $d['num']];
    }
    if ($d['num'] === '' || $d['doc'] === '') { return null; }
    $r = query('SELECT AR_Temp_Id, Doc_Numero FROM msoft.AR_Imp
        WHERE Doc_Numero = ? AND Emit_Doc = ?', [$d['num'], $d['doc']]);
    if ($r) {
        return ['temp_id' => (int) $r[0]['AR_Temp_Id'],
                'nf' => $r[0]['Doc_Numero']];
    }
    return ['temp_id' => null, 'nf' => $d['num']];
}

/** Um registro completo (sem o PDF — esse sai por ar-temp-pdf). */
function af_get(int $id): ?array
{
    $r = query('SELECT AR_Temp_Id, Base, Centro_Cod, Centro_Nome,
            Pedido_CentroNumero, NF_Chave, NF_Xml, NF_Bol, Campos, Usuario,
            CONVERT(varchar(19), CriadoEm, 120) CriadoEm,
            CONVERT(varchar(19), ImportadoEm, 120) ImportadoEm, QtdDiv,
            ErroImp, PedAutObs,
            CASE WHEN NF_Pdf IS NULL THEN 0 ELSE 1 END temPdf,
            CASE WHEN NF_Xml IS NULL THEN 0 ELSE 1 END temXml,
            CASE WHEN EXISTS (SELECT 1 FROM msoft.AR_Imp ai
                    WHERE ai.AR_Temp_Id = t.AR_Temp_Id)
                THEN 1 ELSE 0 END temImp
        FROM msoft.AR_Temp t WHERE AR_Temp_Id = ?', [$id]);
    if (!$r) { return null; }
    $r = $r[0];
    $r['NF_Xml'] = $r['NF_Xml'] === null ? null : af_blob_str($r['NF_Xml']);
    $r['NF_Bol'] = $r['NF_Bol'] === null ? null : af_blob_str($r['NF_Bol']);
    return $r;
}

/** Bytes do PDF de um registro (ou null). */
function af_pdf(int $id): ?string
{
    $r = query('SELECT NF_Pdf FROM msoft.AR_Temp WHERE AR_Temp_Id = ?', [$id]);
    if (!$r || $r[0]['NF_Pdf'] === null) { return null; }
    return af_blob_str($r[0]['NF_Pdf']);
}

/** Grava/atualiza o XML de um registro e extrai a chave dele. */
function af_xml_atualizar(int $id, string $xml): ?string
{
    $chave = af_xml_chave($xml);
    af_blob_salvar($id, 'NF_Xml', $xml);
    execute('UPDATE msoft.AR_Temp SET ErroImp = NULL WHERE AR_Temp_Id = ?',
        [$id]);
    if ($chave !== null) {
        execute('UPDATE msoft.AR_Temp SET NF_Chave = ? WHERE AR_Temp_Id = ?',
            [$chave, $id]);
    }
    return $chave;
}

function af_blob_str(mixed $v): string
{
    return is_resource($v) ? (string) stream_get_contents($v) : (string) $v;
}

/** Junta os arquivos enviados num ZIP temporario (fotos -> pag01.ext;
 *  boletos -> bol01.ext; um PDF anexado -> anexo.pdf) e devolve o
 *  caminho do zip. O envio fica leve: PDF pesquisavel + chave sao
 *  gerados sob demanda, no "Importar Dados" da fila (af_processar). */
function af_fotos_zip(array $imgs, ?string $pdfAnexo,
                      ?string $chaveFoto = null, array $bols = [],
                      ?string $bolPdf = null): string
{
    $zip = tempnam(sys_get_temp_dir(), 'nfzip_');
    $z = new ZipArchive();
    if ($z->open($zip, ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException('[AR-305] Falha ao montar o pacote de imagens.');
    }
    if ($chaveFoto !== null) {
        $z->addFile($chaveFoto, 'chave.jpg');
    }
    $extOk = ['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif'];
    foreach ($imgs as $i => $a) {
        $ext = strtolower(pathinfo((string) ($a['name'] ?? ''), PATHINFO_EXTENSION));
        $ext = in_array($ext, $extOk, true) ? '.' . $ext : '.jpg';
        $z->addFile($a['tmp'],
            'pag' . str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) . $ext);
    }
    foreach ($bols as $i => $a) {
        $ext = strtolower(pathinfo((string) ($a['name'] ?? ''), PATHINFO_EXTENSION));
        $ext = in_array($ext, $extOk, true) ? '.' . $ext : '.jpg';
        $z->addFile($a['tmp'],
            'bol' . str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) . $ext);
    }
    if ($pdfAnexo !== null) {
        $z->addFile($pdfAnexo, 'anexo.pdf');
    }
    if ($bolPdf !== null) {
        $z->addFile($bolPdf, 'boleto.pdf');
    }
    $z->close();
    return $zip;
}

/** OCR da foto dedicada da chave de acesso (close-up): varias
 *  segmentacoes + whitelist de digitos. Devolve os 44 digitos ou null. */
function af_chave_da_foto(string $foto): ?string
{
    $prep = ar_prepara_imagem($foto);
    if ($prep === $foto) {
        // formato que o gd nao le (HEIC do iPhone) — converte antes
        $conv = $foto . '.jpg';
        shell_exec('heif-convert ' . escapeshellarg($foto)
            . ' ' . escapeshellarg($conv) . ' 2>/dev/null');
        if (is_file($conv)) {
            $prep = ar_prepara_imagem($conv);
            @unlink($conv);
        }
    }
    $alvo = escapeshellarg($prep);
    $txt = (string) shell_exec("tesseract $alvo stdout -l por 2>/dev/null");
    foreach (['--psm 11 -l por',
              '--psm 6 -c tessedit_char_whitelist=0123456789',
              '--psm 7 -c tessedit_char_whitelist=0123456789'] as $op) {
        if (ar_extrair_chave($txt) !== null) { break; }
        $txt .= "\n" . (string) shell_exec(
            "tesseract $alvo stdout $op 2>/dev/null");
    }
    if (ar_extrair_chave($txt) === null) {
        // foto escura: repete as tentativas na versao realcada
        $enh = ar_realca_imagem($prep);
        $al = escapeshellarg($enh);
        $txt .= "\n" . (string) shell_exec("tesseract $al stdout -l por 2>/dev/null");
        foreach (['--psm 11 -l por',
                  '--psm 6 -c tessedit_char_whitelist=0123456789'] as $op) {
            if (ar_extrair_chave($txt) !== null) { break; }
            $txt .= "\n" . (string) shell_exec(
                "tesseract $al stdout $op 2>/dev/null");
        }
        if ($enh !== $prep) { @unlink($enh); }
    }
    if ($prep !== $foto) { @unlink($prep); }
    return ar_extrair_chave($txt);
}

/** Une pdfs com pdfunite; devolve os bytes do pdf unido. */
function af_pdfunite(array $pags): string
{
    $uni = tempnam(sys_get_temp_dir(), 'nfuni_');
    shell_exec('pdfunite ' . implode(' ', array_map('escapeshellarg', $pags))
        . ' ' . escapeshellarg($uni));
    $r = (string) @file_get_contents($uni);
    @unlink($uni);
    return $r;
}

/** Processamento sob demanda no "Carregar": se o blob gravado for o ZIP
 *  das fotos, monta o PDF pesquisavel (tesseract+pdfunite), grava de
 *  volta em NF_Pdf e extrai a chave de acesso; se for um PDF pronto,
 *  apenas extrai a chave. Devolve a chave (ou a ja existente). */
function af_processar(int $id): ?string
{
    $r = query('SELECT NF_Chave, NF_Pdf FROM msoft.AR_Temp
        WHERE AR_Temp_Id = ?', [$id]);
    if (!$r) { throw new RuntimeException('[AR-209] Registro não encontrado.'); }
    $chave = $r[0]['NF_Chave'];
    if ($r[0]['NF_Pdf'] === null) { return $chave; }
    $dados = af_blob_str($r[0]['NF_Pdf']);
    if (str_starts_with($dados, 'PK')) {
        // pacote zip das fotos: extrai e monta o pdf pesquisavel
        $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'nfz_' . uniqid();
        @mkdir($dir);
        $zp = $dir . DIRECTORY_SEPARATOR . 'pacote.zip';
        file_put_contents($zp, $dados);
        $z = new ZipArchive();
        $z->open($zp);
        $z->extractTo($dir);
        $z->close();
        @unlink($zp);
        // NF: fotos pag* + pdf anexado -> NF_Pdf
        $imgs = glob($dir . DIRECTORY_SEPARATOR . 'pag*') ?: [];
        sort($imgs);
        $pags = [];
        if ($imgs) {
            $t = af_fotos_pdf($imgs);
            if ($t !== '') { $pags[] = $t; }
        }
        foreach (glob($dir . DIRECTORY_SEPARATOR . 'anexo*.pdf') ?: [] as $a) {
            $pags[] = $a;
        }
        if ($pags) {
            $pdf = count($pags) === 1
                ? (string) file_get_contents($pags[0])
                : af_pdfunite($pags);
            if ($pdf !== '') {
                af_blob_salvar($id, 'NF_Pdf', $pdf);
                $dados = $pdf;
            }
        }
        // Boletos: fotos bol* + pdf de boleto -> NF_Bol (item separado
        // na digitalizacao, como o ERP: 1 DocDigItem por anexo)
        $bols = glob($dir . DIRECTORY_SEPARATOR . 'bol*') ?: [];
        sort($bols);
        $bpags = [];
        if ($bols) {
            $t = af_fotos_pdf($bols);
            if ($t !== '') { $bpags[] = $t; }
        }
        foreach (glob($dir . DIRECTORY_SEPARATOR . 'boleto*.pdf') ?: [] as $a) {
            $bpags[] = $a;
        }
        if ($bpags) {
            $bpdf = count($bpags) === 1
                ? (string) file_get_contents($bpags[0])
                : af_pdfunite($bpags);
            if ($bpdf !== '') {
                af_blob_salvar($id, 'NF_Bol', $bpdf);
            }
        }
        foreach ($bpags as $p) { @unlink($p); }
        // sem chave ainda: OCR so do close-up (chave.jpg) — barato,
        // nao precisa OCR das paginas (o pdf agora e so imagem)
        if ($chave === null) {
            $cf = $dir . DIRECTORY_SEPARATOR . 'chave.jpg';
            if (is_file($cf)) {
                $chave = af_chave_da_foto($cf);
                if ($chave !== null) {
                    execute('UPDATE msoft.AR_Temp SET NF_Chave = ?
                        WHERE AR_Temp_Id = ?', [$chave, $id]);
                }
            }
        }
        foreach ($pags as $p) { @unlink($p); }
        foreach (glob($dir . DIRECTORY_SEPARATOR . '*') ?: [] as $f) {
            @unlink($f);
        }
        @rmdir($dir);
    }
    if ($chave === null && $dados !== '') {
        $tmp = tempnam(sys_get_temp_dir(), 'nf_');
        file_put_contents($tmp, $dados);
        $chave = ar_extrair_chave(ar_texto_pdf($tmp));
        @unlink($tmp);
        if ($chave !== null) {
            execute('UPDATE msoft.AR_Temp SET NF_Chave = ? WHERE AR_Temp_Id = ?',
                [$chave, $id]);
        }
    }
    return $chave;
}

/** Chave de acesso a partir do XML da NF-e (atributo Id do infNFe). */
function af_xml_chave(string $xml): ?string
{
    if (preg_match('/NFe(\d{44})/', $xml, $m) && ar_chave_dv_ok($m[1])) {
        return $m[1];
    }
    return ar_extrair_chave($xml);
}

/** Importacao completa de um registro da fila ("Importar Dados" do
 *  /ar-fila): garante chave (pdf+ocr), baixa o XML pela SEFAZ/Sefin
 *  com os certificados A1, faz o parse, grava AR_Imp* e calcula as
 *  divergencias Pedido x NF no servidor. Devolve ['ok','etapa','chave',
 *  'div','erro']. */
function af_importar(int $id, bool $forcar = false): array
{
    $reg = af_get($id);
    if (!$reg) {
        return ['ok' => false, 'etapa' => 'registro',
                'erro' => '[AR-210] Registro não encontrado.'];
    }
    $erroAnt = trim((string) ($reg['ErroImp'] ?? ''));
    if ($erroAnt !== '') {
        if (!$forcar) {
            // erro persistido: o lote nao reprocessa — so retry explicito
            return ['ok' => false, 'etapa' => 'erro',
                    'erro' => $erroAnt];
        }
        execute('UPDATE msoft.AR_Temp SET ErroImp = NULL
            WHERE AR_Temp_Id = ?', [$id]);
    }
    // 1) garante a chave: ausente OU invalida (mes/modelo/DV), tenta
    //    resgatar escaneando a NF anexada — OCR do close-up da chave e
    //    texto do PDF pesquisavel das paginas (af_processar)
    $chave = preg_replace('/\D/', '', (string) ($reg['NF_Chave'] ?? ''));
    if (!ar_chave_valida($chave) && $reg['temPdf']) {
        if ($chave !== '') {
            // chave gravada corrompida: zera p/ o scanner tentar de novo
            execute('UPDATE msoft.AR_Temp SET NF_Chave = NULL
                WHERE AR_Temp_Id = ?', [$id]);
        }
        $chave = (string) af_processar($id);
        if (!ar_chave_valida($chave)) { $chave = ''; }
    }
    $xml = (string) ($reg['NF_Xml'] ?? '');
    $falha = static function (string $etapa, string $erro,
                             ?string $ch = null) use ($id): array {
        execute('UPDATE msoft.AR_Temp SET ErroImp = ? WHERE AR_Temp_Id = ?',
            [$erro, $id]);
        return ['ok' => false, 'etapa' => $etapa, 'chave' => $ch,
                'erro' => $erro];
    };
    if (!ar_chave_valida($chave) && $xml === '') {
        execute('UPDATE msoft.AR_Temp SET ImportadoEm = NULL, QtdDiv = NULL
            WHERE AR_Temp_Id = ?', [$id]);
        return $falha('chave', $chave === ''
            ? '[AR-308] Chave não identificada.'
            : '[AR-303] Chave inválida (mês/modelo/dígito não conferem) — recapture '
                . 'a foto da chave.');
    }
    // 2) baixa o XML se ainda nao existir (anexado manualmente conta)
    if ($xml === '') {
        $r = sefaz_baixar_pela_chave($chave);
        $msgMd = '';
        if (!$r['xml']) {
            // fallback: meudanfe busca pela chave sem certificado —
            // cobre notas fora do prazo de manifestacao da SEFAZ
            $md = meudanfe_baixar($chave, [
                'centro' => (string) ($reg['Centro_Cod'] ?? ''),
                'pedido' => (int) ($reg['Pedido_CentroNumero'] ?? 0)]);
            if ($md['xml']) {
                $r = $md;
            } else {
                $msgMd = ' ' . $md['msg'];
            }
        }
        if (!$r['xml']) {
            $erro = $r['msg'] !== '' ? '[AR-312] ' . $r['msg'] : '[AR-309] XML não localizado.';
            if (preg_match('/fora de prazo|632/i', $erro)) {
                $erro = '[AR-310] A nota fiscal está fora do prazo de consulta '
                    . 'online.';
            }
            return $falha('xml', $erro . $msgMd, $chave);
        }
        $xml = $r['xml'];
        af_xml_atualizar($id, $xml);
    }
    // 3) parse + grava nas tabelas normalizadas
    try {
        $imp = af_xml_parse($xml);
    } catch (Throwable $t) {
        return $falha('xml', '[AR-311] XML inválido: ' . $t->getMessage(), $chave);
    }
    // 4) divergencias Pedido x NF (mesma regra do comparador da tela)
    $div = af_divergencias($reg['Base'], $reg['Centro_Cod'],
        (int) $reg['Pedido_CentroNumero'], $imp);
    $imp['divs'] = $div['divs'];
    $imp['itens'] = $div['itens'];
    $imp['cab']['ped_forn'] = $div['ped_forn'];
    $imp['cab']['ped_total'] = $div['ped_total'];
    af_imp_gravar($id, $imp);
    $qtdDiv = count($div['divs']);
    // regra da fila: pedido AINDA NAO autorizado — os dados ficam
    // salvos (AR_Imp*) mas o registro leva a observacao PedAutObs e
    // o evento vai para a auditoria permanente; pedido autorizado
    // segue o fluxo normal para a tela de AR
    $pedAut = $div['ped_aut'] ?? null;
    if ($pedAut === false) {
        $obs = 'Pedido ainda não autorizado — nota importada '
            . 'aguardando a autorização do pedido';
        execute('UPDATE msoft.AR_Temp SET PedAutObs = ?
            WHERE AR_Temp_Id = ?', [$obs, $id]);
        af_auditoria($id, $reg, $obs);
    } else {
        execute('UPDATE msoft.AR_Temp SET PedAutObs = NULL
            WHERE AR_Temp_Id = ?', [$id]);
    }
    execute('UPDATE msoft.AR_Temp
        SET ImportadoEm = sysdatetime(), QtdDiv = ?, ErroImp = NULL
        WHERE AR_Temp_Id = ?', [$qtdDiv, $id]);
    return ['ok' => true, 'etapa' => 'fim', 'chave' => $chave,
            'div' => $qtdDiv, 'tipo' => $imp['tipo'], 'pedAut' => $pedAut,
            'forn' => $div['ped_forn'], 'vlr' => $div['ped_total']];
}

/** O pedido ja foi autorizado? (Instrucao_Data preenchida — mesma
 *  regra da tela de pedidos: aut = NOT NULL). null = nao encontrado. */
function af_ped_autorizado(string $base, string $centro,
                           int $pedCen): ?bool
{
    $centroC = preg_replace('/\D/', '', $centro);
    $emp = substr($centro, 0, strlen($centro) - 6);
    $fil = substr($centroC, 0, 2);
    $cen = substr($centroC, 2, 4);
    if ($emp === '' || $fil === '' || $cen === '') { return null; }
    try {
        $r = query("SELECT Instrucao_Data FROM Pedido
            WHERE Pedido_CentroNumero = ?
              AND RTRIM(Empresa_Cod)+RTRIM(Filial_Cod)+RTRIM(Centro_Cod) = ?",
            [$pedCen, $emp . $fil . $cen], rar_banco($base));
    } catch (Throwable) {
        return null;
    }
    if (!$r) { return null; }
    return $r[0]['Instrucao_Data'] !== null;
}

/** Evento permanente de auditoria da fila (msoft.AR_Auditoria — criada
 *  por scripts/migrar_ar_pedaut.sql; ate a tabela existir a chamada e
 *  ignorada e a obs continua visivel em AR_Temp.PedAutObs). */
function af_auditoria(int $tempId, array $reg, string $obs): void
{
    try {
        $ja = query('SELECT 1 x FROM msoft.AR_Auditoria
            WHERE AR_Temp_Id = ? AND Obs = ?', [$tempId, $obs]);
        if ($ja) { return; }
        execute('INSERT INTO msoft.AR_Auditoria
            (AR_Temp_Id, Base, Centro_Cod, Pedido_CentroNumero,
             NF_Chave, Obs, Usuario)
            VALUES (?,?,?,?,?,?,?)',
            [$tempId, (string) $reg['Base'], (string) $reg['Centro_Cod'],
             (int) $reg['Pedido_CentroNumero'],
             $reg['NF_Chave'] ?? null, $obs,
             (string) ($_SESSION['usuario'] ?? '')]);
    } catch (Throwable) {
        // tabela ainda nao criada no CGGestao
    }
}

/** Parse do XML da NF em array normalizado (cab + itens + parcelas).
 *  Aceita NF-e (infNFe) e, de forma minima, NFS-e nacional. */
function af_xml_parse(string $xml): array
{
    $prev = libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    if (!$doc->loadXML($xml)) {
        libxml_use_internal_errors($prev);
        throw new RuntimeException('[AR-306] não é um XML válido');
    }
    libxml_use_internal_errors($prev);
    $xp = new DOMXPath($doc);
    $tx = static function (DOMNode $ctx, string $tag) use ($xp): string {
        $n = $xp->query('./*[local-name()="' . $tag . '"]', $ctx);
        return $n && $n->length ? trim((string) $n->item(0)->textContent) : '';
    };
    $num = static function (DOMNode $ctx, string $tag) use ($tx): float {
        return (float) $tx($ctx, $tag);
    };
    $one = static function (string $path) use ($xp): ?DOMNode {
        $n = $xp->query($path);
        return $n && $n->length ? $n->item(0) : null;
    };
    $cab = ['chave' => null, 'numero' => null, 'serie' => null, 'data' => null,
            'natop' => null, 'emit_doc' => null, 'emit_nome' => null,
            'dest_doc' => null, 'uf' => null, 'mun_cod' => null,
            'vNF' => null, 'vIPI' => null, 'vDesc' => null, 'vOutro' => null,
            'vICMS' => null, 'vST' => null, 'infAdic' => null];
    $itens = []; $parcs = [];
    $inf = $one('//*[local-name()="infNFe"]');
    if ($inf) {
        $cab['chave'] = preg_replace('/^NFe/', '',
            (string) $inf->attributes->getNamedItem('Id')->nodeValue);
        foreach (['ide', 'emit', 'dest'] as $t) {
            ${'e_' . $t} = $one('.//*[local-name()="infNFe"]/*[local-name()="'
                . $t . '"]') ?: $inf;
        }
        $e_enderEmit = $one('.//*[local-name()="infNFe"]/*[local-name()="emit"]'
            . '/*[local-name()="enderEmit"]') ?: $inf;
        $tot = $one('//*[local-name()="ICMSTot"]') ?: $inf;
        $cab['numero'] = $tx($e_ide, 'nNF');
        $cab['serie'] = $tx($e_ide, 'serie');
        $cab['data'] = substr($tx($e_ide, 'dhEmi') ?: $tx($e_ide, 'dEmi'), 0, 19);
        $cab['natop'] = $tx($e_ide, 'natOp');
        $cab['emit_doc'] = $tx($e_emit, 'CNPJ') ?: $tx($e_emit, 'CPF');
        $cab['emit_nome'] = $tx($e_emit, 'xNome');
        $cab['dest_doc'] = $e_dest !== $inf
            ? ($tx($e_dest, 'CNPJ') ?: $tx($e_dest, 'CPF')) : null;
        $cab['uf'] = $tx($e_enderEmit, 'UF');
        $cab['mun_cod'] = $tx($e_enderEmit, 'cMun');
        $cab['vNF'] = $num($tot, 'vNF');
        $cab['vIPI'] = $num($tot, 'vIPI');
        $cab['vDesc'] = $num($tot, 'vDesc');
        $cab['vOutro'] = $num($tot, 'vOutro');
        $cab['vICMS'] = $num($tot, 'vICMS');
        $cab['vST'] = $num($tot, 'vST');
        $infAd = $one('//*[local-name()="infAdic"]');
        $cab['infAdic'] = $infAd
            ? ($tx($infAd, 'infCpl') ?: $tx($infAd, 'infAdFisco')) : null;
        foreach ($xp->query('.//*[local-name()="infNFe"]/*[local-name()="det"]')
                 ?: [] as $i => $det) {
            $p = $xp->query('./*[local-name()="prod"]', $det);
            $prod = $p && $p->length ? $p->item(0) : $det;
            $im = $xp->query('./*[local-name()="imposto"]', $det);
            $imp = $im && $im->length ? $im->item(0) : $det;
            $itens[] = ['seq' => $i + 1, 'pedIx' => $i + 1,
                'cprod' => $tx($prod, 'cProd'), 'xprod' => $tx($prod, 'xProd'),
                'unid' => $tx($prod, 'uCom'), 'qtd' => $num($prod, 'qCom'),
                'vun' => $num($prod, 'vUnCom'), 'vprod' => $num($prod, 'vProd'),
                'vdesc' => $num($prod, 'vDesc'), 'vipi' => $num($imp, 'vIPI')];
        }
        foreach ($xp->query('//*[local-name()="dup"]') ?: [] as $i => $dup) {
            $parcs[] = ['seq' => $i + 1, 'nDup' => $tx($dup, 'nDup'),
                'dVenc' => substr($tx($dup, 'dVenc'), 0, 10) ?: null,
                'vDup' => $num($dup, 'vDup')];
        }
        return ['tipo' => 'nfe', 'cab' => $cab,
                'itens' => $itens, 'parcs' => $parcs, 'divs' => []];
    }
    // NFS-e nacional: campos minimos (sem itens/parcelas)
    $nfse = $one('//*[local-name()="infNFSe"]')
        ?: $one('//*[local-name()="NFSe"]');
    if (!$nfse) {
        throw new RuntimeException('[AR-307] tag infNFe/infNFSe não encontrada');
    }
    $cab['chave'] = (string) ($one('//*[local-name()="chNFSe"]')
        ?->textContent ?? '') ?: null;
    $cab['numero'] = (string) ($one('//*[local-name()="nNFSe"]')
        ?->textContent ?? '') ?: null;
    $cab['data'] = substr((string) ($one('//*[local-name()="dhProc"]')
        ?->textContent ?? ''), 0, 19) ?: null;
    $prest = $one('//*[local-name()="emit"]') ?: $nfse;
    $cab['emit_doc'] = $tx($prest, 'CNPJ') ?: $tx($prest, 'CPF');
    $cab['emit_nome'] = $tx($prest, 'xNome');
    $toma = $one('//*[local-name()="toma"]');
    if ($toma) {
        $cab['dest_doc'] = $tx($toma, 'CNPJ') ?: $tx($toma, 'CPF');
    }
    // valor bruto do servico (o ERP grava Ent_DocValor bruto e abate o
    // ISS retido no titulo): vServ/vServPrest/ValorServicos antes de vLiq
    $cab['vNF'] = (float) (($one('//*[local-name()="vServ"]')
        ?->textContent ?? '') ?: ($one('//*[local-name()="vServPrest"]')
        ?->textContent ?? '') ?: ($one('//*[local-name()="ValorServicos"]')
        ?->textContent ?? '') ?: ($one('//*[local-name()="vLiq"]')
        ?->textContent ?? '') ?: ($one('//*[local-name()="ValorLiquidoNfse"]')
        ?->textContent ?? 0));
    // ISS retido: padrao nacional (tpRetISSQN: 2=tomador/3=intermediario)
    // e ABRASF (IssRetido: S/1=sim). So vira Valor_ISS quando retido.
    $retido = null;
    $n = $xp->query('.//*[local-name()="tpRetISSQN"]', $nfse);
    if ($n && $n->length) {
        $retido = in_array(trim($n->item(0)->textContent), ['2', '3'], true);
    } else {
        $n = $xp->query('.//*[local-name()="IssRetido" or local-name()="ISSRetido" or local-name()="issRetido"]', $nfse);
        $v = $n && $n->length ? strtoupper(trim($n->item(0)->textContent)) : '';
        if (in_array($v, ['S', 'SIM', 'TRUE', '1'], true)) { $retido = true; }
        elseif (in_array($v, ['N', 'NAO', 'FALSE', '0'], true)) { $retido = false; }
    }
    $issV = 0.0;
    $issRetTag = false;
    foreach (['vISSRet', 'vISSRetido', 'ValorIssRetido', 'vISSQNRet',
              'vISS', 'vISSQN', 'ValorIss', 'valorISS'] as $tg) {
        $n = $xp->query('.//*[local-name()="' . $tg . '"]', $nfse);
        if ($n && $n->length && (float) $n->item(0)->textContent > 0) {
            $issV = (float) $n->item(0)->textContent;
            $issRetTag = str_contains($tg, 'Ret');
            break;
        }
    }
    $cab['vISS'] = ($issV > 0 && ($retido === true || ($retido === null && $issRetTag)))
        ? $issV : 0.0;
    // municipio de prestacao (para o credor do doc OE do ISS)
    foreach (['xLocPrestacao', 'cLocPrestacao', 'cLocIncid', 'xLocIncid',
              'xLocEmi', 'cLocEmi', 'codigoMunicipio', 'Municipio', 'cMun'] as $tg) {
        $n = $xp->query('.//*[local-name()="' . $tg . '"]', $nfse);
        if ($n && $n->length && trim($n->item(0)->textContent) !== '') {
            $cab['mun_cod'] = trim($n->item(0)->textContent);
            break;
        }
    }
    return ['tipo' => 'nfse', 'cab' => $cab,
            'itens' => $itens, 'parcs' => $parcs, 'divs' => []];
}

/** Divergencias Pedido x NF no servidor — mesma regra do comparador
 *  da tela: pedIx inicial = seq, alias (Insumo_Alias) reatribui pelo
 *  cProd do fornecedor; itens da NF repetidos somam; tolerancias
 *  qtd 0,005 / valor 0,01. Devolve itens c/ pedIx + linhas de
 *  divergencia prontas para a AR_Imp_Div. */
function af_divergencias(string $base, string $centro, int $pedido,
                         array $imp): array
{
    $itens = $imp['itens'];
    $d = null;
    try {
        $d = pedido_detalhe($base, (string) $pedido, rar_banco($base), $centro);
    } catch (Throwable) {
        $d = null;
    }
    if (!$d || !$d['itens']) {
        // pedido nao encontrado: todos os itens da NF ficam divergentes
        $divs = [];
        foreach ($itens as $nf) {
            $divs[] = ['item' => '—', 'cod' => $nf['cprod'],
                'desc' => $nf['xprod'], 'qPed' => null, 'qNf' => $nf['qtd'],
                'dQ' => null, 'tPed' => null, 'tNf' => $nf['vprod'],
                'dV' => null, 'obs' => 'Pedido não encontrado'];
        }
        return ['itens' => $itens, 'divs' => $divs, 'ped_aut' => null,
                'ped_forn' => null, 'ped_total' => null];
    }
    $pedItens = $d['itens'];
    $pedTotal = 0.0;
    foreach ($pedItens as $pd) {
        $pedTotal += (float) ($pd['Total_Item'] ?? 0);
    }
    // alias aprendidos: cProd -> insumo -> nº do item do pedido
    $cre = trim((string) ($d['cab']['Cre_Cod'] ?? ''));
    $mapa = $cre !== '' ? ia_mapa($base, $cre,
        array_column($itens, 'cprod')) : [];
    if ($mapa) {
        foreach ($itens as &$nf) {
            $a = $mapa[$nf['cprod']] ?? null;
            if (!$a) { continue; }
            foreach ($pedItens as $i => $pd) {
                if (($pd['Insumo_CodC'] ?? '') === $a['insumo']) {
                    $v = (int) $pd['PedItem_Item'] ?: ($i + 1);
                    $nf['pedIx'] = $v;
                    break;
                }
            }
        }
        unset($nf);
    }
    // agrupa NF por item do pedido (ordena estavel por pedIx+seq)
    usort($itens, static fn($a, $b) =>
        ($a['pedIx'] <=> $b['pedIx']) ?: ($a['seq'] <=> $b['seq']));
    $grupos = [];
    foreach ($itens as $nf) { $grupos[$nf['pedIx']][] = $nf; }
    $divs = []; $usados = [];
    foreach ($pedItens as $i => $pd) {
        $num = (int) $pd['PedItem_Item'] ?: ($i + 1);
        $g = $grupos[$num] ?? [];
        $usados[$num] = true;
        $sq = 0.0; $sv = 0.0;
        foreach ($g as $nf) { $sq += $nf['qtd']; $sv += $nf['vprod']; }
        $qp = (float) ($pd['PedItem_Quantidade'] ?? 0);
        $tp = (float) ($pd['Total_Item'] ?? 0);
        $falta = !$g;
        $difQ = abs($sq - $qp) > 0.005;
        $difV = abs($sv - $tp) > 0.01;
        if (!$falta && !$difQ && !$difV) { continue; }
        $divs[] = ['item' => (string) $pd['PedItem_Item'],
            'cod' => $pd['Insumo_CodC'] ?? '',
            'desc' => $pd['Especificacao'] ?? '',
            'qPed' => $qp, 'qNf' => $falta ? null : $sq,
            'dQ' => $falta ? null : $sq - $qp,
            'tPed' => $tp, 'tNf' => $falta ? null : $sv,
            'dV' => $falta ? null : $sv - $tp,
            'obs' => $falta ? 'Sem item na NF'
                : ($difQ && $difV ? 'Quantidade e valor divergentes'
                : ($difQ ? 'Quantidade divergente' : 'Valor divergente'))];
    }
    foreach ($itens as $nf) {
        if (isset($usados[$nf['pedIx']])) { continue; }
        $divs[] = ['item' => '—', 'cod' => $nf['cprod'],
            'desc' => $nf['xprod'], 'qPed' => null, 'qNf' => $nf['qtd'],
            'dQ' => null, 'tPed' => null, 'tNf' => $nf['vprod'],
            'dV' => null,
            'obs' => 'Item da NF sem item ' . $nf['pedIx'] . ' no pedido'];
    }
    return ['itens' => $itens, 'divs' => $divs,
            'ped_aut' => !empty($d['cab']['Instrucao_Data']),
            'ped_forn' => trim((string) ($d['cab']['Fornecedor'] ?? '')) ?: null,
            'ped_total' => $pedTotal];
}

/** Grava (substitui) o importado do registro nas tabelas AR_Imp*. */
function af_imp_gravar(int $id, array $imp): void
{
    $cab = $imp['cab'];
    execute('DELETE FROM msoft.AR_Imp WHERE AR_Temp_Id = ?', [$id]);
    $rows = query('INSERT INTO msoft.AR_Imp
        (AR_Temp_Id, Tipo, NF_Chave, Doc_Numero, Doc_Serie, Doc_Data,
         NatOp, Emit_Doc, Emit_Nome, Dest_Doc, UF, Municipio_Cod,
         Valor_NF, Valor_IPI, Valor_Desc, Valor_Outras, Valor_ICMS,
         Valor_ST, Valor_ISS, InfAdic, QtdItens, QtdParc, QtdDiv,
         Ped_Fornecedor, Ped_Valor, Usuario)
        OUTPUT INSERTED.AR_Imp_Id AS id
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?)',
        [$id, $imp['tipo'], $cab['chave'], $cab['numero'], $cab['serie'],
         $cab['data'], $cab['natop'], $cab['emit_doc'], $cab['emit_nome'],
         $cab['dest_doc'], $cab['uf'], $cab['mun_cod'],
         $cab['vNF'], $cab['vIPI'], $cab['vDesc'], $cab['vOutro'],
         $cab['vICMS'], $cab['vST'], $cab['vISS'] ?? null, $cab['infAdic'],
         count($imp['itens']), count($imp['parcs']), count($imp['divs']),
         $cab['ped_forn'] ?? null, $cab['ped_total'] ?? null,
         (string) ($_SESSION['usuario'] ?? '')]);
    $impId = (int) ($rows[0]['id'] ?? 0);
    foreach ($imp['itens'] as $it) {
        execute('INSERT INTO msoft.AR_Imp_Item
            (AR_Imp_Id, Seq, Ped_Item, cProd, xProd, Unid, Qtd,
             Vlr_Unit, Vlr_Prod, Vlr_Desc, Vlr_IPI)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$impId, $it['seq'], $it['pedIx'], $it['cprod'], $it['xprod'],
             $it['unid'], $it['qtd'], $it['vun'], $it['vprod'],
             $it['vdesc'], $it['vipi']]);
    }
    foreach ($imp['parcs'] as $p) {
        execute('INSERT INTO msoft.AR_Imp_Parc
            (AR_Imp_Id, Seq, nDup, dVenc, vDup) VALUES (?, ?, ?, ?, ?)',
            [$impId, $p['seq'], $p['nDup'], $p['dVenc'], $p['vDup']]);
    }
    foreach ($imp['divs'] as $dv) {
        execute('INSERT INTO msoft.AR_Imp_Div
            (AR_Imp_Id, Ped_Item, Codigo, Descricao, Qtd_Ped, Qtd_NF,
             Dif_Qtd, Tot_Ped, Tot_NF, Dif_Val, Obs)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$impId, $dv['item'], $dv['cod'], $dv['desc'], $dv['qPed'],
             $dv['qNf'], $dv['dQ'], $dv['tPed'], $dv['tNf'], $dv['dV'],
             $dv['obs']]);
    }
}

/** Dados importados de um registro da fila (AR_Imp + filhas) prontos
 *  para preencher a tela de inclusao — sem re-parsear o XML. */
function af_imp_get(int $tempId): ?array
{
    $imp = query('SELECT AR_Imp_Id, Tipo, NF_Chave, Doc_Numero, Doc_Serie,
            CONVERT(varchar(19), Doc_Data, 120) Doc_Data, NatOp, Emit_Doc,
            Emit_Nome, Dest_Doc, UF, Municipio_Cod, Valor_NF, Valor_IPI,
            Valor_Desc, Valor_Outras, Valor_ICMS, Valor_ST, Valor_ISS, InfAdic,
            QtdItens, QtdParc, QtdDiv, Ped_Fornecedor, Ped_Valor
        FROM msoft.AR_Imp WHERE AR_Temp_Id = ?', [$tempId]);
    if (!$imp) { return null; }
    $imp = $imp[0];
    $imp['itens'] = query('SELECT Seq, Ped_Item, cProd, xProd, Unid, Qtd,
            Vlr_Unit, Vlr_Prod, Vlr_Desc, Vlr_IPI
        FROM msoft.AR_Imp_Item WHERE AR_Imp_Id = ? ORDER BY Ped_Item, Seq',
        [$imp['AR_Imp_Id']]);
    $imp['parcs'] = query('SELECT Seq, nDup,
            CONVERT(varchar(10), dVenc, 23) dVenc, vDup
        FROM msoft.AR_Imp_Parc WHERE AR_Imp_Id = ? ORDER BY Seq',
        [$imp['AR_Imp_Id']]);
    $imp['divs'] = query('SELECT Ped_Item, Codigo, Descricao, Qtd_Ped,
            Qtd_NF, Dif_Qtd, Tot_Ped, Tot_NF, Dif_Val, Obs
        FROM msoft.AR_Imp_Div WHERE AR_Imp_Id = ?', [$imp['AR_Imp_Id']]);
    return $imp;
}

/** Junta as fotos em UM pdf temporario — SEM OCR: as imagens sao
 *  embutidas como JPEG (instantaneo, vs ~2-5s de tesseract por pagina).
 *  OCR so e feito no close-up da chave (af_chave_da_foto) quando ela
 *  nao veio do leitor de barras do celular. '' se nenhuma serviu. */
function af_fotos_pdf(array $imgs): string
{
    $pags = []; $lixo = [];
    foreach ($imgs as $img) {
        $prep = ar_prepara_imagem($img);
        if ($prep === $img) {
            // formato que o gd nao le (ex.: HEIC do iPhone) — converte antes
            $conv = $img . '.jpg';
            shell_exec('heif-convert ' . escapeshellarg($img)
                . ' ' . escapeshellarg($conv) . ' 2>/dev/null');
            if (is_file($conv)) {
                $prep = ar_prepara_imagem($conv);
                @unlink($conv);
            }
        }
        if ($prep === $img) { continue; }
        // regrava como JPEG q85 — o prep sai do gd como PNG (pesado)
        $im = @imagecreatefrompng($prep);
        if ($prep !== $img) { @unlink($prep); }
        if (!$im) { continue; }
        $jpg = tempnam(sys_get_temp_dir(), 'nfjpg_');
        imagejpeg($im, $jpg, 85);
        imagedestroy($im);
        $lixo[] = $jpg;
        $pags[] = '<div><img src="data:image/jpeg;base64,'
            . base64_encode((string) file_get_contents($jpg))
            . '" style="width:100%"></div>';
    }
    if (!$pags) { return ''; }
    $d = new Dompdf\Dompdf();
    $d->loadHtml('<!doctype html><html><head><meta charset="utf-8">'
        . '<style>@page{margin:0}body{margin:0}img{display:block}</style>'
        . '</head><body>'
        . implode('<div style="page-break-after:always"></div>', $pags)
        . '</body></html>');
    $d->setPaper('A4', 'portrait');
    $d->render();
    $pdf = tempnam(sys_get_temp_dir(), 'nfpdf_');
    file_put_contents($pdf, $d->output());
    foreach ($lixo as $f) { @unlink($f); }
    return $pdf;
}
