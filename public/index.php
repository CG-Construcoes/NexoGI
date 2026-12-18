<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

iniciar_sessao();

$rota = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '', '/');
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Permissao por tela: rotas mapeadas exigem acesso via grupos do usuario
// (msoft.UsuarioGrupoMembro -> UsuarioGrupoTelas; admin sempre passa).
$ROTAS_TELA = [
    'insumos' => 'insumos',
    'dev-insumos' => 'insumos',
    'avaliacao-fornecedores' => 'avaliacao-fornecedores',
    'dev-avaliacao' => 'avaliacao-fornecedores',
    'ins-imagem' => 'insumos',
    'registro-ar' => 'registro-ar',
    'registro-ar-incluir' => 'registro-ar',
    'ar-doc-arquivo' => 'registro-ar',
    'ar-classif-get' => 'registro-ar',
    'ar/obs' => 'registro-ar',
    'ar-digital' => 'registrar-nf',
    'registrar-nf' => 'registrar-nf',
    'ar-foto' => 'registrar-nf',
    'ar-transmitir' => 'registrar-nf',
    'ar-foto-salvar' => 'registrar-nf',
    'ar-chave-ler' => 'registrar-nf',
    'ar-temp' => 'registro-ar',
    'ar-temp-reg' => 'registro-ar',
    'ar-temp-pdf' => 'ar-fila',
    'ar-temp-xml' => 'ar-fila',
    'ar-temp-converter' => 'registro-ar',
    'ar-temp-importar' => 'ar-fila',
    'ar-temp-excluir' => 'ar-fila',
    'ar-temp-chave' => 'ar-fila',
    'ar-imp-reg' => 'registro-ar',
    'ar-imp-itens' => 'registro-ar',
    'ar-incluir-gravar' => 'registro-ar',
    'ar-temp-limpar' => 'registro-ar',
    'ar-fila' => 'ar-fila',
    'dev-kanban' => 'dev-kanban',
    'dev-card-get' => 'dev-kanban',
    'dev-card-criar' => 'dev-kanban',
    'dev-card-salvar' => 'dev-kanban',
    'dev-card-mover' => 'dev-kanban',
    'dev-card-ordenar' => 'dev-kanban',
    'dev-card-excluir' => 'dev-kanban',
    'dev-anexo-add' => 'dev-kanban',
    'dev-anexo' => 'dev-kanban',
    'dev-anexo-del' => 'dev-kanban',
    'dev-evento-add' => 'dev-kanban',
    'dev-tarefa-add' => 'dev-kanban',
    'dev-tarefa-toggle' => 'dev-kanban',
    'dev-tarefa-del' => 'dev-kanban',
    'dev-card-arquivar' => 'dev-kanban',
    'dev-evolucao' => 'dev-evolucao',
    'dev-semana-nota' => 'dev-evolucao',
    'dev-apresentacao' => 'dev-apresentacao',
    'dev-pptx' => 'dev-apresentacao',
    'followup-pedidos' => 'followup-pedidos',
    'pedidos' => 'followup-pedidos',
    'pedidos/imprimir' => 'followup-pedidos',
    'pedidos/detalhe' => 'followup-pedidos',
    'indicadores-suprimentos' => 'indicadores-suprimentos',
    'indicador-pedidos-prazo' => 'indicadores-suprimentos',
    'indicador-pedidos-prazo/pedidos' => 'indicadores-suprimentos',
    'relatorio-economico' => 'relatorio-economico',
    'relatorio-financeiro' => 'relatorio-financeiro',
    'posicao-contas' => 'posicao-contas',
    'fluxo-caixa-grupos' => 'fluxo-caixa-grupos',
    'fluxo-caixa-grupos/relatorio' => 'fluxo-caixa-grupos',
    'fluxo-caixa-aportes' => 'fluxo-caixa-aportes',
    'acompanhamentofinanceiro' => 'acompanhamentofinanceiro',
    'fluxo-caixa' => 'acompanhamentofinanceiro',
    'fluxo-caixa/imprimir' => 'acompanhamentofinanceiro',
    'fluxo-caixa/resumo' => 'acompanhamentofinanceiro',
    'fluxo-caixa/pdf' => 'acompanhamentofinanceiro',
    'matriz-prioridades' => 'matriz-prioridades',
    'followup-solicitacoes' => 'followup-solicitacoes',
    'medicoes' => 'medicoes',
    'projetos' => 'projetos',
    'contas-pagar' => 'contas-pagar',
    'agenda-pagamentos' => 'agenda-pagamentos',
    'agenda-pagamentos/col-order' => 'agenda-pagamentos',
    'faturamento' => 'faturamento',
    'dre-ano' => 'dre-ano',
    'dre-mes' => 'dre-mes',
    'atividades' => 'atividades',
    'atividade' => 'atividades',
    'atividade/status' => 'atividades',
    'atividade/cor' => 'atividades',
    'atividade/vinculos' => 'atividades',
    'ultimas-compras' => 'ultimas-compras',
    'ultimas-compras/busca' => 'ultimas-compras',
    'ultimas-compras/itens' => 'ultimas-compras',
    'ultimas-compras/compras' => 'ultimas-compras',
    'solicitacao' => 'solicitacao',
    'coleta' => 'coleta',
];
if (isset($ROTAS_TELA[$rota])) {
    exigir_tela($ROTAS_TELA[$rota]);
}

// Rotas novas em Laminas (src/routes.php): handler atendeu = switch legado nao roda
if (\Msoft\Router::dispatch($rota, $metodo)) {
    exit;
}

