<?php // Grupos de Usuarios — Configuracoes (admin) ?>
<?php if ($aviso): ?>
<div class="<?= $aviso['tipo'] === 'ok' ? 'alert-ok' : 'alert-erro' ?>" style="margin-bottom:18px"><?= $aviso['html'] ?></div>
<?php endif; ?>

<!-- ===================== NOVO / EDITAR GRUPO ===================== -->
<h2><?= $edicao ? 'Editar grupo #' . (int) $edicao['UsGrupo_Id'] : 'Novo grupo de usuarios' ?></h2>
<form method="post" action="<?= url('grupos-usuarios') ?>" class="filtros" style="margin-bottom:24px">
    <?= csrf_campo() ?>
    <input type="hidden" name="acao" value="<?= $edicao ? 'editar' : 'inserir' ?>">
    <?php if ($edicao): ?>
    <input type="hidden" name="id" value="<?= (int) $edicao['UsGrupo_Id'] ?>">
    <?php endif; ?>
    <div class="campo grow">
        <label for="ug-nome">Nome</label>
        <input type="text" id="ug-nome" name="nome" required maxlength="60"
               value="<?= e($edicao['UsGrupo_Nome'] ?? '') ?>">
    </div>
    <div class="campo grow">
        <label for="ug-desc">Descricao</label>
        <input type="text" id="ug-desc" name="descricao" maxlength="100"
               value="<?= e($edicao['UsGrupo_Descricao'] ?? '') ?>">
    </div>
    <div class="campo acoes">
        <button type="submit" class="btn"><?= $edicao ? 'Salvar alteracoes' : 'Cadastrar' ?></button>
        <?php if ($edicao): ?>
        <a href="<?= url('grupos-usuarios') ?>" class="btn btn-secundario">Cancelar</a>
        <?php endif; ?>
    </div>
</form>

<!-- ===================== LISTA DE GRUPOS ===================== -->
<h2>Grupos cadastrados</h2>
<?php if ($grupos): ?>
<table class="tabela">
    <thead>
        <tr><th>ID</th><th>Nome</th><th>Descricao</th><th>Telas</th><th>Membros</th><th>Centros</th></tr>
    </thead>
    <tbody>
        <?php foreach ($grupos as $g):
            $sel = $grupoSel && (int) $g['UsGrupo_Id'] === (int) $grupoSel['UsGrupo_Id']; ?>
        <tr class="fc-grupo-row<?= $sel ? ' fc-sel' : '' ?>"
            data-id="<?= (int) $g['UsGrupo_Id'] ?>" data-nome="<?= e($g['UsGrupo_Nome']) ?>">
            <td><?= (int) $g['UsGrupo_Id'] ?></td>
            <td><?= e($g['UsGrupo_Nome']) ?></td>
            <td><?= e($g['UsGrupo_Descricao'] ?? '') ?></td>
            <td><?= (int) $g['QtdeTelas'] ?></td>
            <td><?= (int) $g['QtdeMembros'] ?></td>
            <td><?= isset($g['QtdeCentros']) ? ((int) $g['QtdeCentros'] ?: 'Todos') : '—' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p class="vazio">Nenhum grupo cadastrado.</p>
<?php endif; ?>

