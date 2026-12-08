<?php
/** Consulta de Insumos — Tela em desenvolvimento (somente leitura). */
$fmtD = fn(?string $d): string => $d ? date('d/m/Y', strtotime(substr($d, 0, 10))) : '-';
$selFlag = fn(string $v, string $alvo): string => $v === $alvo ? 'selected' : '';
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
        <div class="flw-c"><span>Especificação</span>
            <input type="text" name="espec" value="<?= e($f['espec']) ?>" placeholder="contém…"></div>
        <div class="flw-c w-num"><span>Código</span>
            <input type="number" name="codigo" value="<?= e($f['codigo']) ?>" min="1"></div>
        <div class="flw-c"><span>Classe</span>
            <input type="text" name="classe" value="<?= e($f['classe']) ?>" placeholder="cód ou título"></div>
        <div class="flw-c"><span>Grupo</span>
            <input type="text" name="grupo" value="<?= e($f['grupo']) ?>" placeholder="cód ou título"></div>
        <div class="flw-c"><span>Caracterização</span>
            <input type="text" name="caract" value="<?= e($f['caract']) ?>" placeholder="cód ou título"></div>
        <div class="flw-c"><span>Unidade</span>
            <select name="unid">
                <option value="">Todas</option>
                <?php foreach ($unidades as $u): ?>
                    <option value="<?= e($u['Unid_Cod']) ?>" <?= $f['unid'] === $u['Unid_Cod'] ? 'selected' : '' ?>>
                        <?= e($u['Unid_Cod'] . ' — ' . trim((string) $u['Unid_Titulo'])) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="flw-c"><span>NCM</span>
            <input type="text" name="ncm" value="<?= e($f['ncm']) ?>"></div>
    </div>
    <div class="flw-rows">
        <?php
        $flagsDef = [
            'obs' => 'Obsoleto', 'ess' => 'Essencial', 'pat' => 'Gera patrimônio',
            'exe' => 'Executivo', 'lic' => 'Licitatório', 'pis' => 'Crédito PIS/COFINS',
        ];
        foreach ($flagsDef as $k => $rot): ?>
        <div class="flw-c"><span><?= e($rot) ?></span>
            <select name="<?= $k ?>">
                <option value="">Todos</option>
                <option value="S" <?= $selFlag($f[$k], 'S') ?>>Sim</option>
                <option value="N" <?= $selFlag($f[$k], 'N') ?>>Não</option>
            </select></div>
        <?php endforeach; ?>
        <div class="flw-c"><span>Utilizado em</span>
            <select name="util">
                <option value="">Todos</option>
                <option value="docs"  <?= $selFlag($f['util'], 'docs') ?>>Docs. de Entrada</option>
                <option value="solic" <?= $selFlag($f['util'], 'solic') ?>>Solicitações</option>
                <option value="ambos" <?= $selFlag($f['util'], 'ambos') ?>>Ambos</option>
                <option value="nada"  <?= $selFlag($f['util'], 'nada') ?>>Nunca utilizado</option>
            </select></div>
        <div class="flw-c"><span>Cadastro de</span>
            <input type="date" name="di" value="<?= e($f['di']) ?>"></div>
        <div class="flw-c"><span>até</span>
            <input type="date" name="df" value="<?= e($f['df']) ?>"></div>
        <div class="flw-c"><span>&nbsp;</span>
            <button type="submit" class="btn">Consultar</button></div>
    </div>
</form>

