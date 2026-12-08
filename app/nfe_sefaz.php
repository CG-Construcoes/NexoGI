<?php
declare(strict_types=1);

/** Download de XML de NF-e direto da SEFAZ (Ambiente Nacional) com os
 *  certificados A1 das empresas — substitui o download manual no meudanfe.
 *  Fluxo: distDFeInt/consChNFe; se so vier o resumo (resNFe), registra o
 *  evento de Manifestacao do Destinatario "Ciencia da Operacao" (210210)
 *  e repete a consulta — ai o docZip traz o nfeProc completo.
 *  Cada empresa certificada e testada ate achar a destinatária da nota
 *  (o CNPJ do destinatario nao consta na chave). */

use NFePHP\NFe\Tools;
use NFePHP\Common\Certificate;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Empresas com certificado A1 em storage/certs (senhas so no .env:
 *  CERT_SENHA = padrao; CERT_SENHA_PREMIERE = Premiere Santa Cecilia). */
function sefaz_empresas(): array
{
    $d  = dirname(__DIR__) . '/storage/certs';
    $s  = (string) env('CERT_SENHA');
    $sp = (string) env('CERT_SENHA_PREMIERE');
    return [
        'CG Matriz'        => ['cnpj' => '41333691000122', 'rs' => 'C G CONSTRUCOES LTDA',            'uf' => 'CE', 'pfx' => "$d/c_g_construcoes_matriz.pfx",            'senha' => $s],
        'CG Filial SP'     => ['cnpj' => '41333691000203', 'rs' => 'C G CONSTRUCOES LTDA',            'uf' => 'SP', 'pfx' => "$d/cg_filial_sp.pfx",                      'senha' => $s],
        'CG Filial Lavras' => ['cnpj' => '41333691000556', 'rs' => 'C G CONSTRUCOES LTDA',            'uf' => 'MG', 'pfx' => "$d/cg_filial_lavras.pfx",                  'senha' => $s],
        'MGA'              => ['cnpj' => '07426582000111', 'rs' => 'MGA CONSTRUCAO E INCORPORACAO LTDA','uf' => 'CE','pfx' => "$d/mga_construcao_e_incorporacao_ltda.pfx", 'senha' => $s],
        'Conceito Matriz'  => ['cnpj' => '41567661000180', 'rs' => 'CONCEITO VIVER CONSTRUCAO E INCORPORACAO LTDA', 'uf' => 'CE', 'pfx' => "$d/conceito_matriz.pfx",        'senha' => $s],
        'Conceito Filial SP'=>['cnpj' => '41567661000261', 'rs' => 'CONCEITO VIVER CONSTRUCAO E INCORPORACAO LTDA', 'uf' => 'SP', 'pfx' => "$d/conceito_viver_filial_sp.pfx",'senha' => $s],
        'Conceito Julio Gaspar' => ['cnpj' => '66403570000130', 'rs' => 'CONCEITO VIVER JULIO GASPAR SPE LTDA',     'uf' => 'CE', 'pfx' => "$d/conceito_julio_gaspar.pfx",   'senha' => $s],
        'Conceito Parangaba'    => ['cnpj' => '43793073000190', 'rs' => 'CONCEITO VIVER EMPREENDIMENTO PARANGABA SPE LTDA', 'uf' => 'CE', 'pfx' => "$d/conceito_viver_parangaba.pfx", 'senha' => $s],
        'Consorcio CG JFJ' => ['cnpj' => '54059379000134', 'rs' => 'CONSORCIO CG JFJ',                'uf' => 'CE', 'pfx' => "$d/consorcio_cg_jfj.pfx",                  'senha' => $s],
        'Araujo'           => ['cnpj' => '12463901000107', 'rs' => 'ARAUJO PARTICIPACOES LTDA',       'uf' => 'CE', 'pfx' => "$d/araujo_participacoes.pfx",              'senha' => $s],
        'IPE'              => ['cnpj' => '34818767000144', 'rs' => 'IPE PARTICIPACOES S A',           'uf' => 'CE', 'pfx' => "$d/ipe_participacoes.pfx",                 'senha' => $s],
        'Quinta'           => ['cnpj' => '34213198000103', 'rs' => 'QUINTA PARTICIPACOES S A',        'uf' => 'CE', 'pfx' => "$d/quinta_participacoes.pfx",              'senha' => $s],
        'Premiere'         => ['cnpj' => '54702372000199', 'rs' => 'PREMIERE SANTA CECILIA SPE LTDA', 'uf' => 'CE', 'pfx' => "$d/premiere_santa_cecilia.pfx",            'senha' => $sp],
    ];
}