<?php if ($grupoSel): ?>
<!-- ===================== PERMISSOES E MEMBROS DO GRUPO (parte inferior) ===================== -->
<h2>Telas e funcoes do grupo: <?= e($grupoSel['UsGrupo_Nome']) ?></h2>
<form method="post" action="<?= url('grupos-usuarios') ?>">
    <?= csrf_campo() ?>
    <input type="hidden" name="acao" value="telas">
    <input type="hidden" name="id" value="<?= (int) $grupoSel['UsGrupo_Id'] ?>">
    <table class="tabela tabela-permissoes">
        <thead>
            <tr>
                <th>Tela</th>
                <th class="td-check"><input type="checkbox" title="Marcar todos" onclick="permColuna(this)"><br>Acesso</th>
                <th class="td-check"><input type="checkbox" title="Marcar todos" onclick="permColuna(this)"><br>Inclusao</th>
                <th class="td-check"><input type="checkbox" title="Marcar todos" onclick="permColuna(this)"><br>Alteracao</th>
                <th class="td-check"><input type="checkbox" title="Marcar todos" onclick="permColuna(this)"><br>Exclusao</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($telasGrp as $g): ?>
            <tr class="perm-grupo">
                <td colspan="<?= count(PERM_ACOES) + 1 ?>">
                    <label class="perm-grupo-label">
                        <input type="checkbox" title="Marcar/desmarcar todas as permissoes do menu"
                               onclick="permGrupo(this)">
                        <?= e($g['grupo']) ?>
                    </label>
                </td>
            </tr>
                <?php foreach ($g['subs'] as $s): ?>
                    <?php if ($s['nome'] !== null): ?>
            <tr class="perm-sub">
                <td colspan="<?= count(PERM_ACOES) + 1 ?>">
                    <label class="perm-sub-label">
                        <input type="checkbox" title="Marcar/desmarcar todas as permissoes do submenu"
                               onclick="permSub(this)">
                        <?= e($s['nome']) ?>
                    </label>
                </td>
            </tr>
                    <?php endif; ?>
                    <?php foreach ($s['telas'] as $t):
                        $p = $permGrupo[$t['slug']] ?? []; ?>
            <tr>
                <td<?= $s['nome'] !== null ? ' class="perm-tela-sub"' : '' ?>><?= e($t['nome']) ?></td>
                <?php foreach (PERM_ACOES as $a): ?>
                <td class="td-check"><input type="checkbox"
                       name="perm[<?= e($t['slug']) ?>][<?= $a ?>]" value="1"
                       <?= !empty($p[$a]) ? 'checked' : '' ?>></td>
                <?php endforeach; ?>
            </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div style="margin-top:10px">
        <button type="submit" class="btn">Salvar permissoes</button>
        <a href="<?= url('grupos-usuarios') ?>" class="btn btn-secundario">Voltar</a>
    </div>
</form>

<h3 style="margin-top:24px">Centros de custo (obras) do grupo</h3>
<?php if (!$centrosTab): ?>
<p class="vazio">Recurso indisponivel — a tabela <code>msoft.UsuarioGrupoCentros</code>
    ainda nao foi criada no banco.</p>
<?php else: ?>
<p class="vazio" style="text-align:left">Sem nenhum centro marcado, o grupo tem acesso
    a <b>TODOS</b> os centros de custo. Marque somente os centros que o grupo pode acessar
    (ex.: grupo "Administrativo Mahay" → apenas os centros do Mahay).</p>
<?php
    $selSet = [];
    foreach ($centrosSel as $c) {
        $selSet[$c['Base'] . '|' . $c['Centro_Cod']] = true;
    }
