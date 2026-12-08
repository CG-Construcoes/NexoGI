<?php
/** Tabelas Gerais — Tela em desenvolvimento (somente leitura). */
?>
<div class="pedidos-coluna">

<div class="dev-aviso">🧪 Tela em desenvolvimento — funcionalidade em validação, acesso restrito.</div>

<form class="flw-filtro2" method="get">
    <div class="flw-rows">
        <div class="flw-c"><span>Base</span>
            <select name="base">
                <?php foreach (uc_bases() as $b => $db): ?>
                    <option value="<?= e($b) ?>" <?= $base === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="flw-c" style="min-width:280px"><span>Domínio</span>
            <select name="t">
                <?php foreach (DEV_TABELAS as $k => $cfg): ?>
                    <option value="<?= e($k) ?>" <?= $tabela === $k ? 'selected' : '' ?>><?= e($cfg[1]) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="flw-c"><span>Contém</span>
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="filtra qualquer coluna"></div>
        <div class="flw-c"><span>&nbsp;</span>
            <button type="submit" class="btn">Consultar</button></div>
    </div>
</form>

<?php if ($linhas === null): ?>
    <div class="dev-nota">Selecione um domínio acima.</div>
<?php else: ?>
<div class="dev-nota">
    <b><?= e(DEV_TABELAS[$tabela][1]) ?></b> — <?= count($linhas) ?> linha(s)
    <?= $q !== '' ? 'após filtro' : '' ?> (máx. 2000 lidas).
</div>
<div class="tabela-responsiva">
<table class="tabela">
    <?php if (!$linhas): ?>
        <tr><td class="tabela-vazio">Tabela vazia na base <?= e($base) ?>.</td></tr>
    <?php else:
        $cols = array_keys($linhas[0]); ?>
    <thead><tr>
        <?php foreach ($cols as $c): ?><th><?= e($c) ?></th><?php endforeach; ?>
    </tr></thead>
    <tbody>
        <?php foreach ($linhas as $l): ?>
        <tr>
            <?php foreach ($cols as $c):
                $v = $l[$c];
                if ($v instanceof DateTimeInterface) { $v = $v->format('d/m/Y H:i'); }
                elseif (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}T/', $v)) { $v = date('d/m/Y H:i', strtotime($v)); }
                elseif (is_string($v)) { $v = trim($v); } ?>
                <td><?= e($v === null || $v === '' ? '-' : (is_numeric($v) ? number_format((float) $v, 4, ',', '.') : (string) $v)) ?></td>
            <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <?php endif; ?>
</table>
</div>
<?php endif; ?>
</div>
