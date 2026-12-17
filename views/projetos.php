<?php
/** Cadastro de Projetos — ficha (replica da tela legada, somente leitura).
 *  A lupa do Projeto ID abre a Consulta de Projetos (mesmo modal do ERP). */
$f = $ficha ?? null;
$ro  = ' readonly tabindex="-1"';
$fmtD = static fn(?string $d): string =>
    $d ? date('d/m/Y H:i', strtotime((string) $d)) : '';
?>
<style>
.proj-ficha { background: #e9edf3; border: 1px solid var(--border-strong); border-radius: 6px; padding: 10px 12px 8px; }
.proj-linha { display: flex; gap: 8px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 6px; }
.proj-campo label { display: block; font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; color: var(--text-muted); margin-bottom: 2px; }
.proj-campo input, .proj-campo select, .proj-campo textarea { font-size: 12px; padding: 3px 6px; height: 24px; border: 1px solid var(--border-strong); border-radius: 4px; background: #fff; color: var(--text-main); width: 100%; box-sizing: border-box; }
.proj-campo input[readonly], .proj-campo textarea[readonly] { background: #f4f6fa; }
.proj-campo textarea { height: auto; resize: none; }
.proj-cod { display: flex; gap: 3px; align-items: flex-end; }
.proj-cod .proj-campo { width: 90px; }
.proj-lupa { height: 24px; width: 26px; border: 1px solid var(--border-strong); border-radius: 4px; background: #fff; cursor: pointer; padding: 0; font-size: 13px; line-height: 1; }
.proj-nome { flex: 1; min-width: 260px; }
.proj-ef { width: 110px; }
.proj-cli { width: 260px; }
.proj-tipo { width: 130px; }
.proj-edital { width: 110px; }
.proj-cidade { width: 170px; }
.proj-pais { width: 110px; }
.proj-uf { width: 70px; }
.proj-origem { width: 220px; }
.proj-obj { flex: 1; min-width: 300px; }
.proj-abas { margin-top: 8px; }
.proj-abas-nav { display: flex; gap: 2px; }
.proj-abas-nav button { border: 1px solid var(--border-strong); border-bottom: 0; border-radius: 6px 6px 0 0; background: #d8dfe9; padding: 5px 18px; font-size: 12px; cursor: pointer; color: var(--text-main); }
.proj-abas-nav button.ativa { background: #fff; font-weight: 600; }
.proj-aba { border: 1px solid var(--border-strong); border-radius: 0 6px 6px 6px; background: #fff; padding: 10px; }
.proj-aba[hidden] { display: none; }
.proj-grids { display: flex; gap: 14px; }
.proj-grid { flex: 1; min-width: 0; }
.proj-grid-tit { background: #397c80; color: #fff; font-size: 12px; font-weight: 600; text-align: center; padding: 4px; border-radius: 4px 4px 0 0; }
.proj-grid .tabela-responsiva { max-height: 240px; overflow: auto; border: 1px solid var(--border-color); border-top: 0; }
.proj-cfg { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 8px 16px; }
.proj-cfg .proj-chk { display: flex; align-items: center; gap: 5px; font-size: 11.5px; height: 24px; }
.proj-aud { display: flex; gap: 14px; margin-top: 10px; align-items: flex-end; flex-wrap: wrap; }
.proj-aud .proj-campo { flex: 1; min-width: 220px; }
.proj-ativo { display: flex; align-items: center; gap: 5px; font-size: 11.5px; padding-bottom: 4px; }
.proj-botoes { display: flex; gap: 8px; justify-content: center; margin-top: 12px; }
.proj-botoes a, .proj-botoes span { height: 28px; padding: 0 18px; border: 1px solid var(--border-strong); border-radius: 5px; background: #fff; color: var(--text-main); font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
.proj-botoes .proj-off { opacity: .45; cursor: default; }
.proj-vazio { padding: 40px 10px; text-align: center; color: var(--text-muted); font-size: 13px; }
.proj-base { display: flex; gap: 6px; align-items: center; margin-bottom: 8px; font-size: 12px; }
.proj-base a { padding: 3px 12px; border: 1px solid var(--border-strong); border-radius: 5px; text-decoration: none; color: var(--text-main); background: #fff; }
.proj-base a.ativo { background: #294e73; color: #fff; border-color: #294e73; }
.proj-lock { font-size: 11px; color: #8a1f1f; margin-top: 6px; }
/* modal consulta */
dialog.proj-cons { width: min(980px, 96vw); max-height: 90vh; margin: auto; padding: 0; border: 1px solid var(--border-color); border-radius: 9px; background: var(--bg-panel, #fff); color: var(--text-main); box-shadow: 0 24px 80px #071a3366; }
dialog.proj-cons::backdrop { background: rgba(8, 24, 44, .48); }
.proj-cons h2 { margin: 0; padding: 10px 16px; background: #294e73; color: #fff; font-size: 15px; }
.proj-cons-f { padding: 10px 16px 4px; display: flex; gap: 8px; align-items: flex-end; flex-wrap: wrap; }
.proj-cons-f label { display: flex; flex-direction: column; font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; color: var(--text-muted); gap: 2px; }
.proj-cons-f input[type=text], .proj-cons-f select { font-size: 12px; padding: 3px 6px; height: 24px; border: 1px solid var(--border-strong); border-radius: 4px; background: var(--bg-input, #fff); color: var(--text-main); box-sizing: border-box; }
.proj-cons-f select { min-width: 150px; }
.proj-cons-f input[name=nome] { width: 280px; }
.proj-cons-f input[name=codigo] { width: 90px; }
.proj-cons-f button.proj-pesq { height: 26px; padding: 0 18px; border: 1px solid #397c80; border-radius: 5px; background: #397c80; color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; }
.proj-cons-status { padding: 2px 16px; font-size: 11px; color: var(--text-muted); min-height: 15px; }
.proj-cons-grid { margin: 0 16px 10px; height: 42vh; overflow: auto; border: 1px solid var(--border-color); border-radius: 5px; }
.proj-cons-grid table { width: 100%; border-collapse: collapse; font-size: 11.5px; }
.proj-cons-grid th { position: sticky; top: 0; background: var(--bg-subtle, #eef2f7); text-align: left; padding: 5px 7px; font-size: 9.5px; text-transform: uppercase; letter-spacing: .3px; white-space: nowrap; }
.proj-cons-grid td { padding: 4px 7px; border-top: 1px solid var(--border-color); white-space: nowrap; }
.proj-cons-grid tbody tr { cursor: pointer; }
.proj-cons-grid tbody tr:hover { background: #dceeff; }
.proj-cons-rod { display: flex; gap: 8px; align-items: center; padding: 0 16px 12px; }
.proj-cons-rod .proj-count { margin-left: auto; font-size: 12px; font-weight: 600; }
.proj-cons-rod button { height: 27px; padding: 0 16px; border: 1px solid var(--border-strong); border-radius: 5px; background: #fff; color: var(--text-main); font-size: 12px; cursor: pointer; }
</style>

<div class="pedidos-coluna">

<div class="proj-base">
    <span style="font-weight:600">Base:</span>
    <?php foreach (['CONV', 'MGA'] as $b): ?>
        <a href="<?= url('projetos?base=' . $b) ?>" class="<?= $base === $b ? 'ativo' : '' ?>"><?= $b ?></a>
    <?php endforeach; ?>
</div>

<div class="proj-ficha">
<div class="proj-linha">
    <form method="get" class="proj-cod">
        <input type="hidden" name="base" value="<?= e($base) ?>">
        <div class="proj-campo"><label>Projeto ID</label>
            <input type="text" name="projeto" value="<?= $f ? e((string) $f['Proj_Cod']) : '' ?>"
                   autofocus></div>
        <button type="button" class="proj-lupa" id="proj-lupa" title="Consulta Projetos">&#x1F52D;</button>
    </form>
    <div class="proj-campo proj-nome"><label>Nome do Projeto</label>
        <input type="text" value="<?= e($f['Proj_Nome'] ?? '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-ef"><label>Empresa/Filial</label>
        <input type="text" value="<?= e($f ? trim($f['Empresa_Cod'] . ' ' . $f['Filial_Cod']) : '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-cli"><label>Cliente</label>
        <input type="text" value="<?= e($f ? trim($f['Cli_Cod'] . ' ' . $f['Cli_Nome']) : '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-nome"><label>Responsável Cliente</label>
        <input type="text" value="<?= e($f['Proj_ClienteResponsavel'] ?? '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-tipo"><label>Tipo de Projeto</label>
        <input type="text" value="<?= e($f ? proj_tipo($f['Proj_Tipo']) : '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-edital"><label>Edital</label>
        <input type="text" value="<?= e($f['Proj_Edital'] ?? '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-cidade"><label>Cidade</label>
        <input type="text" value="<?= e($f['Proj_Cidade'] ?? '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-pais"><label>País</label>
        <input type="text" value="<?= e($f ? trim($f['Pais_Cod'] . ' ' . $f['Pais_Nome']) : '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-uf"><label>UF</label>
        <input type="text" value="<?= e($f['UF_Sigla'] ?? '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-obj"><label>Objeto do Edital</label>
        <textarea rows="2" <?= $ro ?>><?= e($f['Proj_Objeto'] ?? '') ?></textarea></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-origem"><label>Origem das Composições</label>
        <input type="text" value="<?= e($f['Origem_Titulo'] ?? '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-abas">
    <div class="proj-abas-nav">
        <button type="button" id="proj-aba-el-b" class="ativa">Elementos</button>
        <button type="button" id="proj-aba-cf-b">Configurações</button>
    </div>
    <div class="proj-aba" id="proj-aba-el">
        <div class="proj-grids">
            <div class="proj-grid">
                <div class="proj-grid-tit">Elementos do Projeto</div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:50px">Item</th><th>Título</th><th style="width:110px">Nº de Unidades</th></tr></thead>
                    <tbody>
                    <?php if (!$f || !$f['elementos']): ?>
                        <tr><td colspan="3" class="tabela-vazio">—</td></tr>
                    <?php endif; ?>
                    <?php foreach (($f['elementos'] ?? []) as $el): ?>
                        <tr>
                            <td><?= (int) $el['PE_Item'] ?></td>
                            <td><?= e($el['PE_Titulo']) ?></td>
                            <td style="text-align:right"><?= (int) $el['PE_NumerodeUnidades'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
            <div class="proj-grid">
                <div class="proj-grid-tit">Centros de Negócios</div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:90px">Código</th><th>Centro de Negócio</th><th style="width:60px">Principal</th></tr></thead>
                    <tbody>
                    <?php if (!$f || !$f['centros']): ?>
                        <tr><td colspan="3" class="tabela-vazio">—</td></tr>
                    <?php endif; ?>
                    <?php foreach (($f['centros'] ?? []) as $cn): ?>
                        <tr>
                            <td><?= e($cn['Centro_CodC']) ?></td>
                            <td><?= e($cn['Centro_Nome']) ?></td>
                            <td style="text-align:center"><input type="checkbox" disabled <?= $cn['ProjCentro_Principal'] === 'S' ? 'checked' : '' ?>></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    <div class="proj-aba" id="proj-aba-cf" hidden>
        <div class="proj-cfg">
            <div class="proj-campo"><label>Valor Base Line</label>
                <input type="text" value="<?= e($f && $f['Proj_ValorBL'] !== null ? number_format((float) $f['Proj_ValorBL'], 2, ',', '.') : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Moeda BL</label>
                <input type="text" value="<?= e($f ? trim(($f['Moe_Cod_BL'] ?? '') . ' ' . $f['Moe_Nome_BL']) : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Data Base BL</label>
                <input type="text" value="<?= e($f && $f['DataBase_BL'] ? date('d/m/Y', strtotime((string) $f['DataBase_BL'])) : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Número do Contrato BL</label>
                <input type="text" value="<?= e($f['NumerodoContrato_BL'] ?? '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Deslocamento BL (dias)</label>
                <input type="text" value="<?= e($f && $f['Moe_Deslocamento_BL'] !== null ? (string) (int) $f['Moe_Deslocamento_BL'] : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Tipo Plano de Suprimento</label>
                <input type="text" value="<?= e($f['Proj_TipoPlanoSup'] ?? '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Decimais Composição</label>
                <input type="text" value="<?= e($f && $f['Proj_DecimaisComposicao'] !== null ? (string) (int) $f['Proj_DecimaisComposicao'] : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Decimais Preço Unit.</label>
                <input type="text" value="<?= e($f && $f['Proj_DecimaisPrUnit'] !== null ? (string) (int) $f['Proj_DecimaisPrUnit'] : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Conta Contábil Custo</label>
                <input type="text" value="<?= e($f['Proj_ContaCtb_Cod_Custo'] ?? '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Conta Contábil Despesa</label>
                <input type="text" value="<?= e($f['Proj_ContaCtb_Cod_Despesa'] ?? '') ?>" <?= $ro ?>></div>
        </div>
        <div class="proj-grids" style="margin-top:10px">
            <div class="proj-grid">
                <div class="proj-grid-tit">Base Lines</div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:60px">Número</th><th style="width:130px">Valor</th><th style="width:110px">Data Base</th><th style="width:70px">Moeda</th><th>Deslocamento</th></tr></thead>
                    <tbody>
                    <?php if (!$f || !$f['baselines']): ?>
                        <tr><td colspan="5" class="tabela-vazio">—</td></tr>
                    <?php endif; ?>
                    <?php foreach (($f['baselines'] ?? []) as $bl): ?>
                        <tr>
                            <td><?= (int) $bl['ProjBaseLine_Numero'] ?></td>
                            <td style="text-align:right"><?= $bl['ProjBaseLine_Valor'] !== null ? number_format((float) $bl['ProjBaseLine_Valor'], 2, ',', '.') : '' ?></td>
                            <td><?= $bl['ProjBaseLine_DataBase'] ? date('d/m/Y', strtotime((string) $bl['ProjBaseLine_DataBase'])) : '' ?></td>
                            <td><?= e($bl['Moe_Cod']) ?></td>
                            <td><?= $bl['ProjBaseLine_Deslocamento'] !== null ? (int) $bl['ProjBaseLine_Deslocamento'] : '' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="proj-aud">
    <div class="proj-campo"><label>Criado por</label>
        <input type="text" value="<?= e(trim(($f['CriadoPor'] ?? '') . ' ' . $fmtD($f['Audit_Insert_Date'] ?? null))) ?>" <?= $ro ?>></div>
    <div class="proj-campo"><label>Última alteração por</label>
        <input type="text" value="<?= e(trim(($f['AlteradoPor'] ?? '') . ' ' . $fmtD($f['Audit_LastChange'] ?? null))) ?>" <?= $ro ?>></div>
    <label class="proj-ativo"><input type="checkbox" disabled <?= $f && $f['Proj_Ativo'] === 'S' ? 'checked' : '' ?>> Projeto Ativo ?</label>
</div>

<?php if ($f && ($f['obj_locked'] ?? 'N') === 'S'): ?>
    <div class="proj-lock">Registro bloqueado por <?= e($f['lock_username']) ?>
        <?= $f['lock_datelocked'] ? ' em ' . e($fmtD($f['lock_datelocked'])) : '' ?>.</div>
<?php endif; ?>

<?php if ($naoAchou): ?>
    <div class="dev-aviso" style="margin-top:10px">Projeto <?= (int) $proj ?> não encontrado na base <?= e($base) ?>.</div>
<?php endif; ?>

<div class="proj-botoes">
    <span class="proj-off" title="Indisponível nesta etapa de consulta">Ok</span>
    <span class="proj-off" title="Indisponível nesta etapa de consulta">Cancela</span>
    <a href="<?= url('') ?>">Sair</a>
</div>
</div>

<dialog id="proj-cons" class="proj-cons" aria-labelledby="proj-cons-titulo">
<h2 id="proj-cons-titulo">Consulta Projetos</h2>
<form id="proj-cons-form" class="proj-cons-f" method="dialog">
    <label>Empresa<select name="empresa"><option value=""></option></select></label>
    <label>Nome do Projeto<input type="text" name="nome"></label>
    <label>Projeto ID<input type="text" name="codigo"></label>
    <button type="submit" class="proj-pesq">&#x26A1; Executar</button>
</form>
<div class="proj-cons-status" id="proj-cons-status"></div>
<div class="proj-cons-grid"><table><thead><tr>
    <th>Projeto</th><th>Nome do Projeto</th><th>Empresa/Filial</th><th>Tipo</th>
    <th>Edital</th><th>Cliente</th><th>Nome</th><th>Centro</th>
</tr></thead><tbody id="proj-cons-linhas"></tbody></table></div>
<div class="proj-cons-rod">
    <button type="button" id="proj-cons-ok" disabled>Ok</button>
    <button type="button" id="proj-cons-fechar">Cancela</button>
    <span class="proj-count" id="proj-cons-count"></span>
    <button type="button" id="proj-cons-sair">Sair</button>
</div>
</dialog>
</div>

<script>
(function () {
    var dlg = document.getElementById('proj-cons');
    var form = document.getElementById('proj-cons-form');
    var linhas = document.getElementById('proj-cons-linhas');
    var status = document.getElementById('proj-cons-status');
    var count = document.getElementById('proj-cons-count');
    var base = <?= json_encode($base) ?>;
    var sel = null;
    var opsOk = false;

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function carregaOpcoes() {
        if (opsOk) { return; }
        fetch('consulta-projetos?base=' + base + '&opcoes=1')
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { return; }
                var el = form.elements.empresa;
                ((d.opcoes[base] || {}).empresas || []).forEach(function (o) {
                    var op = document.createElement('option');
                    op.value = o.cod;
                    op.textContent = o.cod + ' ' + o.nome;
                    el.appendChild(op);
                });
                opsOk = true;
            });
    }
    document.getElementById('proj-lupa').addEventListener('click', function () {
        status.textContent = '';
        linhas.innerHTML = '';
        count.textContent = '';
        sel = null;
        document.getElementById('proj-cons-ok').disabled = true;
        dlg.showModal();
        carregaOpcoes();
        form.elements.nome.focus();
    });
    ['proj-cons-fechar', 'proj-cons-sair'].forEach(function (id) {
        document.getElementById(id).addEventListener('click', function () { dlg.close(); });
    });
    document.getElementById('proj-cons-ok').addEventListener('click', function () {
        if (sel) { window.location = 'projetos?base=' + base + '&projeto=' + sel; }
    });

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var e = form.elements;
        var params = new URLSearchParams({
            base: base, empresa: e.empresa.value,
            nome: e.nome.value.trim(), codigo: e.codigo.value.trim()
        });
        status.textContent = 'Pesquisando…';
        linhas.innerHTML = '';
        fetch('consulta-projetos?' + params)
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { throw new Error(d.erro || 'Falha na consulta.'); }
                d.linhas.forEach(function (l) {
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td>' + esc(l.Proj_Cod) + '</td><td>' + esc(l.Proj_Nome)
                        + '</td><td>' + esc((l.Empresa_Cod || '') + (l.Filial_Cod ? '.' + l.Filial_Cod : ''))
                        + '</td><td>' + esc(l.Proj_Tipo === 'P' ? 'Própria' : l.Proj_Tipo)
                        + '</td><td>' + esc(l.Proj_Edital) + '</td><td>' + esc(l.Cli_Cod)
                        + '</td><td>' + esc(l.Cli_Nome) + '</td><td>' + esc(l.Centro_Cod) + '</td>';
                    tr.addEventListener('click', function () {
                        linhas.querySelectorAll('tr').forEach(function (r) {
                            r.style.background = '';
                        });
                        tr.style.background = '#bcd9ff';
                        sel = l.Proj_Cod;
                        document.getElementById('proj-cons-ok').disabled = false;
                    });
                    tr.addEventListener('dblclick', function () {
                        window.location = 'projetos?base=' + base + '&projeto=' + l.Proj_Cod;
                    });
                    linhas.appendChild(tr);
                });
                count.textContent = d.linhas.length;
                status.textContent = 'Duplo clique abre a ficha.';
            })
            .catch(function (e2) { status.textContent = e2.message; });
    });

    var bEl = document.getElementById('proj-aba-el-b'),
        bCf = document.getElementById('proj-aba-cf-b'),
        aEl = document.getElementById('proj-aba-el'),
        aCf = document.getElementById('proj-aba-cf');
    bEl.addEventListener('click', function () {
        bEl.classList.add('ativa'); bCf.classList.remove('ativa');
        aEl.hidden = false; aCf.hidden = true;
    });
    bCf.addEventListener('click', function () {
        bCf.classList.add('ativa'); bEl.classList.remove('ativa');
        aCf.hidden = false; aEl.hidden = true;
    });
})();
</script>