?>
<form method="post" action="<?= url('grupos-usuarios') ?>" style="max-width:820px">
    <?= csrf_campo() ?>
    <input type="hidden" name="acao" value="centros">
    <input type="hidden" name="id" value="<?= (int) $grupoSel['UsGrupo_Id'] ?>">
    <?php foreach (['CONV' => 'Consórcio', 'MGA' => 'MGA'] as $b => $rotulo):
        $lista = $centrosDisp[$b] ?? []; ?>
    <h4 style="margin:14px 0 6px"><?= $rotulo ?> — base <?= $b ?>
        (<?= count($lista) ?> centros)</h4>
    <?php if (!$lista): ?>
        <p class="vazio" style="text-align:left">Base indisponivel.</p>
        <?php continue; ?>
    <?php endif; ?>
    <div class="campo" style="margin-bottom:6px">
        <input type="text" class="cc-filtro" data-base="<?= $b ?>"
               placeholder="Filtrar por codigo, centro ou empresa...">
        <button type="button" class="btn btn-secundario cc-todos"
                data-base="<?= $b ?>" data-marca="1">Marcar visiveis</button>
        <button type="button" class="btn btn-secundario cc-todos"
                data-base="<?= $b ?>" data-marca="0">Desmarcar visiveis</button>
    </div>
    <div class="cc-lista" id="cc-<?= $b ?>"
         style="max-height:260px;overflow-y:auto;border:1px solid #ddd;border-radius:6px;padding:8px">
        <?php
        $emp = null;
        foreach ($lista as $c):
            if ($c['empresa'] !== $emp):
                $emp = $c['empresa']; ?>
        <div class="cc-item cc-emp" data-texto="<?= e(mb_strtolower($emp)) ?>"
             style="font-weight:600;margin:6px 0 2px"><?= e($emp) ?></div>
            <?php endif;
            $marcado = isset($selSet[$b . '|' . $c['cod']]); ?>
        <label class="cc-item" style="display:block;margin-left:14px;font-weight:400"
               data-texto="<?= e(mb_strtolower($c['cod'] . ' ' . $c['nome'] . ' ' . $emp)) ?>">
            <input type="checkbox" name="centros[<?= $b ?>][]"
                   value="<?= e($c['cod']) ?>" <?= $marcado ? 'checked' : '' ?>>
            <?= e($c['cod']) ?> — <?= e($c['nome']) ?>
        </label>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    <div style="margin-top:10px">
        <button type="submit" class="btn">Salvar centros de custo</button>
    </div>
</form>
<?php endif; ?>

<?php $membroIds = array_fill_keys(array_map('intval', array_column($membros, 'Id')), true); ?>
<h3 style="margin-top:24px">Usuarios neste grupo</h3>
<form method="post" action="<?= url('grupos-usuarios') ?>">
    <?= csrf_campo() ?>
    <input type="hidden" name="acao" value="membros">
    <input type="hidden" name="id" value="<?= (int) $grupoSel['UsGrupo_Id'] ?>">
    <div class="campo" style="margin-bottom:6px">
        <input type="text" class="cc-filtro" data-base="membros"
               placeholder="Filtrar por nome ou e-mail...">
        <button type="button" class="btn btn-secundario cc-todos"
                data-base="membros" data-marca="1">Marcar visiveis</button>
        <button type="button" class="btn btn-secundario cc-todos"
                data-base="membros" data-marca="0">Desmarcar visiveis</button>
    </div>
    <div class="cc-lista" id="cc-membros"
         style="max-height:280px;overflow-y:auto;border:1px solid #ddd;border-radius:6px;padding:8px;max-width:760px">
        <?php foreach ($usuariosDisp as $u): ?>
        <label class="cc-item" style="display:block;font-weight:400"
               data-texto="<?= e(mb_strtolower($u['Nome'] . ' ' . $u['Email'])) ?>">
            <input type="checkbox" name="membros[]" value="<?= (int) $u['Id'] ?>"
                   <?= isset($membroIds[(int) $u['Id']]) ? 'checked' : '' ?>>
            <?= e($u['Nome']) ?> <small style="color:#888">(<?= e($u['Email']) ?>)</small>
            <span class="badge badge-<?= e($u['Status']) ?>"><?= e($u['Status']) ?></span>
            <?= $u['Admin'] ? '<span class="badge badge-ativo">admin</span>' : '' ?>
        </label>
        <?php endforeach; ?>
    </div>
    <div style="margin-top:10px">
        <button type="submit" class="btn">Salvar membros</button>
    </div>
</form>
<p class="vazio" style="margin-top:8px;text-align:left">Admin tem acesso total
    independente dos grupos. Esta mesma atribuicao tambem pode ser feita na tela
    <a href="<?= url('usuarios') ?>">Usuarios</a>.</p>
<?php endif; ?>

<!-- ===================== MENU DE CONTEXTO (botao direito) ===================== -->
<form id="ugFormExcluir" method="post" action="<?= url('grupos-usuarios') ?>" hidden>
    <?= csrf_campo() ?>
    <input type="hidden" name="acao" value="excluir">
    <input type="hidden" name="id" value="">
