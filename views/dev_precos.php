<?php
/** Histórico de Preços por Fornecedor — Tela em desenvolvimento (somente leitura). */
$fmtD = fn(?string $d): string => $d ? date('d/m/Y', strtotime(substr($d, 0, 10))) : '-';
$fmtQ = fn($v, $d = 4): string => $v === null ? '-' : number_format((float) $v, $d, ',', '.');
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
        <div class="flw-c" style="min-width:220px"><span>Fornecedor</span>
            <input type="text" name="forn" value="<?= e($forn) ?>"
                   placeholder="cód, razão, fantasia ou CNPJ"></div>
        <div class="flw-c"><span>Entrada de</span>
            <input type="date" name="di" value="<?= e($f['di']) ?>"></div>
        <div class="flw-c"><span>até</span>
            <input type="date" name="df" value="<?= e($f['df']) ?>"></div>
        <div class="flw-c"><span>Insumo</span>
            <input type="text" name="espec" value="<?= e($f['espec']) ?>"></div>
        <div class="flw-c"><span>Centro</span>
            <input type="text" name="centro" value="<?= e($f['centro']) ?>"></div>
        <div class="flw-c"><span>&nbsp;</span>
            <button type="submit" class="btn">Consultar</button></div>
    </div>
</form>

<?php if ($forn === ''): ?>
    <div class="dev-nota">Informe o fornecedor para listar o histórico de preços.</div>

<?php elseif ($cre === ''): ?>
<div class="dev-nota"><?= count($forns) ?> credor(es) encontrado(s) para
    "<b><?= e($forn) ?></b>" — clique para selecionar:</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr><th>Código</th><th>Razão social</th><th>Fantasia</th><th>CNPJ/CPF</th><th>Cidade/UF</th></tr></thead>
    <tbody>
    <?php if (!$forns): ?>
        <tr><td colspan="5" class="tabela-vazio">Nenhum credor encontrado.</td></tr>
    <?php endif; ?>
    <?php foreach ($forns as $c):
        $qs = http_build_query(['base' => $base, 'forn' => $forn, 'cre' => $c['Cre_Cod']]
            + array_filter(['di' => $f['di'], 'df' => $f['df'], 'espec' => $f['espec'], 'centro' => $f['centro']])); ?>
        <tr>
            <td><a href="<?= url('dev-precos?' . $qs) ?>"><b><?= e($c['Cre_Cod']) ?></b></a></td>
            <td><?= e($c['RazSoc']) ?></td>
            <td><?= e($c['Fantasia']) ?></td>
            <td><?= e($c['CGCCPF'] ?: '-') ?></td>
            <td><?= e(trim(($c['Cidade'] ?? '') . ' ' . ($c['UF_Sigla'] ?? '')) ?: '-') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php else: ?>
<div class="dev-detalhe">
    <div class="dev-detalhe-tit">
        <?= e(($credor['Cre_Cod'] ?? '') . ' — ' . ($credor['RazSoc'] ?? '')) ?>
        <a href="<?= url('dev-precos?' . http_build_query(['base' => $base, 'forn' => $forn])) ?>"
           style="float:right;font-weight:400;font-size:11px">trocar fornecedor →</a>
    </div>
    <div class="dev-detalhe-grid">
        <div><span>Fantasia</span><?= e($credor['Fantasia'] ?? '-') ?></div>
        <div><span>CNPJ/CPF</span><?= e($credor['CGCCPF'] ?? '-') ?></div>
        <div><span>Cidade/UF</span><?= e(trim(($credor['Cidade'] ?? '') . ' ' . ($credor['UF_Sigla'] ?? '')) ?: '-') ?></div>
        <div><span>Itens listados</span><?= count($linhas) ?></div>
        <div><span>Insumos distintos</span><?= count($resumo) ?></div>
    </div>
</div>

<?php if ($resumo): ?>
<div class="dev-nota"><b>Resumo por insumo</b> — último preço, faixa e nº de entradas no período filtrado.</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr>
        <th>Insumo</th><th>Especificação</th><th>Unid</th><th>Entradas</th>
        <th>Última compra</th><th>Últ. pr. unit.</th><th>Menor</th><th>Maior</th><th>Média</th>
    </tr></thead>
    <tbody>
    <?php foreach ($resumo as $r): ?>
        <tr>
            <td><?= e($r['codc']) ?></td>
            <td><?= e($r['espec']) ?></td>
            <td><?= e($r['unid']) ?></td>
            <td style="text-align:right"><?= (int) $r['n'] ?></td>
            <td><?= $fmtD($r['ultima']) ?></td>
            <td style="text-align:right"><?= $fmtV($r['ultPr']) ?></td>
            <td style="text-align:right"><?= $fmtV($r['min']) ?></td>
            <td style="text-align:right"><?= $fmtV($r['max']) ?></td>
            <td style="text-align:right"><?= $fmtV($r['avg']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<div class="dev-nota" style="margin-top:14px"><b>Entradas</b> — itens dos documentos de entrada do fornecedor (mais recentes primeiro, máx. 500).</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr>
        <th>Doc.</th><th>AR</th><th>Data doc.</th><th>Entrada</th><th>Pedido</th>
        <th>Insumo</th><th>Especificação</th><th>Unid</th><th>Qtd</th>
        <th>Pr. unit.</th><th>Total</th><th>IPI</th><th>Total c/ IPI</th><th>Centro</th>
    </tr></thead>
    <tbody>
    <?php if (!$linhas): ?>
        <tr><td colspan="14" class="tabela-vazio">Sem entradas no período.</td></tr>
    <?php endif; ?>
    <?php foreach ($linhas as $l): ?>
        <tr>
            <td><?= e(trim((string) $l['DocNumero']) ?: (string) (int) $l['Ent_Numero']) ?></td>
            <td><?= (int) $l['AR_Numero'] ?></td>
            <td><?= $fmtD($l['Ent_DocData']) ?></td>
            <td><?= $fmtD($l['Ent_DataEntrada']) ?></td>
            <td><?= $l['Pedido_Numero'] !== null ? (int) $l['Pedido_Numero'] : '-' ?></td>
            <td><?= e($l['Insumo_CodC']) ?></td>
            <td><?= e($l['Especificacao'] ?? '-') ?></td>
            <td><?= e($l['EntItem_Unidade']) ?></td>
            <td style="text-align:right"><?= $fmtQ($l['EntItem_Quantidade'], 2) ?></td>
            <td style="text-align:right"><?= $fmtV($l['EntItem_PrecoUnitario']) ?></td>
            <td style="text-align:right"><?= $fmtV($l['EntItem_TotalItem']) ?></td>
            <td style="text-align:right"><?= $fmtV($l['EntItem_ValorIPI']) ?></td>
            <td style="text-align:right"><?= $fmtV($l['EntItem_TotalItemcomIPI']) ?></td>
            <td title="<?= e($l['Centro_Nome'] ?? '') ?>"><?= e($l['Empresa_Cod'] . '.' . $l['Filial_Cod'] . '.' . $l['Centro_Cod']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
</div>
