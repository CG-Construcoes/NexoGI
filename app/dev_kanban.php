<?php
declare(strict_types=1);

/*
 * Kanban de Desenvolvimento — camada de dados.
 * Tabelas msoft.Dev_* na base CGGestao (ver scripts/migrar_dev_kanban.php
 * / C:\Temp\criar_dev_kanban.sql).
 *
 * Board: Backlog -> Em Andamento -> Teste Alfa -> Teste Beta -> Concluido.
 * Cada mudanca de coluna carimba a data (AndamentoEm/TesteEm/BetaEm/
 * ConcluidoEm) e grava Dev_CardEvento — e isso que alimenta a visao
 * semanal e a apresentacao por periodo.
 * Dev_CardAnexo: screenshots do card (viram imagens do PowerPoint).
 * Dev_Semana: nota de curadoria por semana (segunda-feira = chave).
 */

const DEVK_COLUNAS = ['Backlog', 'Em Andamento', 'Teste Alfa', 'Teste Beta', 'Concluido'];
const DEVK_TIPOS   = ['Tela', 'Rotina', 'Melhoria', 'Bugfix', 'Infra'];
const DEVK_PRIORIDADES = ['Baixa', 'Media', 'Alta', 'Critica'];
// coluna -> campo de data que ela carimba ao entrar
const DEVK_DATAS = [
    'Em Andamento' => 'AndamentoEm',
    'Teste Alfa'   => 'TesteEm',
    'Teste Beta'   => 'BetaEm',
    'Concluido'    => 'ConcluidoEm',
];
// descricao de cada coluna (tooltip ao passar o mouse no titulo)
const DEVK_DESCRICOES = [
    'Backlog'      => 'Fase onde deverão ser realizados os Planejamentos e Levantamentos dos requisitos, Análise de Viabilidade e Especificação, design e arquitetura.',
    'Em Andamento' => 'Desenvolvimento, Codificação e alinhamentos com os usuários fim.',
    'Teste Alfa'   => 'Teste de funcionamento básico de acordo com o projeto proposto.',
    'Teste Beta'   => 'Testes realizados pelo usuário com o acompanhamento do desenvolvedor, realizados em ambiente de testes.',
    'Concluido'    => 'Itens que foram ou estão prontos para serem liberados na versão de produção.',
];

/** Id do usuario logado (msoft.Usuarios.Id) ou null. */
function devk_eu_id(): ?int
{
    $email = (string) ($_SESSION['usuario'] ?? '');
    if ($email === '') {
        return null;
    }
    static $mapa = null;
    if ($mapa === null) {
        $mapa = [];
        foreach (query('SELECT Id, Email FROM msoft.Usuarios') as $u) {
            $mapa[strtolower((string) $u['Email'])] = (int) $u['Id'];
        }
    }
    return $mapa[strtolower($email)] ?? null;
}

function devk_log(int $cardId, string $tipo, ?string $texto = null,
                  ?string $de = null, ?string $para = null): void
{
    execute('INSERT INTO msoft.Dev_CardEvento (Card_Id, Usuario_Id, Tipo, Texto, DeValor, ParaValor)
             VALUES (?, ?, ?, ?, ?, ?)',
        [$cardId, devk_eu_id(), $tipo, $texto, $de, $para]);
}

/** Cards ativos agrupados por coluna + arquivados; cada card traz os
 *  ultimos 3 eventos (tooltip do hover) e o progresso das tarefas. */
function devk_listar(): array
{
    $cols = array_fill_keys(DEVK_COLUNAS, []);
    $sel = "SELECT c.*, (SELECT COUNT(*) FROM msoft.Dev_CardAnexo x WHERE x.Card_Id = c.Card_Id) AS Anexos
            FROM msoft.Dev_Card c WHERE c.Excluido = 0";
    $ativos = query("$sel AND c.Arquivado = 0 ORDER BY c.Coluna, c.Ordem, c.Card_Id");
    $arq = query("$sel AND c.Arquivado = 1 ORDER BY c.ArquivadoEm DESC, c.Card_Id");
    $ultimos = devk_ultimos_eventos(array_map(
        static fn (array $r): int => (int) $r['Card_Id'],
        array_merge($ativos, $arq)));
    $enr = static function (array $r) use ($ultimos): array {
        $r['Ultimos'] = $ultimos[(int) $r['Card_Id']] ?? [];
        $t = devk_tarefas((string) ($r['Tarefas'] ?? ''));
        $r['TarefasTot'] = count($t);
        $r['TarefasFeitas'] = count(array_filter($t,
            static fn (array $x): bool => !empty($x['feito'])));
        return $r;
    };
    foreach ($ativos as $r) {
        $col = in_array($r['Coluna'], DEVK_COLUNAS, true) ? $r['Coluna'] : 'Backlog';
        $cols[$col][] = $enr($r);
    }
    return ['cols' => $cols, 'arq' => array_map($enr, $arq)];
}