/** Tools autenticado com o .pfx da empresa (tpAmb = producao). */
function sefaz_tools(string $emp): Tools
{
    $e = sefaz_empresas()[$emp] ?? null;
    if (!$e || !is_file($e['pfx'])) {
        throw new RuntimeException("Certificado da empresa {$emp} não encontrado.");
    }
    $cert = Certificate::readPfx(
        (string) file_get_contents($e['pfx']), $e['senha']);
    $cfg = [
        'atualizacao' => date('Y-m-d H:i:s'),
        'tpAmb'       => 1, // producao — os docs sao reais
        'razaosocial' => $e['rs'],
        'cnpj'        => $e['cnpj'],
        'siglaUF'     => $e['uf'],
        'schemes'     => 'PL_009_V4',
        'versao'      => '4.00',
        'tokenIBPT'   => '',
        'CSC'         => '',
        'CSCid'       => '',
        'proxyConf'   => ['proxyIp' => '', 'proxyPort' => '',
                          'proxyUser' => '', 'proxyPass' => ''],
    ];
    $tools = new Tools(json_encode($cfg), $cert);
    $tools->model(55);
    return $tools;
}

/** cStat/xMotivo da resposta SEFAZ; prefere o infEvento (eventos). */
function sefaz_cstat(string $xml): array
{
    $dom = new DOMDocument();
    @$dom->loadXML($xml);
    $xp = new DOMXPath($dom);
    $xp->registerNamespace('nfe', 'http://www.portalfiscal.inf.br/nfe');
    $st = $xp->query('//nfe:infEvento/nfe:cStat');
    if (!$st->length) { $st = $xp->query('//nfe:cStat'); }
    $mo = $xp->query('//nfe:infEvento/nfe:xMotivo');
    if (!$mo->length) { $mo = $xp->query('//nfe:xMotivo'); }
    return [
        'cStat'   => $st->length ? trim($st->item(0)->nodeValue) : '',
        'xMotivo' => $mo->length ? trim($mo->item(0)->nodeValue) : '',
    ];
}

/** docZip do retDistDFeInt: 'xml' se veio o nfeProc, 'res' se so veio
 *  o resumo (resNFe — nota ainda nao manifestada), null se vazio. */
function sefaz_doc_do_retorno(string $resp): ?string
{
    $dom = new DOMDocument();
    @$dom->loadXML($resp);
    foreach ($dom->getElementsByTagName('docZip') as $n) {
        $schema = strtolower((string) $n->getAttribute('schema'));
        $xml = (string) @gzdecode(base64_decode(trim($n->nodeValue)));
        if ($xml === '') { continue; }
        if (str_contains($schema, 'nfeproc') || str_contains($xml, '<nfeProc')) {
            return $xml;
        }
        if (str_contains($schema, 'resnfe') || str_contains($xml, '<resNFe')) {
            return 'res';
        }
    }
    return null;
}

/** Uma tentativa de distDFeInt por chave: devolve o doc (xml|'res') ou
 *  lanca erro com o cStat da SEFAZ. */
function sefaz_tenta_download(Tools $tools, string $chave): ?string
{
    $resp = $tools->sefazDownload($chave);
    $st = sefaz_cstat($resp);
    if ($st['cStat'] !== '' && !in_array($st['cStat'], ['107', '138'], true)) {
        // 107 servico em operacao, 138 documentos localizados
        throw new RuntimeException("SEFAZ {$st['cStat']}: {$st['xMotivo']}");
    }
    return sefaz_doc_do_retorno($resp);
}

/** Registra a ciencia da operacao. Duplicidade (573 — ja manifestada)
 *  tambem conta como sucesso: o objetivo era so liberar o XML. */
function sefaz_manifesta(Tools $tools, string $chave): array
{
    $resp = $tools->sefazManifesta($chave, Tools::EVT_CIENCIA);
    $st = sefaz_cstat($resp);
    $ok = in_array($st['cStat'], ['135', '136', '573'], true);
    return ['ok' => $ok,
            'msg' => $st['xMotivo'] !== '' ? $st['xMotivo'] : $resp];
}

