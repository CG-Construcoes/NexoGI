<?php
/** Plano de Suprimento — Tela em desenvolvimento (somente leitura). */
$fmtQ = fn($v, $d = 2): string => $v === null ? '-' : number_format((float) $v, $d, ',', '.');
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
        <div class="flw-c" style="min-width:260px"><span>Obra / Projeto</span>
            <select name="projeto">
                <option value="0">Todos com composição</option>
                <?php foreach ($projetos as $pr):
                    $key = $pr['Empresa_Cod'] . '.' . $pr['Filial_Cod'] . '.' . $pr['Centro_Cod']; ?>
                    <option value="<?= (int) $pr['Proj_Cod'] ?>" <?= $projeto === (int) $pr['Proj_Cod'] ? 'selected' : '' ?>>
                        <?= e("$key — {$pr['Proj_Nome']}") ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="flw-c"><span>Especificação</span>
            <input type="text" name="espec" value="<?= e($f['espec']) ?>" placeholder="contém…"></div>
        <div class="flw-c"><span>Classe</span>
            <input type="text" name="classe" value="<?= e($f['classe']) ?>"></div>
        <div class="flw-c"><span>Grupo</span>
            <input type="text" name="grupo" value="<?= e($f['grupo']) ?>"></div>
        <div class="flw-c"><span>Caracterização</span>
            <input type="text" name="caract" value="<?= e($f['caract']) ?>"></div>
        <div class="flw-c"><span>&nbsp;</span>
            <label style="font-size:11px;white-space:nowrap"><input type="checkbox" name="sodsaldo" value="1"
                <?= $f['sodsaldo'] ? 'checked' : '' ?>> só com saldo ≠ 0</label></div>
        <div class="flw-c"><span>&nbsp;</span>
            <button type="submit" class="btn">Consultar</button></div>
    </div>
</form>

<?php if ($itens !== null): ?>
<div class="dev-detalhe">
    <div class="dev-detalhe-tit">
        Saldo por item de orçamento — insumo <?= sprintf('%06d', $insumo) ?> em
        <?= e($projNome) ?>
        <a href="<?= url('dev-plano?' . http_build_query(['base' => $base, 'projeto' => $projeto]
            + array_filter(['espec' => $f['espec'], 'classe' => $f['classe'],
                'grupo' => $f['grupo'], 'caract' => $f['caract'], 'sodsaldo' => $f['sodsaldo'] ? '1' : '']))) ?>"
           style="float:right;font-weight:400;font-size:11px">← voltar ao resumo</a>
    </div>
    <div class="tabela-responsiva">
    <table class="tabela">
        <thead><tr>
            <th>Item</th><th>Discriminação</th><th>Unid</th>
            <th>Qtd item</th><th>Coef.</th><th>Qtd insumo</th>
            <th>Pr. unit.</th><th>Valor</th>
        </tr></thead>
        <tbody>
        <?php if (!$itens): ?>
            <tr><td colspan="8" class="tabela-vazio">Insumo não encontrado na composição.</td></tr>
        <?php endif;
        $totQ = $totV = 0.0;
        foreach ($itens as $it): $totQ += (float) $it['QtdInsumo']; $totV += (float) $it['VlrTotal']; ?>
        <tr>
            <td><?= e($it['ItemOrdem']) ?></td>
            <td><?= e($it['Discriminacao']) ?></td>
            <td><?= e($it['Unid_Cod']) ?></td>
            <td style="text-align:right"><?= $fmtQ($it['QtdItem'], 4) ?></td>
            <td style="text-align:right"><?= $fmtQ($it['Coef'], 6) ?></td>
            <td style="text-align:right"><?= $fmtQ($it['QtdInsumo'], 4) ?></td>
            <td style="text-align:right"><?= $fmtV($it['PrUnit']) ?></td>
            <td style="text-align:right"><?= $fmtV($it['VlrTotal']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if ($itens): ?>
        <tr class="linha-total" style="font-weight:700;border-top:2px solid #94a3b8">
            <td colspan="5">Total orçado do insumo</td>
            <td style="text-align:right"><?= $fmtQ($totQ, 4) ?></td>
            <td></td>
            <td style="text-align:right"><?= $fmtV($totV) ?></td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php else: ?>
<div class="dev-nota">
    <?= count($linhas) ?> linha(s) — orçado = Σ(qtd do item × coeficiente da composição);
    solicitado = itens de solicitação vinculados ao projeto. Clique no insumo para ver os itens de orçamento.
</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr>
        <th>Centro</th><th>Projeto</th><th>Insumo</th><th>Especificação</th>
        <th>Unid</th><th>Caracterização</th>
        <th>Orçado</th><th>Solicitado</th><th>A realizar</th>
        <th>Pr. unit orç.</th><th>Valor orçado</th>
    </tr></thead>
    <tbody>
    <?php if (!$linhas): ?>
        <tr><td colspan="11" class="tabela-vazio">Nenhuma linha — selecione uma obra ou ajuste os filtros.</td></tr>
    <?php endif; ?>
    <?php foreach ($linhas as $l):
        $key = $l['Empresa_Cod'] . '.' . $l['Filial_Cod'] . '.' . $l['Centro_Cod']; ?>
        <tr>
            <td><?= e($key) ?></td>
            <td><?= e($l['Proj_Nome']) ?></td>
            <td><a href="<?= url('dev-plano?' . http_build_query(['base' => $base,
                    'projeto' => $l['Proj_Cod'], 'insumo' => $l['Insumo_Cod']])) ?>">
                <?= sprintf('%06d', (int) $l['Insumo_Cod']) ?></a></td>
            <td title="<?= e($l['Classe_Titulo'] . ' / ' . $l['Grupo_Titulo']) ?>"><?= e($l['Especificacao']) ?></td>
            <td><?= e($l['Unid_Cod']) ?></td>
            <td title="<?= e($l['Caract_Titulo']) ?>"><?= e($l['CarIns_Cod']) ?></td>
            <td style="text-align:right"><?= $fmtQ($l['QtdOrcada'], 4) ?></td>
            <td style="text-align:right"><?= $fmtQ($l['QtdSolicitada'], 4) ?></td>
            <td style="text-align:right;<?= $l['QtdSaldo'] > 0.0001 ? 'color:#b91c1c;font-weight:700' : '' ?>">
                <?= $fmtQ($l['QtdSaldo'], 4) ?></td>
            <td style="text-align:right"><?= $fmtV($l['PrUnitOrcado']) ?></td>
            <td style="text-align:right"><?= $fmtV($l['VlrOrcado']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
</div>
