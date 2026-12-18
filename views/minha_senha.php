<?php // Alteracao da propria senha (menu do usuario no topo) ?>
<?php if ($aviso): ?>
<div class="<?= $aviso['tipo'] === 'ok' ? 'alert-ok' : 'alert-erro' ?>" style="margin-bottom:18px"><?= $aviso['html'] ?></div>
<?php endif; ?>

<div style="max-width:480px">
<div style="background:#fff; border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:22px; box-shadow:var(--shadow-sm)">
    <h2 style="margin:0 0 4px; font-size:17px">Alterar senha</h2>
    <p style="font-size:13px; color:var(--text-muted); margin:0 0 16px">
        Informe sua senha atual e defina a nova senha (minimo 4 caracteres).
        Links de redefinicao pendentes deixam de valer.
    </p>
    <form method="post" action="<?= url('minha-senha') ?>" id="frmSenha">
        <?= csrf_campo() ?>
        <div class="campo" style="margin-bottom:12px">
            <label for="senha-atual">Senha atual</label>
            <input type="password" id="senha-atual" name="senha_atual" required
                   autocomplete="current-password">
        </div>
        <div class="campo" style="margin-bottom:12px">
            <label for="senha-nova">Nova senha</label>
            <input type="password" id="senha-nova" name="senha_nova" required minlength="4"
                   autocomplete="new-password">
        </div>
        <div class="campo" style="margin-bottom:16px">
            <label for="senha-confirma">Confirmar nova senha</label>
            <input type="password" id="senha-confirma" name="senha_confirma" required minlength="4"
                   autocomplete="new-password">
        </div>
        <button type="submit" class="btn">Salvar nova senha</button>
    </form>
</div>
</div>
<script>
document.getElementById('frmSenha').addEventListener('submit', function (e) {
    var n = document.getElementById('senha-nova'),
        c = document.getElementById('senha-confirma');
    if (n.value !== c.value) {
        e.preventDefault();
        alert('A nova senha e a confirmacao nao conferem.');
        c.focus();
    }
});
</script>
