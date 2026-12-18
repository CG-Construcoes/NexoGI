<?php
declare(strict_types=1);

function iniciar_sessao(): void
{
    session_name('MSOFTSESS');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

function usuario_logado(): bool
{
    return isset($_SESSION['usuario']);
}

function is_admin(): bool
{
    if (!empty($_SESSION['admin'])) {
        return true;
    }
    if (!usuario_logado()) {
        return false;
    }
    static $checado = null;
    if ($checado !== null) {
        return $checado;
    }
    try {
        $rows = query(
            "SELECT TOP 1 1 AS ok
             FROM msoft.Usuarios u
             LEFT JOIN msoft.UsuarioGrupoMembro m ON m.UsuarioId = u.Id
             LEFT JOIN msoft.UsuarioGrupo g ON g.UsGrupo_Id = m.UsGrupo_Id
             WHERE u.Email = ? AND (u.Admin = 1 OR RTRIM(g.UsGrupo_Nome) IN ('Suporte', 'Administrador', 'Admin'))",
            [$_SESSION['usuario']]
        );
        $checado = !empty($rows);
        if ($checado) {
            $_SESSION['admin'] = true;
        }
        return $checado;
    } catch (Throwable $e) {
        return $checado = false;
    }
}

function exigir_login(): void
{
    if (!usuario_logado()) {
        redirecionar('login');
    }
}

/** Para rotas JSON/API (app/ar-*): sessao expirada devolve 401+JSON —
 *  o cliente mostra a mensagem em vez de receber o HTML do login. */
function exigir_login_json(): void
{
    if (!usuario_logado()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => false,
            'erro' => '[AUT-001] Sessão expirada — entre novamente e reenvie.']);
        exit;
    }
}

function exigir_admin(): void
{
    exigir_login();
    if (!is_admin() && !usuario_pode('configuracoes') && !usuario_pode('usuarios') && !usuario_pode('grupos-usuarios')) {
        redirecionar('menu');
    }
}

/** Acoes de permissao por tela (colunas P_* em msoft.UsuarioGrupoTelas). */
const PERM_ACOES = ['consultar', 'inserir', 'alterar', 'excluir'];

/** Permissoes do usuario logado: slug => ['consultar'=>bool,'inserir'=>bool,...].
 *  Efetiva = UNIAO das permissoes de todos os grupos dos quais o usuario participa. */
function permissoes_usuario(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    if (!usuario_logado() || is_admin()) {
        return $cache;
    }
    try {
        $rows = query(
            'SELECT RTRIM(t.Tela) Tela,
                    MAX(CAST(t.P_Consultar AS INT)) P_Consultar,
                    MAX(CAST(t.P_Inserir AS INT))   P_Inserir,
                    MAX(CAST(t.P_Alterar AS INT))   P_Alterar,
                    MAX(CAST(t.P_Excluir AS INT))   P_Excluir
             FROM msoft.UsuarioGrupoTelas t
             JOIN msoft.UsuarioGrupoMembro m ON m.UsGrupo_Id = t.UsGrupo_Id
             JOIN msoft.Usuarios u ON u.Id = m.UsuarioId
             WHERE u.Email = ?
             GROUP BY t.Tela',
            [$_SESSION['usuario']]
        );
        foreach ($rows as $r) {
            $cache[$r['Tela']] = [
                'consultar' => (bool) $r['P_Consultar'],
                'inserir'   => (bool) $r['P_Inserir'],
                'alterar'   => (bool) $r['P_Alterar'],
                'excluir'   => (bool) $r['P_Excluir'],
            ];
        }
    } catch (Throwable $e) {
        error_log('Msoft permissoes: ' . $e->getMessage());
    }
    return $cache;
}

/** Admin pode tudo; demais usuarios precisam da permissao da acao na tela. */
function usuario_pode(string $slug, string $acao = 'consultar'): bool
{
    return is_admin() || !empty(permissoes_usuario()[$slug][$acao]);
}

/** Exige login e permissao da acao na tela; sem permissao, responde 403. */
function exigir_tela(string $slug, string $acao = 'consultar'): void
{
    exigir_login();
    if (!usuario_pode($slug, $acao)) {
        http_response_code(403);
        render('erro403', ['titulo' => 'Acesso negado'], 'base');
        exit;
    }
}

/** Usuarios com acesso ao grupo "Em Desenvolvimento" (menu vermelho). */
const BETA_EMAILS = ['misrain@cgconstrucoes.com', 'rodrigo@cgconstrucoes.com'];