</form>
<div id="ugMenu" class="fc-menu" hidden>
    <button type="button" id="ugMenuEditar">Editar</button>
    <button type="button" id="ugMenuExcluir" class="fc-danger">Excluir</button>
</div>
<script>
// checkbox no cabecalho da coluna marca/desmarca toda a coluna daquela tabela
// (linhas de cabecalho de menu/submenu tem colspan e sao puladas)
function permColuna(headChk) {
    var col = headChk.closest('th').cellIndex;
    headChk.closest('table').querySelectorAll('tbody tr').forEach(function (tr) {
        var td = tr.cells[col];
        var chk = td ? td.querySelector('input[type=checkbox]') : null;
        if (chk) chk.checked = headChk.checked;
    });
}
// checkbox do menu marca/desmarca todas as permissoes dele (ate o proximo menu)
function permGrupo(headChk) {
    var tr = headChk.closest('tr');
    while ((tr = tr.nextElementSibling) && !tr.classList.contains('perm-grupo')) {
        tr.querySelectorAll('input[type=checkbox]').forEach(function (chk) {
            chk.checked = headChk.checked;
        });
    }
}
// checkbox do submenu marca/desmarca as permissoes dele (ate o proximo menu/submenu)
function permSub(headChk) {
    var tr = headChk.closest('tr');
    while ((tr = tr.nextElementSibling) &&
            !tr.classList.contains('perm-grupo') && !tr.classList.contains('perm-sub')) {
        tr.querySelectorAll('input[type=checkbox]').forEach(function (chk) {
            chk.checked = headChk.checked;
        });
    }
}
(function () {
    var menu = document.getElementById('ugMenu');
    var formDel = document.getElementById('ugFormExcluir');
    var btnEditar = document.getElementById('ugMenuEditar');
    var btnExcluir = document.getElementById('ugMenuExcluir');
    var urlTela = '<?= e(url('grupos-usuarios')) ?>';
    document.querySelectorAll('.fc-grupo-row').forEach(function (tr) {
        tr.addEventListener('click', function () {
            location.href = urlTela + '?permissoes=' + tr.dataset.id;
        });
        tr.addEventListener('contextmenu', function (ev) {
            ev.preventDefault();
            formDel.querySelector('[name=id]').value = tr.dataset.id;
            btnEditar.onclick = function () {
                location.href = urlTela + '?editar=' + tr.dataset.id;
            };
            btnExcluir.onclick = function () {
                if (confirm('Excluir o grupo "' + tr.dataset.nome +
                        '"? Os usuarios perderao as permissoes herdadas dele.')) {
                    formDel.submit();
                }
            };
            menu.style.left = Math.min(ev.clientX, innerWidth - 160) + 'px';
            menu.style.top = Math.min(ev.clientY, innerHeight - 90) + 'px';
            menu.hidden = false;
        });
    });
    document.addEventListener('click', function () { menu.hidden = true; });
    document.addEventListener('contextmenu', function (ev) {
        if (!ev.target.closest || !ev.target.closest('.fc-grupo-row')) menu.hidden = true;
    });
    // filtro de centros de custo por base
    document.querySelectorAll('.cc-filtro').forEach(function (inp) {
        inp.addEventListener('input', function () {
            var q = inp.value.trim().toLowerCase();
            var lista = document.getElementById('cc-' + inp.dataset.base);
            lista.querySelectorAll('.cc-item').forEach(function (el) {
                el.style.display = !q || (el.dataset.texto || '').indexOf(q) !== -1
                    ? 'block' : 'none';
            });
        });
    });
    document.querySelectorAll('.cc-todos').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var marca = btn.dataset.marca === '1';
            var lista = document.getElementById('cc-' + btn.dataset.base);
            lista.querySelectorAll('.cc-item').forEach(function (el) {
                if (el.style.display === 'none') return;
                var chk = el.querySelector('input[type=checkbox]');
                if (chk) chk.checked = marca;
            });
        });
    });
})();
</script>