<?php if ($detalhe): ?>
<div class="dev-detalhe">
    <div class="dev-detalhe-tit">
        Insumo <?= sprintf('%06d', (int) $detalhe['Insumo_Cod']) ?> —
        <?= e(trim((string) $detalhe['Insumo_Especificacao'])) ?>
        <a href="<?= url('dev-insumos?' . http_build_query(array_filter(['base' => $base] + $f))) ?>"
           style="float:right;font-weight:400;font-size:11px">← voltar à lista</a>
    </div>
    <div class="dev-detalhe-grid">
        <div><span>Unidade</span><?= e($detalhe['Unid_Cod'] . ' — ' . ($detalhe['Unid_Titulo'] ?? '')) ?></div>
        <div><span>Classe</span><?= e($detalhe['ClaIns_Cod'] . ' ' . ($detalhe['Classe_Titulo'] ?? '')) ?></div>
        <div><span>Grupo</span><?= e($detalhe['GruIns_Cod'] . ' ' . ($detalhe['Grupo_Titulo'] ?? '')) ?></div>
        <div><span>Caracterização</span><?= e($detalhe['CarIns_Cod'] . ' ' . ($detalhe['Caract_Titulo'] ?? '')) ?></div>
        <div><span>NCM</span><?= e(trim((string) $detalhe['COD_NCM']) ?: '-') ?></div>
        <div><span>GTIN</span><?= e(trim((string) ($detalhe['gtin'] ?? '')) ?: '-') ?></div>
        <div><span>Cód. material</span><?= e(trim((string) $detalhe['CODMAT']) ?: '-') ?></div>
        <div><span>Cód. referência</span><?= e(trim((string) $detalhe['Insumo_Ref_Cod']) ?: '-') ?></div>
        <div><span>Solicitante padrão</span><?= e($detalhe['Solicitante_Nome'] ?? '-') ?></div>
        <div><span>Obsoleto</span><?= dev_flag($detalhe['INSUMO_ITEMOBSOLETO']) ?></div>
        <div><span>Essencial</span><?= dev_flag($detalhe['Insumo_Essenciais']) ?></div>
        <div><span>Gera patrimônio</span><?= dev_flag($detalhe['Insumo_GeraPatrimonio']) ?></div>
        <div><span>Executivo</span><?= dev_flag($detalhe['Insumo_Executivo']) ?></div>
        <div><span>Licitatório</span><?= dev_flag($detalhe['Insumo_Licitatorio']) ?></div>
        <div><span>Crédito PIS/COFINS</span><?= dev_flag($detalhe['CRED_PIS_COFINS']) ?></div>
        <div><span>Requer ISO</span><?= dev_flag($detalhe['Insumo_RequerISO']) ?></div>
        <div><span>Forma de uso</span><?= e(trim((string) $detalhe['Insumo_FormadeUso']) ?: '-') ?></div>
        <div><span>Criado por</span><?= e(trim((string) $detalhe['Audit_Insert_UserName'])) ?> — <?= $fmtD($detalhe['Audit_Insert_Date']) ?></div>
        <div><span>Última alteração</span><?= e(trim((string) $detalhe['Audit_UserName'])) ?> — <?= $fmtD($detalhe['Audit_LastChange']) ?></div>
    </div>
</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr><th>Sub-insumo</th><th>Especificação</th></tr></thead>
    <tbody>
    <?php if (!$subs): ?>
        <tr><td colspan="2" class="tabela-vazio">Sem sub-insumos.</td></tr>
    <?php endif; ?>
    <?php foreach ($subs as $s): ?>
        <tr>
            <td><?= sprintf('%06d-%03d', (int) $detalhe['Insumo_Cod'], (int) $s['SubInsumo_Cod']) ?></td>
            <td><?= e($s['Especificacao']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php else: ?>
<div class="dev-nota"><?= count($linhas) ?> insumo(s) — máximo 500 por consulta. Refine os filtros se necessário.</div>
<div class="tabela-responsiva">
<table class="tabela">
    <thead><tr>
        <th>Insumo</th><th>Especificação</th><th>Unid</th>
        <th>Caracterização</th><th>Grupo</th><th>Classe</th>
        <th>Subs</th><th>Obs</th><th>Ess</th><th>Pat</th><th>Exec</th><th>Lic</th><th>PIS</th>
        <th>NCM</th><th>Usado em</th><th>Cadastro</th>
    </tr></thead>
    <tbody>
    <?php if (!$linhas): ?>
        <tr><td colspan="16" class="tabela-vazio">Nenhum insumo encontrado.</td></tr>
    <?php endif; ?>
    <?php foreach ($linhas as $l): ?>
        <tr>
            <td><a href="<?= url('dev-insumos?' . http_build_query(['base' => $base, 'insumo' => $l['Insumo_Cod']])) ?>">
                <?= sprintf('%06d', (int) $l['Insumo_Cod']) ?></a></td>
            <td><?= e($l['Especificacao']) ?></td>
            <td><?= e($l['Unid_Cod']) ?></td>
            <td title="<?= e($l['Caract_Titulo'] ?? '') ?>"><?= e($l['CarIns_Cod']) ?></td>
            <td title="<?= e($l['Grupo_Titulo'] ?? '') ?>"><?= e($l['GruIns_Cod']) ?></td>
            <td title="<?= e($l['Classe_Titulo'] ?? '') ?>"><?= e($l['ClaIns_Cod']) ?></td>
            <td><?= (int) $l['QtdSubs'] ?></td>
            <td><?= dev_flag($l['INSUMO_ITEMOBSOLETO']) ?></td>
            <td><?= dev_flag($l['Insumo_Essenciais']) ?></td>
            <td><?= dev_flag($l['Insumo_GeraPatrimonio']) ?></td>
            <td><?= dev_flag($l['Insumo_Executivo']) ?></td>
            <td><?= dev_flag($l['Insumo_Licitatorio']) ?></td>
            <td><?= dev_flag($l['CRED_PIS_COFINS']) ?></td>
            <td><?= e(trim((string) $l['COD_NCM']) ?: '-') ?></td>
            <td><?= trim(($l['TemDoc'] ? 'D' : '') . ($l['TemSolic'] ? 'S' : '')) ?: '-' ?></td>
            <td><?= $fmtD($l['Audit_Insert_Date']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
</div>