function usuario_beta(): bool
{
    return in_array((string) ($_SESSION['usuario'] ?? ''), BETA_EMAILS, true);
}

/** Gate das rotas dev-*: exige login e usuario beta; demais recebem 403. */
function exigir_beta(): void
{
    exigir_login();
    if (!usuario_beta()) {
        http_response_code(403);
        render('erro403', ['titulo' => 'Acesso negado'], 'base');
        exit;
    }
}

/** Centros de custo permitidos ao usuario logado.
 *  null  = sem restricao (admin, ou algum grupo dele liberado para todos);
 *  array = ['CONV' => ['CVP010008', ...], 'MGA' => [...]] — somente estes.
 *  Regra: grupo SEM linhas em UsuarioGrupoCentros libera TODOS os centros. */
function centros_permitidos(): ?array
{
    static $feito = false;
    static $cache = null;
    if ($feito) {
        return $cache;
    }
    $feito = true;
    if (!usuario_logado() || is_admin()
        || !function_exists('ug_tabela_centros') || !ug_tabela_centros()) {
        return null;
    }
    try {
        // restricao e SEMPRE por grupo real: grupos individuais
        // (__INDIVIDUAL_USER_*) nao participam nem p/ restringir nem
        // p/ liberar — sao so heranca da migracao de permissoes.
        $grupos = query(
            "SELECT m.UsGrupo_Id
             FROM msoft.UsuarioGrupoMembro m
             JOIN msoft.Usuarios u ON u.Id = m.UsuarioId
             JOIN msoft.UsuarioGrupo g ON g.UsGrupo_Id = m.UsGrupo_Id
             WHERE u.Email = ?
               AND ISNULL(RTRIM(g.UsGrupo_Descricao), '') NOT LIKE '__INDIVIDUAL_USER_%'",
            [$_SESSION['usuario']]
        );
        if (!$grupos) {
            return null;    // so grupo individual -> sem restricao definida
        }
        $perm = [];
        foreach ($grupos as $g) {
            $rows = query(
                'SELECT RTRIM(Base) Base, RTRIM(Centro_Cod) Centro_Cod
                 FROM msoft.UsuarioGrupoCentros WHERE UsGrupo_Id = ?',
                [(int) $g['UsGrupo_Id']]
            );
            if (!$rows) {
                return null;    // grupo sem restricao -> usuario livre
            }
            foreach ($rows as $r) {
                $perm[strtoupper($r['Base'])][$r['Centro_Cod']] = true;
            }
        }
        $cache = array_map('array_keys', $perm);
    } catch (Throwable $e) {
        error_log('Msoft centros_permitidos: ' . $e->getMessage());
        $cache = null;
    }
    return $cache;
}

/** O usuario logado pode operar neste centro de custo? */
function usuario_centro_ok(string $base, string $centro): bool
{
    $p = centros_permitidos();
    return $p === null || in_array($centro, $p[strtoupper($base)] ?? [], true);
}

/** Valida e-mail/senha. Retorna mensagem de erro ou null em caso de sucesso (e grava a sessao). */
function autenticar(string $email, string $senha): ?string
{
    try {
        $rows = query(
            'SELECT Email, Nome, SenhaHashPHP, Status, Admin FROM msoft.Usuarios WHERE Email = ?',
            [$email]
        );
    } catch (Throwable $e) {
        error_log('Msoft login: ' . $e->getMessage());
        return 'Falha ao conectar no banco de dados.';
    }
    if (!$rows) {
        return 'E-mail ou senha invalidos.';
    }
    $u = $rows[0];
    if ($u['Status'] === 'pendente') {
        return 'Seu acesso ainda nao foi liberado. Aguarde o administrador.';
    }
    if ($u['Status'] === 'bloqueado') {
        return 'Acesso bloqueado. Fale com o administrador.';
    }
    if (empty($u['SenhaHashPHP'])) {
        return 'Sua senha precisa ser redefinida pelo administrador para este sistema.';
    }
    if (!password_verify($senha, $u['SenhaHashPHP'])) {
        return 'E-mail ou senha invalidos.';
    }
    session_regenerate_id(true);
    $_SESSION['usuario'] = $u['Email'];
    $_SESSION['nome'] = $u['Nome'];
    $_SESSION['admin'] = (bool) $u['Admin'];
    return null;
}
