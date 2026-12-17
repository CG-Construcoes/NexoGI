<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

function carregar_env(string $arquivo): void
{
    if (!is_file($arquivo)) {
        return;
    }
    foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
        $linha = trim($linha);
        if ($linha === '' || $linha[0] === '#' || !str_contains($linha, '=')) {
            continue;
        }
        [$chave, $valor] = array_map('trim', explode('=', $linha, 2));
        if (getenv($chave) === false) {
            putenv("$chave=$valor");
            $_ENV[$chave] = $valor;
        }
    }
}

function ambiente_producao(array $servidor, string $appUrl): bool
{
    return strtolower((string) ($servidor['HTTP_HOST'] ?? '')) === 'sistemacg.com'
        && in_array(strtolower((string) ($servidor['HTTPS'] ?? '')), ['on', '1'], true)
        && rtrim($appUrl, '/') === 'https://sistemacg.com';
}

/** Modo teste DESATIVADO (2026-11-24, pedido do usuario): retorno aos bancos
 *  de producao para teste dos relatorios. Todos os acessos (localhost, IPs,
 *  CLI e web) usam dbMGA/dbCONV.
 *  Para reativar o treino, troque `return false` pelo bloco comentado abaixo:
 *      static $teste = null;
 *      return $teste ??= !ambiente_producao(
 *          is_array($_SERVER ?? null) ? $_SERVER : [],
 *          (string) getenv('APP_URL')); */
function modo_teste(): bool
{
    return false;
}

function env(string $chave, string $padrao = ''): string
{
    if ($chave === 'APP_AMBIENTE') {
        return modo_teste() ? 'teste' : 'producao';
    }
    $bases = modo_teste()
        ? ['DB_ERP_MGA' => 'dbTREINO_MGA', 'DB_ERP_CONV' => 'dbTREINO_CV']
        : ['DB_ERP_MGA' => 'dbMGA',        'DB_ERP_CONV' => 'dbCONV'];
    if (isset($bases[$chave])) {
        return $bases[$chave];
    }
    $v = getenv($chave);
    return $v === false || $v === '' ? $padrao : $v;
}

carregar_env(ROOT . '/.env');
date_default_timezone_set('America/Fortaleza');

// Polyfill mbstring (UTF-8 via PCRE) para hosts sem a extensao php-mbstring —
// o servidor NexoGI nao a tinha e a pagina morria no primeiro mb_strtolower().
if (!function_exists('mb_strtolower')) {
    function mb_strtolower(string $s, ?string $e = null): string
    {
        return strtolower($s); // fallback simples: acentos nao sao dobrados
    }
    function mb_strtoupper(string $s, ?string $e = null): string
    {
        return strtoupper($s);
    }
    function mb_strlen(string $s, ?string $e = null): int
    {
        return (int) preg_match_all('/./us', $s);
    }
    function mb_substr(string $s, int $start, ?int $len = null, ?string $e = null): string
    {
        $c = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY);
        $c = array_slice($c, $start, $len);
        return implode('', $c);
    }
    function mb_strrpos(string $s, string $n, int $off = 0, ?string $e = null): int|false
    {
        $c = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY);
        for ($i = count($c) - 1; $i >= $off; $i--) {
            if ($c[$i] === $n) {
                return $i;
            }
        }
        return false;
    }
    function mb_str_split(string $s, int $len = 1, ?string $e = null): array
    {
        $c = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        return $len === 1 ? $c : array_map('implode', array_chunk($c, $len));
    }
}

require ROOT . '/vendor/autoload.php'; // Composer (Laminas, src/)
require ROOT . '/app/db.php';
require ROOT . '/app/modules.php';
require ROOT . '/app/helpers.php';
require ROOT . '/app/mail.php';
require ROOT . '/app/auth.php';
require ROOT . '/app/usuarios.php';
require ROOT . '/app/usuario_grupos.php';
require ROOT . '/app/acesso.php';
require ROOT . '/app/pedidos.php';
require ROOT . '/app/pedido_impressao.php';
require ROOT . '/app/indicadores.php';
require ROOT . '/app/relatorio_economico.php';
require ROOT . '/app/relatorio_financeiro.php';
require ROOT . '/app/posicao_contas.php';
require ROOT . '/app/matriz_prioridades.php';
require ROOT . '/app/fluxo_caixa.php';
require ROOT . '/app/fluxo_caixa_saldos.php';
require ROOT . '/app/fluxo_caixa_aportes.php';
require ROOT . '/app/medicoes.php';
require ROOT . '/app/contas_pagar.php';
require ROOT . '/app/agenda_pagamentos_schema.php';
require ROOT . '/app/agenda_pagamentos.php';
require ROOT . '/app/faturamento.php';
require ROOT . '/app/dre.php';
require ROOT . '/app/dicas.php';
require ROOT . '/app/followup_solicitacoes.php';
require ROOT . '/app/funcoes.php';
require ROOT . '/app/atividades.php';
require ROOT . '/app/ultimas_compras.php';
require ROOT . '/app/solicitacao.php';
require ROOT . '/app/coleta.php';
require ROOT . '/app/registro_ar.php';
require ROOT . '/app/insumo_alias.php';
require ROOT . '/app/ar_foto.php';
require ROOT . '/app/registro_ar_gravar.php';
require ROOT . '/app/nfe_sefaz.php';
require ROOT . '/app/consultas.php';
require ROOT . '/app/projetos.php';
require ROOT . '/app/dev.php';
require ROOT . '/app/dev_insumos.php';
require ROOT . '/app/dev_plano.php';
require ROOT . '/app/dev_avaliacao.php';
require ROOT . '/app/dev_comparativo.php';
require ROOT . '/app/dev_tabelas.php';
require ROOT . '/app/dev_precos.php';
require ROOT . '/app/dev_kanban.php';
require ROOT . '/app/dev_ppt.php';
