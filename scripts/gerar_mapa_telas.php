<?php
declare(strict_types=1);

/**
 * Gera docs/MAPA_TELAS.md — mapa navegavel do sistema:
 *   menu (MODULES) x rotas ($ROTAS_TELA) x cases do index.php
 *   -> view, gate, funcoes app/* chamadas e tabelas SQL referenciadas.
 * Nao edita nada do sistema; so le e gera o .md.
 *
 * Uso: php scripts/gerar_mapa_telas.php
 */

$root = dirname(__DIR__);
require $root . '/app/modules.php'; // const pura, sem dependencias

// ---------- 1. funcoes definidas em app/*.php (nome -> arquivo) ----------
$funcFile = [];   // nome => app/arquivo.php
$funcCorpo = [];  // nome => codigo da funcao
foreach (glob($root . '/app/*.php') as $arq) {
    $src = file_get_contents($arq);
    if (!preg_match_all('/^function\s+([a-zA-Z_]\w*)\s*\(/m', $src, $mm, PREG_OFFSET_CAPTURE)) {
        continue;
    }
    $n = count($mm[1]);
    for ($i = 0; $i < $n; $i++) {
        $nome = $mm[1][$i][0];
        $ini = $mm[1][$i][1];
        $fim = $i + 1 < $n ? $mm[1][$i + 1][1] : strlen($src);
        $funcFile[$nome] = basename($arq);
        $funcCorpo[$nome] = substr($src, $ini, $fim - $ini);
    }
}

// ---------- 2. extracao de tabelas SQL num trecho de codigo ----------
$extraiTabelas = function (string $sql): array {
    $tabs = [];
    // FROM/JOIN/INTO/UPDATE <tabela> — com ou sem [db].dbo. / msoft.
    if (preg_match_all(
        '/\b(?:FROM|JOIN|INTO|UPDATE)\s+(?:\[[\w$]+\]\.)?(?:dbo\.|msoft\.)?\[?([A-Za-z_][\w]*)\]?/i',
        $sql, $m)) {
        $tabs = array_merge($tabs, $m[1]);
    }
    // EXEC/EXECUTE sp* (procedures contam como "tabela" logica)
    if (preg_match_all('/\bEXEC(?:UTE)?\s+(?:\[\w+\]\.)?(?:dbo\.)?(sp\w+)/i', $sql, $m)) {
        $tabs = array_merge($tabs, $m[1]);
    }
    $out = [];
    foreach ($tabs as $t) {
        if (in_array(strtolower($t), ['select', 'values', 'set', 'where'], true)) { continue; }
        $out[] = $t;
    }
    return array_values(array_unique($out));
};

// ---------- 3. index.php: $ROTAS_TELA + cases ----------
$index = file_get_contents($root . '/public/index.php');
$rotasTela = [];
if (preg_match('/\$ROTAS_TELA\s*=\s*\[(.*?)\];/s', $index, $m)) {
    preg_match_all("/'([^']+)'\s*=>\s*'([^']+)'/", $m[1], $mm, PREG_SET_ORDER);
    foreach ($mm as $r) {
        $rotasTela[$r[1]] = $r[2];
    }
}
// quebra em blocos case..break
$cases = []; // rota => ['codigo'=>..,'linha'=>..]
// cases de rota: exatamente 4 espacos (cases de switch aninhados sao acoes internas)
if (preg_match_all("/^    case\s+'([^']+)'\s*:/m", $index, $mm, PREG_OFFSET_CAPTURE)) {
    $n = count($mm[1]);
    for ($i = 0; $i < $n; $i++) {
        $rota = $mm[1][$i][0];
        $ini = $mm[1][$i][1];
        $fim = $i + 1 < $n ? $mm[1][$i + 1][1] : (strpos($index, 'default:', $ini) ?: strlen($index));
        $cases[$rota] = [
            'codigo' => substr($index, $ini, $fim - $ini),
            'linha' => substr_count(substr($index, 0, $ini), "\n") + 1,
        ];
    }
}

// ---------- 4. por case: view, gate, funcoes, tabelas ----------
$rotas = []; // rota => info
foreach ($cases as $rota => $c) {
    $cod = $c['codigo'];
    $views = [];
    preg_match_all("/render\(\s*'([a-zA-Z0-9_]+)'/", $cod, $m);
    $views = array_unique($m[1]);
    preg_match_all("/require\s+ROOT\s*\.\s*'\/views\/([a-zA-Z0-9_.]+)'/", $cod, $m);
    $views = array_unique(array_merge($views, $m[1]));
    $gates = [];
    preg_match_all('/\b(exigir_\w+|usuario_beta|is_admin)\b/', $cod, $m);
    $gates = array_unique($m[1]);
    // funcoes app chamadas no case
    $funcs = [];
    preg_match_all('/\b([a-z_][a-z0-9_]{2,})\s*\(/', $cod, $m);
    foreach ($m[1] as $fn) {
        if (isset($funcFile[$fn])) { $funcs[$fn] = $funcFile[$fn]; }
    }
    // tabelas: no case + no corpo das funcoes chamadas
    $tabelas = $extraiTabelas($cod);
    foreach (array_keys($funcs) as $fn) {
        $tabelas = array_merge($tabelas, $extraiTabelas($funcCorpo[$fn]));
    }
    $rotas[$rota] = [
        'linha' => $c['linha'], 'views' => $views, 'gates' => $gates,
        'funcs' => $funcs, 'tabelas' => array_values(array_unique($tabelas)),
        'perm' => $rotasTela[$rota] ?? null,
    ];
}