/** Ponto de entrada: baixa o XML completo da NF pela chave de acesso.
 *  Testa cada empresa certificada ate achar a destinatária da nota.
 *  Retorna ['xml'=>?string,'emp'=>?string,'msg'=>string]. */
/** Resume as mensagens por certificado: agrupa detalhes iguais e lista
 *  os certs uma so vez — sem o agrupamento, 13 certs repetiam a mesma
 *  rejeicao da SEFAZ e a msg ficava gigante na tela. */
function sefaz_msgs_resumo(array $msgs): string
{
    $agr = [];
    foreach ($msgs as $m) {
        $p = strpos($m, ': ');
        if ($p === false) {
            $agr[$m][] = '';
            continue;
        }
        $agr[substr($m, $p + 2)][] = substr($m, 0, $p);
    }
    $out = [];
    foreach ($agr as $det => $emps) {
        $emps = array_filter($emps);
        $out[] = $det . ($emps ? ' [' . implode(', ', $emps) . ']' : '');
    }
    return implode(' | ', $out);
}

function sefaz_baixar_nfe(string $chave): array
{
    $chave = preg_replace('/\D/', '', $chave);
    if (strlen($chave) !== 44) {
        return ['xml' => null, 'emp' => null, 'msg' => 'Chave inválida (44 dígitos).'];
    }
    $msgs = [];
    foreach (array_keys(sefaz_empresas()) as $emp) {
        try {
            $tools = sefaz_tools($emp);
            // 1) download direto — pode ja estar manifestada
            $doc = sefaz_tenta_download($tools, $chave);
            if ($doc !== null && $doc !== 'res') {
                return ['xml' => $doc, 'emp' => $emp, 'msg' => 'ok'];
            }
            if ($doc === 'res') {
                // 2) so veio o resumo: manifesta ciencia e repete
                $man = sefaz_manifesta($tools, $chave);
                if (!$man['ok']) {
                    $msgs[] = "{$emp}: manifestação rejeitada — {$man['msg']}";
                    continue;
                }
                sleep(2);
                $doc = sefaz_tenta_download($tools, $chave);
                if ($doc !== null && $doc !== 'res') {
                    return ['xml' => $doc, 'emp' => $emp, 'msg' => 'ok'];
                }
                $msgs[] = "{$emp}: manifestada; SEFAZ ainda liberando o XML — tente de novo em instantes";
            } else {
                $msgs[] = "{$emp}: nenhum documento retornado";
            }
        } catch (Throwable $t) {
            $msgs[] = "{$emp}: " . $t->getMessage();
            // rejeicoes de prazo/estrutura do distDFe sao avaliadas pela
            // SEFAZ antes do destinatario — repetir nos demais certs so
            // gasta tempo (os 13 devolvem a mesma rejeicao)
            if (preg_match('/SEFAZ (630|631|632)\b/', $t->getMessage())) {
                break;
            }
        }
    }
    return ['xml' => null, 'emp' => null,
            'msg' => sefaz_msgs_resumo($msgs)
                ?: 'Nota não localizada para os CNPJs certificados.'];
}

/* ---------- NFS-e (padrao nacional — ADN, API REST com mTLS) ---------- */

/** Extrai cert+chave do .pfx para PEMs temporarios (600) e devolve os
 *  paths; chame nfse_limpa_pem() depois do curl. */
function nfse_pem_do_pfx(string $pfx, string $senha): array
{
    if (!openssl_pkcs12_read((string) file_get_contents($pfx), $d, $senha)) {
        throw new RuntimeException('Não foi possível ler o certificado.');
    }
    $tmp = sys_get_temp_dir() . '/nfse_' . bin2hex(random_bytes(6));
    file_put_contents("$tmp.crt", $d['cert']);  chmod("$tmp.crt", 0600);
    file_put_contents("$tmp.key", $d['pkey']);  chmod("$tmp.key", 0600);
    return ['crt' => "$tmp.crt", 'key' => "$tmp.key"];
}

function nfse_limpa_pem(array $pem): void
{
    foreach ($pem as $f) { @unlink($f); }
}

