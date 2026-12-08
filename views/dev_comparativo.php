<?php
/** Comparativo de Preços da Coleta — Tela em desenvolvimento (somente leitura). */
$fmtD = fn(?string $d): string => $d ? date('d/m/Y', strtotime(substr($d, 0, 10))) : '-';
$fmtV = fn($v): string => $v === null ? '-' : number_format((float) $v, 2, ',', '.');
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
        <div class="flw-c w-num"><span>Nº coleta</span>
            <input type="number" name="n" value="<?= $n ?: '' ?>" min="1"></div>
        <div class="flw-c"><span>Período de</span>
            <input type="date" name="di" value="<?= e($f['di']) ?>"></div>
        <div class="flw-c"><span>até</span>
            <input type="date" name="df" value="<?= e($f['df']) ?>"></div>
        <div class="flw-c"><span>Fornecedor</span>
            <input type="text" name="forn" value="<?= e($f['forn']) ?>"></div>
        <div class="flw-c"><span>Insumo</span>
            <input type="text" name="espec" value="<?= e($f['espec']) ?>"></div>
        <div class="flw-c"><span>Situação</span>
            <select name="concl">
                <option value="">Todas</option>
                <option value="S" <?= $f['concl'] === 'S' ? 'selected' : '' ?>>Concluída</option>
                <option value="N" <?= $f['concl'] === 'N' ? 'selected' : '' ?>>Aberta</option>
            </select></div>
        <div class="flw-c"><span>&nbsp;</span>
            <button type="submit" class="btn">Consultar</button></div>
    </div>
</form>

<?php if ($n <= 0): ?>
<div class="dev-nota"><?= count($coletas) ?> coleta(s) — clique para abrir o comparativo.</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr><th>Coleta</th><th>Data</th><th>Itens</th><th>Fornecedores</th><th>Situação</th><th>Criada por</th></tr></thead>
    <tbody>
    <?php if (!$coletas): ?>
        <tr><td colspan="6" class="tabela-vazio">Nenhuma coleta no período.</td></tr>
    <?php endif; ?>
    <?php foreach ($coletas as $c): ?>
        <tr>
            <td><a href="<?= url('dev-comparativo?base=' . $base . '&n=' . (int) $c['Coleta_Numero']) ?>">
                <b><?= (int) $c['Coleta_Numero'] ?></b></a></td>
            <td><?= $fmtD($c['Coleta_Data']) ?></td>
            <td><?= (int) $c['QtdItens'] ?></td>
            <td><?= (int) $c['QtdForns'] ?></td>
            <td><span class="badge badge-<?= trim((string) $c['Coleta_Concluido']) === 'S' ? 'ativo' : 'pendente' ?>">
                <?= trim((string) $c['Coleta_Concluido']) === 'S' ? 'Concluída' : 'Aberta' ?></span></td>
            <td><?= e(trim((string) $c['Audit_Insert_UserName'])) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php elseif (!$cab): ?>
<div class="alert-erro">Coleta <strong><?= $n ?></strong> não encontrada na base <?= e($base) ?>.</div>

<?php else: ?>
<div class="col-cab">
    <div class="col-cab-tit">
        Coleta de Preços <strong><?= (int) $cab['Coleta_Numero'] ?></strong>
        <span class="badge badge-<?= trim((string) $cab['Coleta_Concluido']) === 'S' ? 'ativo' : 'pendente' ?>">
            <?= trim((string) $cab['Coleta_Concluido']) === 'S' ? 'Concluída' : 'Aberta' ?></span>
        <span class="badge badge-ativo"><?= e($base) ?></span>
        <span style="font-weight:400;font-size:11px;margin-left:auto">
            <a href="<?= url('coleta?base=' . $base . '&n=' . $n) ?>">abrir na tela Coleta →</a></span>
    </div>
    <div class="col-cab-grid">
        <div><span>Data</span><?= $fmtD($cab['Coleta_Data']) ?></div>
        <div><span>Criada por</span><?= e(trim((string) $cab['Audit_Insert_UserName'])) ?></div>
    </div>
</div>

<div class="dev-nota">
    <?= count($itens) ?> item(ns) × <?= count($forns) ?> fornecedor(es) —
    célula = preço final cotado (R$/unid); verde = menor do item.
</div>
<div class="tabela-responsiva">
<table class="tabela dev-matriz">
    <thead><tr>
        <th>Insumo</th><th>Especificação</th><th>Unid</th><th>Qtd</th>
        <?php foreach ($forns as $cf => $fn): ?>
            <th title="<?= e(trim((string) $fn['Cre_RazSoc']) . ' — CNPJ/CPF ' . trim((string) $fn['Cre_CGCCPF'])) ?>">
                <?= e($fn['Cre_Cod'] . ' ' . mb_substr(trim((string) $fn['Cre_RazSoc']), 0, 24)) ?></th>
        <?php endforeach; ?>
    </tr></thead>
    <tbody>
    <?php if (!$itens): ?>
        <tr><td colspan="<?= 4 + count($forns) ?>" class="tabela-vazio">Coleta sem itens.</td></tr>
    <?php endif; ?>
    <?php foreach ($itens as $it):
        $min = null;
        foreach ($it['precos'] as $pr) {
            if ($pr['ColInsForn_PrecoFinal'] !== null
                && ($min === null || $pr['ColInsForn_PrecoFinal'] < $min)) {
                $min = (float) $pr['ColInsForn_PrecoFinal'];
            }
        } ?>
        <tr>
            <td><?= e($it['codc']) ?></td>
            <td><?= e($it['espec']) ?></td>
            <td><?= e($it['unid']) ?></td>
            <td style="text-align:right"><?= number_format($it['qtd'], 2, ',', '.') ?></td>
            <?php foreach ($forns as $cf => $fn):
                $pr = $it['precos'][$cf] ?? null;
                $pf = $pr ? $pr['ColInsForn_PrecoFinal'] : null;
                $isMin = $pf !== null && $min !== null && (float) $pf === $min; ?>
                <td class="<?= $pf === null ? 'sem-cot' : 'preco' ?><?= $isMin ? ' preco-min' : '' ?>"
                    <?php if ($pr && trim((string) $pr['Marca']) !== ''): ?>title="Marca: <?= e(trim((string) $pr['Marca'])) ?>"<?php endif; ?>>
                    <?= $pf === null ? '—' : $fmtV($pf) ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    <?php if ($itens): ?>
        <tr class="linha-total">
            <td colspan="4">Total (preço final × qtd)</td>
            <?php
            $minTot = null;
            foreach ($totais as $t) { if ($t > 0 && ($minTot === null || $t < $minTot)) { $minTot = $t; } }
            foreach ($forns as $cf => $fn): ?>
                <td class="preco<?= $totais[$cf] > 0 && $totais[$cf] === $minTot ? ' preco-min' : '' ?>">
                    <?= $totais[$cf] > 0 ? $fmtV($totais[$cf]) : '—' ?></td>
            <?php endforeach; ?>
        </tr>
        <tr>
            <td colspan="4" style="font-size:10px;color:#64748b">Prazo / parcelas / frete</td>
            <?php foreach ($forns as $cf => $fn): ?>
                <td style="font-size:10px;text-align:center">
                    <?= e(trim((string) $fn['ColForn_PrazoDias']) ?: '-') ?>d
                    <?= e(trim((string) $fn['ColForn_NumParc']) ?: '') ?>parc
                    <?= e(trim((string) $fn['ColForn_CTR']) ?: '') ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
</div>