// ---------- 5. MODULES: arvore menu ----------
$itensMenu = []; // slug => ['grupo'=>..,'caminho'=>..,'pronto'=>..,'beta'=>..]
$walk = function (array $its, array $caminho, bool $beta) use (&$walk, &$itensMenu) {
    foreach ($its as $it) {
        if (isset($it['itens'])) {
            $walk($it['itens'], array_merge($caminho, [$it['nome']]), $beta);
        } elseif (isset($it['slug'])) {
            $itensMenu[$it['slug']] = [
                'caminho' => implode(' > ', $caminho),
                'nome' => $it['nome'], 'pronto' => !empty($it['pronto']),
                'beta' => $beta,
            ];
        }
    }
};
foreach (MODULES as $g) {
    $walk($g['itens'] ?? [], [$g['nome']], !empty($g['beta']));
}

// ---------- 6. orfaos ----------
$slugsMenu = array_keys($itensMenu);
$rotasCase = array_keys($rotas);
$orf = [
    'sem_case'   => array_values(array_filter($slugsMenu, fn($s) => !isset($rotas[$s]) && $itensMenu[$s]['pronto'])),
    'sem_menu'   => array_values(array_diff($rotasCase, $slugsMenu)),
    'rotas_perm_sem_case' => array_values(array_diff(array_keys($rotasTela), $rotasCase)),
    'pronto_false' => array_values(array_filter($slugsMenu, fn($s) => !$itensMenu[$s]['pronto'])),
];

// ---------- 7. gera markdown ----------
$md = [];
$md[] = '# Mapa de Telas — Msoft';
$md[] = '';
$md[] = '> **GERADO AUTOMATICAMENTE** por `scripts/gerar_mapa_telas.php` — não editar.';
$md[] = '> Atualizado em ' . date('d/m/Y H:i') . '.';
$md[] = '';

$md[] = '## Índice por grupo de menu';
$md[] = '';
$md[] = '| Menu | Tela | Slug/rota | Permissão | Estado |';
$md[] = '|---|---|---|---|---|';
foreach ($itensMenu as $slug => $it) {
    $perm = $rotasTela[$slug] ?? (isset($rotas[$slug]) ? '—' : '');
    $estado = $it['pronto'] ? ($it['beta'] ? '🧪 beta' : 'pronta') : 'em breve';
    $rota = isset($rotas[$slug]) ? "`/$slug`" : ($it['pronto'] ? "*(sem case!)*" : '—');
    $md[] = '| ' . $it['caminho'] . ' | ' . $it['nome'] . ' | ' . $rota
          . ' | ' . ($perm ?: '—') . ' | ' . $estado . ' |';
}
$md[] = '';

$md[] = '## Rotas (cases do index.php)';
$md[] = '';
foreach ($rotas as $rota => $r) {
    $menu = $itensMenu[$rota] ?? null;
    $titulo = $menu ? $menu['nome'] : '(sem item no menu)';
    $md[] = "### `/$rota` — $titulo";
    $md[] = '';
    $md[] = '- **case**: `public/index.php` linha ' . $r['linha']
          . ($r['perm'] ? " — permissão `$r[perm]`" : '');
    if ($r['gates']) {
        $md[] = '- **gate**: `' . implode('`, `', $r['gates']) . '`';
    }
    if ($r['views']) {
        $md[] = '- **view(s)**: `' . implode('`, `', array_map(fn($v) => "views/$v.php", $r['views'])) . '`';
    }
    if ($r['funcs']) {
        $porArq = [];
        foreach ($r['funcs'] as $fn => $arq) { $porArq[$arq][] = $fn; }
        $s = [];
        foreach ($porArq as $arq => $fns) {
            $s[] = "`app/$arq` (" . implode(', ', array_map(fn($f) => "`$f`", $fns)) . ')';
        }
        $md[] = '- **funções**: ' . implode(' + ', $s);
    }
    if ($r['tabelas']) {
        $md[] = '- **tabelas/procs**: ' . implode(', ', array_map(fn($t) => "`$t`", $r['tabelas']));
    }
    $md[] = '';
}

$md[] = '## Inconsistências detectadas';
$md[] = '';
$md[] = '- **Itens prontos no menu sem case**: ' . ($orf['sem_case'] ? '`' . implode('`, `', $orf['sem_case']) . '`' : 'nenhum');
$md[] = '- **Cases sem item no menu**: ' . ($orf['sem_menu'] ? '`' . implode('`, `', $orf['sem_menu']) . '`' : 'nenhum');
$md[] = '- **Rotas em $ROTAS_TELA sem case**: ' . ($orf['rotas_perm_sem_case'] ? '`' . implode('`, `', $orf['rotas_perm_sem_case']) . '`' : 'nenhum');
$md[] = '- **Itens de menu ainda "em breve"**: ' . ($orf['pronto_false'] ? '`' . implode('`, `', $orf['pronto_false']) . '`' : 'nenhum');
$md[] = '';

@mkdir($root . '/docs', 0775, true);
$dest = $root . '/docs/MAPA_TELAS.md';
file_put_contents($dest, implode("\n", $md));
echo "OK: $dest (" . count($rotas) . " rotas, " . count($slugsMenu) . " itens de menu)\n";