/** Interpreta o corpo da resposta do ADN: XML puro ou base64(gzip(XML)). */
function nfse_xml_da_resposta(string $body): ?string
{
    $body = trim($body);
    if ($body === '') { return null; }
    if (str_contains($body, '<')) { return $body; }
    // JSON com campo base64 (ex.: {"nfseXmlGZipB64":"..."} ou similar)
    $j = json_decode($body, true);
    if (is_array($j)) {
        foreach ($j as $v) {
            if (is_string($v) && strlen($v) > 50) {
                $raw = base64_decode($v, true);
                if ($raw !== false) {
                    $xml = @gzdecode($raw);
                    if ($xml === false) { $xml = $raw; }
                    if (str_contains($xml, '<')) { return $xml; }
                }
            }
        }
        return null;
    }
    $raw = base64_decode($body, true);
    if ($raw !== false) {
        $xml = @gzdecode($raw);
        if ($xml === false) { $xml = $raw; }
        if (str_contains($xml, '<')) { return $xml; }
    }
    return null;
}

/** Consulta uma NFS-e do padrao nacional pela chave de 50 digitos no ADN
 *  (https://adn.nfse.gov.br/nfse/{chave}) — mTLS com o A1; so responde se
 *  o CNPJ do certificado for ator da nota (prestador/tomador/intermediario). */
function nfse_baixar(string $chave): array
{
    $chave = preg_replace('/\D/', '', $chave);
    if (strlen($chave) !== 50) {
        return ['xml' => null, 'emp' => null, 'msg' => 'Chave NFS-e inválida (50 dígitos).'];
    }
    $msgs = [];
    foreach (sefaz_empresas() as $emp => $e) {
        if (!is_file($e['pfx'])) { continue; }
        $pem = [];
        try {
            $pem = nfse_pem_do_pfx($e['pfx'], $e['senha']);
            // 1) Sefin Nacional: consulta direta pela chave
            $body = ''; $http = 0; $err = '';
            foreach ([
                "https://sefin.nfse.gov.br/SefinNacional/nfse/$chave",
                "https://adn.nfse.gov.br/nfse/$chave",
            ] as $url) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT        => 30,
                    CURLOPT_SSLCERT        => $pem['crt'],
                    CURLOPT_SSLKEY         => $pem['key'],
                    CURLOPT_HTTPHEADER     => ['Accept: application/xml, application/json'],
                ]);
                $body = (string) curl_exec($ch);
                $http = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
                $err  = curl_error($ch);
                curl_close($ch);
                if ($http !== 404) { break; }
            }
            if ($http === 200) {
                $xml = nfse_xml_da_resposta($body);
                if ($xml !== null) {
                    return ['xml' => $xml, 'emp' => $emp, 'msg' => 'ok'];
                }
                return ['xml' => null, 'emp' => $emp,
                        'msg' => "ADN respondeu mas o conteúdo não é XML: " . substr($body, 0, 200)];
            }
            if ($http === 403) { $msgs[] = "$emp: cert não é ator da nota"; continue; }
            if ($http === 404) { return ['xml' => null, 'emp' => null, 'msg' => 'NFS-e não encontrada no ADN.']; }
            $msgs[] = "$emp: HTTP $http " . ($err !== '' ? $err : substr($body, 0, 120));
        } catch (Throwable $t) {
            $msgs[] = "$emp: " . $t->getMessage();
        } finally {
            if ($pem) { nfse_limpa_pem($pem); }
        }
    }
    return ['xml' => null, 'emp' => null,
            'msg' => sefaz_msgs_resumo($msgs)
                ?: 'NFS-e não localizada para os CNPJs certificados.'];
}

/** Roteador por tamanho da chave: 44 = NF-e (SEFAZ), 50 = NFS-e (ADN). */
function sefaz_baixar_pela_chave(string $chave): array
{
    $n = strlen(preg_replace('/\D/', '', $chave));
    if ($n === 44) { return sefaz_baixar_nfe($chave) + ['tipo' => 'nfe']; }
    if ($n === 50) { return nfse_baixar($chave) + ['tipo' => 'nfse']; }
    return ['xml' => null, 'emp' => null, 'tipo' => null,
            'msg' => 'Chave deve ter 44 dígitos (NF-e) ou 50 (NFS-e nacional).'];
}

/* ---------- meudanfe (API v2 — fallback quando a SEFAZ nao libera) ---------- */

