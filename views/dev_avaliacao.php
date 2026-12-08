<?php
/** Avaliação de Fornecedores — Tela em desenvolvimento (somente leitura). */
$fmtD = fn(?string $d): string => $d ? date('d/m/Y', strtotime(substr($d, 0, 10))) : '-';
$fmtV = fn($v): string => $v === null ? '-' : number_format((float) $v, 2, ',', '.');
$fmtN = fn($v, $d = 2): string => $v === null ? '-' : number_format((float) $v, $d, ',', '.');
$abas = ['avaliadas' => 'Avaliados', 'pendentes' => 'Pendentes de avaliação', 'ranking' => 'Por fornecedor'];
?>
<div class="pedidos-coluna">

<div class="dev-aviso">🧪 Tela em desenvolvimento — funcionalidade em validação, acesso restrito.</div>

<div class="col-abas">
    <?php foreach ($abas as $k => $rot):
        $qs = http_build_query(['base' => $base, 'aba' => $k]
            + array_filter(['di' => $f['di'], 'df' => $f['df'], 'forn' => $f['forn'], 'centro' => $f['centro']])); ?>
        <a class="col-aba <?= $f['aba'] === $k ? 'ativa' : '' ?>" href="<?= url('dev-avaliacao?' . $qs) ?>"><?= e($rot) ?></a>
    <?php endforeach; ?>
</div>

<form class="flw-filtro2" method="get">
    <input type="hidden" name="aba" value="<?= e($f['aba']) ?>">
    <div class="flw-rows">
        <div class="flw-c"><span>Base</span>
            <select name="base">
                <?php foreach (uc_bases() as $b => $db): ?>
                    <option value="<?= e($b) ?>" <?= $base === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="flw-c"><span>Entrada de</span>
            <input type="date" name="di" value="<?= e($f['di']) ?>"></div>
        <div class="flw-c"><span>até</span>
            <input type="date" name="df" value="<?= e($f['df']) ?>"></div>
        <div class="flw-c"><span>Fornecedor</span>
            <input type="text" name="forn" value="<?= e($f['forn']) ?>" placeholder="cód, razão ou fantasia"></div>
        <div class="flw-c"><span>Centro</span>
            <input type="text" name="centro" value="<?= e($f['centro']) ?>" placeholder="cód ou nome"></div>
        <div class="flw-c w-num"><span>Nº AR</span>
            <input type="number" name="ar" value="<?= $f['ar'] ?: '' ?>" min="1"></div>
        <div class="flw-c"><span>Nº documento</span>
            <input type="text" name="doc" value="<?= e($f['doc']) ?>"></div>
        <div class="flw-c"><span>&nbsp;</span>
            <button type="submit" class="btn">Consultar</button></div>
    </div>
</form>

<?php if ($f['aba'] === 'avaliadas'): ?>
<div class="dev-nota"><?= count($docs) ?> documento(s) avaliado(s) — critérios do catálogo AR_ItensAvaliacao.</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr>
        <th>Doc. Entrada</th><th>AR</th><th>Fornecedor</th><th>Entrada</th>
        <th>Nº doc.</th><th>Valor</th><th>Centro</th><th>Pontuação</th><th>Critérios</th>
    </tr></thead>
    <tbody>
    <?php if (!$docs): ?>
        <tr><td colspan="9" class="tabela-vazio">Nenhum documento avaliado no período.</td></tr>
    <?php endif; ?>
    <?php foreach ($docs as $d): ?>
        <tr>
            <td><?= (int) $d['Ent_Numero'] ?></td>
            <td><?= (int) $d['AR_Numero'] ?></td>
            <td><?= e($d['Cre_Cod'] . ' ' . $d['Fornecedor']) ?></td>
            <td><?= $fmtD($d['Ent_DataEntrada']) ?></td>
            <td><?= e(trim((string) $d['Ent_DocNumero']) ?: '-') ?></td>
            <td style="text-align:right"><?= $fmtV($d['Ent_DocValor']) ?></td>
            <td title="<?= e($d['Centro_Nome'] ?? '') ?>"><?= e($d['Empresa_Cod'] . '.' . $d['Filial_Cod'] . '.' . $d['Centro_Cod']) ?></td>
            <td style="text-align:right;font-weight:700"><?= $fmtN($d['Ent_PontuacaoAvaliacao']) ?></td>
            <td style="font-size:10px">
                <?php foreach ($d['itens'] as $it): ?>
                    <span title="<?= e($it['ItemObs'] ?: $it['ItemNome'] ?? '') ?>">
                        <?= e($it['ItemNome'] ?? $it['EntAval_ItemCod']) ?>: <b><?= $fmtN($it['EntAval_Pontuacao'], 0) ?></b></span><?= ' · ' ?>
                <?php endforeach; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php elseif ($f['aba'] === 'pendentes'): ?>
<div class="dev-nota">
    <?= count($pendentes) ?> documento(s) do tipo SM (suprimentos) sem avaliação — últimos na base.
</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr>
        <th>Doc. Entrada</th><th>AR</th><th>Fornecedor</th><th>Entrada</th>
        <th>Nº doc.</th><th>Valor</th><th>Centro</th>
    </tr></thead>
    <tbody>
    <?php if (!$pendentes): ?>
        <tr><td colspan="7" class="tabela-vazio">Sem pendências nos filtros atuais.</td></tr>
    <?php endif; ?>
    <?php foreach ($pendentes as $d): ?>
        <tr>
            <td><?= (int) $d['Ent_Numero'] ?></td>
            <td><?= (int) $d['AR_Numero'] ?></td>
            <td><?= e($d['Cre_Cod'] . ' ' . $d['Fornecedor']) ?></td>
            <td><?= $fmtD($d['Ent_DataEntrada']) ?></td>
            <td><?= e(trim((string) $d['Ent_DocNumero']) ?: '-') ?></td>
            <td style="text-align:right"><?= $fmtV($d['Ent_DocValor']) ?></td>
            <td title="<?= e($d['Centro_Nome'] ?? '') ?>"><?= e($d['Empresa_Cod'] . '.' . $d['Filial_Cod'] . '.' . $d['Centro_Cod']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php else: ?>
<div class="dev-nota"><?= count($ranking) ?> fornecedor(es) com avaliação — ordenado pela média.</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr>
        <th>Credor</th><th>Fornecedor</th><th>Docs avaliados</th>
        <th>Média</th><th>Menor</th><th>Maior</th><th>Última avaliação</th>
    </tr></thead>
    <tbody>
    <?php if (!$ranking): ?>
        <tr><td colspan="7" class="tabela-vazio">Nenhum fornecedor avaliado no período.</td></tr>
    <?php endif; ?>
    <?php foreach ($ranking as $r): ?>
        <tr>
            <td><?= e($r['Cre_Cod']) ?></td>
            <td><?= e($r['Fornecedor']) ?></td>
            <td style="text-align:right"><?= (int) $r['Docs'] ?></td>
            <td style="text-align:right;font-weight:700"><?= $fmtN($r['Media']) ?></td>
            <td style="text-align:right"><?= $fmtN($r['Menor']) ?></td>
            <td style="text-align:right"><?= $fmtN($r['Maior']) ?></td>
            <td><?= $fmtD($r['Ultima']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
</div>