/** Ultimos 3 eventos por card (id => [eventos]). */
function devk_ultimos_eventos(array $ids): array
{
    $ids = array_values(array_unique(array_map('intval', $ids)));
    if (!$ids) {
        return [];
    }
    $rows = query('SELECT * FROM (
            SELECT e.Card_Id, e.Tipo, e.Texto, e.DeValor, e.ParaValor,
                   e.DhEvento, u.Nome AS UsuarioNome,
                   ROW_NUMBER() OVER (PARTITION BY e.Card_Id
                                      ORDER BY e.Evento_Id DESC) AS rn
            FROM msoft.Dev_CardEvento e
            LEFT JOIN msoft.Usuarios u ON u.Id = e.Usuario_Id
            WHERE e.Card_Id IN (' . implode(',', $ids) . ')
        ) t WHERE t.rn <= 3 ORDER BY t.Card_Id, t.rn');
    $por = [];
    foreach ($rows as $r) {
        $por[(int) $r['Card_Id']][] = $r;
    }
    return $por;
}

/** Um card + eventos + lista de anexos (sem o binario). */
function devk_get(int $id): ?array
{
    $card = query('SELECT * FROM msoft.Dev_Card WHERE Card_Id = ? AND Excluido = 0', [$id]);
    if (!$card) {
        return null;
    }
    $card = $card[0];
    $card['eventos'] = query('SELECT e.*, u.Nome AS UsuarioNome
                              FROM msoft.Dev_CardEvento e
                              LEFT JOIN msoft.Usuarios u ON u.Id = e.Usuario_Id
                              WHERE e.Card_Id = ? ORDER BY e.Evento_Id DESC', [$id]);
    $card['anexos'] = query('SELECT Anexo_Id, Nome, CriadoEm
                              FROM msoft.Dev_CardAnexo WHERE Card_Id = ? ORDER BY Anexo_Id', [$id]);
    return $card;
}

function devk_criar(array $d): int
{
    $titulo = trim((string) ($d['titulo'] ?? ''));
    if ($titulo === '') {
        throw new InvalidArgumentException('Título obrigatório.');
    }
    $uid = devk_eu_id();
    if (!$uid) {
        throw new RuntimeException('Usuário não identificado.');
    }
    execute('INSERT INTO msoft.Dev_Card
             (Titulo, Descricao, Coluna, Area, Tipo, Ganho, Responsavel, CriadoPor)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [$titulo, (string) ($d['descricao'] ?? ''), 'Backlog',
         (string) ($d['area'] ?? ''), devk_tipo($d['tipo'] ?? ''),
         (string) ($d['ganho'] ?? ''), (string) ($d['responsavel'] ?? ''), $uid]);
    $id = (int) (query('SELECT MAX(Card_Id) AS m FROM msoft.Dev_Card')[0]['m'] ?? 0);
    devk_log($id, 'criado', 'Card criado no Backlog');
    return $id;
}

function devk_tipo(string $t): string
{
    return in_array($t, DEVK_TIPOS, true) ? $t : 'Tela';
}

function devk_prioridade(string $p): string
{
    return in_array($p, DEVK_PRIORIDADES, true) ? $p : 'Media';
}

/* ---------------- subtarefas (checklist JSON em Dev_Card.Tarefas) ------
 * Formato: [{"id":N,"texto":"...","feito":0}] — JSON porque o login do
 * app nao tem CREATE TABLE no CGGestao; o cascade vem gratis com o card. */

function devk_tarefas(string $json): array
{
    $t = json_decode($json, true);
    return is_array($t) ? array_values($t) : [];
}

function devk_tarefa_add(int $id, string $texto): void
{
    $texto = trim($texto);
    if ($texto === '') {
        throw new InvalidArgumentException('Informe a tarefa.');
    }
    $ant = devk_get($id);
    if (!$ant) {
        throw new RuntimeException('Card não encontrado.');
    }
    $t = devk_tarefas((string) ($ant['Tarefas'] ?? ''));
    $t[] = ['id' => ($t ? max(array_column($t, 'id')) : 0) + 1,
            'texto' => mb_substr($texto, 0, 300), 'feito' => 0];
    execute('UPDATE msoft.Dev_Card SET Tarefas = ? WHERE Card_Id = ?',
        [json_encode($t, JSON_UNESCAPED_UNICODE), $id]);
    devk_log($id, 'tarefa', 'Tarefa criada: ' . mb_substr($texto, 0, 80));
}

function devk_tarefa_toggle(int $id, int $tarefaId): void
{
    $ant = devk_get($id);
    if (!$ant) {
        throw new RuntimeException('Card não encontrado.');
    }
    $t = devk_tarefas((string) ($ant['Tarefas'] ?? ''));
    $mudou = false;
    foreach ($t as &$x) {
        if ((int) ($x['id'] ?? 0) === $tarefaId) {
            $x['feito'] = empty($x['feito']) ? 1 : 0;
            $mudou = $x;
            break;
        }
    }
    unset($x);
    if (!$mudou) {
        throw new RuntimeException('Tarefa não encontrada.');
    }
    execute('UPDATE msoft.Dev_Card SET Tarefas = ? WHERE Card_Id = ?',
        [json_encode($t, JSON_UNESCAPED_UNICODE), $id]);
    devk_log($id, 'tarefa', ($mudou['feito'] ? 'Concluída: ' : 'Reaberta: ')
        . mb_substr((string) $mudou['texto'], 0, 80));
}

function devk_tarefa_del(int $id, int $tarefaId): void
{
    $ant = devk_get($id);
    if (!$ant) {
        throw new RuntimeException('Card não encontrado.');
    }
    $t = devk_tarefas((string) ($ant['Tarefas'] ?? ''));
    $novo = array_values(array_filter($t,
        static fn (array $x): bool => (int) ($x['id'] ?? 0) !== $tarefaId));
    if (count($novo) === count($t)) {
        throw new RuntimeException('Tarefa não encontrada.');
    }
    execute('UPDATE msoft.Dev_Card SET Tarefas = ? WHERE Card_Id = ?',
        [json_encode($novo, JSON_UNESCAPED_UNICODE), $id]);
    devk_log($id, 'tarefa', 'Tarefa removida');
}

/** Arquiva/desarquiva o card (sai do board, fica na lista de arquivados). */
function devk_arquivar(int $id, bool $arq): void
{
    $ant = devk_get($id);
    if (!$ant) {
        throw new RuntimeException('Card não encontrado.');
    }
    if ($arq) {
        execute('UPDATE msoft.Dev_Card SET Arquivado = 1, ArquivadoEm = GETDATE() WHERE Card_Id = ?', [$id]);
        devk_log($id, 'campo', 'Card arquivado');
    } else {
        execute('UPDATE msoft.Dev_Card SET Arquivado = 0, ArquivadoEm = NULL WHERE Card_Id = ?', [$id]);
        devk_log($id, 'campo', 'Card desarquivado');
    }
}

/** Atualiza campos editaveis e registra o que mudou. */
function devk_atualizar(int $id, array $d): void
{
    $ant = devk_get($id);
    if (!$ant) {
        throw new RuntimeException('Card não encontrado.');
    }
    $campos = [
        'Titulo'      => ['titulo',      fn($v) => trim((string) $v)],
        'Descricao'   => ['descricao',   fn($v) => (string) $v],
        'Area'        => ['area',        fn($v) => (string) $v],
        'Tipo'        => ['tipo',        'devk_tipo'],
        'Ganho'       => ['ganho',       fn($v) => (string) $v],
        'Responsavel' => ['responsavel', fn($v) => (string) $v],
        'Prioridade'  => ['prioridade',  'devk_prioridade'],
        'Etiquetas'   => ['etiquetas',   fn($v) => mb_substr(trim((string) $v), 0, 200) ?: null],
    ];
    $sets = [];
    $vals = [];
    foreach ($campos as $col => [$chave, $norm]) {
        if (!array_key_exists($chave, $d)) {
            continue;
        }
        $novo = $norm($d[$chave]);
        if ((string) $ant[$col] === (string) $novo) {
            continue;
        }
        $sets[] = "$col = ?";
        $vals[] = $novo;
        if ($col !== 'Descricao') {
            devk_log($id, 'campo', null, mb_substr((string) $ant[$col], 0, 80),
                mb_substr((string) $novo, 0, 80));
        }
    }
    if ($sets) {
        $vals[] = $id;
        execute('UPDATE msoft.Dev_Card SET ' . implode(', ', $sets) . ' WHERE Card_Id = ?', $vals);
    }
    if (devk_tem_prazo() && array_key_exists('prazo', $d)) {
        $novo = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $d['prazo'])
            ? (string) $d['prazo'] : null;
        $antP = substr((string) ($ant['Prazo'] ?? ''), 0, 10) ?: null;
        if ($antP !== $novo) {
            execute('UPDATE msoft.Dev_Card SET Prazo = ? WHERE Card_Id = ?', [$novo, $id]);
            devk_log($id, 'campo', null, $antP ? "prazo $antP" : 'sem prazo',
                $novo ? "prazo $novo" : 'sem prazo');
        }
    }
}

/** true quando a coluna Prazo existe na Dev_Card (ALTER separado no SSMS). */
function devk_tem_prazo(): bool
{
    static $tem = null;
    if ($tem === null) {
        $tem = (bool) query(
            "SELECT COUNT(*) AS n FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = 'msoft' AND TABLE_NAME = 'Dev_Card'
               AND COLUMN_NAME = 'Prazo'")[0]['n'];
    }
    return $tem;
}

/** Evento manual ("nota") na timeline do card. */
function devk_evento_add(int $id, string $texto): void
{
    $texto = trim($texto);
    if ($id <= 0 || $texto === '') {
        throw new InvalidArgumentException('Informe o texto do evento.');
    }
    devk_log($id, 'nota', $texto);
}

/** Move o card de coluna, carimbando a data da coluna de destino. */
function devk_mover(int $id, string $coluna): void
{
    if (!in_array($coluna, DEVK_COLUNAS, true)) {
        throw new InvalidArgumentException('Coluna inválida.');
    }
    $ant = query('SELECT Coluna FROM msoft.Dev_Card WHERE Card_Id = ? AND Excluido = 0', [$id]);
    if (!$ant) {
        throw new RuntimeException('Card não encontrado.');
    }
    $de = $ant[0]['Coluna'];
    if ($de === $coluna) {
        return;
    }
    $stamp = DEVK_DATAS[$coluna] ?? null;
    $sql = 'UPDATE msoft.Dev_Card SET Coluna = ?'
         . ($stamp ? ", $stamp = COALESCE($stamp, GETDATE())" : '')
         . ' WHERE Card_Id = ?';
    execute($sql, [$coluna, $id]);
    devk_log($id, 'coluna', null, $de, $coluna);
}

/** Ordena os cards de uma coluna (array de ids na nova ordem). */
function devk_ordenar(array $ids): void
{
    foreach ($ids as $i => $id) {
        execute('UPDATE msoft.Dev_Card SET Ordem = ? WHERE Card_Id = ?', [$i, (int) $id]);
    }
}

function devk_excluir(int $id): void
{
    execute('UPDATE msoft.Dev_Card SET Excluido = 1 WHERE Card_Id = ?', [$id]);
    devk_log($id, 'campo', 'Card excluído');
}

/* ---------------- anexos (screenshots) ---------------- */

function devk_anexo_add(int $id, string $nome, string $bin): void
{
    execute('INSERT INTO msoft.Dev_CardAnexo (Card_Id, Nome, Conteudo) VALUES (?, ?, ?)',
        [$id, mb_substr($nome, 0, 120), $bin]);
}

function devk_anexo_get(int $anexoId): ?array
{
    $r = query('SELECT * FROM msoft.Dev_CardAnexo WHERE Anexo_Id = ?', [$anexoId]);
    return $r[0] ?? null;
}

function devk_anexo_del(int $anexoId): void
{
    execute('DELETE FROM msoft.Dev_CardAnexo WHERE Anexo_Id = ?', [$anexoId]);
}

/* ---------------- evolucao semanal ---------------- */

/** Segunda-feira (Y-m-d) da semana de uma data. */
function devk_segunda(string $data): string
{
    return (new DateTimeImmutable($data))->modify('monday this week')->format('Y-m-d');
}

/**
 * Semanas com movimento: cards que entraram em teste (alfa ou beta) ou
 * Concluido naquela semana (pelas datas carimbadas). Mais novo primeiro.
 */
function devk_evolucao(int $nSemanas = 12): array
{
    $limite = devk_segunda(date('Y-m-d', strtotime("-" . ($nSemanas * 7) . " days")));
    $cards = query("SELECT Card_Id, Titulo, Area, Tipo, Ganho, Coluna,
                           COALESCE(TesteEm, BetaEm) AS EmTesteEm, ConcluidoEm
                    FROM msoft.Dev_Card
                    WHERE Excluido = 0
                      AND (TesteEm >= ? OR BetaEm >= ? OR ConcluidoEm >= ?)",
        [$limite, $limite, $limite]);
    $semanas = [];
    foreach ($cards as $c) {
        foreach (['ConcluidoEm' => 'concluidos', 'EmTesteEm' => 'emTeste'] as $campo => $grupo) {
            $d = $c[$campo];
            if (!$d) {
                continue;
            }
            $seg = devk_segunda(substr((string) $d, 0, 10));
            if (!isset($semanas[$seg])) {
                $semanas[$seg] = ['segunda' => $seg, 'concluidos' => [], 'emTeste' => [], 'nota' => null];
            }
            $semanas[$seg][$grupo][] = $c;
        }
    }
    if (!$semanas) {
        return [];
    }
    $notas = [];
    foreach (query('SELECT Segunda, Nota FROM msoft.Dev_Semana WHERE Segunda >= ?', [$limite]) as $n) {
        $notas[substr((string) $n['Segunda'], 0, 10)] = $n['Nota'];
    }
    foreach ($semanas as $seg => &$s) {
        $s['nota'] = $notas[$seg] ?? null;
    }
    krsort($semanas);
    return array_values($semanas);
}

function devk_semana_salvar(string $segunda, string $nota): void
{
    $segunda = devk_segunda($segunda);
    execute("IF EXISTS (SELECT 1 FROM msoft.Dev_Semana WHERE Segunda = ?)
                 UPDATE msoft.Dev_Semana SET Nota = ?, AtualizadoEm = GETDATE() WHERE Segunda = ?
             ELSE
                 INSERT INTO msoft.Dev_Semana (Segunda, Nota) VALUES (?, ?)",
        [$segunda, $nota, $segunda, $segunda, $nota]);
}

/* ---------------- dados para a apresentacao ---------------- */

/** Cards para o PPT: concluidos e em teste dentro do periodo + backlog. */
function devk_para_ppt(string $de, string $ate): array
{
    $ate .= ' 23:59:59';
    $concluidos = query("SELECT * FROM msoft.Dev_Card
                         WHERE Excluido = 0 AND Coluna = 'Concluido'
                           AND ConcluidoEm BETWEEN ? AND ?
                         ORDER BY Area, ConcluidoEm", [$de, $ate]);
    $emTeste = query("SELECT * FROM msoft.Dev_Card
                      WHERE Excluido = 0 AND Coluna IN ('Teste Alfa','Teste Beta')", []);
    $pipeline = query("SELECT * FROM msoft.Dev_Card
                       WHERE Excluido = 0 AND Coluna IN ('Backlog','Em Andamento')
                       ORDER BY Coluna, Ordem, Card_Id", []);
    $anexos = [];
    foreach (query('SELECT Anexo_Id, Card_Id, Nome FROM msoft.Dev_CardAnexo') as $a) {
        $anexos[$a['Card_Id']][] = $a;
    }
    return ['concluidos' => $concluidos, 'emTeste' => $emTeste,
            'pipeline' => $pipeline, 'anexos' => $anexos];
}