function meudanfe_req(string $method, string $path): array
{
    $ch = curl_init('https://api.meudanfe.com.br/v2/fd/' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => ['accept: application/json',
            'Api-Key: ' . trim((string) env('MEUDANFE_APIKEY'))],
    ]);
    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    return [$code, is_string($body) ? $body : ''];
}

/** Registra uma chamada da API do meudanfe em msoft.AR_Meudanfe_Log
 *  (auditoria de saldo/descontos). Falha de log nunca quebra o fluxo —
 *  se a tabela ainda nao existir, ignora silenciosamente. */
function meudanfe_log(string $chave, array $ctx, string $op,
                      string $res): void
{
    try {
        execute('INSERT INTO msoft.AR_Meudanfe_Log
            (Centro_Cod, Pedido, Usuario, NF_Chave, Operacao, Resultado)
            VALUES (?, ?, ?, ?, ?, ?)',
            [(string) ($ctx['centro'] ?? ''),
             (int) ($ctx['pedido'] ?? 0),
             (string) ($_SESSION['usuario'] ?? 'cli'),
             $chave, $op, $res]);
    } catch (Throwable) {
    }
}

/** Busca o XML da NF-e no meudanfe pela chave (API v2, sem certificado).
 *  Fallback para quando a SEFAZ nao libera (nota fora do prazo de
 *  manifestacao, etc). Precisa de MEUDANFE_APIKEY no .env (Area do
 *  Cliente do meudanfe > API/Integracao — cadastro gratuito; a busca
 *  de chave nova e o unico servico pago, centavos por consulta).
 *  $ctx = ['centro','pedido'] — alimenta o log de uso da API.
 *  Devolve ['xml','msg']. */
function meudanfe_baixar(string $chave, array $ctx = []): array
{
    $chave = preg_replace('/\D/', '', $chave);
    if (strlen($chave) !== 44) {
        return ['xml' => null, 'msg' => 'meudanfe atende só NF-e (44 dígitos).'];
    }
    if (trim((string) env('MEUDANFE_APIKEY')) === '') {
        return ['xml' => null, 'msg' => 'meudanfe sem Api-Key configurada.'];
    }
    $op = 'get';
    $fim = function (?string $xml, string $msg, string $res)
            use ($chave, $ctx, &$op): array {
        meudanfe_log($chave, $ctx, $op, $res);
        return ['xml' => $xml, 'msg' => $msg];
    };
    // 1) XML direto: nota ja pesquisada fica gratis na conta ("Minhas NFs")
    [$code, $body] = meudanfe_req('GET', 'get/xml/' . $chave);
    if ($code === 401 || $code === 403) {
        return $fim(null, 'meudanfe: Api-Key inválida.', 'apikey_invalida');
    }
    $j = json_decode($body, true);
    $xml = is_array($j) ? (string) ($j['data'] ?? '') : '';
    if (str_starts_with(ltrim($xml), '<')) {
        return $fim($xml, 'ok', 'xml');
    }
    // 2) nao estava na conta: dispara a busca e repete ate o XML liberar
    $op = 'add';
    for ($i = 0; $i < 6; $i++) {
        [$code, $body] = meudanfe_req('PUT', 'add/' . $chave);
        if ($code === 401 || $code === 403) {
            return $fim(null, 'meudanfe: Api-Key inválida.', 'apikey_invalida');
        }
        if ($code === 402) {
            return $fim(null, 'meudanfe: sem créditos na conta '
                . '(a busca por chave custa R$ 0,03).', 'sem_creditos');
        }
        $j = json_decode($body, true);
        $st = strtoupper((string) (is_array($j) ? ($j['status'] ?? '') : ''));
        if ($st === 'NOT_FOUND') {
            return $fim(null, 'meudanfe: NF-e não localizada na Receita.',
                'nao_encontrada');
        }
        if ($code === 200 || $st === 'OK') {
            sleep(2);
            [, $b] = meudanfe_req('GET', 'get/xml/' . $chave);
            $jj = json_decode($b, true);
            $xml = is_array($jj) ? (string) ($jj['data'] ?? '') : '';
            if (str_starts_with(ltrim($xml), '<')) {
                return $fim($xml, 'ok', 'xml');
            }
        }
        sleep(3);
    }
    return $fim(null, 'meudanfe: XML não retornado.', 'xml_nao_retornado');
}