switch ($rota) {
    case '':
        redirecionar(usuario_logado() ? 'menu' : 'login');

    case 'login':
        if (usuario_logado()) {
            redirecionar('menu');
        }
        $erro = null;
        $email = '';
        if ($metodo === 'POST') {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $erro = csrf_valido()
                ? autenticar($email, (string) ($_POST['senha'] ?? ''))
                : 'Sessao expirada. Tente novamente.';
            if ($erro === null) {
                redirecionar('menu');
            }
        }
        render('login', ['titulo' => 'Login', 'erro' => $erro, 'email' => $email], 'base');
        break;

    case 'cadastro':
        // o cadastro direto foi substituido pelo fluxo de e-mail (primeiro acesso)
        redirecionar('acesso');

    case 'acesso':
        if (usuario_logado()) {
            redirecionar('menu');
        }
        $ok = false;
        if ($metodo === 'POST') {
            if (csrf_valido()) {
                processar_pedido_acesso(strtolower(trim((string) ($_POST['email'] ?? ''))));
            }
            $ok = true; // resposta neutra: nao revela se o e-mail existe ou foi processado
        }
        render('acesso', ['titulo' => 'Primeiro acesso', 'ok' => $ok], 'base');
        break;

    case 'definir-senha':
        $token = (string) ($metodo === 'POST' ? ($_POST['token'] ?? '') : ($_GET['token'] ?? ''));
        $dados = validar_token_senha($token);
        $erro = null;
        $status = null;
        $nome = '';
        if ($metodo === 'POST' && $dados) {
            $nome = trim((string) ($_POST['nome'] ?? ''));
            if (!csrf_valido()) {
                $erro = 'Sessao expirada. Tente novamente.';
            } else {
                $r = definir_senha_por_token($dados, $nome, (string) ($_POST['senha'] ?? ''), (string) ($_POST['confirma'] ?? ''));
                if (isset($r['erro'])) {
                    $erro = $r['erro'];
                } else {
                    $status = $r['status'];
                    $dados = null; // senha gravada: nao renderiza mais o formulario
                }
            }
        }
        render('definir_senha', ['titulo' => 'Definir senha', 'dados' => $dados, 'token' => $token,
            'erro' => $erro, 'status' => $status, 'nome' => $nome], 'base');
        break;

    case 'configuracoes':
        exigir_login();
        redirecionar(isset($_GET['usuario']) ? 'usuarios?usuario=' . (int) $_GET['usuario'] : 'usuarios');
        break;
    case 'usuarios':
        exigir_admin();
        if ($metodo === 'POST' && ($_POST['acao'] ?? '') === 'criar_usuario') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('usuarios');
            }
            $res = criar_usuario_sistema($_POST);
            definir_aviso($res);
            $dest = !empty($res['id']) ? 'usuarios?usuario=' . (int) $res['id'] : 'usuarios';
            redirecionar($dest);
        }
        $usuarioSel = isset($_GET['usuario']) ? usuario_get((int) $_GET['usuario']) : null;
        render('configuracoes', [
            'titulo' => 'Configuracoes · Usuarios e Permissoes',
            'active' => $rota,
            'aviso' => consumir_aviso(),
            'usuarioSel' => $usuarioSel,
            'telasDisp' => telas_disponiveis(),
        ] + listar_usuarios());
        break;

    case 'grupos-usuarios':
        exigir_admin();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('grupos-usuarios');
            }
            $acao = (string) ($_POST['acao'] ?? 'inserir');
            $id = (int) ($_POST['id'] ?? 0);
            $destino = 'grupos-usuarios';
            try {
                if ($acao === 'excluir') {
                    ug_excluir($id);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Grupo excluido.']);
                } elseif ($acao === 'telas') {
                    $n = ug_salvar_telas($id, (array) ($_POST['perm'] ?? []));
                    definir_aviso(['tipo' => 'ok', 'html' =>
                        "Permissoes do grupo atualizadas ($n tela(s))."]);
                    $destino = 'grupos-usuarios?permissoes=' . $id;
                } elseif ($acao === 'centros') {
                    $lista = [];
                    foreach ((array) ($_POST['centros'] ?? []) as $b => $cs) {
                        foreach ((array) $cs as $c) {
                            $lista[] = ['base' => $b, 'centro' => $c];
                        }
                    }
                    $n = ug_salvar_centros($id, $lista);
                    definir_aviso(['tipo' => 'ok', 'html' => $n > 0
                        ? "Grupo restrito a $n centro(s) de custo."
                        : 'Grupo liberado para TODOS os centros de custo.']);
                    $destino = 'grupos-usuarios?permissoes=' . $id;
                } elseif ($acao === 'membros') {
                    $n = ug_definir_membros($id, (array) ($_POST['membros'] ?? []));
                    definir_aviso(['tipo' => 'ok', 'html' =>
                        "Membros do grupo atualizados ($n usuario(s))."]);
                    $destino = 'grupos-usuarios?permissoes=' . $id;
                } else {
                    $d = ug_validar($_POST);
                    if ($acao === 'editar') {
                        ug_atualizar($id, $d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Grupo atualizado.']);
                    } else {
                        $novo = ug_inserir($d);
                        definir_aviso(['tipo' => 'ok', 'html' =>
                            'Grupo cadastrado. Agora marque as telas e funcoes.']);
                        $destino = 'grupos-usuarios?permissoes=' . $novo;
                    }
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
            } catch (Throwable $e) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar($destino);
        }
        $edicao = isset($_GET['editar']) ? ug_get((int) $_GET['editar']) : null;
        $grupoSel = isset($_GET['permissoes']) ? ug_get((int) $_GET['permissoes']) : null;
        render('grupos_usuarios', ['titulo' => 'Grupos de Usuarios',
            'active' => 'grupos-usuarios', 'aviso' => consumir_aviso(),
            'grupos' => ug_listar(), 'edicao' => $edicao, 'grupoSel' => $grupoSel,
            'telasGrp' => telas_disponiveis_agrupadas(),
            'permGrupo' => $grupoSel ? ug_telas((int) $grupoSel['UsGrupo_Id']) : [],
            'centrosTab' => ug_tabela_centros(),
            'centrosSel' => $grupoSel ? ug_centros((int) $grupoSel['UsGrupo_Id']) : [],
            'centrosDisp' => $grupoSel && ug_tabela_centros()
                ? ug_centros_disponiveis() : [],
            'membros' => $grupoSel ? ug_membros((int) $grupoSel['UsGrupo_Id']) : [],
            'usuariosDisp' => $grupoSel ? ug_usuarios_disponiveis() : []]);
        break;

    case 'funcoes':
        exigir_admin();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('funcoes');
            }
            $acao = (string) ($_POST['acao'] ?? 'inserir');
            $id = (int) ($_POST['id'] ?? 0);
            try {
                if ($acao === 'excluir') {
                    fun_excluir($id);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Funcao excluida.']);
                } else {
                    $d = fun_validar($_POST);
                    if ($acao === 'editar') {
                        fun_atualizar($id, $d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Funcao atualizada.']);
                    } else {
                        fun_inserir($d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Funcao cadastrada.']);
                    }
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
            } catch (Throwable $e) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar('funcoes');
        }
        render('funcoes', ['titulo' => 'Funcoes dos Usuarios',
            'active' => 'funcoes', 'aviso' => consumir_aviso(),
            'funcoes' => fun_listar(),
            'edicao' => isset($_GET['editar']) ? fun_get((int) $_GET['editar']) : null]);
        break;

    case 'dicas':
        exigir_admin();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('dicas');
            }
            $acao = (string) ($_POST['acao'] ?? 'inserir');
            $id = (int) ($_POST['id'] ?? 0);
            try {
                if ($acao === 'excluir') {
                    dc_excluir($id);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Dica excluida.']);
                } else {
                    $d = dc_validar($_POST);
                    if ($acao === 'editar') {
                        dc_atualizar($id, $d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Dica atualizada.']);
                    } else {
                        dc_inserir($d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Dica cadastrada.']);
                    }
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
            } catch (Throwable $e) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar('dicas');
        }
        render('dicas', ['titulo' => 'Dicas',
            'active' => 'dicas', 'aviso' => consumir_aviso(),
            'dicas' => dc_listar(),
            'edicao' => isset($_GET['editar']) ? dc_get((int) $_GET['editar']) : null]);
        break;

    case 'dica':
        // Dica aleatoria em JSON p/ o modal de progresso (?area=financeiro ...)
        exigir_login();
        session_write_close(); // nao segurar o lock da sessao durante o calculo
        header('Content-Type: application/json; charset=utf-8');
        try {
            echo json_encode(['dica' => dc_aleatoria((string) ($_GET['area'] ?? ''))],
                JSON_UNESCAPED_UNICODE);
        } catch (Throwable $t) {
            echo json_encode(['dica' => null]);
        }
        exit;

    case 'atividade/status':
        // Troca de status via Kanban (drag-and-drop): POST JSON {id,status,csrf}
        exigir_login();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            if (!csrf_valido() && ($in['csrf'] ?? '') !== csrf_token()) {
                throw new InvalidArgumentException('CSRF invalido.');
            }
            $eu = atv_eu();
            $idA = (int) ($in['id'] ?? 0);
            atv_mudar_status($idA, (string) ($in['status'] ?? ''), $eu);
            $com = trim((string) ($in['comentario'] ?? ''));
            if ($com !== '') {
                atv_comentar($idA, $com, $eu);
            }
            echo json_encode(['ok' => true]);
        } catch (Throwable $t) {
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()]);
        }
        exit;

    case 'atividade/cor':
        // Cor do cartao no kanban: POST JSON {id,cor,csrf}
        exigir_login();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            if (!csrf_valido() && ($in['csrf'] ?? '') !== csrf_token()) {
                throw new InvalidArgumentException('CSRF invalido.');
            }
            atv_definir_cor((int) ($in['id'] ?? 0), (string) ($in['cor'] ?? ''), atv_eu());
            echo json_encode(['ok' => true]);
        } catch (Throwable $t) {
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()]);
        }
        exit;

    case 'atividade/vinculos':
        // Busca JSON de itens do ERP p/ vincular (?tipo=&q=)
        exigir_login();
        header('Content-Type: application/json; charset=utf-8');
        try {
            if (($_GET['lista'] ?? '') === 'combo') {
                echo json_encode(atv_vinc_combo(), JSON_UNESCAPED_UNICODE);
                exit;
            }
            echo json_encode(atv_vinculos_busca(
                (string) ($_GET['tipo'] ?? ''), (string) ($_GET['q'] ?? ''),
                (string) ($_GET['esp'] ?? ''), (string) ($_GET['centro'] ?? ''),
                (string) ($_GET['empresa'] ?? ''),
                (string) ($_GET['de'] ?? ''), (string) ($_GET['ate'] ?? ''),
                ['ed' => (bool) ($_GET['ed'] ?? 1), 'ep' => (bool) ($_GET['ep'] ?? 1),
                 'cv' => (bool) ($_GET['cv'] ?? 1)]),
                JSON_UNESCAPED_UNICODE);
        } catch (Throwable $t) {
            echo json_encode(['erro' => $t->getMessage()]);
        }
        exit;

    case 'pedidos':
        redirecionar('followup-pedidos' . ($_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : ''));
        break;

    case 'followup-pedidos':
        exigir_login();
        $filtros = [
            'data_ini' => (string) ($_GET['data_ini'] ?? ''),
            'data_fim' => (string) ($_GET['data_fim'] ?? ''),
            'data_corte' => (string) ($_GET['data_corte'] ?? ''),
            'pedido' => trim((string) ($_GET['pedido'] ?? '')),
            'fornecedor' => trim((string) ($_GET['fornecedor'] ?? '')),
            'centro' => trim((string) ($_GET['centro'] ?? '')),
            'nucleo' => trim((string) ($_GET['nucleo'] ?? '')),
            'insumo' => trim((string) ($_GET['insumo'] ?? '')),
            'situacao' => (string) ($_GET['situacao'] ?? ''),
        ];
        // Abertura da tela (URL sem parametros): padrao = pedidos dos ultimos 30 dias.
        // Enviar o formulario com a data vazia volta a listar todos os pedidos.
        if (!$_GET) {
            $filtros['data_ini'] = date('Y-m-d', strtotime('-30 days'));
        }
        render('pedidos', ['titulo' => 'Follow-up dos Pedidos', 'active' => 'followup-pedidos', 'filtros' => $filtros]
            + dados_tela_pedidos($filtros));
        break;

    case 'solicitacao':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA'));
        if (!array_key_exists($base, uc_bases())) { $base = 'MGA'; }
        $n = (int) ($_GET['n'] ?? 0);
        $centro = trim((string) ($_GET['centro'] ?? ''));
        $numero = trim((string) ($_GET['numero'] ?? ''));
        if ($numero !== '' && $centro !== '') {
            $n = sol_localizar($base, $centro, $numero) ?? -1;
        }
        $cab = ($n > 0) ? sol_cabecalho($base, $n) : null;
        $itens = $cab ? sol_itens($base, $n) : [];
        render('solicitacao', ['titulo' => 'Solicitacao ' . ($n > 0 ? $n : ''), 'active' => 'solicitacao',
            'base' => $base, 'n' => $n, 'cab' => $cab, 'itens' => $itens,
            'centro' => $centro, 'numero' => $numero, 'centros' => sol_centros($base)]);
        break;

    case 'coleta':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA'));
        if (!array_key_exists($base, uc_bases())) { $base = 'MGA'; }
        $n = (int) ($_GET['n'] ?? 0);
        $cab = $n ? col_cabecalho($base, $n) : null;
        $itens = $forns = $precos = [];
        if ($cab) {
            $itens = col_itens($base, $n);
            $forns = col_fornecedores($base, $n);
            foreach ($forns as $fn) {
                $precos[(int) $fn['ColForn_Numero']] = col_precos($base, $n, (int) $fn['ColForn_Numero']);
            }
        }
        render('coleta', ['titulo' => 'Coleta ' . ($n ?: ''), 'active' => 'coleta',
            'base' => $base, 'n' => $n, 'cab' => $cab, 'itens' => $itens,
            'forns' => $forns, 'precos' => $precos]);
        break;

    case 'pedidos/detalhe':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'CONV')) === 'MGA' ? 'MGA' : 'CONV';
        $det = pedido_detalhe($base, trim((string) ($_GET['pedido'] ?? '')));
        render('pedido_detalhe', ['titulo' => 'Pedido ' . ($det['cab']['Pedido_CentroNumero'] ?? ''),
            'det' => $det], 'base');
        break;

    case 'pedidos/imprimir':
        exigir_login();
        extract(dados_impressao_pedidos(pedidos_da_url()));
        require ROOT . '/views/pedido_impressao.php';
        break;

    case 'ultimas-compras':
        exigir_login();
        $base = (string) ($_GET['base'] ?? 'TODOS');
        if ($base !== 'TODOS' && !array_key_exists($base, uc_bases())) { $base = 'TODOS'; }
        render('ultimas_compras', [
            'titulo' => 'Ultimas Compras', 'active' => 'ultimas-compras',
            'base' => $base,
        ]);
        break;

    case 'ultimas-compras/busca':
        exigir_login();
        header('Content-Type: application/json; charset=utf-8');
        $base = (string) ($_GET['base'] ?? 'TODOS');
        $termo = trim((string) ($_GET['q'] ?? ''));
        try {
            echo json_encode(['ok' => true, 'itens' => uc_insumos_grupo($base, $termo, 30)],
                JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'erro' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'ultimas-compras/itens':
        exigir_login();
        header('Content-Type: application/json; charset=utf-8');
        $base = (string) ($_GET['base'] ?? '');
        $insumo = (int) ($_GET['insumo'] ?? 0);
        try {
            echo json_encode(['ok' => true, 'itens' => uc_itens_comprados($base, $insumo)],
                JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'erro' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'ultimas-compras/compras':
        exigir_login();
        header('Content-Type: application/json; charset=utf-8');
        $base = (string) ($_GET['base'] ?? '');
        $insumo = (int) ($_GET['insumo'] ?? 0);
        $sub = isset($_GET['sub']) && (int) $_GET['sub'] >= 0 ? (int) $_GET['sub'] : null;
        $meses = (int) ($_GET['meses'] ?? 12);
        try {
            $linhas = uc_ultimas($base, $insumo, $sub, $meses);
            echo json_encode(['ok' => true, 'linhas' => $linhas], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'erro' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'indicadores-suprimentos':
        exigir_login();
        render('indicadores_suprimentos', ['titulo' => 'Indicadores - Suprimentos',
            'active' => 'indicadores-suprimentos']);
        break;

    case 'indicador-pedidos-prazo':
        exigir_login();
        $dataIni = (string) ($_GET['data_ini'] ?? '');
        $dataFim = (string) ($_GET['data_fim'] ?? '');
        // Abertura da tela (URL sem parametros): padrao = ultimos 30 dias.
        if (!$_GET) {
            $dataIni = date('Y-m-d', strtotime('-30 days'));
        }
        render('indicador_pedidos_prazo', ['titulo' => 'Indice de Pedidos Autorizados solicitados no prazo',
            'active' => 'indicadores-suprimentos', 'data_ini' => $dataIni, 'data_fim' => $dataFim]
            + dados_indicador_pedidos_prazo($dataIni, $dataFim));
        break;

    case 'indicador-pedidos-prazo/pedidos':
        exigir_login();
        $centro = (string) ($_GET['centro'] ?? '');
        $d = dados_indicador_pedidos_prazo(
            (string) ($_GET['data_ini'] ?? ''), (string) ($_GET['data_fim'] ?? ''));
        $lista = array_values(array_filter($d['linhas'], fn($l) => $l['centro'] === $centro));
        render('indicador_pedidos_prazo_lista', ['titulo' => 'Pedidos - ' . $centro,
            'centro' => $centro, 'linhas' => $lista, 'erro' => $d['erro'],
            'data_ini' => (string) ($_GET['data_ini'] ?? ''), 'data_fim' => (string) ($_GET['data_fim'] ?? '')], 'base');
        break;

    case 'relatorio-economico':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA')) === 'CONV' ? 'CONV' : 'MGA';
        $gerado = isset($_GET['gerar']);
        $opcoes = [
            'empresa'        => trim((string) ($_GET['empresa'] ?? '')),
            'data_ini'       => (string) ($_GET['data_ini'] ?? ''),
            'data_fim'       => (string) ($_GET['data_fim'] ?? ''),
            'centros'        => match ($_GET['centro_op'] ?? 'todos') {
                'apenas'       => array_filter(
                    [trim((string) ($_GET['centro'] ?? ''))]
                        ?: (array) ($_GET['centros_sel'] ?? [])),
                'selecionados' => array_values(array_filter((array) ($_GET['centros_sel'] ?? []))),
                default        => [],
            },
            'nucleos'        => match ($_GET['nucleo_op'] ?? 'todos') {
                'apenas'       => array_filter(
                    [trim((string) ($_GET['nucleo'] ?? ''))]
                        ?: (array) ($_GET['nucleos_sel'] ?? [])),
                'selecionados' => array_values(array_filter((array) ($_GET['nucleos_sel'] ?? []))),
                default        => [],
            },
            'inc_inativos'   => isset($_GET['inc_inativos']),
            'sin_classe'     => isset($_GET['sin_classe']),
            'sin_assunto'    => isset($_GET['sin_assunto']),
            'sin_grupo'      => isset($_GET['sin_grupo']),
            'sec_receitas'   => !isset($_GET['sec_receitas']) ? false : true,
            'sec_despesas'   => !isset($_GET['sec_despesas']) ? false : true,
            'sec_sociedade'  => !isset($_GET['sec_sociedade']) ? false : true,
            'sec_outros'     => !isset($_GET['sec_outros']) ? false : true,
            'det_centro'     => isset($_GET['det_centro']),
            'apenas_periodo' => isset($_GET['apenas_periodo']),
            'medicao'        => isset($_GET['medicao']),
        ];
        if ($gerado && !in_array(true, [$opcoes['sec_receitas'], $opcoes['sec_despesas'],
                $opcoes['sec_sociedade'], $opcoes['sec_outros']], true)) {
            $opcoes['sec_receitas'] = $opcoes['sec_despesas'] =
            $opcoes['sec_sociedade'] = $opcoes['sec_outros'] = true;
        }
        $dados = null;
        $erro = '';
        if ($gerado) {
            try {
                $dados = relatorio_economico_dados($base, $opcoes);
            } catch (Throwable $t) {
                $erro = 'Erro ao gerar o relatorio: ' . $t->getMessage();
            }
        } else {
            try {
                $centros = relatorio_economico_centros($base, $opcoes['inc_inativos']);
                $nucleos = relatorio_economico_nucleos($base);
                $empresas = relatorio_economico_empresas($base);
            } catch (Throwable $t) {
                $centros = [];
                $nucleos = [];
                $empresas = [['Empresa_Cod' => 'CGC', 'Empresa_Nome' => 'C. G. Construcoes']];
                $erro = 'Erro ao listar filtros: ' . $t->getMessage();
            }
        }
        render('relatorio_economico', ['titulo' => 'Relatorio Economico',
            'active' => 'relatorio-economico', 'gerado' => $gerado, 'opcoes' => $opcoes,
            'centros' => $centros ?? [], 'nucleos' => $nucleos ?? [],
            'empresas' => $empresas ?? [], 'dados' => $dados, 'erro' => $erro]);
        break;

    case 'matriz-prioridades':
        exigir_login();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('matriz-prioridades');
            }
            $acao = (string) ($_POST['acao'] ?? 'inserir');
            $id = (int) ($_POST['id'] ?? 0);
            try {
                if ($acao === 'excluir') {
                    exigir_tela('matriz-prioridades', 'excluir');
                    mp_excluir($id);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Cadastro excluido.']);
                } else {
                    exigir_tela('matriz-prioridades', $acao === 'editar' ? 'alterar' : 'inserir');
                    $dados = mp_validar($_POST);
                    if ($acao === 'editar') {
                        mp_atualizar($id, $dados);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Cadastro atualizado.']);
                    } else {
                        mp_inserir($dados);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Cadastro incluido.']);
                    }
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
            } catch (Throwable $e) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar('matriz-prioridades');
        }
        $edicao = isset($_GET['editar']) && usuario_pode('matriz-prioridades', 'alterar')
            ? mp_get((int) $_GET['editar']) : null;
        render('matriz_prioridades', ['titulo' => 'Matriz de Prioridades',
            'active' => 'matriz-prioridades', 'aviso' => consumir_aviso(),
            'registros' => mp_listar(), 'centros' => mp_centros(),
            'edicao' => $edicao,
            'podeInserir' => usuario_pode('matriz-prioridades', 'inserir'),
            'podeAlterar' => usuario_pode('matriz-prioridades', 'alterar'),
            'podeExcluir' => usuario_pode('matriz-prioridades', 'excluir')]);
        break;

    case 'followup-solicitacoes':
        exigir_login();
        $gerado = isset($_GET['gerar']);
        $f = [
            'data_ini'   => (string) ($_GET['data_ini'] ?? date('Y-m-d', strtotime('-30 days'))),
            'data_fim'   => (string) ($_GET['data_fim'] ?? date('Y-m-d')),
            'empresa'    => trim((string) ($_GET['empresa'] ?? '')),
            'filial'     => trim((string) ($_GET['filial'] ?? '')),
            'centro'     => trim((string) ($_GET['centro'] ?? '')),
            'nucleo'     => trim((string) ($_GET['nucleo'] ?? '')),
            'solicitante' => trim((string) ($_GET['solicitante'] ?? '')),
            'comprador'  => trim((string) ($_GET['comprador'] ?? '')),
            'tipsol'     => trim((string) ($_GET['tipsol'] ?? '')),
            'depsol'     => trim((string) ($_GET['depsol'] ?? '')),
            'numero'     => trim((string) ($_GET['numero'] ?? '')),
            'texto'      => trim((string) ($_GET['texto'] ?? '')),
            'insumo'     => trim((string) ($_GET['insumo'] ?? '')),
            'nao_concluidas' => isset($_GET['nao_concluidas']),
            'autorizadas' => (string) ($_GET['autorizadas'] ?? ''),
            'recusadas'   => (string) ($_GET['recusadas'] ?? ''),
            'agrupar'     => (string) ($_GET['agrupar'] ?? 'centro'),
            'sit' => [
                'ab'  => isset($_GET['sit_ab']) || !$gerado,
                'co'  => isset($_GET['sit_co']) || !$gerado,
                'pe'  => isset($_GET['sit_pe']),
                'ar'  => isset($_GET['sit_ar']),
                'arp' => isset($_GET['sit_arp']),
            ],
        ];
        $linhas = [];
        $grupos = [];
        $erros = [];
        $combos = [];
        try {
            $combos = flw_combos();
        } catch (Throwable $t) {
            $erros[] = 'Erro ao listar filtros: ' . $t->getMessage();
        }
        if ($gerado) {
            $f['empresa_in'] = flw_resolver($f['empresa'], $combos['empresas'] ?? []);
            $f['centro_in'] = flw_resolver($f['centro'], $combos['centros'] ?? [], true);
            try {
                $r = flw_dados($f);
                $linhas = flw_enriquecer($r['linhas']);
                if ($f['atraso_min'] = (int) ($_GET['atraso_min'] ?? 0)) {
                    $linhas = array_values(array_filter($linhas,
                        fn($l) => $l['Atrasada'] && $l['Atraso'] >= $f['atraso_min']));
                }
                // Ordem inicial: maior atraso primeiro (sem data de entrega por ultimo)
                usort($linhas, fn($a, $b) =>
                    ($b['Atraso'] ?? PHP_INT_MIN) <=> ($a['Atraso'] ?? PHP_INT_MIN));
                $grupos = flw_agrupar($linhas, $f['agrupar']);
                // bandas em ordem alfabetica do rotulo (estavel, nao depende do sort)
                uasort($grupos, fn($a, $b) => strcmp($a['rotulo'], $b['rotulo']));
                $erros = array_merge($erros, $r['erros']);
            } catch (Throwable $t) {
                $erros[] = $t->getMessage();
            }
        }
        render('followup_solicitacoes', [
            'titulo' => 'Follow-up das Solicitações',
            'active' => 'followup-solicitacoes', 'f' => $f, 'gerado' => $gerado,
            'linhas' => $linhas, 'grupos' => $grupos, 'erros' => $erros,
            'combos' => $combos]);
        break;

    case 'atividades':
        exigir_login();
        $eu = atv_eu();
        $gerado = isset($_GET['gerar']);
        $f = [
            'data_ini' => (string) ($_GET['data_ini'] ?? ''),
            'data_fim' => (string) ($_GET['data_fim'] ?? ''),
            'escopo'   => (string) ($_GET['escopo'] ?? 'todas'),
            'resp'     => (int) ($_GET['resp'] ?? 0),
            'visib'    => (string) ($_GET['visib'] ?? ''),
            'setor'    => trim((string) ($_GET['setor'] ?? '')),
            'urgente'  => isset($_GET['urgente']),
            'vencidas' => isset($_GET['vencidas']),
            'texto'    => trim((string) ($_GET['texto'] ?? '')),
            'status'   => array_values(array_filter(
                array_map('strval', (array) ($_GET['status'] ?? [])),
                fn($s) => in_array($s, ATV_STATUS, true))),
        ];
        // Abertura da tela: atividades em aberto comigo (qualquer periodo).
        if (!$gerado) {
            $f['status'] = array_values(array_diff(ATV_STATUS, ATV_STATUS_FINAIS));
        }
        $linhas = [];
        $erros = [];
        try {
            $linhas = atv_listar($f, $eu);
        } catch (Throwable $t) {
            $erros[] = 'Erro ao listar atividades: ' . $t->getMessage();
        }
        render('atividades', ['titulo' => 'Controle de Atividades',
            'active' => 'atividades', 'aviso' => consumir_aviso(),
            'f' => $f, 'linhas' => $linhas, 'erros' => $erros,
            'gestor' => atv_e_gestor($eu), 'eu' => $eu,
            'usuarios' => atv_usuarios(), 'setores' => atv_setores()]);
        break;

    case 'atividade':
        exigir_login();
        $eu = atv_eu();
        if (!$eu) {
            redirecionar('login');
        }
        $gestor = atv_e_gestor($eu);
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('atividades');
            }
            $acao = (string) ($_POST['acao'] ?? '');
            $id = (int) ($_POST['id'] ?? 0);
            $destino = $id ? "atividade?id=$id" : 'atividades';
            try {
                switch ($acao) {
                    case 'criar':
                        if (!$gestor) {
                            throw new InvalidArgumentException('Somente gestores/coordenadores criam atividades.');
                        }
                        $novo = atv_criar($_POST, $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Atividade criada e atribuida.']);
                        $destino = "atividade?id=$novo";
                        break;
                    case 'status':
                        atv_mudar_status($id, (string) ($_POST['status'] ?? ''), $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Status atualizado.']);
                        break;
                    case 'trabalhar':
                        $r = atv_trabalhar($id, $eu);
                        definir_aviso(['tipo' => 'ok', 'html' =>
                            $r === 'iniciado' ? 'Relogio de trabalho iniciado.' : 'Relogio de trabalho parado.']);
                        break;
                    case 'comentar':
                        atv_comentar($id, (string) ($_POST['texto'] ?? ''), $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Comentario registrado.']);
                        break;
                    case 'transferir':
                        atv_transferir($id, (int) ($_POST['para'] ?? 0), $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Atividade transferida.']);
                        break;
                    case 'participante_add':
                        atv_participante_add($id, (int) ($_POST['usuario'] ?? 0), $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Participante incluido.']);
                        break;
                    case 'participante_remover':
                        atv_participante_remover($id, (int) ($_POST['usuario'] ?? 0), $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Participante removido.']);
                        break;
                    case 'vinculo_add':
                        // unitario (campo simples) ou lista vinc_*[] (grid multi-selecao)
                        if (trim((string) ($_POST['tipo'] ?? '')) !== '') {
                            atv_vinculo_add($id, (string) $_POST['tipo'],
                                (string) ($_POST['base'] ?? ''), (string) ($_POST['chave'] ?? ''),
                                (string) ($_POST['rotulo'] ?? ''), $eu);
                        }
                        $vt = (array) ($_POST['vinc_tipo'] ?? []);
                        $vb = (array) ($_POST['vinc_base'] ?? []);
                        $vc = (array) ($_POST['vinc_chave'] ?? []);
                        $vr = (array) ($_POST['vinc_rotulo'] ?? []);
                        foreach ($vt as $i => $vTipo) {
                            atv_vinculo_add($id, (string) $vTipo, (string) ($vb[$i] ?? ''),
                                (string) ($vc[$i] ?? ''), (string) ($vr[$i] ?? ''), $eu);
                        }
                        definir_aviso(['tipo' => 'ok', 'html' => 'Item(ns) vinculado(s).']);
                        break;
                    case 'vinculo_remover':
                        atv_vinculo_remover($id, (int) ($_POST['vinculo'] ?? 0), $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Vinculo removido.']);
                        break;
                    case 'editar':
                    case 'excluir':
                        atv_excluir($id, $eu);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Atividade excluida.']);
                        $destino = 'atividades';
                        break;
                    default:
                        definir_aviso(['tipo' => 'erro', 'html' => 'Acao invalida.']);
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
            } catch (Throwable $e) {
                error_log('Msoft atividade: ' . $e->getMessage());
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar($destino);
        }
        $nova = isset($_GET['nova']);
        $a = null;
        if (!$nova) {
            $id = (int) ($_GET['id'] ?? 0);
            try {
                $a = atv_carregar($id);
            } catch (Throwable $t) {
                http_response_code(404);
                render('erro404', ['titulo' => 'Atividade nao encontrada'], 'base');
                exit;
            }
            if (!atv_pode_ver($a, $eu)) {
                http_response_code(403);
                render('erro403', ['titulo' => 'Acesso negado'], 'base');
                exit;
            }
        }
        render('atividade', [
            'titulo' => $nova ? 'Nova Atividade' : 'Atividade #' . (int) $a['Atividade_Id'],
            'active' => 'atividades', 'aviso' => consumir_aviso(),
            'nova' => $nova, 'a' => $a, 'eu' => $eu, 'gestor' => $gestor,
            'gestorDa' => $a ? atv_e_gestor_da($a, $eu) : false,
            'parts' => $a ? atv_participantes((int) $a['Atividade_Id']) : [],
            'eventos' => $a ? atv_eventos((int) $a['Atividade_Id']) : [],
            'aponts' => $a ? atv_apontamentos((int) $a['Atividade_Id']) : [],
            'trab' => $a ? atv_trabalhado((int) $a['Atividade_Id']) : ['porUsuario' => [], 'total' => 0],
            'apontMeu' => $a ? atv_apont_aberto((int) $a['Atividade_Id'], (int) $eu['Id']) : null,
            'usuarios' => atv_usuarios(), 'setores' => atv_setores(),
            'usuariosAtrib' => atv_usuarios_para_atribuir($eu),
            'vinculos' => $a ? atv_vinculos((int) $a['Atividade_Id']) : [],
        ]);
        break;

    case 'medicoes':
        exigir_login();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('medicoes');
            }
            $acao = (string) ($_POST['acao'] ?? '');
            $id = (int) ($_POST['id'] ?? 0);
            $destino = 'medicoes';
            try {
                if ($acao === 'incluir_centro') {
                    exigir_tela('medicoes', 'inserir');
                    $novo = med_incluir_centro((string) ($_POST['centro'] ?? ''));
                    definir_aviso(['tipo' => 'ok', 'html' => 'Centro de custo incluido na previsao.']);
                    $destino = 'medicoes?centro=' . $novo;
                } elseif ($acao === 'excluir_centro') {
                    exigir_tela('medicoes', 'excluir');
                    med_excluir_centro($id);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Centro de custo removido da previsao.']);
                } elseif ($acao === 'incluir_medicao') {
                    exigir_tela('medicoes', 'inserir');
                    med_incluir_medicao($id, $_POST);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Medicao incluida.']);
                    $destino = 'medicoes?centro=' . $id;
                } elseif ($acao === 'alterar_medicao') {
                    exigir_tela('medicoes', 'alterar');
                    med_atualizar_medicao($id, (int) ($_POST['medicao_id'] ?? 0), $_POST);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Medicao alterada.']);
                    $destino = 'medicoes?centro=' . $id;
                } elseif ($acao === 'excluir_medicao') {
                    exigir_tela('medicoes', 'excluir');
                    med_excluir_medicao($id, (int) ($_POST['medicao_id'] ?? 0));
                    definir_aviso(['tipo' => 'ok', 'html' => 'Medicao excluida.']);
                    $destino = 'medicoes?centro=' . $id;
                } else {
                    definir_aviso(['tipo' => 'erro', 'html' => 'Acao invalida.']);
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
                if ($id) { $destino = 'medicoes?centro=' . $id; }
            } catch (Throwable $e) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar($destino);
        }
        $centroAberto = isset($_GET['centro']) ? med_get_centro((int) $_GET['centro']) : null;
        $edicao = $centroAberto && isset($_GET['editar'])
            ? med_get_medicao((int) $centroAberto['PMedC_Id'], (int) $_GET['editar'])
            : null;
        render('medicoes', ['titulo' => 'Previsao de Medicoes',
            'active' => 'medicoes', 'aviso' => consumir_aviso(),
            'centros' => med_listar(), 'centrosDisp' => mp_centros(),
            'centroAberto' => $centroAberto,
            'medicoes' => $centroAberto
                ? med_medicoes((int) $centroAberto['PMedC_Id']) : [],
            'edicao' => $edicao,
            'podeInserir' => usuario_pode('medicoes', 'inserir'),
            'podeAlterar' => usuario_pode('medicoes', 'alterar'),
            'podeExcluir' => usuario_pode('medicoes', 'excluir')]);
        break;

    case 'fluxo-caixa-grupos':
        exigir_login();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('fluxo-caixa-grupos');
            }
            $acao = (string) ($_POST['acao'] ?? 'inserir');
            $id = (int) ($_POST['id'] ?? 0);
            $destino = 'fluxo-caixa-grupos';
            try {
                if ($acao === 'excluir') {
                    exigir_tela('fluxo-caixa-grupos', 'excluir');
                    fc_excluir($id);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Grupo excluido.']);
                } elseif ($acao === 'incluir_avulso' || $acao === 'excluir_avulso') {
                    exigir_tela('fluxo-caixa-grupos', 'alterar');
                    if ($acao === 'incluir_avulso') {
                        fc_incluir_avulso($id, (string) ($_POST['descricao'] ?? ''));
                        definir_aviso(['tipo' => 'ok', 'html' => 'Valor Avulso incluido no grupo.']);
                    } else {
                        fc_excluir_avulso($id, (int) ($_POST['avulso_id'] ?? 0));
                        definir_aviso(['tipo' => 'ok', 'html' => 'Valor Avulso removido do grupo.']);
                    }
                    $destino = 'fluxo-caixa-grupos?centros=' . $id;
                } elseif ($acao === 'incluir_centro' || $acao === 'excluir_centro') {
                    exigir_tela('fluxo-caixa-grupos', 'alterar');
                    if ($acao === 'incluir_centro') {
                        $r = fc_incluir_centros($id, (array) ($_POST['centros'] ?? []),
                                                trim((string) ($_POST['centro'] ?? '')));
                        $msg = $r['ok'] === 0
                            ? 'Selecione ou digite um centro de custo.'
                            : ($r['ok'] === 1 ? '1 centro adicionado ao grupo.'
                                              : $r['ok'] . ' centros adicionados ao grupo.');
                        if ($r['erros']) {
                            $msg .= ' Nao incluidos: ' . e(implode(' | ', $r['erros']));
                        }
                        definir_aviso(['tipo' => $r['ok'] > 0 ? 'ok' : 'erro', 'html' => $msg]);
                    } else {
                        fc_excluir_centro($id, (string) ($_POST['centro'] ?? ''));
                        definir_aviso(['tipo' => 'ok', 'html' => 'Centro removido do grupo.']);
                    }
                    $destino = 'fluxo-caixa-grupos?centros=' . $id;
                } else {
                    $d = fc_validar($_POST);
                    if ($acao === 'editar') {
                        exigir_tela('fluxo-caixa-grupos', 'alterar');
                        fc_atualizar($id, $d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Grupo atualizado.']);
                    } else {
                        exigir_tela('fluxo-caixa-grupos', 'inserir');
                        $novo = fc_inserir($d);
                        definir_aviso(['tipo' => 'ok', 'html' =>
                            'Grupo cadastrado. Agora selecione os centros de custo.']);
                        redirecionar('fluxo-caixa-grupos?centros=' . $novo);
                    }
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
                if ($id && in_array($acao, ['incluir_centro', 'excluir_centro',
                        'incluir_avulso', 'excluir_avulso'], true)) {
                    $destino = 'fluxo-caixa-grupos?centros=' . $id;
                }
            } catch (Throwable $e) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar($destino);
        }
        $edicao = isset($_GET['editar']) && usuario_pode('fluxo-caixa-grupos', 'alterar')
            ? fc_get((int) $_GET['editar']) : null;
        $grupoCentros = isset($_GET['centros']) && usuario_pode('fluxo-caixa-grupos', 'alterar')
            ? fc_get((int) $_GET['centros']) : null;
        render('fluxo_caixa_grupos', ['titulo' => 'Grupos de Centros',
            'active' => 'fluxo-caixa-grupos', 'aviso' => consumir_aviso(),
            'grupos' => fc_listar(), 'centros' => fc_centros(),
            'ocupados' => fc_centros_em_grupos(),
            'edicao' => $edicao, 'grupoCentros' => $grupoCentros,
            'centrosDoGrupo' => $grupoCentros
                ? fc_centros_do_grupo((int) $grupoCentros['FCGrupo_Id']) : [],
            'avulsosDoGrupo' => $grupoCentros
                ? fc_avulsos_do_grupo((int) $grupoCentros['FCGrupo_Id']) : [],
            'podeInserir' => usuario_pode('fluxo-caixa-grupos', 'inserir'),
            'podeAlterar' => usuario_pode('fluxo-caixa-grupos', 'alterar'),
            'podeExcluir' => usuario_pode('fluxo-caixa-grupos', 'excluir')]);
        break;

    case 'fluxo-caixa-aportes':
        exigir_login();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('fluxo-caixa-aportes');
            }
            $acao = (string) ($_POST['acao'] ?? 'inserir');
            $id = (int) ($_POST['id'] ?? 0);          // FCGrupo_Id
            $aporteId = (int) ($_POST['aporte_id'] ?? 0);
            $destino = 'fluxo-caixa-aportes' . ($id ? "?grupo=$id" : '');
            try {
                // o aporte tem que pertencer ao grupo do formulario
                if (in_array($acao, ['editar', 'excluir'], true)) {
                    $ap = fca_get($aporteId);
                    if (!$ap || (int) $ap['FCGrupo_Id'] !== $id) {
                        throw new InvalidArgumentException('Aporte nao encontrado neste grupo.');
                    }
                }
                if ($acao === 'excluir') {
                    exigir_tela('fluxo-caixa-aportes', 'excluir');
                    fca_excluir($aporteId);
                    definir_aviso(['tipo' => 'ok', 'html' => 'Aporte excluido.']);
                } else {
                    $d = fca_validar($_POST);
                    if ($acao === 'editar') {
                        exigir_tela('fluxo-caixa-aportes', 'alterar');
                        fca_atualizar($aporteId, $d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Aporte atualizado.']);
                    } else {
                        exigir_tela('fluxo-caixa-aportes', 'inserir');
                        fca_inserir($id, $d);
                        definir_aviso(['tipo' => 'ok', 'html' => 'Aporte incluido no grupo.']);
                    }
                }
            } catch (InvalidArgumentException $e) {
                definir_aviso(['tipo' => 'erro', 'html' => e($e->getMessage())]);
            } catch (Throwable $e) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Erro ao salvar: ' . e($e->getMessage())]);
            }
            redirecionar($destino);
        }
        $grupoSel = isset($_GET['grupo']) ? fc_get((int) $_GET['grupo']) : null;
        $edicao = $grupoSel && isset($_GET['editar'])
                  && usuario_pode('fluxo-caixa-aportes', 'alterar')
            ? fca_get((int) $_GET['editar']) : null;
        if ($edicao && (int) $edicao['FCGrupo_Id'] !== (int) $grupoSel['FCGrupo_Id']) {
            $edicao = null; // aporte de outro grupo
        }
        render('fluxo_caixa_aportes', ['titulo' => 'Aportes a Retornar',
            'active' => 'fluxo-caixa-aportes', 'aviso' => consumir_aviso(),
            'grupos' => fca_listar_grupos(), 'grupoSel' => $grupoSel,
            'edicao' => $edicao,
            'aportes' => $grupoSel ? fca_aportes_do_grupo((int) $grupoSel['FCGrupo_Id']) : [],
            'podeInserir' => usuario_pode('fluxo-caixa-aportes', 'inserir'),
            'podeAlterar' => usuario_pode('fluxo-caixa-aportes', 'alterar'),
            'podeExcluir' => usuario_pode('fluxo-caixa-aportes', 'excluir')]);
        break;

    case 'acompanhamentofinanceiro':
    case 'fluxo-caixa':
        exigir_login();
        // Detalhe da linha: totais por centro do grupo (Total Geral por centro).
        if (!empty($_GET['ajax_centros'])) {
            header('Content-Type: application/json; charset=utf-8');
            try {
                exigir_tela('acompanhamentofinanceiro', 'consultar');
                $gid = (int) ($_GET['grupo'] ?? 0);
                $ini = trim((string) ($_GET['data_ini'] ?? ''));
                $fim = trim((string) ($_GET['data_fim'] ?? ''));
                if (!$gid || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ini)
                    || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fim) || $ini > $fim) {
                    echo json_encode(['ok' => false, 'erro' => 'Informe o periodo (De / a) acima.']);
                    exit;
                }
                set_time_limit(300);
                $rows = fcs_saldos_por_centro($gid, $ini, $fim);
                echo json_encode(['ok' => true, 'rows' => $rows,
                                  'total' => array_sum(array_column($rows, 'saldo'))]);
            } catch (Throwable $t) {
                echo json_encode(['ok' => false, 'erro' => $t->getMessage()]);
            }
            exit;
        }
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
                redirecionar('fluxo-caixa');
            }
            // Setas de ordenacao (acao=mover) — nao precisam de periodo.
            if (($_POST['acao'] ?? '') === 'mover') {
                exigir_tela('acompanhamentofinanceiro', 'alterar');
                fcs_mover((int) ($_POST['id'] ?? 0), (string) ($_POST['dir'] ?? ''));
                if (!empty($_POST['ajax'])) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['ok' => true]);
                    exit;
                }
                redirecionar('fluxo-caixa');
            }
            // Arrastar e soltar: recebe a ordem completa das linhas.
            if (($_POST['acao'] ?? '') === 'reordenar') {
                exigir_tela('acompanhamentofinanceiro', 'alterar');
                fcs_reordenar((array) ($_POST['ordem'] ?? []));
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => true]);
                exit;
            }
            // Checkbox Exibir (item 3): liga/desliga a visibilidade do
            // grupo em TODOS os itens — tela, totais e recalculo.
            if (($_POST['acao'] ?? '') === 'exibir') {
                exigir_tela('acompanhamentofinanceiro', 'alterar');
                fcs_exibir_definir((int) ($_POST['id'] ?? 0), !empty($_POST['v']));
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => true]);
                exit;
            }
            if (($_POST['acao'] ?? '') === 'exibir_todos') {
                exigir_tela('acompanhamentofinanceiro', 'alterar');
                fcs_exibir_todos(!empty($_POST['v']));
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => true]);
                exit;
            }
            // Botao "Salvar" ao lado do campo: grava so aquele valor avulso
            // e ja acerta o saldo gravado do grupo (o avulso entra na soma
            // linearmente — delta propaga igual no saldo e nas 3 projecoes).
            if (!empty($_POST['ajax']) && ($_POST['acao'] ?? '') === 'salvar_avulso') {
                header('Content-Type: application/json; charset=utf-8');
                exigir_tela('acompanhamentofinanceiro', 'alterar');
                $aid = (int) ($_POST['avulso_id'] ?? 0);
                $vTxt = trim((string) ($_POST['valor'] ?? ''));
                try {
                    $ant = query('SELECT FCGrupo_Id, Avulso_ValorNoSaldo
                                  FROM msoft.GrupoCentro_Avulso WHERE Avulso_Id = ?', [$aid]);
                    if (!$ant) {
                        echo json_encode(['ok' => false, 'erro' => 'Valor avulso nao encontrado.']);
                        exit;
                    }
                    $gid = (int) $ant[0]['FCGrupo_Id'];
                    $noSaldo = (float) ($ant[0]['Avulso_ValorNoSaldo'] ?? 0.0);
                    $vNov = $vTxt === '' ? null : fcs_valor($vTxt);
                    fcs_salvar_avulsos([$aid => $vNov]);
                    // delta = valor novo - quanto DESTE avulso ja estava no
                    // saldo gravado; aplica no saldo e nas 3 projecoes
                    $delta = ($vNov ?? 0.0) - $noSaldo;
                    if ($delta != 0.0) {
                        $af = execute('UPDATE msoft.GruposSaldos
                                 SET SaldoGrupo = SaldoGrupo + ?, SaldoMes1 = SaldoMes1 + ?,
                                     SaldoMes2 = SaldoMes2 + ?, SaldoMes3 = SaldoMes3 + ?,
                                     UltimaAtualizacao = GETDATE()
                                 WHERE FCGrupo_Id = ?',
                            [$delta, $delta, $delta, $delta, $gid]);
                        if ($af > 0) {
                            execute('UPDATE msoft.GrupoCentro_Avulso
                                     SET Avulso_ValorNoSaldo = ?
                                     WHERE Avulso_Id = ?', [$vNov, $aid]);
                        }
                    }
                    $s = query('SELECT SaldoGrupo, SaldoMes1, SaldoMes2, SaldoMes3,
                                       UltimaAtualizacao
                                FROM msoft.GruposSaldos WHERE FCGrupo_Id = ?', [$gid]);
                    $s = $s[0] ?? null;
                    $f = fn($c) => $s && $s[$c] !== null ? (float) $s[$c] : null;
                    echo json_encode([
                        'ok' => true, 'delta' => $delta,
                        'saldo' => $f('SaldoGrupo'), 'mes1' => $f('SaldoMes1'),
                        'mes2' => $f('SaldoMes2'), 'mes3' => $f('SaldoMes3'),
                        'atual' => $s && $s['UltimaAtualizacao']
                            ? data_br((string) $s['UltimaAtualizacao'], true) : null,
                    ]);
                } catch (Throwable $t) {
                    echo json_encode(['ok' => false, 'erro' => $t->getMessage()]);
                }
                exit;
            }
            // Modal "Centros / Valor Avulso" do item 3: gerencia centros e
            // valores avulsos do grupo direto na listagem — mesmas regras
            // da tela de grupos (centro nao se repete entre grupos).
            if (!empty($_POST['ajax']) && in_array((string) ($_POST['acao'] ?? ''),
                    ['dados_grupo', 'incluir_centros', 'excluir_centro',
                     'incluir_avulso', 'excluir_avulso'], true)) {
                header('Content-Type: application/json; charset=utf-8');
                try {
                    exigir_tela('fluxo-caixa-grupos', 'alterar');
                    $gidAv = (int) ($_POST['grupo'] ?? 0);
                    $erros = [];
                    if ($_POST['acao'] === 'incluir_avulso') {
                        fc_incluir_avulso($gidAv, (string) ($_POST['descricao'] ?? ''));
                    } elseif ($_POST['acao'] === 'excluir_avulso') {
                        fc_excluir_avulso($gidAv, (int) ($_POST['avulso_id'] ?? 0));
                    } elseif ($_POST['acao'] === 'incluir_centros') {
                        $rInc = fc_incluir_centros($gidAv, (array) ($_POST['centros'] ?? []));
                        $erros = $rInc['erros'];
                    } elseif ($_POST['acao'] === 'excluir_centro') {
                        fc_excluir_centro($gidAv, (string) ($_POST['centro'] ?? ''));
                    }
                    $rotulos = fc_centros();
                    $lstC = [];
                    foreach (fc_centros_do_grupo($gidAv) as $codc) {
                        $lstC[] = ['codc' => $codc,
                                   'rotulo' => $rotulos[$codc] ?? $codc];
                    }
                    $lstAv = [];
                    foreach (fc_avulsos_do_grupo($gidAv) as $av) {
                        $lstAv[] = ['id' => (int) $av['Avulso_Id'],
                            'nome' => fc_avulso_rotulo($av),
                            'valor' => $av['Avulso_Valor'] !== null
                                ? (float) $av['Avulso_Valor'] : null];
                    }
                    echo json_encode(['ok' => true, 'centros' => $lstC,
                                      'avulsos' => $lstAv, 'erros' => $erros]);
                } catch (Throwable $t) {
                    echo json_encode(['ok' => false, 'erro' => $t->getMessage()]);
                }
                exit;
            }
            // Bases: formulario da tela enviado sem nenhuma marcada.
            if (fcs_bases_post() === []) {
                $msgBases = 'Marque ao menos uma base (DBMGA / DBCONV).';
                if (!empty($_POST['ajax'])) {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode(['ok' => false, 'erro' => $msgBases]);
                    exit;
                }
                definir_aviso(['tipo' => 'erro', 'html' => e($msgBases)]);
                redirecionar('fluxo-caixa');
            }
            $ini = trim((string) ($_POST['data_ini'] ?? ''));
            $fim = trim((string) ($_POST['data_fim'] ?? ''));
            // Recalculo do item 5 (contas a pagar) — dispara so pelo Atualizar.
            if (!empty($_POST['ajax']) && ($_POST['acao'] ?? '') === 'pagar') {
                header('Content-Type: application/json; charset=utf-8');
                exigir_tela('acompanhamentofinanceiro', 'alterar');
                set_time_limit(600);
                // libera o lock da sessao p/ o fetch das dicas nao ficar bloqueado
                session_write_close();
                try {
                    // item 5 antes: as projecoes (itens 3 e 1) leem o snapshot dele
                    fcs_pagar_calcular_salvar(fcs_listar());
                    fcs_aportes_calcular_salvar();
                    // projecao do item 3: so dos grupos atualizados neste Atualizar
                    fcs_projecao_calcular_salvar(
                        array_filter(array_map('intval', (array) ($_POST['grupos'] ?? []))));
                    $rPos = fcs_posicao_calcular_salvar();
                    $erro = $rPos['erros']
                        ? 'Item 1 falhou: ' . implode(' | ', $rPos['erros']) : null;
                    echo json_encode(['ok' => $erro === null, 'erro' => $erro]);
                } catch (Throwable $t) {
                    echo json_encode(['ok' => false, 'erro' => $t->getMessage()]);
                }
                exit;
            }
            // Chamada AJAX da barra de progresso: um grupo por requisicao.
            if (!empty($_POST['ajax'])) {
                header('Content-Type: application/json; charset=utf-8');
                $id = (int) ($_POST['grupo'] ?? 0);
                if (!$id || $ini === '' || $fim === '' || $ini > $fim) {
                    echo json_encode(['ok' => false, 'erro' => 'Parametros invalidos.']);
                    exit;
                }
                exigir_tela('acompanhamentofinanceiro', 'alterar');
                set_time_limit(600); // a proc roda 2x por centro do grupo
                // libera o lock da sessao p/ o fetch das dicas nao ficar bloqueado
                session_write_close();
                $avMap = [];
                foreach ((array) ($_POST['avulso'][$id] ?? []) as $aid => $v) {
                    if (trim((string) $v) !== '') {
                        $avMap[(int) $aid] = fcs_valor($v);
                    }
                }
                fcs_salvar_avulsos($avMap);
                $r = fcs_atualizar_saldos([$id], $ini, $fim, [$id => $avMap]);
                // devolve o saldo gravado p/ a linha ser atualizada na
                // hora (sem reload — o DOM atualizado segue pro resumo
                // e p/ o cache de volta do navegador)
                $s = query('SELECT SaldoGrupo, UltimaAtualizacao
                            FROM msoft.GruposSaldos WHERE FCGrupo_Id = ?',
                           [$id])[0] ?? null;
                echo json_encode([
                    'ok' => $r['ok'] > 0, 'erro' => $r['erros'][0] ?? null,
                    'saldo' => $s && $s['SaldoGrupo'] !== null
                        ? (float) $s['SaldoGrupo'] : null,
                    'atual' => $s && $s['UltimaAtualizacao']
                        ? data_br((string) $s['UltimaAtualizacao'], true) : null,
                ]);
                exit;
            }
            $ids = array_filter(array_map('intval', (array) ($_POST['grupos'] ?? [])));
            if (!$ids) {
                // Nada a calcular: o botao recalcula o item 5
                // (quem pode alterar) e abre o resumo.
                if (usuario_pode('acompanhamentofinanceiro', 'alterar')) {
                    set_time_limit(600);
                    fcs_pagar_calcular_salvar(fcs_listar());
                    fcs_aportes_calcular_salvar();
                    fcs_posicao_calcular_salvar();
                }
                redirecionar('fluxo-caixa/resumo');
            } elseif ($ini === '' || $fim === '') {
                definir_aviso(['tipo' => 'erro', 'html' => 'Informe o periodo (De / a).']);
            } elseif ($ini > $fim) {
                definir_aviso(['tipo' => 'erro', 'html' => 'Data inicial maior que a final.']);
            } else {
                // Valores avulsos digitados: $_POST['avulso'][grupo][avulso_id]
                $avPost = [];
                foreach ((array) ($_POST['avulso'] ?? []) as $gid => $vals) {
                    foreach ((array) $vals as $aid => $v) {
                        if (trim((string) $v) !== '') {
                            $avPost[(int) $gid][(int) $aid] = fcs_valor($v);
                        }
                    }
                }
                $avFlat = [];
                foreach ($avPost as $vals) {
                    $avFlat += $vals;
                }
                fcs_salvar_avulsos($avFlat);
                if ($ids) {
                    exigir_tela('acompanhamentofinanceiro', 'alterar');
                    set_time_limit(600); // a proc roda 2x por centro do grupo
                    $r = fcs_atualizar_saldos(array_values($ids), $ini, $fim, $avPost);
                    fcs_pagar_calcular_salvar(fcs_listar());
                    fcs_aportes_calcular_salvar();
                    fcs_projecao_calcular_salvar(array_values($ids));
                    fcs_posicao_calcular_salvar();
                    $msg = $r['ok'] === 1 ? '1 grupo atualizado.'
                                         : $r['ok'] . ' grupos atualizados.';
                    if ($r['erros']) {
                        $msg .= ' Falhas: ' . e(implode(' | ', $r['erros']));
                    }
                    definir_aviso(['tipo' => $r['ok'] > 0 ? 'ok' : 'erro', 'html' => $msg]);
                }
                redirecionar('fluxo-caixa/resumo');
            }
            redirecionar('fluxo-caixa');
        }
        $grupos = fcs_listar();
        $nVis = count(fcs_grupos_visiveis($grupos));
        if (empty($_GET['keep']) && $nVis !== count($grupos)) {
            // entrada na tela: o Exibir volta tudo marcado por padrao;
            // so a navegacao com ?keep=1 (reload do proprio toggle) mantem
            fcs_exibir_todos(true);
            $grupos = fcs_listar();
            $nVis = count($grupos);
        }
        render('fluxo_caixa', ['titulo' => 'Acompanhamento Financeiro',
            'active' => 'acompanhamentofinanceiro', 'aviso' => consumir_aviso(),
            'grupos' => $grupos, // a tela de filtro lista todos; o Exibir so oculta do relatorio
            'temOcultos' => $nVis !== count($grupos),
            'fcPag' => fcs_pagar_salvo($grupos),
            'fcRec' => fcs_receber_dados(),
            'fcPos' => fcs_posicao_salva(),
            'fcApo' => fcs_aportes_salvo($grupos),
            'sugIni' => '2014-01-01',
            'sugFim' => '2050-12-31',
            'centrosPorGrupo' => fcs_centros_por_grupo(),
            'avulsosPorGrupo' => fcs_avulsos_por_grupo(),
            'basesSel' => fcs_bases_salvas(),
            'podeGrupos' => usuario_pode('fluxo-caixa-grupos', 'alterar'),
            'centrosTodos' => usuario_pode('fluxo-caixa-grupos', 'alterar')
                ? fc_centros() : [],
            'ocupadosGrupos' => usuario_pode('fluxo-caixa-grupos', 'alterar')
                ? array_map(static fn($r) => (int) $r['FCGrupo_Id'],
                          fc_centros_em_grupos()) : [],
            'podeAtualizar' => usuario_pode('acompanhamentofinanceiro', 'alterar')]);
        break;

    case 'fluxo-caixa/imprimir':
        exigir_login();
        $idsImp = array_values(array_filter(array_map('intval',
            explode(',', (string) ($_GET['grupos'] ?? '')))));
        $iniImp = trim((string) ($_GET['data_ini'] ?? ''));
        $fimImp = trim((string) ($_GET['data_fim'] ?? ''));
        $relatorios = [];
        $erro = '';
        if (!$idsImp || $iniImp === '' || $fimImp === '' || $iniImp > $fimImp) {
            $erro = 'Parametros invalidos.';
        } else {
            set_time_limit(600);
            try {
                // av=Avulso_Id:valor,Avulso_Id:valor -> FCGrupo_Id => [Avulso_Id => valor]
                $avPar = [];
                foreach (explode(',', (string) ($_GET['av'] ?? '')) as $par) {
                    if (preg_match('/^(\d+):(-?[\d.,]+)$/', trim($par), $m)) {
                        $avPar[(int) $m[1]] = fcs_valor($m[2]);
                    }
                }
                fcs_salvar_avulsos($avPar);
                $avPorGrupo = [];
                if ($avPar) {
                    $gidDoAvulso = [];
                    foreach (query('SELECT Avulso_Id, FCGrupo_Id
                                    FROM msoft.GrupoCentro_Avulso') as $r) {
                        $gidDoAvulso[(int) $r['Avulso_Id']] = (int) $r['FCGrupo_Id'];
                    }
                    foreach ($avPar as $aid => $val) {
                        if (isset($gidDoAvulso[$aid])) {
                            $avPorGrupo[$gidDoAvulso[$aid]][$aid] = $val;
                        }
                    }
                }
                $relatorios = fcs_relatorio_impressao($idsImp, $iniImp, $fimImp, $avPorGrupo);
            } catch (Throwable $t) {
                $erro = 'Erro ao gerar os relatorios: ' . $t->getMessage();
            }
        }
        require ROOT . '/views/fluxo_caixa_impressao.php';
        break;

    case 'fluxo-caixa/resumo':
        exigir_login();
        $att = array_filter(array_map('intval',
            explode(',', (string) ($_GET['att'] ?? ''))));
        $grupos = fcs_listar();
        render('fluxo_caixa_resumo', ['titulo' => 'Acompanhamento Financeiro',
            'active' => 'acompanhamentofinanceiro', 'aviso' => consumir_aviso(),
            'grupos' => fcs_grupos_visiveis($grupos),
            // le so o ultimo quadro calculado; grupos zerados ficam ocultos
            'fcPag' => fcs_pagar_sem_zeros(fcs_pagar_salvo($grupos)),
            'fcRec' => fcs_receber_dados(),
            'fcPos' => fcs_posicao_salva(),
            'fcApo' => fcs_aportes_salvo($grupos),
            'tempoCalc' => isset($_GET['tempo']) ? (int) $_GET['tempo'] : null,
            'atualizados' => $att]);
        break;

    case 'fluxo-caixa/pdf':
        exigir_login();
        $grupos = fcs_grupos_visiveis(fcs_listar());
        $vars = ['titulo' => 'Acompanhamento Financeiro',
            'grupos' => $grupos,
            'fcPag' => fcs_pagar_sem_zeros(fcs_pagar_salvo(fcs_listar())),
            'fcRec' => fcs_receber_dados(),
            'fcPos' => fcs_posicao_salva(),
            'fcApo' => fcs_aportes_salvo(fcs_listar()),
            'posDet' => fcs_posicao_detalhe(),
            'basesSel' => fcs_bases_salvas(),
            'geradoEm' => date('Y-m-d H:i:s'),
            'tempoCalc' => isset($_GET['tempo']) ? (int) $_GET['tempo'] : null];
        ob_start();
        extract($vars);
        require ROOT . '/views/fluxo_caixa_pdf.php';
        $html = ob_get_clean();
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('acompanhamento-financeiro.pdf', ['Attachment' => true]);
        exit;

    case 'fluxo-caixa-grupos/relatorio':
        exigir_login();
        render('fluxo_caixa_relatorio', ['titulo' => 'Agrupamento de Centros de Custo',
            'active' => 'fluxo-caixa-grupos', 'grupos' => fc_relatorio()]);
        break;

    case 'registro-ar':
        exigir_login();
        // BETA: acesso restrito ao ADMIN_EMAIL (tela vermelha p/ demais).
        rar_beta_gate();
        if ($metodo !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit;
        }
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA', 'TODAS'], true) ? $_GET['base'] : 'CONV';
        $f = [];
        foreach (['numero', 'centro', 'fornecedor', 'ini', 'fim'] as $campo) {
            $f[$campo] = is_string($_GET[$campo] ?? '') ? trim($_GET[$campo] ?? '') : '';
        }
        $lista = null;
        $ar = null;
        $erro = '';
        try {
            foreach ($base === 'TODAS' ? ['CONV', 'MGA'] : [$base] as $origem) {
                rar_banco($origem);
            }
            foreach (['ini', 'fim'] as $campo) {
                if ($f[$campo] !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $f[$campo])
                    || date('Y-m-d', strtotime($f[$campo])) !== $f[$campo])) {
                    throw new RuntimeException('Informe datas válidas.');
                }
            }
            if ($f['ini'] !== '' && $f['fim'] !== '' && $f['ini'] > $f['fim']) {
                throw new RuntimeException('A data inicial deve ser anterior à final.');
            }
            if (!isset($_GET['consulta']) && !empty($_GET['id'])) {
                $ar = rar_consultar($base, (int) $_GET['id']);
                if (!$ar) {
                    $erro = 'AR não encontrado nesta base.';
                }
            } elseif (isset($_GET['consulta']) && in_array($_GET['consulta'], ['centro', 'fornecedor'], true)) {
                $termo = is_string($_GET['termo'] ?? '') ? trim($_GET['termo'] ?? '') : '';
                $lista = rar_opcoes($base, $_GET['consulta'], $termo);
            } else {
                $lista = rar_buscar($base, $f);
            }
        } catch (Throwable $t) {
            $erro = 'Falha ao consultar AR: ' . $t->getMessage();
        }
        if (isset($_GET['consulta'])) {
            header('Content-Type: application/json; charset=UTF-8');
            header('Cache-Control: no-store');
            if ($erro !== '') {
                http_response_code(400);
            }
            echo json_encode(['linhas' => $lista ?? [], 'erro' => $erro], JSON_INVALID_UTF8_SUBSTITUTE);
            exit;
        }
        $descFiltro = $ar ? ['centro' => '', 'fornecedor' => '']
            : rar_descrever_filtros($base, $f);
        render('registro_ar', ['titulo' => 'Registro de AR', 'active' => 'registro-ar',
            'base' => $base, 'f' => $f, 'lista' => $lista, 'ar' => $ar,
            'erro' => $erro, 'descFiltro' => $descFiltro]);
        break;

    case 'ar-doc-arquivo':
        exigir_login();
        rar_beta_gate();
        // Serve anexos do documento do AR: tipo=xml -> Ent_XML;
        // tipo=dig -> DocDigItem_Imagem (PDF/imagem digitalizada).
        try {
            $banco = rar_banco((string) ($_GET['base'] ?? ''));
            $ent = (int) ($_GET['ent'] ?? 0);
            $tipo = (string) ($_GET['tipo'] ?? '');
            if ($ent <= 0 || !in_array($tipo, ['xml', 'dig'], true)) {
                throw new InvalidArgumentException('[AR-403] Parâmetros inválidos.');
            }
            $pdo = conexao($banco);
            if ($tipo === 'xml') {
                $st = $pdo->prepare('SELECT CONVERT(varchar(max), Ent_XML) x
                    FROM Documento_de_Entrada WHERE Ent_Numero = ?');
                $st->execute([$ent]);
                $xml = (string) $st->fetchColumn();
                if ($xml === '') {
                    throw new RuntimeException('[AR-404] Documento sem XML gravado.');
                }
                header('Content-Type: application/xml; charset=UTF-8');
                header('Content-Disposition: inline; filename="doc-' . $ent . '.xml"');
                echo $xml;
                exit;
            }
            $item = (int) ($_GET['item'] ?? 1);
            $st = $pdo->prepare('SELECT di.DocDigItem_Imagem,
                RTRIM(di.DocDigItem_Classname) cl,
                RTRIM(di.DocDigItem_Descricao) ds
                FROM Documentos_Digitalizados_Item di
                JOIN Documento_de_Entrada d ON d.DocDig_Numero = di.DocDig_Numero
                WHERE d.Ent_Numero = ? AND di.DocDigItem_Numero = ?');
            $st->execute([$ent, $item]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if (!$row || $row['DocDigItem_Imagem'] === null) {
                throw new RuntimeException('[AR-405] Anexo não encontrado.');
            }
            $bin = $row['DocDigItem_Imagem'];
            $mime = 'application/pdf';
            if (substr_compare($bin, 'PK', 0, 2) === 0) {
                $mime = 'application/zip';
            } elseif (substr_compare($bin, "��", 0, 2) === 0) {
                $mime = 'image/jpeg';
            } elseif (substr_compare($bin, "�PNG", 0, 4) === 0) {
                $mime = 'image/png';
            }
            header('Content-Type: ' . $mime);
            header('Content-Disposition: inline; filename="'
                . ($row['ds'] !== '' ? preg_replace('/[^\w.-]+/', '-', $row['ds']) : 'anexo')
                . '.' . ($mime === 'application/pdf' ? 'pdf' : 'bin') . '"');
            echo $bin;
        } catch (Throwable $t) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=UTF-8');
            echo $t->getMessage();
        }
        exit;


    case 'ar/obs':
        // Inclui/altera AR_Observacao — botao "Obs. AR" da consulta.
        exigir_login();
        rar_beta_gate();
        header('Content-Type: application/json; charset=utf-8');
        try {
            $in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            if (($in['csrf'] ?? '') !== csrf_token()) {
                throw new InvalidArgumentException('CSRF invalido.');
            }
            rar_obs_salvar((string) ($in['base'] ?? ''), (int) ($in['ar'] ?? 0),
                (string) ($in['obs'] ?? ''));
            echo json_encode(['ok' => true]);
        } catch (Throwable $t) {
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()]);
        }
        exit;


    case 'ar-classif-get':
        // Classificacao orcamentaria dos itens do documento (JSON).
        exigir_login();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        try {
            echo json_encode(['ok' => true]
                + rar_classif_get((string) ($_GET['base'] ?? ''),
                    (int) ($_GET['ent'] ?? 0)), JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'registro-ar-incluir':
        exigir_login();
        rar_beta_gate();
        // Tela de inclusao/alteracao: por enquanto so layout — nenhum
        // acesso ao banco (teste inicial = importacao do XML da NF-e).
        if ($metodo !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit;
        }
        render('registro_ar_incluir', ['titulo' => 'Registro de AR — Incluir',
            'active' => 'registro-ar']);
        break;

    case 'consulta-ccusto':
        // Subconsulta padrao de Centro de Custo (pacote compartilhado).
        // ctx=ar -> usa as bases de treino do beta do AR; demais -> env().
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $ctx = (string) ($_GET['ctx'] ?? '');
        if ($ctx === 'ar') {
            rar_beta_gate();
        }
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA', 'TODAS'], true)
            ? $_GET['base'] : 'CONV';
        $bases = $base === 'TODAS' ? ['CONV', 'MGA'] : [$base];
        $dbDe = static function (string $b) use ($ctx): string {
            return $ctx === 'ar' ? rar_banco($b)
                : env($b === 'MGA' ? 'DB_ERP_MGA' : 'DB_ERP_CONV');
        };
        try {
            if (isset($_GET['opcoes'])) {
                $op = [];
                foreach ($bases as $b) {
                    $op[$b] = cc_opcoes($dbDe($b));
                }
                echo json_encode(['ok' => true, 'opcoes' => $op],
                    JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            }
            $f = [];
            foreach (['empresa', 'filial', 'gnucleo', 'nucleo', 'codigo', 'nome',
                      'especie', 'classe', 'grupo', 'agrupar'] as $c) {
                $f[$c] = is_string($_GET[$c] ?? '') ? trim($_GET[$c] ?? '') : '';
            }
            $f['inativos'] = ($_GET['inativos'] ?? '') === 'sim' ? 'sim' : 'nao';
            $f['exceto'] = !empty($_GET['exceto']) ? '1' : '';
            $linhas = [];
            foreach ($bases as $b) {
                foreach (cc_buscar($dbDe($b), $f) as $r) {
                    $r['base'] = $b;
                    $linhas[] = $r;
                }
            }
            $perm = centros_permitidos();
            if ($perm !== null) {
                $linhas = array_values(array_filter($linhas,
                    static function ($r) use ($perm) {
                        return in_array($r['Centro_CodC'],
                            $perm[$r['base']] ?? [], true);
                    }));
            }
            echo json_encode(['ok' => true, 'linhas' => $linhas],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'consulta-fornecedor':
        // Subconsulta padrao de Fornecedor ("Consulta Credores" do legado).
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $ctx = (string) ($_GET['ctx'] ?? '');
        if ($ctx === 'ar') {
            rar_beta_gate();
        }
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA', 'TODAS'], true)
            ? $_GET['base'] : 'CONV';
        $bases = $base === 'TODAS' ? ['CONV', 'MGA'] : [$base];
        $dbDe = static function (string $b) use ($ctx): string {
            return $ctx === 'ar' ? rar_banco($b)
                : env($b === 'MGA' ? 'DB_ERP_MGA' : 'DB_ERP_CONV');
        };
        try {
            if (isset($_GET['opcoes'])) {
                $op = [];
                foreach ($bases as $b) {
                    $op[$b] = fo_opcoes($dbDe($b));
                }
                echo json_encode(['ok' => true, 'opcoes' => $op],
                    JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            }
            $f = [];
            foreach (['codigo', 'razao', 'fantasia', 'cpfcnpj', 'inscricao',
                      'especie'] as $c) {
                $f[$c] = is_string($_GET[$c] ?? '') ? trim($_GET[$c] ?? '') : '';
            }
            $linhas = [];
            foreach ($bases as $b) {
                foreach (fo_buscar($dbDe($b), $f) as $r) {
                    $r['base'] = $b;
                    $linhas[] = $r;
                }
            }
            echo json_encode(['ok' => true, 'linhas' => $linhas],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'consulta-natureza':
        // Subconsulta padrao de Natureza da Operacao (Natureza_Fiscal).
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $ctx = (string) ($_GET['ctx'] ?? '');
        if ($ctx === 'ar') {
            rar_beta_gate();
        }
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA', 'TODAS'], true)
            ? $_GET['base'] : 'CONV';
        $bases = $base === 'TODAS' ? ['CONV', 'MGA'] : [$base];
        $dbDe = static function (string $b) use ($ctx): string {
            return $ctx === 'ar' ? rar_banco($b)
                : env($b === 'MGA' ? 'DB_ERP_MGA' : 'DB_ERP_CONV');
        };
        try {
            $f = [];
            foreach (['origem', 'codigo', 'nome', 'es', 'opcoes'] as $c) {
                $f[$c] = is_string($_GET[$c] ?? '') ? trim($_GET[$c] ?? '') : '';
            }
            $linhas = [];
            foreach ($bases as $b) {
                foreach (nf_buscar($dbDe($b), $f) as $r) {
                    $r['base'] = $b;
                    $linhas[] = $r;
                }
            }
            echo json_encode(['ok' => true, 'linhas' => $linhas],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'consulta-municipio':
        // Lista de Municipios do ERP para o combo "Municipio de Consumo" da tela de AR.
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $ctx = (string) ($_GET['ctx'] ?? '');
        if ($ctx === 'ar') {
            rar_beta_gate();
        }
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA'], true)
            ? $_GET['base'] : 'CONV';
        $db = $ctx === 'ar' ? rar_banco($base)
            : env($base === 'MGA' ? 'DB_ERP_MGA' : 'DB_ERP_CONV');
        try {
            echo json_encode(['ok' => true, 'opcoes' => mu_opcoes($db)],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'consulta-insumos':
        // Subconsulta padrao de Insumos — SELECT replica
        // traces/Consulta_Insumo.trc (prefixo, sem '00'/obsoletos).
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $ctx = (string) ($_GET['ctx'] ?? '');
        if ($ctx === 'ar') {
            rar_beta_gate();
        }
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA', 'TODAS'], true)
            ? $_GET['base'] : 'CONV';
        $bases = $base === 'TODAS' ? ['CONV', 'MGA'] : [$base];
        $dbDe = static function (string $b) use ($ctx): string {
            return $ctx === 'ar' ? rar_banco($b) : banco_da_base($b);
        };
        try {
            if (($_GET['opcoes'] ?? '') === '1') {
                $ops = [];
                foreach ($bases as $b) { $ops[$b] = ins_opcoes($dbDe($b)); }
                echo json_encode(['ok' => true, 'opcoes' => $ops],
                    JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            }
            $f = [];
            foreach (['espec','codigo','inativos','sub','classe','grupo','caract',
                      'unid','ncm','pis','obs','mig','ess','pat','exe','lic',
                      'ucomp','ucompj','udoc','usol','unus','di','df','origem',
                      'gruorigem','ref'] as $c) {
                $f[$c] = is_string($_GET[$c] ?? '') ? trim($_GET[$c] ?? '') : '';
            }
            $linhas = [];
            foreach ($bases as $b) {
                foreach (ins_buscar($dbDe($b), $f) as $r) {
                    $r['base'] = $b;
                    $linhas[] = $r;
                }
            }
            echo json_encode(['ok' => true, 'linhas' => $linhas],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'consulta-pedido':
        // Subconsulta padrao de Pedidos (pedidos_query ja recebe o banco).
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $ctx = (string) ($_GET['ctx'] ?? '');
        if ($ctx === 'ar') {
            rar_beta_gate();
        }
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA', 'TODAS'], true)
            ? $_GET['base'] : 'CONV';
        $bases = $base === 'TODAS' ? ['CONV', 'MGA'] : [$base];
        $dbDe = static function (string $b) use ($ctx): string {
            return $ctx === 'ar' ? rar_banco($b)
                : env($b === 'MGA' ? 'DB_ERP_MGA' : 'DB_ERP_CONV');
        };
        $f = [];
        foreach (['pedido', 'fornecedor', 'centro', 'nucleo', 'insumo',
                  'data_ini', 'data_fim', 'situacao'] as $c) {
            $f[$c] = is_string($_GET[$c] ?? '') ? trim($_GET[$c] ?? '') : '';
        }
        $f['pendentes_ar'] = !empty($_GET['pendentes']) ? '1' : '';
        try {
            $linhas = [];
            foreach ($bases as $b) {
                foreach (pedidos_query($f, $dbDe($b)) as $r) {
                    $r['Base'] = $b;
                    $linhas[] = $r;
                }
            }
            echo json_encode(['ok' => true, 'linhas' => $linhas],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-pedido-itens':
        // Itens de um Pedido para comparar com a NF na inclusao de AR (beta — treino).
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA'], true)
            ? $_GET['base'] : 'CONV';
        $ped = trim((string) ($_GET['pedido'] ?? ''));
        if ($ped === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => '[AR-101] Informe o número do pedido.']);
            exit;
        }
        $centro = trim((string) ($_GET['centro'] ?? ''));
        if ($centro === '') {
            http_response_code(400);
            echo json_encode(['ok' => false,
                'erro' => '[AR-102] Selecione o Centro de Negócio antes de informar o pedido.']);
            exit;
        }
        try {
            $d = pedido_detalhe($base, $ped, rar_banco($base), $centro);
            if (!$d) {
                echo json_encode(['ok' => false,
                    'erro' => '[AR-103] Pedido não encontrado para este Centro de Negócio nesta base.'],
                    JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            }
            echo json_encode(['ok' => true, 'cab' => $d['cab'],
                'itens' => $d['itens'], 'base' => $d['base']],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-alias':
        // De-para aprendido fornecedor+cProd -> insumo-sub (CGGestao.msoft).
        // GET: ?base=&cre=&cprods=a,b,c  -> {ok, mapa:{cProd:{insumo,xprod}}}
        // POST (json ou form): {base, cre, cprod, xprod, insumo, espec}
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                $b = json_decode(file_get_contents('php://input'), true)
                    ?: $_POST;
                $base = trim((string) ($b['base'] ?? ''));
                $cre = trim((string) ($b['cre'] ?? ''));
                $cprod = trim((string) ($b['cprod'] ?? ''));
                $insumo = trim((string) ($b['insumo'] ?? ''));
                if ($base === '' || $cre === '' || $cprod === '' || $insumo === '') {
                    throw new InvalidArgumentException('[AR-104] Dados incompletos.');
                }
                ia_salvar($base, $cre, $cprod,
                    (string) ($b['xprod'] ?? ''), $insumo,
                    (string) ($b['espec'] ?? ''));
                echo json_encode(['ok' => true]);
                exit;
            }
            $base = trim((string) ($_GET['base'] ?? ''));
            $cre = trim((string) ($_GET['cre'] ?? ''));
            $cprods = explode(',', (string) ($_GET['cprods'] ?? ''));
            echo json_encode(['ok' => true,
                'mapa' => ia_mapa($base, $cre, $cprods)],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-foto':
    case 'ar-digital':
        // Nomes antigos da tela mobile — redireciona p/ Registrar N.F.
        redirecionar('registrar-nf');
        exit;

    case 'registrar-nf':
        // Tela mobile: fotografa/anexa a NF para a fila msoft.AR_Temp (beta).
        exigir_login();
        rar_beta_gate();
        render('ar_foto', ['titulo' => 'Registrar N.F.',
            'manifest' => 'registrar-nf.json'], 'base');
        exit;

    case 'ar-transmitir':
        // Filas locais agora ficam na faixa amarela do proprio registrar-nf
        exigir_login_json();
        redirecionar('registrar-nf');
        exit;

    case 'ar-fila':
        // Fila de capturas do AR Digital — listagem p/ importacao em lote.
        exigir_login_json();
        rar_beta_gate();
        render('ar_fila', ['titulo' => 'Pedidos Importados — fila AR',
            'regs' => af_listar_tudo()]);
        exit;

    case 'ar-chave-ler':
        // Recebe a foto do close-up da chave e devolve os 44 digitos
        // lidos por OCR (realce incluso) — usado pela tela registrar-nf
        // para mostrar a chave ainda no cadastro.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $f = ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
                ? $_FILES['foto']['tmp_name'] : null;
            if ($f === null) {
                throw new InvalidArgumentException('[AR-105] Foto não enviada.');
            }
            $chave = af_chave_da_foto($f);
            echo json_encode(['ok' => $chave !== null, 'chave' => $chave],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-foto-salvar':
        // Recebe fotos[]/pdf/xml + dados do pedido e grava em msoft.AR_Temp.
        // As fotos viram UM pdf pesquisavel (tesseract+pdfunite); a chave e
        // extraida do XML (preferencia) ou do OCR do pdf/fotos.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $base = in_array($_POST['base'] ?? '', ['CONV', 'MGA'], true)
                ? $_POST['base'] : '';
            $centro = trim((string) ($_POST['centro'] ?? ''));
            $centroNome = trim((string) ($_POST['centroNome'] ?? ''));
            $pedido = (int) ($_POST['pedido'] ?? 0);
            if ($base === '' || $centro === '' || $pedido <= 0) {
                throw new InvalidArgumentException(
                    '[AR-106] Informe base, centro de custo e número do pedido.');
            }
            if (!usuario_centro_ok($base, $centro)) {
                throw new InvalidArgumentException(
                    '[AR-107] Seu usuário não tem acesso a este centro de custo.');
            }
            // Envio leve: fotos (+pdf anexado) vao num ZIP para NF_Pdf;
            // PDF pesquisavel e chave sao gerados depois, no "Carregar"
            // da inclusao (af_processar / rota ar-temp-converter).
            $imgs = [];
            $fotos = $_FILES['fotos'] ?? null;
            $n = $fotos && is_array($fotos['name']) ? count($fotos['name']) : 0;
            for ($i = 0; $i < $n; $i++) {
                if (($fotos['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $imgs[] = ['tmp' => $fotos['tmp_name'][$i],
                               'name' => (string) $fotos['name'][$i]];
                }
            }
            $pdfAnexo =
                ($_FILES['pdf']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
                    ? $_FILES['pdf']['tmp_name'] : null;
            $bols = [];
            $fb = $_FILES['boletos'] ?? null;
            $nb = $fb && is_array($fb['name']) ? count($fb['name']) : 0;
            for ($i = 0; $i < $nb; $i++) {
                if (($fb['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $bols[] = ['tmp' => $fb['tmp_name'][$i],
                               'name' => (string) $fb['name'][$i]];
                }
            }
            $bolPdf =
                ($_FILES['bolpdf']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
                    ? $_FILES['bolpdf']['tmp_name'] : null;
            $semBol = !$bols && $bolPdf === null;
            $xml = '';
            if (($_FILES['xml']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $xml = (string) file_get_contents($_FILES['xml']['tmp_name']);
            }
            if (!$imgs && !$pdfAnexo && $xml === '') {
                throw new InvalidArgumentException(
                    '[AR-108] Anexe ao menos uma foto ou PDF da nota.');
            }
            $blob = '';
            // foto dedicada da chave: o celular tenta o codigo de barras
            // (ZXing) e manda 'chave'; sem ela, o servidor faz OCR do
            // close-up — bem mais confiavel que a pagina inteira
            $chaveFoto =
                ($_FILES['chaveFoto']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK
                    ? $_FILES['chaveFoto']['tmp_name'] : null;
            if ($imgs || $chaveFoto !== null || $bols
                || $bolPdf !== null) {
                $zp = af_fotos_zip($imgs, $pdfAnexo, $chaveFoto, $bols,
                    $bolPdf);
                $blob = (string) file_get_contents($zp);
                @unlink($zp);
            } elseif ($pdfAnexo !== null) {
                $blob = (string) file_get_contents($pdfAnexo);
            }
            $chave = $xml !== '' ? af_xml_chave($xml) : null;
            if ($chave === null) {
                $dig = preg_replace('/\D/', '', (string) ($_POST['chave'] ?? ''));
                if (ar_chave_valida($dig)) {
                    $chave = $dig;
                }
            }
            if ($chave === null && $chaveFoto !== null) {
                $chave = af_chave_da_foto($chaveFoto);
            }
            // pedido pode gerar varias NFs/ARs — mas avisa antes: se ja
            // houver nota neste pedido (pendente ou importada) ou se a
            // propria NF ja estiver registrada, pede confirmacao
            if (($_POST['forcar'] ?? '') !== '1') {
                $avisos = [];
                if ($chave !== null) {
                    $dup = af_nf_duplicada($chave);
                    if ($dup && $dup['temp_id']) {
                        $avisos[] = 'Esta nota fiscal já foi registrada'
                            . ($dup['nf'] !== '' && $dup['nf'] !== null
                                ? ' (NF nº ' . $dup['nf'] . ')' : '')
                            . ' — registro #' . $dup['temp_id'] . ' na fila.';
                    }
                }
                $exist = af_existentes($base, $centro, $pedido);
                if ($exist) {
                    $lista = [];
                    foreach ($exist as $e) {
                        $lista[] = ($e['Doc_Numero']
                            ? 'NF ' . $e['Doc_Numero']
                            : 'reg. #' . $e['AR_Temp_Id'])
                            . ($e['ImportadoEm'] ? '' : ' (pendente)');
                    }
                    $avisos[] = 'Já existe(m) ' . count($exist)
                        . ' nota(s) lançada(s) neste pedido: '
                        . implode(', ', $lista) . '.';
                }
                if ($avisos) {
                    $avisos[] = 'Deseja continuar e anexar outra nota fiscal?';
                    echo json_encode(['ok' => false, 'confirma' => true,
                        'aviso' => implode("\n\n", $avisos)],
                        JSON_INVALID_UTF8_SUBSTITUTE);
                    exit;
                }
            }
            $campos = json_encode(
                ['sem_boletos' => $semBol, 'boletos' => count($bols),
                    'boleto_pdf' => $bolPdf !== null]);
            $id = af_salvar($base, $centro, $centroNome, $pedido, $chave,
                $campos);
            if ($blob !== '') { af_blob_salvar($id, 'NF_Pdf', $blob); }
            if ($xml !== '') { af_blob_salvar($id, 'NF_Xml', $xml); }
            echo json_encode(['ok' => true, 'id' => $id, 'chave' => $chave]);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp':
        // Lista os envios do mobile p/ base+centro+pedido (botao Carregar).
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA'], true)
                ? $_GET['base'] : 'CONV';
            $centro = trim((string) ($_GET['centro'] ?? ''));
            $pedido = (int) ($_GET['pedido'] ?? 0);
            echo json_encode(['ok' => true,
                'regs' => af_listar($base, $centro, $pedido)],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp-reg':
        // Um registro da fila (chave + xml + campos) p/ preencher a inclusao.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $r = af_get((int) ($_GET['id'] ?? 0));
        if (!$r) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'erro' => '[AR-201] Registro não encontrado.']);
            exit;
        }
        echo json_encode(['ok' => true, 'reg' => $r],
            JSON_INVALID_UTF8_SUBSTITUTE);
        exit;

    case 'ar-temp-converter':
        // POST {id}: gera o PDF pesquisavel das fotos e extrai a chave
        // de acesso (roda sob demanda no "Carregar" da inclusao).
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('[AR-202] Registro inválido.');
            }
            echo json_encode(['ok' => true, 'chave' => af_processar($id)],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp-importar':
        // POST {id}: pipeline completo do "Importar Dados" da fila —
        // pdf->chave, XML pela SEFAZ/Sefin (certificados A1), parse,
        // grava AR_Imp* e calcula as divergencias Pedido x NF.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('[AR-203] Registro inválido.');
            }
            $r = af_importar($id, true);
            if (!$r['ok']) {
                http_response_code(400);
                echo json_encode($r, JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            }
            echo json_encode($r, JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp-xml':
        // POST {id} + arquivo 'xml': anexa o XML baixado manualmente
        // (SEFAZ fora de prazo / meudanfe sem retorno) e ja roda o
        // pipeline de importacao com ele.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('[AR-204] Registro inválido.');
            }
            if (($_FILES['xml']['error'] ?? UPLOAD_ERR_NO_FILE)
                    !== UPLOAD_ERR_OK) {
                throw new InvalidArgumentException('[AR-301] Envie o arquivo XML.');
            }
            $xml = (string) file_get_contents($_FILES['xml']['tmp_name']);
            if (!str_contains($xml, '<')) {
                throw new InvalidArgumentException('[AR-302] Arquivo não é XML.');
            }
            af_xml_atualizar($id, $xml);
            $r = af_importar($id, true);
            if (!$r['ok']) {
                http_response_code(400);
            }
            echo json_encode($r, JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp-chave':
        // POST {id, chave}: digita/corrige a chave na fila (scanner/OCR
        // nao leu ou leu errado). Valida e limpa o erro — a linha volta
        // a ser importavel pelo lote ou pelo retry.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $id = (int) ($_POST['id'] ?? 0);
            $dig = preg_replace('/\D/', '', (string) ($_POST['chave'] ?? ''));
            if ($id <= 0) {
                throw new InvalidArgumentException('[AR-205] Registro inválido.');
            }
            if (!ar_chave_valida($dig)) {
                throw new InvalidArgumentException(
                    '[AR-303] Chave inválida (mês/modelo/dígito não conferem).');
            }
            execute('UPDATE msoft.AR_Temp SET NF_Chave = ?, ErroImp = NULL
                WHERE AR_Temp_Id = ?', [$dig, $id]);
            echo json_encode(['ok' => true, 'chave' => $dig]);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-imp-reg':
        // Dados importados de um registro da fila (AR_Imp*) p/ preencher
        // a tela de inclusao — ja parseados, sem devolver o XML.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        $id = (int) ($_GET['id'] ?? 0);
        $imp = af_imp_get($id);
        $reg = query('SELECT AR_Temp_Id, Pedido_CentroNumero, NF_Chave,
                ErroImp, PedAutObs, Base, Centro_Cod,
                CASE WHEN NF_Pdf IS NULL THEN 0 ELSE 1 END temPdf
            FROM msoft.AR_Temp WHERE AR_Temp_Id = ?', [$id]);
        if (!$reg) {
            http_response_code(404);
            echo json_encode(['ok' => false,
                'erro' => '[AR-206] Registro não encontrado.']);
            exit;
        }
        // pedido autorizado depois da importacao? limpa a obs —
        // o registro volta ao fluxo normal (a auditoria ja registrou)
        if (trim((string) ($reg[0]['PedAutObs'] ?? '')) !== ''
            && af_ped_autorizado((string) $reg[0]['Base'],
                (string) $reg[0]['Centro_Cod'],
                (int) $reg[0]['Pedido_CentroNumero']) === true) {
            execute('UPDATE msoft.AR_Temp SET PedAutObs = NULL
                WHERE AR_Temp_Id = ?', [$id]);
            $reg[0]['PedAutObs'] = null;
        }
        // sem importacao (imp=null) a tela ainda recebe chave + pdf p/
        // preenchimento manual
        echo json_encode(['ok' => true, 'imp' => $imp,
            'reg' => $reg[0]], JSON_INVALID_UTF8_SUBSTITUTE);
        exit;

    case 'ar-imp-itens':
        // POST {id, itens(json)}: persiste o estado final da comparacao —
        // ITEM associado ao pedido (Ped_Item) + quantidades/valores
        // reescalados pela QTD da AR (recebimento parcial com saldo).
        // A gravacao do AR (rarg_incluir) usa estes valores.
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            if (!csrf_valido()) {
                throw new InvalidArgumentException(
                    '[SEG-001] Sessão expirada — recarregue a tela e tente novamente.');
            }
            $id = (int) ($_POST['id'] ?? 0);
            $itens = json_decode((string) ($_POST['itens'] ?? '[]'), true);
            if ($id <= 0 || !is_array($itens)) {
                throw new InvalidArgumentException('[AR-207] Dados inválidos.');
            }
            $imp = af_imp_get($id);
            if (!$imp) {
                throw new InvalidArgumentException(
                    '[AR-304] Importe o XML antes de ajustar os itens.');
            }
            $impId = (int) $imp['AR_Imp_Id'];
            $seqs = [];
            foreach ($imp['itens'] as $ii) {
                $seqs[(int) $ii['Seq']] = true;
            }
            $n = 0;
            foreach ($itens as $it) {
                $seq = (int) ($it['seq'] ?? 0);
                $pedIx = (int) ($it['pedIx'] ?? 0);
                if (!isset($seqs[$seq]) || $pedIx < 1) { continue; }
                execute('UPDATE msoft.AR_Imp_Item
                    SET Ped_Item = ?, Qtd = ?, Vlr_Prod = ?,
                        Vlr_IPI = ?, Vlr_Desc = ?
                    WHERE AR_Imp_Id = ? AND Seq = ?',
                    [$pedIx, (float) ($it['qtd'] ?? 0),
                     (float) ($it['vprod'] ?? 0), (float) ($it['vipi'] ?? 0),
                     (float) ($it['vdesc'] ?? 0), $impId, $seq]);
                $n++;
            }
            echo json_encode(['ok' => true, 'itens' => $n],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-incluir-gravar':
        // POST {id}: gravacao REAL do AR na base ERP (treino em beta) —
        // port do trace "Inclusao de AR nfs.trc" (rarg_incluir).
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            if (!csrf_valido()) {
                throw new InvalidArgumentException(
                    '[SEG-001] Sessão expirada — recarregue a tela e tente novamente.');
            }
            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('[AR-501] Registro inválido.');
            }
            $r = rarg_incluir($id);
            if (!$r['ok']) {
                http_response_code(400);
            }
            echo json_encode($r, JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp-limpar':
        // POST {base,centro,pedido}: remove os envios do pedido da fila
        // (botao Concluir da inclusao do AR — a fila e temporaria).
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $base = in_array($_POST['base'] ?? '', ['CONV', 'MGA'], true)
                ? $_POST['base'] : '';
            $centro = trim((string) ($_POST['centro'] ?? ''));
            $pedido = (int) ($_POST['pedido'] ?? 0);
            if ($base === '' || $centro === '' || $pedido <= 0) {
                throw new InvalidArgumentException('[AR-109] Dados incompletos.');
            }
            echo json_encode(['ok' => true,
                'removidos' => af_limpar($base, $centro, $pedido)],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp-excluir':
        // POST {id}: remove um registro da fila (+ dados importados).
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
            if ($id <= 0) {
                throw new InvalidArgumentException('[AR-208] Registro inválido.');
            }
            echo json_encode(['ok' => true,
                'removidos' => af_excluir($id)],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'ar-temp-pdf':
        // Devolve o PDF das fotos da NF (abre no navegador). Se ainda
        // estiver o pacote ZIP das fotos (importacao nao rodou), monta
        // o PDF agora; se nao der, oferece o ZIP para download.
        exigir_login_json();
        rar_beta_gate();
        $id = (int) ($_GET['id'] ?? 0);
        $pdf = af_pdf($id);
        if ($pdf !== null && str_starts_with($pdf, 'PK')) {
            try { af_processar($id); } catch (Throwable) {}
            $pdf = af_pdf($id);
        }
        if ($pdf === null) {
            http_response_code(404);
            exit;
        }
        if (str_starts_with($pdf, 'PK')) {
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="nf.zip"');
            header('Cache-Control: no-store');
            echo $pdf;
            exit;
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="nf.pdf"');
        header('Cache-Control: no-store');
        echo $pdf;
        exit;

    case 'ar-temp-xml':
        // POST do XML importado manualmente depois do Carregar (guarda na
        // fila p/ consulta posterior e extrai a chave).
        exigir_login_json();
        rar_beta_gate();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
            $xml = (string) file_get_contents('php://input');
            if ($id <= 0 || $xml === '') {
                throw new InvalidArgumentException('[AR-110] Dados incompletos.');
            }
            echo json_encode(['ok' => true,
                'chave' => af_xml_atualizar($id, $xml)],
                JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'dre-ano':
    case 'dre-mes':
        exigir_login();
        $arquivada = false; // DRE arquivada removida em 2026-11-11 (flag mantida p/ views)
        $modo = str_contains($rota, '-ano') ? 'ano' : 'mes';
        $gerado = isset($_GET['gerar']);
        $anoAtual = (int) date('Y');
        $o = [
            'empresas' => array_values(array_filter(array_map('trim', (array) ($_GET['empresas'] ?? [])))),
            'nucleos'  => array_values(array_filter(array_map('trim', (array) ($_GET['nucleos_sel'] ?? [])))),
            'centros'  => array_values(array_filter(array_map('trim', (array) ($_GET['centros_sel'] ?? [])))),
        ];
        $erro = '';
        if ($modo === 'ano') {
            $o['ano_ini'] = (int) ($_GET['ano_ini'] ?? $anoAtual);
            $o['ano_fim'] = (int) ($_GET['ano_fim'] ?? $anoAtual);
            if ($gerado) {
                if ($o['ano_ini'] < 2000 || $o['ano_fim'] > $anoAtual + 1 || $o['ano_ini'] > $o['ano_fim']) {
                    $erro = 'Informe o intervalo de anos corretamente.';
                } elseif ($o['ano_fim'] - $o['ano_ini'] > 9) {
                    $erro = 'Limite de 10 anos por consulta (consulta pesada).';
                } else {
                    $o['data_ini'] = $o['ano_ini'] . '-01-01';
                    $o['data_fim'] = $o['ano_fim'] . '-12-31';
                }
            }
        } else {
            $o['ano'] = (int) ($_GET['ano'] ?? $anoAtual);
            $meses = array_values(array_filter(array_map('intval', (array) ($_GET['meses'] ?? []))));
            $o['meses'] = array_values(array_filter($meses, fn($m) => $m >= 1 && $m <= 12));
            if ($gerado) {
                if ($o['ano'] < 2000 || $o['ano'] > $anoAtual + 1) {
                    $erro = 'Informe o ano corretamente.';
                } else {
                    if (!$o['meses']) {
                        $o['meses'] = range(1, 12);
                    }
                    $o['data_ini'] = $o['ano'] . '-01-01';
                    $o['data_fim'] = $o['ano'] . '-12-31';
                }
            } elseif (!$o['meses']) {
                $o['meses'] = range(1, 12);
            }
        }
        $dados = null;
        $listas = ['empresas' => [], 'nucleos' => [], 'centros' => []];
        if ($gerado && $erro === '') {
            set_time_limit(900); // as procedures sao pesadas: 2 execucoes por base
            try {
                $t0 = microtime(true);
                $dados = dre_pivot(dre_dados($o)['linhas'], $modo);
                $dados['tempo'] = microtime(true) - $t0;
            } catch (Throwable $t) {
                $erro = 'Erro ao gerar o DRE: ' . $t->getMessage();
            }
        }
        if (!$gerado) {
            try {
                $listas = ['empresas' => dre_empresas(), 'nucleos' => dre_nucleos(),
                           'centros' => dre_centros()];
            } catch (Throwable $t) {
                $erro = 'Erro ao listar filtros: ' . $t->getMessage();
            }
        }
        if ($dados && !empty($_GET['excel'])) {
            $nome = 'dre_' . ($modo === 'ano'
                    ? $o['ano_ini'] . '-' . $o['ano_fim']
                    : $o['ano'] . '_' . implode('-', $o['meses']))
                  . ($arquivada ? '_arquivada' : '') . '.xls';
            header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
            header('Content-Disposition: attachment; filename="' . $nome . '"');
            $formato = dre_formato();
            require ROOT . '/views/dre_excel.php';
            exit;
        }
        render('dre', [
            'titulo' => ($modo === 'ano' ? 'DRE por Ano' : 'DRE Mensal')
                        . ($arquivada ? ' Arquivada' : ''),
            'active' => $rota, 'modo' => $modo, 'arquivada' => $arquivada,
            'gerado' => $gerado, 'o' => $o,
            'formato' => $gerado ? dre_formato() : [],
            'dados' => $dados, 'erro' => $erro] + $listas);
        break;

    case 'relatorio-financeiro':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA')) === 'CONV' ? 'CONV' : 'MGA';
        $gerado = isset($_GET['gerar']);
        $opcoes = [
            'empresa'        => trim((string) ($_GET['empresa'] ?? '')),
            'data_ini'       => (string) ($_GET['data_ini'] ?? ''),
            'data_fim'       => (string) ($_GET['data_fim'] ?? ''),
            'centros'        => match ($_GET['centro_op'] ?? 'todos') {
                'apenas'       => array_filter(
                    [trim((string) ($_GET['centro'] ?? ''))]
                        ?: (array) ($_GET['centros_sel'] ?? [])),
                'selecionados' => array_values(array_filter((array) ($_GET['centros_sel'] ?? []))),
                default        => [],
            },
            'nucleos'        => match ($_GET['nucleo_op'] ?? 'todos') {
                'apenas'       => array_filter(
                    [trim((string) ($_GET['nucleo'] ?? ''))]
                        ?: (array) ($_GET['nucleos_sel'] ?? [])),
                'selecionados' => array_values(array_filter((array) ($_GET['nucleos_sel'] ?? []))),
                default        => [],
            },
            'inc_inativos'   => isset($_GET['inc_inativos']),
            'sin_classe'     => isset($_GET['sin_classe']),
            'sin_assunto'    => isset($_GET['sin_assunto']),
            'sin_grupo'      => isset($_GET['sin_grupo']),
            'analitico'      => isset($_GET['analitico']),
            'sec_receitas'   => isset($_GET['sec_receitas']),
            'sec_despesas'   => isset($_GET['sec_despesas']),
            'sec_sociedade'  => isset($_GET['sec_sociedade']),
            'sec_outros'     => isset($_GET['sec_outros']),
            'det_centro'     => isset($_GET['det_centro']),
            'apenas_periodo' => isset($_GET['apenas_periodo']),
            'resumo_agente'  => isset($_GET['resumo_agente']),
        ];
        if ($gerado && !in_array(true, [$opcoes['sec_receitas'], $opcoes['sec_despesas'],
                $opcoes['sec_sociedade'], $opcoes['sec_outros']], true)) {
            $opcoes['sec_receitas'] = $opcoes['sec_despesas'] = $opcoes['sec_sociedade']
                = $opcoes['sec_outros'] = true;
        }
        $dados = null;
        $erro = '';
        if ($gerado) {
            try {
                $dados = relatorio_financeiro_dados($base, $opcoes);
            } catch (Throwable $t) {
                $erro = 'Erro ao gerar o relatorio: ' . $t->getMessage();
            }
        } else {
            try {
                $centros = relatorio_financeiro_centros($base, $opcoes['inc_inativos']);
                $nucleos = relatorio_financeiro_nucleos($base);
                $empresas = relatorio_financeiro_empresas($base);
            } catch (Throwable $t) {
                $centros = [];
                $nucleos = [];
                $empresas = [['Empresa_Cod' => 'CGC', 'Empresa_Nome' => 'C. G. Construcoes']];
                $erro = 'Erro ao listar filtros: ' . $t->getMessage();
            }
        }
        render('relatorio_financeiro', ['titulo' => 'Relatorio Financeiro',
            'active' => 'relatorio-financeiro', 'gerado' => $gerado, 'opcoes' => $opcoes,
            'centros' => $centros ?? [], 'nucleos' => $nucleos ?? [],
            'empresas' => $empresas ?? [], 'dados' => $dados, 'erro' => $erro]);
        break;

    case 'contas-pagar':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA')) === 'CONV' ? 'CONV' : 'MGA';
        $gerado = isset($_GET['gerar']);
        set_time_limit(600);
        $o = [
            'empresa'      => trim((string) ($_GET['empresa'] ?? '')),
            'ini'          => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['data_ini'] ?? ''))
                              ? $_GET['data_ini'] : '',
            'fim'          => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['data_fim'] ?? ''))
                              ? $_GET['data_fim'] : '',
            'ck_venc'      => isset($_GET['ck_venc']) || !$gerado,
            'ck_agenda'    => isset($_GET['ck_agenda']) || !$gerado,
            'ck_autor'     => isset($_GET['ck_autor']),
            'atrasadas'    => isset($_GET['atrasadas']),
            'pendente'     => isset($_GET['pendente']),
            'inc_ep'       => isset($_GET['inc_ep']) || !$gerado,
            'inc_ed'       => isset($_GET['inc_ed']) || !$gerado,
            'apenas_ep'    => ($_GET['apenas_ep_ed'] ?? '') === 'EP',
            'apenas_ed'    => ($_GET['apenas_ep_ed'] ?? '') === 'ED',
            'centro'       => ($_GET['centro_op'] ?? 'todos') === 'apenas'
                              ? strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '',
                                  (string) ($_GET['centro'] ?? '')), 0, 9)) : '',
            'classificacao' => trim((string) ($_GET['classificacao'] ?? '')),
            'doc_op'       => (string) ($_GET['doc_op'] ?? 'todos'),
            'doc_sel'      => array_values(array_filter(
                array_map('trim', (array) ($_GET['doc_sel'] ?? [])))),
            'esp_op'       => (string) ($_GET['esp_op'] ?? 'todos'),
            'esp_sel'      => array_values(array_filter(
                array_map('trim', (array) ($_GET['esp_sel'] ?? [])))),
            'credor'       => strtoupper(substr(trim(explode(' - ',
                                  (string) ($_GET['credor'] ?? ''))[0]), 0, 6)),
            'nucleo'       => trim((string) ($_GET['nucleo'] ?? '')),
            'grupo_nucleo' => trim((string) ($_GET['grupo_nucleo'] ?? '')),
            'excl_aclass'  => isset($_GET['excl_aclass']),
            'so_autor'     => isset($_GET['so_autor']),
            'so_nautor'    => isset($_GET['so_nautor']),
            'exibe_obs'    => isset($_GET['exibe_obs']),
            'suprime'      => isset($_GET['suprime']),
            'tot_dia'      => isset($_GET['tot_dia']),
            'tot_quinzena' => isset($_GET['tot_quinzena']),
            'tot_mes'      => isset($_GET['tot_mes']),
            'agrupar'      => array_key_exists((string) ($_GET['agrupar'] ?? 'agenda'), CP_AGRUP)
                              ? (string) $_GET['agrupar'] : 'agenda',
        ];
        $grupos = [];
        $erro = '';
        if ($gerado) {
            if ($o['ini'] === '' || $o['fim'] === '' || $o['ini'] > $o['fim']) {
                $erro = 'Informe o período (De / a) corretamente.';
            } else {
                try {
                    $r = cp_dados($base, $o);
                    $erro = $r['erro'];
                    $grupos = $r['erro'] === '' ? cp_agrupar($r['linhas'], $o['agrupar']) : [];
                } catch (Throwable $t) {
                    $erro = 'Erro ao gerar o relatorio: ' . $t->getMessage();
                }
            }
            $empNome = '';
            foreach (cp_empresas($base) as $emp) {
                if (trim($emp['Empresa_Cod']) === $o['empresa']) {
                    $empNome = trim((string) $emp['Empresa_Nome']);
                }
            }
            $o['empresa_nome'] = $empNome;
        }
        render('contas_pagar', ['titulo' => 'Relatorio de Contas a Pagar',
            'active' => 'contas-pagar', 'base' => $base, 'gerado' => $gerado,
            'o' => $o, 'grupos' => $grupos, 'erro' => $erro,
            'empresas' => cp_empresas($base), 'centros' => mp_centros(),
            'credores' => cp_credores($base), 'especies' => cp_especies($base),
            'doctipos' => cp_doctipos($base), 'nucleos' => cp_nucleos($base),
            'gruposNucleo' => cp_grupos_nucleo($base)]);
        break;

    case 'faturamento':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA')) === 'CONV' ? 'CONV' : 'MGA';
        $gerado = isset($_GET['gerar']);
        set_time_limit(600);
        $empreendimentos = rf_empreendimentos($base);
        // empreendimento escolhido vira filtro do centro de custo dele
        $emprRot = trim((string) ($_GET['empreendimento'] ?? ''));
        $emprCodc = '';
        foreach ($empreendimentos as $e2) {
            if ($e2['rotulo'] === $emprRot) { $emprCodc = $e2['codc']; }
        }
        $centroRot = trim((string) ($_GET['centro'] ?? ''));
        $centroCodc = strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '',
            explode(' - ', $centroRot)[0]), 0, 9));
        if (strlen($centroCodc) !== 9) { $centroCodc = ''; }
        $o = [
            'empresa'   => trim((string) ($_GET['empresa'] ?? '')),
            'ini'       => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['data_ini'] ?? ''))
                           ? $_GET['data_ini'] : '',
            'fim'       => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['data_fim'] ?? ''))
                           ? $_GET['data_fim'] : '',
            'ordem'     => ($_GET['ordem'] ?? 'data') === 'numero' ? 'numero' : 'data',
            'centro'    => $emprCodc !== '' ? $emprCodc : $centroCodc,
            'centro_rot' => $centroRot,
            'empr_rot'  => $emprRot,
            'cliente_rot' => trim((string) ($_GET['cliente'] ?? '')),
            'cliente'   => strtoupper(substr(trim(explode(' - ',
                                (string) ($_GET['cliente'] ?? ''))[0]), 0, 5)),
            'nucleo'    => trim((string) ($_GET['nucleo'] ?? '')),
            'reidi'     => ($_GET['reidi'] ?? '') === 'S' ? 'S' : '',
            'esp'       => trim((string) ($_GET['esp'] ?? '')),
            'tipo'      => trim((string) ($_GET['tipo'] ?? '')),
            'obs'       => isset($_GET['obs']),
            'imprimir'  => isset($_GET['imprimir']),
        ];
        if (strlen($o['cliente']) > 5) { $o['cliente'] = substr($o['cliente'], 0, 5); }
        $grupos = [];
        $erro = '';
        $cab = ['nome' => '', 'cnpj' => ''];
        if ($gerado) {
            if ($o['ini'] === '' || $o['fim'] === '' || $o['ini'] > $o['fim']) {
                $erro = 'Informe o período (De / a) corretamente.';
            } else {
                try {
                    $linhas = rf_dados($base, $o);
                    $grupos = rf_agrupar($linhas, $o['ordem']);
                } catch (Throwable $t) {
                    $erro = 'Erro ao gerar o relatorio: ' . $t->getMessage();
                }
            }
            $cab = rf_empresa_cabecalho($base, $o['empresa']);
        }
        render('faturamento', ['titulo' => 'Relatorio de Faturamento',
            'active' => 'faturamento', 'base' => $base, 'gerado' => $gerado,
            'o' => $o, 'grupos' => $grupos, 'erro' => $erro, 'cab' => $cab,
            'empresas' => rf_empresas($base), 'centros' => mp_centros(),
            'clientes' => rf_clientes($base), 'nucleos' => rf_nucleos($base),
            'empreendimentos' => $empreendimentos,
            'especies' => rf_especies($base), 'tipos' => rf_tipos($base)]);
        break;

    case 'agenda-pagamentos/col-order':
        // POST ajax: salva a ordem das colunas do grid por usuario
        exigir_login();
        header('Content-Type: application/json');
        if ($metodo !== 'POST' || !csrf_valido()) {
            http_response_code(403);
            echo '{"ok":false}';
            break;
        }
        ap_salvar_col_order((string) $_SESSION['usuario'],
            (string) ($_POST['order'] ?? ''));
        echo '{"ok":true}';
        break;

    case 'agenda-pagamentos':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA')) === 'CONV' ? 'CONV' : 'MGA';
        $gerado = isset($_GET['gerar']);
        $usuario = (string) $_SESSION['usuario'];
        $ordemSalva = ap_pref($usuario, 'agenda-pagamentos.ordem');
        set_time_limit(600);
        $data = fn($k) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET[$k] ?? ''))
            ? $_GET[$k] : '';
        $num = function ($k) {
            $v = trim((string) ($_GET[$k] ?? ''));
            if ($v === '') { return null; }
            $v = str_replace('.', '', $v);
            $v = str_replace(',', '.', $v);
            return is_numeric($v) ? (float) $v : null;
        };
        $restringe = isset($_GET['restringir']);
        $o = [
            'empresas'  => array_values(array_filter(array_map('trim',
                              (array) ($_GET['emp'] ?? [])))),
            'ini'       => $data('data_ini'),
            'fim'       => $data('data_fim'),
            'ref'       => date('Y-m-d'),
            'atrasadas' => isset($_GET['vencidas']),
            'pendentes' => isset($_GET['pendentes']),
            'nao_aut'   => isset($_GET['nao_aut']),
            'ed'        => isset($_GET['inc_ed']) || !$gerado,
            'ep'        => isset($_GET['inc_ep']) || !$gerado,
            'cv'        => isset($_GET['inc_cv']),
            'centros'   => trim((string) ($_GET['centro'] ?? '')) !== ''
                              ? [strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '',
                                  explode(' ', trim((string) $_GET['centro']))[0]), 0, 9))]
                              : [],
            'nucleo'    => trim((string) ($_GET['nucleo'] ?? '')),
            'especie'   => trim((string) ($_GET['especie'] ?? '')),
            'cre'       => strtoupper(substr(trim(explode(' - ',
                              (string) ($_GET['credor'] ?? ''))[0]), 0, 6)),
            'docnum'    => trim((string) ($_GET['docnum'] ?? '')),
            'ficha'     => trim((string) ($_GET['ficha'] ?? '')),
            'vmin'      => $restringe ? $num('valor_min') : null,
            'vmax'      => $restringe ? $num('valor_max') : null,
            'agr_tipo'  => isset($_GET['agr_tipo']),
            'agr_mod'   => isset($_GET['agr_mod']),
            'tot_dia'   => isset($_GET['tot_dia']),
            'tot_quinzena' => isset($_GET['tot_quinzena']),
            'tot_mes'   => isset($_GET['tot_mes']),
            'ordem'     => (string) ($_GET['ordem'] ?? $ordemSalva ?: 'vencimento'),
        ];
        $linhas = [];
        $status = null;
        $erro = '';
        if ($gerado) {
            if ($o['ini'] === '' || $o['fim'] === '' || $o['ini'] > $o['fim']) {
                $erro = 'Informe o período da agenda (De / a) corretamente.';
            } else {
                try {
                    $linhas = ap_dados($base, $o);
                    $grpKey = ($o['agr_tipo'] || $o['agr_mod'])
                        ? function ($r) use ($o) {
                            $k = [];
                            if ($o['agr_tipo']) {
                                $k[] = trim((string) $r['TitaPag_PagDocTipo']);
                            }
                            if ($o['agr_mod']) {
                                $k[] = trim((string) $r['pge_Modalidade']);
                            }
                            return implode('|', $k);
                        } : null;
                    $linhas = ap_ordernar($linhas, $o['ordem'], $grpKey);
                    $status = ap_status($linhas, $o['ref']);
                    ap_salvar_pref($usuario, 'agenda-pagamentos.ordem', $o['ordem']);
                } catch (Throwable $t) {
                    $erro = 'Erro ao gerar a agenda: ' . $t->getMessage();
                    $linhas = [];
                }
            }
        }
        render('agenda_pagamentos', ['titulo' => 'Agenda de Pagamentos',
            'active' => 'agenda-pagamentos', 'base' => $base, 'gerado' => $gerado,
            'o' => $o, 'linhas' => $linhas, 'status' => $status, 'erro' => $erro,
            'cols' => ap_col_order($usuario),
            'empresas' => cp_empresas($base), 'centros' => mp_centros(),
            'credores' => cp_credores($base), 'especies' => cp_especies($base),
            'nucleos' => cp_nucleos($base)]);
        break;

    case 'posicao-contas':
        exigir_login();
        $base = strtoupper((string) ($_GET['base'] ?? 'MGA')) === 'CONV' ? 'CONV' : 'MGA';
        $gerado = isset($_GET['gerar']);
        $empOp = ((string) ($_GET['empresa_op'] ?? 'selecionadas')) === 'todas'
            ? 'todas' : 'selecionadas';
        $empSel = array_values(array_filter(array_map('trim',
            (array) ($_GET['empresas_sel'] ?? (!isset($_GET['empresa_op']) ? ['CGC'] : [])))));
        $opcoes = [
            'empresa_op'   => $empOp,
            'empresas_sel' => $empSel,
            'empresas'     => $empOp === 'selecionadas' ? $empSel : [],
            'data'         => (string) ($_GET['data'] ?? date('Y-m-d')),
            'tipo'         => trim((string) ($_GET['tipo'] ?? 'BC')),
            'nucleo'       => trim((string) ($_GET['nucleo'] ?? '')),
            'agente'       => ($_GET['agente_op'] ?? 'todos') === 'um'
                              ? trim((string) ($_GET['agente'] ?? '')) : '',
            'conciliados'  => !$_GET || isset($_GET['conciliados']),
        ];
        $dados = null;
        $erro = '';
        $banco = banco_da_base($base);
        if ($gerado) {
            try {
                $dados = posicao_contas_dados($base, $opcoes);
            } catch (Throwable $t) {
                $erro = 'Erro ao gerar o relatorio: ' . $t->getMessage();
            }
        }
        try {
            $empresas = posicao_contas_empresas($banco);
            $tipos = posicao_contas_tipos($banco);
            $nucleos = posicao_contas_nucleos($banco);
            $agentes = posicao_contas_agentes($banco, $opcoes['tipo']);
        } catch (Throwable $t) {
            $empresas = [['Empresa_Cod' => 'CGC', 'Empresa_Nome' => 'C. G. Construcoes']];
            $tipos = [['AgenteFinanceiroTipo_Cod' => 'BC', 'AgenteFinanceiroTipo_Titulo' => 'Bancos']];
            $nucleos = [];
            $agentes = [];
            if (!$gerado) {
                $erro = 'Erro ao listar filtros: ' . $t->getMessage();
            }
        }
        render('posicao_contas', ['titulo' => 'Posicao de Contas',
            'active' => 'posicao-contas', 'gerado' => $gerado, 'opcoes' => $opcoes,
            'base' => $base, 'empresas' => $empresas, 'tipos' => $tipos,
            'nucleos' => $nucleos, 'agentes' => $agentes,
            'dados' => $dados, 'erro' => $erro]);
        break;

    case 'projetos':
        // Cadastro de Projetos. Tres modos:
        //   ?base=X&projeto=N  -> projeto legado do ERP, ficha somente leitura
        //   ?id=N              -> projeto NexoGI (CGGestao), editavel
        //   (sem parametros)   -> projeto novo em branco, editavel
        exigir_login();
        if ($metodo === 'POST') {
            if (!csrf_valido()) {
                throw new RuntimeException('[SEG-001] CSRF inválido — recarregue a tela.');
            }
            $idPost = (int) ($_POST['id'] ?? 0);
            exigir_tela('projetos', $idPost > 0 ? 'alterar' : 'inserir');
            $d = $_POST;
            foreach (['centros', 'elementos', 'baselines'] as $grade) {
                $d[$grade] = json_decode((string) ($_POST[$grade . '_json'] ?? '[]'), true) ?: [];
            }
            try {
                $id = proj_salvar($d, (string) ($_SESSION['usuario'] ?? ''));
                definir_aviso('Projeto gravado com sucesso.');
                redirecionar('projetos?id=' . $id);
            } catch (Throwable $t) {
                definir_aviso($t->getMessage());
                redirecionar('projetos' . ($idPost > 0 ? '?id=' . $idPost : ''));
            }
        }
        $base = dev_base();
        $proj = (int) ($_GET['projeto'] ?? 0);
        $id = (int) ($_GET['id'] ?? 0);
        $ficha = null;
        $novo = null;
        $modo = 'novo';
        if ($proj > 0) {
            $modo = 'legado';
            $ficha = proj_ficha(banco_da_base($base), $proj);
        } elseif ($id > 0) {
            $novo = proj_novo_get($id);
            $modo = $novo ? 'editar' : 'novo';
        }
        render('projetos', [
            'titulo' => 'Cadastro de Projetos',
            'active' => 'projetos', 'base' => $base,
            'proj' => $proj, 'ficha' => $ficha,
            'naoAchou' => ($proj > 0 && !$ficha) || ($id > 0 && !$novo),
            'modo' => $modo, 'novo' => $novo, 'id' => $id,
            'opcoes' => $modo !== 'legado' ? proj_opcoes_ficha() : [],
            'metodologias' => proj_metodologias(),
            'podeInserir' => usuario_pode('projetos', 'inserir'),
            'podeAlterar' => usuario_pode('projetos', 'alterar'),
        ]);
        break;

    case 'consulta-projetos':
        // Consulta unificada: projetos NexoGI (CGGestao, editaveis) + projetos
        // legados das duas bases ERP (somente leitura). Coluna 'origem' marca
        // cada linha: 'NexoGI' | 'CONV' | 'MGA'.
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        try {
            if (($_GET['opcoes'] ?? '') === '1') {
                $emps = [];
                foreach (['CONV', 'MGA'] as $b) {
                    try {
                        foreach (proj_empresas(banco_da_base($b)) as $em) {
                            $emps[$em['cod']] = $em;
                        }
                    } catch (Throwable $e2) { /* base fora do ar: ignora */ }
                }
                echo json_encode(['ok' => true,
                    'empresas' => array_values($emps)], JSON_INVALID_UTF8_SUBSTITUTE);
                exit;
            }
            $f = [];
            foreach (['empresa', 'nome', 'codigo'] as $c) {
                $f[$c] = is_string($_GET[$c] ?? '') ? trim($_GET[$c] ?? '') : '';
            }
            $linhas = [];
            if (($f['empresa'] ?? '') === '') {
                foreach (proj_novo_buscar($f) as $n) {
                    $linhas[] = [
                        'origem' => 'NexoGI', 'id' => (int) $n['Proj_Id'],
                        'base' => '', 'projeto' => 0,
                        'Proj_Cod' => 'N' . $n['Proj_Id'],
                        'Proj_Nome' => $n['Proj_Nome'],
                        'EmpresaFilial' => '', 'Proj_Tipo' => proj_tipo_novo($n['Proj_Tipo']),
                        'Proj_Edital' => $n['Proj_Edital'],
                        'Cli_Cod' => $n['Cli_Cod'], 'Cli_Nome' => $n['Cli_Nome'],
                        'Centro' => '', 'Proj_Ativo' => $n['Proj_Ativo'],
                    ];
                }
            }
            foreach (['CONV', 'MGA'] as $b) {
                try {
                    foreach (proj_buscar(banco_da_base($b), $f) as $l) {
                        $linhas[] = [
                            'origem' => $b, 'id' => 0,
                            'base' => $b, 'projeto' => (int) $l['Proj_Cod'],
                            'Proj_Cod' => (string) $l['Proj_Cod'],
                            'Proj_Nome' => $l['Proj_Nome'],
                            'EmpresaFilial' => trim(($l['Empresa_Cod'] ?? '') . '/' . ($l['Filial_Cod'] ?? '')),
                            'Proj_Tipo' => proj_tipo($l['Proj_Tipo'] ?? ''),
                            'Proj_Edital' => $l['Proj_Edital'],
                            'Cli_Cod' => $l['Cli_Cod'], 'Cli_Nome' => $l['Cli_Nome'],
                            'Centro' => trim(($l['Centro_Cod'] ?? '') . ' ' . ($l['Centro_Nome'] ?? '')),
                            'Proj_Ativo' => $l['Proj_Ativo'],
                        ];
                    }
                } catch (Throwable $e3) { /* base fora do ar: ignora */ }
            }
            usort($linhas, fn($a, $b) => strnatcasecmp($a['Proj_Nome'], $b['Proj_Nome']));
            echo json_encode(['ok' => true, 'linhas' => $linhas], JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (Throwable $t) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'erro' => $t->getMessage()],
                JSON_INVALID_UTF8_SUBSTITUTE);
        }
        exit;

    case 'consulta-centros-proj':
        // Pesquisa de centros de negocio nas DUAS bases ERP (multi-selecao
        // dos blocos da ficha editavel). ?termo=
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode(['ok' => true,
            'linhas' => proj_centros_buscar((string) ($_GET['termo'] ?? ''))],
            JSON_INVALID_UTF8_SUBSTITUTE);
        exit;

    case 'consulta-clientes-proj':
        // Pesquisa de clientes nas duas bases ERP (lupa do campo Cliente).
        exigir_login_json();
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode(['ok' => true,
            'linhas' => proj_clientes_buscar((string) ($_GET['termo'] ?? ''))],
            JSON_INVALID_UTF8_SUBSTITUTE);
        exit;

    /* ---- Telas "Em Desenvolvimento" (beta: ver auth.php exigir_beta) ---- */

    case 'dev-insumos':
        // rota antiga (grupo Em Desenvolvimento) -> tela promovida
        redirecionar('insumos' . ($_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : ''));

    case 'insumos':
        // Ficha de cadastro do insumo (replica da tela legada, somente
        // leitura). A lupa do Cod.Insumo abre a Consulta de Insumos
        // (rota consulta-insumos, SELECT de traces/Consulta_Insumo.trc).
        exigir_login();
        $base = dev_base();
        $insumo = (int) ($_GET['insumo'] ?? 0);
        $ficha = $insumo > 0 ? ins_ficha(banco_da_base($base), $insumo) : null;
        render('insumos', [
            'titulo' => 'Insumos',
            'active' => 'insumos', 'base' => $base,
            'insumo' => $insumo, 'ficha' => $ficha,
            'naoAchou' => $insumo > 0 && !$ficha,
        ]);
        break;

    case 'ins-imagem':
        // Serve anexo digitalizado do insumo (DocDig_Numero do cadastro).
        exigir_login();
        try {
            $base = in_array($_GET['base'] ?? '', ['CONV', 'MGA'], true)
                ? $_GET['base'] : 'CONV';
            $docdig = (int) ($_GET['docdig'] ?? 0);
            $item = (int) ($_GET['item'] ?? 1);
            if ($docdig <= 0 || $item <= 0) {
                throw new InvalidArgumentException('[INS-401] Parâmetros inválidos.');
            }
            $st = conexao(banco_da_base($base))->prepare(
                'SELECT DocDigItem_Imagem, RTRIM(DocDigItem_Descricao) ds
                 FROM Documentos_Digitalizados_Item
                 WHERE DocDig_Numero = ? AND DocDigItem_Numero = ?');
            $st->execute([$docdig, $item]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if (!$row || $row['DocDigItem_Imagem'] === null) {
                throw new RuntimeException('[INS-404] Anexo não encontrado.');
            }
            $bin = $row['DocDigItem_Imagem'];
            $mime = 'application/pdf';
            if (substr_compare($bin, 'PK', 0, 2) === 0) {
                $mime = 'application/zip';
            } elseif (substr_compare($bin, "\xFF\xD8", 0, 2) === 0) {
                $mime = 'image/jpeg';
            } elseif (substr_compare($bin, "\x89PNG", 0, 4) === 0) {
                $mime = 'image/png';
            }
            header('Content-Type: ' . $mime);
            header('Content-Disposition: inline; filename="'
                . ($row['ds'] !== '' ? preg_replace('/[^\w.-]+/', '-', $row['ds']) : 'anexo')
                . '.' . ($mime === 'application/pdf' ? 'pdf' : 'bin') . '"');
            echo $bin;
        } catch (Throwable $t) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=UTF-8');
            echo $t->getMessage();
        }
        exit;

    case 'dev-plano':
        exigir_beta();
        $base = dev_base();
        $f = [
            'projeto'  => (int) ($_GET['projeto'] ?? 0),
            'espec'    => trim((string) ($_GET['espec'] ?? '')),
            'classe'   => trim((string) ($_GET['classe'] ?? '')),
            'grupo'    => trim((string) ($_GET['grupo'] ?? '')),
            'caract'   => trim((string) ($_GET['caract'] ?? '')),
            'sodsaldo' => isset($_GET['sodsaldo']) || count($_GET) === 0,
        ];
        $projeto = $f['projeto'];
        $insumo = (int) ($_GET['insumo'] ?? 0);
        $projetos = dev_plano_projetos($base);
        $projNome = '';
        foreach ($projetos as $pr) {
            if ((int) $pr['Proj_Cod'] === $projeto) { $projNome = $pr['Proj_Nome']; }
        }
        $itens = ($insumo > 0 && $projeto > 0) ? dev_plano_itens($base, $projeto, $insumo) : null;
        render('dev_plano', [
            'titulo' => 'Plano de Suprimento - Tela em desenvolvimento',
            'active' => 'dev-plano', 'base' => $base, 'f' => $f,
            'projeto' => $projeto, 'insumo' => $insumo, 'projNome' => $projNome,
            'projetos' => $projetos, 'itens' => $itens,
            'linhas' => $itens === null ? dev_plano_resumo($base, $f) : [],
        ]);
        break;

    case 'dev-avaliacao':
        // rota antiga (grupo Em Desenvolvimento) -> tela promovida
        redirecionar('avaliacao-fornecedores' . ($_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : ''));

    case 'avaliacao-fornecedores':
        exigir_login();
        $base = dev_base();
        $f = dev_aval_filtros();
        $docs = $pendentes = $ranking = [];
        if ($f['aba'] === 'avaliadas') {
            foreach (dev_aval_lista($base, $f) as $r) {
                $en = (int) $r['Ent_Numero'];
                if (!isset($docs[$en])) { $docs[$en] = $r; $docs[$en]['itens'] = []; }
                $docs[$en]['itens'][] = $r;
            }
        } elseif ($f['aba'] === 'pendentes') {
            $pendentes = dev_aval_pendentes($base, $f);
        } else {
            $ranking = dev_aval_ranking($base, $f);
        }
        render('dev_avaliacao', [
            'titulo' => 'Avaliação de Fornecedores',
            'active' => 'avaliacao-fornecedores', 'base' => $base, 'f' => $f,
            'docs' => $docs, 'pendentes' => $pendentes, 'ranking' => $ranking,
        ]);
        break;

    case 'dev-comparativo':
        exigir_beta();
        $base = dev_base();
        $n = (int) ($_GET['n'] ?? 0);
        $f = [
            'numero' => $n,
            'di'     => dev_data((string) ($_GET['di'] ?? '')),
            'df'     => dev_data((string) ($_GET['df'] ?? '')),
            'forn'   => trim((string) ($_GET['forn'] ?? '')),
            'espec'  => trim((string) ($_GET['espec'] ?? '')),
            'concl'  => in_array($_GET['concl'] ?? '', ['S', 'N'], true) ? (string) $_GET['concl'] : '',
        ];
        $cab = null; $forns = $itens = $totais = $coletas = [];
        if ($n > 0) {
            $m = dev_comp_matriz($base, $n);
            $cab = $m['cab']; $forns = $m['forns']; $itens = $m['itens']; $totais = $m['totais'];
        } else {
            $coletas = dev_comp_buscar($base, $f);
        }
        render('dev_comparativo', [
            'titulo' => 'Comparativo de Preços da Coleta - Tela em desenvolvimento',
            'active' => 'dev-comparativo', 'base' => $base, 'n' => $n, 'f' => $f,
            'cab' => $cab, 'forns' => $forns, 'itens' => $itens,
            'totais' => $totais, 'coletas' => $coletas,
        ]);
        break;

    case 'dev-tabelas':
        exigir_beta();
        $base = dev_base();
        $tabela = (string) ($_GET['t'] ?? '');
        $q = trim((string) ($_GET['q'] ?? ''));
        $linhas = isset(DEV_TABELAS[$tabela])
            ? dev_tabela_filtrar(dev_tabela_linhas($base, $tabela), $q) : null;
        render('dev_tabelas', [
            'titulo' => 'Tabelas Gerais - Tela em desenvolvimento',
            'active' => 'dev-tabelas', 'base' => $base,
            'tabela' => $tabela, 'q' => $q, 'linhas' => $linhas,
        ]);
        break;

    case 'dev-precos':
        exigir_beta();
        $base = dev_base();
        $forn = trim((string) ($_GET['forn'] ?? ''));
        $cre = trim((string) ($_GET['cre'] ?? ''));   // Cre_Cod e char(6)
        $f = [
            'cre'    => $cre,
            'di'     => dev_data((string) ($_GET['di'] ?? '')),
            'df'     => dev_data((string) ($_GET['df'] ?? '')),
            'espec'  => trim((string) ($_GET['espec'] ?? '')),
            'centro' => trim((string) ($_GET['centro'] ?? '')),
        ];
        $forns = []; $credor = null; $linhas = []; $resumo = [];
        if ($cre === '' && $forn !== '') {
            $forns = dev_precos_fornecedores($base, $forn);
            if (count($forns) === 1) { $cre = trim((string) $forns[0]['Cre_Cod']); $f['cre'] = $cre; }
        }
        if ($cre !== '') {
            $credor = dev_precos_credor($base, $cre);
            $linhas = dev_precos_lista($base, $f);
            foreach ($linhas as $l) {
                $k = $l['Insumo_CodC'];
                if (!isset($resumo[$k])) {
                    $resumo[$k] = ['codc' => $k, 'espec' => $l['Especificacao'],
                        'unid' => $l['EntItem_Unidade'], 'n' => 0, 'soma' => 0.0,
                        'ultima' => $l['Ent_DataEntrada'], 'ultPr' => $l['EntItem_PrecoUnitario'],
                        'min' => null, 'max' => null];
                }
                $pu = (float) $l['EntItem_PrecoUnitario'];
                $r = &$resumo[$k];
                $r['n']++;
                $r['soma'] += $pu;
                $r['min'] = $r['min'] === null ? $pu : min($r['min'], $pu);
                $r['max'] = $r['max'] === null ? $pu : max($r['max'], $pu);
                $r['avg'] = $r['soma'] / $r['n'];
                unset($r);
            }
        }
        render('dev_precos', [
            'titulo' => 'Histórico de Preços por Fornecedor - Tela em desenvolvimento',
            'active' => 'dev-precos', 'base' => $base, 'forn' => $forn, 'cre' => $cre,
            'f' => $f, 'forns' => $forns, 'credor' => $credor,
            'linhas' => $linhas, 'resumo' => $resumo,
        ]);
        break;

    /* ---- Kanban de desenvolvimento (msoft.Dev_*, permissao por grupo) ---- */

    case 'dev-kanban':
        exigir_login();
        $lst = devk_listar();
        render('dev_kanban', [
            'titulo' => 'Desenvolvimento — Gestor de Tarefas',
            'active' => 'dev-kanban',
            'dadosJs' => [
                'colunas'    => DEVK_COLUNAS,
                'descricoes' => DEVK_DESCRICOES,
                'tipos'      => DEVK_TIPOS,
                'prioridades' => DEVK_PRIORIDADES,
                'podeEditar' => usuario_pode('dev-kanban', 'alterar'),
                'cards'      => $lst['cols'],
                'arquivados' => $lst['arq'],
                'urls'    => [
                    'get'      => url('dev-card-get'),
                    'criar'    => url('dev-card-criar'),
                    'salvar'   => url('dev-card-salvar'),
                    'mover'    => url('dev-card-mover'),
                    'excluir'  => url('dev-card-excluir'),
                    'anexo'    => url('dev-anexo'),
                    'anexoAdd' => url('dev-anexo-add'),
                    'anexoDel' => url('dev-anexo-del'),
                    'evento'    => url('dev-evento-add'),
                    'tarefaAdd'    => url('dev-tarefa-add'),
                    'tarefaToggle' => url('dev-tarefa-toggle'),
                    'tarefaDel'    => url('dev-tarefa-del'),
                    'arquivar'     => url('dev-card-arquivar'),
                ],
            ],
        ]);
        break;

    case 'dev-card-get':
        exigir_login();
        header('Content-Type: application/json; charset=UTF-8');
        $c = devk_get((int) ($_GET['id'] ?? 0));
        echo json_encode($c ? ['ok' => true, 'card' => $c]
                            : ['ok' => false, 'msg' => 'Card não encontrado.']);
        exit;

    case 'dev-card-criar':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            $id = devk_criar($_POST);
            echo json_encode(['ok' => true, 'id' => $id]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-card-salvar':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_atualizar((int) ($_POST['id'] ?? 0), $_POST);
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-card-mover':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_mover((int) ($_POST['id'] ?? 0), (string) ($_POST['coluna'] ?? ''));
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-card-ordenar':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        devk_ordenar((array) ($_POST['ids'] ?? []));
        echo json_encode(['ok' => true]);
        exit;

    case 'dev-card-excluir':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        devk_excluir((int) ($_POST['id'] ?? 0));
        echo json_encode(['ok' => true]);
        exit;

    case 'dev-anexo-add':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        $ok = false;
        $id = (int) ($_POST['id'] ?? 0);
        $f = $_FILES['anexo'] ?? null;
        if ($id && $f && ($f['error'] ?? 1) === UPLOAD_ERR_OK
            && str_starts_with((string) mime_content_type($f['tmp_name']), 'image/')) {
            devk_anexo_add($id, (string) $f['name'],
                file_get_contents($f['tmp_name']));
            $ok = true;
        }
        echo json_encode(['ok' => $ok]);
        exit;

    case 'dev-anexo':
        exigir_login();
        $a = devk_anexo_get((int) ($_GET['id'] ?? 0));
        if (!$a) {
            http_response_code(404);
            exit;
        }
        $mime = str_ends_with(strtolower((string) $a['Nome']), '.png')
            ? 'image/png' : 'image/jpeg';
        header('Content-Type: ' . $mime);
        header('Cache-Control: private, max-age=300');
        echo $a['Conteudo'];
        exit;

    case 'dev-anexo-del':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        devk_anexo_del((int) ($_POST['id'] ?? 0));
        echo json_encode(['ok' => true]);
        exit;

    case 'dev-evento-add':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_evento_add((int) ($_POST['id'] ?? 0),
                (string) ($_POST['texto'] ?? ''));
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-tarefa-add':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_tarefa_add((int) ($_POST['id'] ?? 0),
                (string) ($_POST['texto'] ?? ''));
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-tarefa-toggle':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_tarefa_toggle((int) ($_POST['id'] ?? 0),
                (int) ($_POST['tarefa'] ?? 0));
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-tarefa-del':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_tarefa_del((int) ($_POST['id'] ?? 0),
                (int) ($_POST['tarefa'] ?? 0));
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-card-arquivar':
        exigir_tela('dev-kanban', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_arquivar((int) ($_POST['id'] ?? 0),
                ($_POST['arq'] ?? '1') === '1');
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-evolucao':
        exigir_login();
        render('dev_evolucao', [
            'titulo'   => 'Desenvolvimento — Evolução semanal',
            'active'   => 'dev-evolucao',
            'semanas'  => devk_evolucao(16),
            'nSemanas' => 16,
            'urlNota'  => url('dev-semana-nota'),
        ]);
        break;

    case 'dev-semana-nota':
        exigir_tela('dev-evolucao', 'alterar');
        header('Content-Type: application/json; charset=UTF-8');
        try {
            devk_semana_salvar((string) ($_POST['segunda'] ?? ''),
                (string) ($_POST['nota'] ?? ''));
            echo json_encode(['ok' => true]);
        } catch (Throwable $e) {
            echo json_encode(['ok' => false, 'msg' => $e->getMessage()]);
        }
        exit;

    case 'dev-apresentacao':
        exigir_login();
        render('dev_apresentacao', [
            'titulo' => 'Desenvolvimento — Apresentação',
            'active' => 'dev-apresentacao',
            'de'  => date('Y-m-d', strtotime('-30 days')),
            'ate' => date('Y-m-d'),
        ]);
        break;

    case 'dev-pptx':
        exigir_login();
        $de  = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['de'] ?? ''))
            ? $_GET['de'] : date('Y-m-d', strtotime('-30 days'));
        $ate = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_GET['ate'] ?? ''))
            ? $_GET['ate'] : date('Y-m-d');
        $titulo = trim((string) ($_GET['titulo'] ?? ''))
            ?: 'NexoGI — Reunião de Desenvolvimento e Planejamento';
        devk_ppt_gerar($titulo, $de, $ate);
        exit;

    case 'logout':
        $_SESSION = [];
        session_destroy();
        redirecionar('login');

    case 'menu':
        exigir_login();
        render('menu', ['titulo' => 'Menu Principal', 'active' => 'menu',
            'pendentes' => is_admin() ? pendentes_count() : 0]);
        break;

    case 'minha-senha':
        // Usuario troca a propria senha (menu do usuario no topo)
        exigir_login();
        if ($metodo === 'POST') {
            definir_aviso(!csrf_valido()
                ? ['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']
                : trocar_propria_senha(
                    (string) ($_SESSION['usuario'] ?? ''),
                    (string) ($_POST['senha_atual'] ?? ''),
                    (string) ($_POST['senha_nova'] ?? ''),
                    (string) ($_POST['senha_confirma'] ?? '')));
            redirecionar('minha-senha');
        }
        render('minha_senha', ['titulo' => 'Alterar senha', 'active' => '',
            'aviso' => consumir_aviso()]);
        break;

    default:
        if ($metodo === 'POST' && preg_match('#^usuarios/(\d+)/(liberar|bloquear|gerar-senha|definir-senha|grupos|permissoes)$#', $rota, $m)) {
            exigir_admin();
            definir_aviso(csrf_valido()
                ? acao_usuario((int) $m[1], $m[2])
                : ['tipo' => 'erro', 'html' => 'Sessao expirada. Tente novamente.']);
            $manterSel = in_array($m[2], ['grupos', 'permissoes', 'definir-senha'], true);
            redirecionar($manterSel ? 'usuarios?usuario=' . (int) $m[1] : 'usuarios');
        }
        http_response_code(404);
        render('erro404', ['titulo' => 'Pagina nao encontrada'], 'base');
}
