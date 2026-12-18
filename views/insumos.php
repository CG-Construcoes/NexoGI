<?php
/** Insumos — ficha de cadastro (replica da tela legada, somente leitura).
 *  A lupa do Cód.Insumo abre a Consulta de Insumos (mesmo modal do ERP). */
$f = $ficha ?? null;
$chk = static fn(?string $v): string => ($v ?? 'N') === 'S' ? 'checked' : '';
$ro  = ' readonly tabindex="-1"';
$fmtD = static fn(?string $d): string =>
    $d ? date('d/m/Y H:i', strtotime((string) $d)) : '';
?>
<style>
.ins-ficha { background: #e9edf3; border: 1px solid var(--border-strong); border-radius: 6px; padding: 10px 12px 8px; }
.ins-linha { display: flex; gap: 14px; align-items: flex-start; }
.ins-esq { width: 150px; flex: none; }
.ins-esq label, .ins-campo label { display: block; font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; color: var(--text-muted); margin-bottom: 2px; }
.ins-esq input, .ins-campo input, .ins-campo select, .ins-campo textarea { font-size: 12px; padding: 3px 6px; height: 24px; border: 1px solid var(--border-strong); border-radius: 4px; background: #fff; color: var(--text-main); width: 100%; box-sizing: border-box; }
.ins-campo input[readonly] { background: #f4f6fa; }
.ins-lupa { height: 24px; width: 26px; border: 1px solid var(--border-strong); border-radius: 4px; background: #fff; cursor: pointer; padding: 0; font-size: 13px; line-height: 1; }
.ins-cod { display: flex; gap: 3px; align-items: flex-end; }
.ins-radios { display: flex; gap: 10px; align-items: center; height: 24px; font-size: 11px; }
.ins-chks { display: flex; flex-direction: column; gap: 3px; font-size: 11px; padding-top: 2px; }
.ins-meio { flex: 1; min-width: 0; }
.ins-meio .ins-esp { margin-bottom: 6px; }
.ins-trio { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 6px; }
.ins-duo { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.ins-dir { width: 210px; flex: none; display: flex; flex-direction: column; gap: 6px; }
.ins-dir .ins-chks { border: 1px solid var(--border-color); border-radius: 5px; padding: 8px 10px; background: #fff; }
.ins-bloco-sub { margin-top: 10px; }
.ins-bloco-sub-tit { background: #397c80; color: #fff; font-size: 12px; font-weight: 600; text-align: center; padding: 4px; border-radius: 4px 4px 0 0; }
.ins-inferior { display: flex; gap: 14px; margin-top: 0; }
.ins-subgrid { flex: 1; min-width: 0; }
.ins-subgrid .tabela-responsiva { max-height: 300px; overflow: auto; border: 1px solid var(--border-color); border-top: 0; }
.ins-lateral { width: 210px; flex: none; display: flex; flex-direction: column; gap: 8px; margin-top: 8px; }
.ins-img-tit { font-size: 9.5px; font-weight: 600; text-transform: uppercase; color: var(--text-muted); }
.ins-img { border: 1px solid var(--border-strong); border-radius: 5px; background: #fff; min-height: 170px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; padding: 8px; font-size: 11px; text-align: center; }
.ins-img img { max-width: 100%; max-height: 180px; }
.ins-uso { border: 1px solid var(--border-color); border-radius: 5px; padding: 8px 10px; background: #fff; font-size: 11px; }
.ins-uso .ins-uso-t { font-size: 9.5px; font-weight: 600; text-transform: uppercase; color: var(--text-muted); margin-bottom: 4px; }
.ins-uso label { display: block; margin: 2px 0; }
.ins-aud { display: flex; gap: 14px; margin-top: 10px; }
.ins-aud .ins-campo { flex: 1; }
.ins-botoes { display: flex; gap: 8px; justify-content: center; margin-top: 12px; }
.ins-botoes a, .ins-botoes button, .ins-botoes span { height: 28px; padding: 0 18px; border: 1px solid var(--border-strong); border-radius: 5px; background: #fff; color: var(--text-main); font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; cursor: pointer; }
.ins-botoes .ins-off { opacity: .45; cursor: default; }
.ins-vazio { padding: 40px 10px; text-align: center; color: var(--text-muted); font-size: 13px; }
.ins-base { display: flex; gap: 6px; align-items: center; margin-bottom: 8px; font-size: 12px; }
.ins-base a { padding: 3px 12px; border: 1px solid var(--border-strong); border-radius: 5px; text-decoration: none; color: var(--text-main); background: #fff; }
.ins-base a.ativo { background: #294e73; color: #fff; border-color: #294e73; }
/* modal consulta */
dialog.ins-cons { width: min(1080px, 96vw); max-height: 90vh; margin: auto; padding: 0; border: 1px solid var(--border-color); border-radius: 9px; background: var(--bg-panel, #fff); color: var(--text-main); box-shadow: 0 24px 80px #071a3366; }
dialog.ins-cons::backdrop { background: rgba(8, 24, 44, .48); }
.ins-cons h2 { margin: 0; padding: 10px 16px; background: #294e73; color: #fff; font-size: 15px; }
.ins-cons-f { padding: 10px 16px 4px; display: flex; flex-direction: column; gap: 8px; }
.ins-cons-f .ins-l1 { display: flex; gap: 8px; align-items: flex-end; flex-wrap: wrap; }
.ins-cons-f label { display: flex; flex-direction: column; font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; color: var(--text-muted); gap: 2px; }
.ins-cons-f input[type=text], .ins-cons-f input[type=date], .ins-cons-f select { font-size: 12px; padding: 3px 6px; height: 24px; border: 1px solid var(--border-strong); border-radius: 4px; background: var(--bg-input, #fff); color: var(--text-main); box-sizing: border-box; }
.ins-cons-f input[name=espec] { width: 300px; }
.ins-cons-f input[name=codigo] { width: 90px; }
.ins-cons-f input[name=ref] { width: 130px; }
.ins-cons-f input[type=date] { width: 125px; }
.ins-cons-f select { min-width: 140px; max-width: 200px; }
.ins-cons-f button.ins-pesq { height: 26px; padding: 0 18px; border: 1px solid #397c80; border-radius: 5px; background: #397c80; color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; }
.ins-cons-f .ins-chk { flex-direction: row; align-items: center; gap: 4px; text-transform: none; font-size: 11px; font-weight: 400; color: var(--text-main); padding-bottom: 4px; white-space: nowrap; }
.ins-usoem, .ins-trio4, .ins-l3 { display: flex; gap: 14px; align-items: flex-end; flex-wrap: wrap; }
.ins-usoem fieldset, .ins-trio4 fieldset { border: 1px solid var(--border-color); border-radius: 5px; padding: 4px 10px 6px; font-size: 10px; color: var(--text-muted); }
.ins-usoem legend, .ins-trio4 legend { font-size: 9.5px; font-weight: 600; text-transform: uppercase; }
.ins-usoem fieldset label, .ins-trio4 fieldset label { flex-direction: row; align-items: center; gap: 4px; text-transform: none; font-size: 11px; font-weight: 400; color: var(--text-main); }
.ins-trio4 fieldset { display: flex; flex-direction: column; gap: 1px; }
.ins-cons-status { padding: 2px 16px; font-size: 11px; color: var(--text-muted); min-height: 15px; }
.ins-cons-grid { margin: 0 16px 10px; height: 42vh; overflow: auto; border: 1px solid var(--border-color); border-radius: 5px; }
.ins-cons-grid table { width: 100%; border-collapse: collapse; font-size: 11.5px; }
.ins-cons-grid th { position: sticky; top: 0; background: var(--bg-subtle, #eef2f7); text-align: left; padding: 5px 7px; font-size: 9.5px; text-transform: uppercase; letter-spacing: .3px; white-space: nowrap; }
.ins-cons-grid td { padding: 4px 7px; border-top: 1px solid var(--border-color); white-space: nowrap; }
.ins-cons-grid tbody tr { cursor: pointer; }
.ins-cons-grid tbody tr:hover { background: #dceeff; }
.ins-cons-rod { display: flex; gap: 8px; align-items: center; padding: 0 16px 12px; }
.ins-cons-rod .ins-count { margin-left: auto; font-size: 12px; font-weight: 600; }
.ins-cons-rod button { height: 27px; padding: 0 16px; border: 1px solid var(--border-strong); border-radius: 5px; background: #fff; color: var(--text-main); font-size: 12px; cursor: pointer; }
</style>

<div class="pedidos-coluna">

<div class="ins-base">
    <span style="font-weight:600">Base:</span>
    <?php foreach (['CONV', 'MGA'] as $b): ?>
        <a href="<?= url('insumos?base=' . $b) ?>" class="<?= $base === $b ? 'ativo' : '' ?>"><?= $b ?></a>
    <?php endforeach; ?>
</div>

<div class="ins-ficha">
<div class="ins-linha">
    <div class="ins-esq">
        <form method="get" class="ins-cod">
            <input type="hidden" name="base" value="<?= e($base) ?>">
            <div class="ins-campo" style="flex:1"><label>Cód.Insumo</label>
                <input type="text" name="insumo" value="<?= $f ? e($f['Insumo_CodC']) : '' ?>"
                       autofocus></div>
            <button type="button" class="ins-lupa" id="ins-lupa" title="Consulta de Insumos">&#x1F52D;</button>
        </form>
        <div class="ins-campo" style="margin-top:8px"><label>Crédito PIS COFINS</label>
            <div class="ins-radios">
                <label><input type="radio" disabled <?= $f && $f['PisCofins'] === 'S' ? 'checked' : '' ?>> Sim</label>
                <label><input type="radio" disabled <?= $f && $f['PisCofins'] !== 'S' ? 'checked' : '' ?>> Não</label>
            </div></div>
        <div class="ins-chks" style="margin-top:8px">
            <label><input type="checkbox" disabled <?= $f ? $chk($f['Executivo']) : '' ?>> Insumo Executivo</label>
            <label><input type="checkbox" disabled <?= $f ? $chk($f['Licitatorio']) : '' ?>> Insumo Licitatório</label>
        </div>
        <div class="ins-campo" style="margin-top:8px"><label>Ref. Executivo</label>
            <input type="text" value="<?= e($f['RefExecutivo'] ?? '') ?>" <?= $ro ?>></div>
    </div>

    <div class="ins-meio">
        <div class="ins-campo ins-esp"><label>Especificação do Insumo</label>
            <textarea rows="3" readonly tabindex="-1"
                style="height:auto;resize:none"><?= e($f['Especificacao'] ?? '') ?></textarea></div>
        <div class="ins-trio">
            <div class="ins-campo"><label>Classe de Insumo</label>
                <input type="text" value="<?= e(trim(($f['ClaIns_Cod'] ?? '') . ' ' . ($f['Classe_Titulo'] ?? ''))) ?>" <?= $ro ?>></div>
            <div class="ins-campo"><label>Grupo de Insumo</label>
                <input type="text" value="<?= e(trim(($f['GruIns_Cod'] ?? '') . ' ' . ($f['Grupo_Titulo'] ?? ''))) ?>" <?= $ro ?>></div>
            <div class="ins-campo"><label>Caracterização do Insumo</label>
                <input type="text" value="<?= e(trim(($f['CarIns_Cod'] ?? '') . ' ' . ($f['Caract_Titulo'] ?? ''))) ?>" <?= $ro ?>></div>
        </div>
        <div class="ins-duo">
            <div class="ins-campo"><label>Origem</label>
                <input type="text" value="<?= e($f['Origem_Titulo'] ?? '') ?>" <?= $ro ?>></div>
            <div class="ins-campo"><label>Cód.Referência</label>
                <input type="text" value="<?= e($f['CodReferencia'] ?? '') ?>" <?= $ro ?>></div>
        </div>
    </div>

    <div class="ins-dir">
        <div class="ins-campo"><label>Unidade</label>
            <input type="text" value="<?= e(trim(($f['Unid_Cod'] ?? '') . ' ' . ($f['Unid_Titulo'] ?? ''))) ?>" <?= $ro ?>></div>
        <div class="ins-campo"><label>Código NCM</label>
            <input type="text" value="<?= e($f['NCM'] ?? '') ?>" <?= $ro ?>></div>
        <div class="ins-campo"><label>Código GTIN</label>
            <input type="text" value="<?= e($f['GTIN'] ?? '') ?>" <?= $ro ?>></div>
        <div class="ins-campo"><label>Utilização ( Forma de Uso )</label>
            <textarea rows="3" readonly tabindex="-1"
                style="height:auto;resize:none"><?= e($f['FormaUso'] ?? '') ?></textarea></div>
        <div class="ins-chks">
            <label><input type="checkbox" disabled <?= $f ? $chk($f['Essenciais']) : '' ?>> Insumos Essenciais ?</label>
            <label><input type="checkbox" disabled <?= $f ? $chk($f['GeraPatrimonio']) : '' ?>> Gera Patrimônio ?</label>
            <label><input type="checkbox" disabled <?= $f ? $chk($f['Obsoleto']) : '' ?>> Obsoleto ?</label>
        </div>
    </div>
</div>

<div class="ins-bloco-sub">
    <div class="ins-bloco-sub-tit">Sub-Insumos Especificação</div>
    <div class="ins-inferior">
        <div class="ins-subgrid">
            <div class="tabela-responsiva">
            <table class="tabela">
                <thead><tr><th style="width:60px">Sub-Ins</th><th>SubInsumo Especificação</th></tr></thead>
                <tbody>
                <?php if (!$f || !$f['subs']): ?>
                    <tr><td colspan="2" class="tabela-vazio">—</td></tr>
                <?php endif; ?>
                <?php foreach (($f['subs'] ?? []) as $s): ?>
                    <tr>
                        <td><?= sprintf('%03d', (int) $s['SubInsumo_Cod']) ?></td>
                        <td><?= e($s['Especificacao']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
        <div class="ins-lateral">
            <div class="ins-img-tit">Imagem</div>
            <div class="ins-img">
                <?php if ($f && $f['anexos']): ?>
                    <?php foreach ($f['anexos'] as $a): ?>
                        <a href="<?= url('ins-imagem?' . http_build_query([
                            'base' => $base, 'docdig' => $f['DocDig_Numero'], 'item' => $a['n'],
                        ])) ?>" target="_blank" rel="noopener">
                            <?= e(trim($a['ds'] ?: ('Anexo ' . $a['n']))) ?> (<?= e($a['cl']) ?>)</a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span style="color:var(--text-muted)">sem imagem</span>
                <?php endif; ?>
            </div>
            <div class="ins-uso">
                <div class="ins-uso-t">Utilizado em:</div>
                <label><input type="checkbox" disabled <?= $f ? $chk($f['JACOMP']) : '' ?>> Composição</label>
                <label><input type="checkbox" disabled <?= $f ? $chk($f['JACOMPPROJ']) : '' ?>> Composição Projetos</label>
                <label><input type="checkbox" disabled <?= $f ? $chk($f['JADOC']) : '' ?>> Documentos de Entrada</label>
                <label><input type="checkbox" disabled <?= $f ? $chk($f['JASOLI']) : '' ?>> Solicitações</label>
            </div>
        </div>
    </div>
</div>

<div class="ins-aud">
    <div class="ins-campo"><label>Criado por</label>
        <input type="text" value="<?= e(trim(($f['CriadoPor'] ?? '') . ' ' . $fmtD($f['Audit_Insert_Date'] ?? null))) ?>" <?= $ro ?>></div>
    <div class="ins-campo"><label>Última alteração por</label>
        <input type="text" value="<?= e(trim(($f['AlteradoPor'] ?? '') . ' ' . $fmtD($f['Audit_LastChange'] ?? null))) ?>" <?= $ro ?>></div>
</div>

<?php if ($naoAchou): ?>
    <div class="dev-aviso" style="margin-top:10px">Insumo <?= sprintf('%06d', $insumo) ?> não encontrado na base <?= e($base) ?>.</div>
<?php endif; ?>

<div class="ins-botoes">
    <a href="<?= url('ultimas-compras?base=' . $base) ?>" title="Últimas compras">Úl.Compras</a>
    <span class="ins-off" title="Em desenvolvimento">Loc.Comp</span>
    <span class="ins-off" title="Em desenvolvimento">Gerar Cópia</span>
    <a href="<?= url('') ?>">Sair</a>
</div>
</div>

<dialog id="ins-cons" class="ins-cons" aria-labelledby="ins-cons-titulo">
<h2 id="ins-cons-titulo">Consulta Insumos</h2>
<form id="ins-cons-form" class="ins-cons-f" method="dialog">
    <div class="ins-l1">
        <label>Especificação do Insumo<input type="text" name="espec"></label>
        <label>Caracterização<select name="caract"><option value=""></option></select></label>
        <label>Classe<select name="classe"><option value=""></option></select></label>
        <label>Grupo<select name="grupo"><option value=""></option></select></label>
        <label>Cód.Insumo<input type="text" name="codigo"></label>
        <label>Crédito PIS COFINS<select name="pis">
            <option value=""></option><option value="S">Sim</option><option value="N">Não</option>
        </select></label>
        <label class="ins-chk"><input type="checkbox" name="sub"> Sub-Insumos</label>
        <button type="submit" class="ins-pesq">&#x26A1; Pesquisar</button>
    </div>
    <div class="ins-usoem">
        <fieldset><legend>Período de Criação</legend>
            <label><input type="date" name="di"></label> a
            <label><input type="date" name="df"></label>
        </fieldset>
        <fieldset><legend>Insumo Utilizado Em</legend>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <label><input type="checkbox" name="ucomp"> Composição</label>
                <label><input type="checkbox" name="ucompj"> Composição Projetos</label>
                <label><input type="checkbox" name="udoc"> Documentos de Entrada</label>
                <label><input type="checkbox" name="usol"> Solicitações</label>
                <label><input type="checkbox" name="unus"> Não Utilizado</label>
            </div>
        </fieldset>
        <div class="ins-trio4">
            <fieldset><legend>Migrados</legend>
                <label><input type="checkbox" name="migA"> Apenas</label>
                <label><input type="checkbox" name="migE" checked> Exceto</label>
            </fieldset>
            <fieldset><legend>Obsoletos</legend>
                <label><input type="checkbox" name="obsA"> Apenas</label>
                <label><input type="checkbox" name="obsE" checked> Exceto</label>
            </fieldset>
            <fieldset><legend>Essenciais</legend>
                <label><input type="checkbox" name="essA"> Apenas</label>
                <label><input type="checkbox" name="essE"> Exceto</label>
            </fieldset>
            <fieldset><legend>Gera Patrim.</legend>
                <label><input type="checkbox" name="patA"> Apenas</label>
                <label><input type="checkbox" name="patE"> Exceto</label>
            </fieldset>
        </div>
    </div>
    <div class="ins-l3">
        <label>Origem<select name="origem"><option value=""></option></select></label>
        <label>Grupo da Origem<select name="gruorigem"><option value=""></option></select></label>
        <label>Código Ref.<input type="text" name="ref"></label>
        <fieldset style="border:1px solid var(--border-color);border-radius:5px;padding:4px 10px 6px">
            <legend style="font-size:9.5px;font-weight:600;text-transform:uppercase;color:var(--text-muted)">Tipo Insumo</legend>
            <div style="display:flex;gap:10px">
                <label class="ins-chk"><input type="checkbox" name="exe"> Executivo</label>
                <label class="ins-chk"><input type="checkbox" name="lic"> Licitatório</label>
            </div>
        </fieldset>
    </div>
</form>
<div class="ins-cons-status" id="ins-cons-status"></div>
<div class="ins-cons-grid"><table><thead><tr>
    <th>Obsoleto</th><th>Insumo</th><th>Código Ref.</th><th>Sb</th><th>Especificação</th>
    <th>Unidade</th><th>Caracterização</th><th>Grupo</th><th>Classe</th>
    <th>C</th><th>CP</th><th>D</th><th>S</th><th>Alterado por</th>
</tr></thead><tbody id="ins-cons-linhas"></tbody></table></div>
<div class="ins-cons-rod">
    <button type="button" id="ins-cons-cad" title="Cadastro Insumos">Cadastro Insumos</button>
    <button type="button" id="ins-cons-ok" disabled>Ok</button>
    <button type="button" id="ins-cons-fechar">Cancela</button>
    <span class="ins-count" id="ins-cons-count"></span>
    <button type="button" id="ins-cons-sair">Sair</button>
</div>
</dialog>
</div>

<script>
(function () {
    var dlg = document.getElementById('ins-cons');
    var form = document.getElementById('ins-cons-form');
    var linhas = document.getElementById('ins-cons-linhas');
    var status = document.getElementById('ins-cons-status');
    var count = document.getElementById('ins-cons-count');
    var base = <?= json_encode($base) ?>;
    var sel = null;
    var opsOk = false;

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function par(apenas, exceto) {
        return apenas.checked ? 'A' : (exceto.checked ? 'E' : '');
    }
    // Apenas/Exceto sao excludentes
    [['migA','migE'],['obsA','obsE'],['essA','essE'],['patA','patE']].forEach(function (par_) {
        var a = form.elements[par_[0]], e2 = form.elements[par_[1]];
        a.addEventListener('change', function () { if (a.checked) { e2.checked = false; } });
        e2.addEventListener('change', function () { if (e2.checked) { a.checked = false; } });
    });
    // combos dependentes: classe -> grupo -> caracterizacao; origem -> grupo origem
    var OPS = {};
    function preenche(sel_, lista, rot) {
        var el = form.elements[sel_];
        el.innerHTML = '<option value=""></option>';
        (lista || []).forEach(function (o) {
            var op = document.createElement('option');
            op.value = o.cod;
            op.textContent = rot === 'cod' ? o.cod : (o.cod + ' ' + o.nome);
            el.appendChild(op);
        });
    }
    function filtra() {
        if (!OPS.grupos) { return; }
        var cla = form.elements.classe.value;
        preenche('grupo', OPS.grupos.filter(function (g) { return !cla || g.cla === cla; }));
        var gru = form.elements.grupo.value;
        preenche('caract', OPS.caracts.filter(function (c) {
            return (!cla || c.cla === cla) && (!gru || c.gru === gru);
        }));
        var ori = form.elements.origem.value;
        preenche('gruorigem', OPS.gruorigens.filter(function (g) {
            return !ori || String(g.co) === ori;
        }));
    }
    function carregaOpcoes() {
        if (opsOk) { return; }
        fetch('consulta-insumos?base=' + base + '&opcoes=1')
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { return; }
                OPS = d.opcoes[base] || {};
                preenche('classe', OPS.classes);
                preenche('origem', OPS.origens, 'cod');
                filtra();
                opsOk = true;
            });
    }
    form.elements.classe.addEventListener('change', filtra);
    form.elements.grupo.addEventListener('change', filtra);
    form.elements.origem.addEventListener('change', filtra);

    document.getElementById('ins-lupa').addEventListener('click', function () {
        status.textContent = '';
        linhas.innerHTML = '';
        count.textContent = '';
        sel = null;
        document.getElementById('ins-cons-ok').disabled = true;
        dlg.showModal();
        carregaOpcoes();
        form.elements.espec.focus();
    });
    ['ins-cons-fechar', 'ins-cons-sair'].forEach(function (id) {
        document.getElementById(id).addEventListener('click', function () { dlg.close(); });
    });
    document.getElementById('ins-cons-cad').addEventListener('click', function () {
        window.location = 'insumos?base=' + base;
    });
    document.getElementById('ins-cons-ok').addEventListener('click', function () {
        if (sel) { window.location = 'insumos?base=' + sel.base + '&insumo=' + sel.cod; }
    });

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var e = form.elements;
        var params = new URLSearchParams({
            base: base,
            espec: e.espec.value.trim(), codigo: e.codigo.value.trim(),
            classe: e.classe.value, grupo: e.grupo.value, caract: e.caract.value,
            pis: e.pis.value, sub: e.sub.checked ? '1' : '',
            di: e.di.value, df: e.df.value,
            mig: par(e.migA, e.migE), obs: par(e.obsA, e.obsE),
            ess: par(e.essA, e.essE), pat: par(e.patA, e.patE),
            exe: e.exe.checked ? 'S' : '', lic: e.lic.checked ? 'S' : '',
            ucomp: e.ucomp.checked ? 'S' : '', ucompj: e.ucompj.checked ? 'S' : '',
            udoc: e.udoc.checked ? 'S' : '', usol: e.usol.checked ? 'S' : '',
            unus: e.unus.checked ? 'S' : '',
            origem: e.origem.value, gruorigem: e.gruorigem.value,
            ref: e.ref.value.trim()
        });
        status.textContent = 'Pesquisando…';
        linhas.innerHTML = '';
        fetch('consulta-insumos?' + params)
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { throw new Error(d.erro || 'Falha na consulta.'); }
                d.linhas.forEach(function (l) {
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td>' + esc(l.Obsoleto) + '</td><td>' + esc(l.Insumo_CodC)
                        + '</td><td>' + esc(l.Referencia) + '</td><td>' + esc(l.SubInsumo_Cod || '')
                        + '</td><td>' + esc(l.Especificacao) + '</td><td>' + esc(l.Unid_Cod)
                        + '</td><td>' + esc(l.Carac_Titulo) + '</td><td>' + esc(l.Grupo_Titulo)
                        + '</td><td>' + esc(l.Classe_Titulo) + '</td><td>' + esc(l.JACOMP)
                        + '</td><td>' + esc(l.JACOMPPROJ) + '</td><td>' + esc(l.JADOC)
                        + '</td><td>' + esc(l.JASOLI) + '</td><td>' + esc(l.Alterado_Por) + '</td>';
                    tr.addEventListener('click', function () {
                        linhas.querySelectorAll('tr').forEach(function (r) {
                            r.style.background = '';
                        });
                        tr.style.background = '#bcd9ff';
                        sel = { cod: l.Insumo_Cod, base: l.base };
                        document.getElementById('ins-cons-ok').disabled = false;
                    });
                    tr.addEventListener('dblclick', function () {
                        window.location = 'insumos?base=' + l.base + '&insumo=' + l.Insumo_Cod;
                    });
                    linhas.appendChild(tr);
                });
                count.textContent = d.linhas.length;
                status.textContent = 'Duplo clique abre a ficha. Máx. 500 por base.';
            })
            .catch(function (e2) { status.textContent = e2.message; });
    });
})();
</script>
