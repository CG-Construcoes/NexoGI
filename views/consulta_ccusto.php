<?php
/**
 * Subconsulta padrao: Centro de Custo / Centro de Negocio.
 * Incluir 1x na pagina: require ROOT . '/views/consulta_ccusto.php';
 * Uso:  ccAbrir({base:'CONV'|'MGA'|'TODAS', ctx:'ar'|'',
 *               onSelect:function(row){ ... }});
 * row: {codigo, nome, especie, finalidade, empresa, filial, nucleo,
 *       cgc, scp, classe, grupo, base}
 */
?>
<style>
.ccm {width:min(1600px,96vw);max-height:94vh;margin:auto;padding:0;
    border:1px solid #aebed0;border-radius:9px;background:#fff;color:#172b45;
    box-shadow:0 24px 80px #071a3366;overflow:hidden}
.ccm[open] {display:flex;flex-direction:column}
.ccm::backdrop {background:rgba(8,24,44,.48);backdrop-filter:blur(2px)}
.ccm-h2 {margin:0;padding:12px 18px;background:#5588bc;color:#fff;font-size:16px;
    border-radius:8px 8px 0 0;flex:0 0 auto}
.ccm-body {padding:12px 16px;display:flex;flex-direction:column;flex:1;min-height:0}
.ccm .row {display:flex;gap:8px;flex-wrap:wrap;align-items:end;margin-bottom:8px}
.ccm label {display:flex;flex-direction:column;gap:3px;font-size:9.5px;font-weight:600;
    text-transform:uppercase;letter-spacing:.3px;color:#33475c;min-width:0}
.ccm input,.ccm select {box-sizing:border-box;height:26px;font-size:11.5px;padding:3px 6px;
    border:1px solid #a3b3c4;border-radius:4px;background:#fff;color:#172b45}
.ccm .grow {flex:1;min-width:140px}
.ccm .w1 {width:130px;flex:0 0 130px}
.ccm .w2 {width:200px;flex:0 0 200px}
.ccm .chk {flex-direction:row;align-items:center;gap:5px;font-size:11px;
    text-transform:none;color:#172b45;padding-bottom:4px}
.ccm .chk input {width:auto;height:auto}
.ccm-exec {min-width:95px;height:28px;border:1px solid #1d4ed8;border-radius:6px;
    background:linear-gradient(180deg,#2563eb,#1d4ed8);color:#fff;font-size:12px;
    font-weight:600;cursor:pointer}
.ccm-grid {border:1px solid #a8bdd0;border-radius:5px;overflow:auto;
    flex:1;min-height:140px}
.ccm .tabela {margin:0;font-size:11.5px;white-space:nowrap;min-width:100%;width:max-content}
.ccm .tabela th {position:sticky;top:0;z-index:1;background:#e2eaf2;
    border-bottom:1px solid #a8bdd0}
.ccm .tabela td {border-bottom:1px solid #c4d0dc}
.ccm .tabela td,.ccm .tabela th {padding:5px 8px}
.ccm .tabela tbody tr {cursor:pointer}
.ccm .tabela tbody tr:hover td {background:#eef6ff}
.ccm .ccm-sel td {background:#dceeff!important}
.ccm-status {font-size:11px;color:#33475c;margin:6px 0 0;flex:0 0 auto}
.ccm-actions {display:flex;justify-content:flex-end;gap:8px;
    padding:10px 16px;border-top:1px solid #b9c8d6}
.ccm-actions button {min-width:90px;height:28px;border-radius:6px;font-size:12px;
    font-weight:600;cursor:pointer}
.ccm-ok {border:1px solid #397c80;background:linear-gradient(180deg,#43939a,#397c80);color:#fff}
.ccm-ok:disabled {opacity:.45;cursor:not-allowed}
.ccm-cancel {border:1px solid #9db2c4;background:#eef3f8;color:#33475c}
/* lupa dentro do campo (padrao das subconsultas) */
.ccm .lup-wrap {position:relative;display:block}
.ccm .lup-wrap input {width:100%;padding-right:26px}
.ccm .lup-wrap button {position:absolute;right:2px;top:50%;transform:translateY(-50%);
    width:22px;height:22px;padding:3px;border:0;background:transparent;
    cursor:pointer;color:inherit}
</style>
<dialog id="ccm-dlg" class="ccm" aria-labelledby="ccm-titulo">
<h2 class="ccm-h2" id="ccm-titulo">Consulta ao Centro de Custo ou Centro de Negócio</h2>
<div class="ccm-body">
<form id="ccm-form">
    <div class="row">
        <label class="w2">Empresa<select name="empresa"><option value=""></option></select></label>
        <label class="w2">Filial<select name="filial"><option value=""></option></select></label>
        <label class="grow">Grupo de Núcleo<select name="gnucleo"><option value=""></option></select></label>
        <label class="grow">Núcleo<select name="nucleo"><option value=""></option></select></label>
    </div>
    <div class="row">
        <label class="w1">Centro de Negócio<input name="codigo" autocomplete="off"></label>
        <label class="grow2 grow">Nome<input name="nome" autocomplete="off"></label>
        <label class="grow">Espécie<select name="especie"><option value=""></option></select></label>
        <label class="grow">Classe<select name="classe"><option value=""></option></select></label>
        <label class="grow">Grupo<select name="grupo"><option value=""></option></select></label>
    </div>
    <div class="row">
        <label class="chk"><input type="checkbox" name="exceto">Exceto Filtros</label>
        <label class="w1">Inativos<select name="inativos">
            <option value="nao" selected>Não</option><option value="sim">Sim</option></select></label>
        <label class="w1">Agrupar<select name="agrupar">
            <option value="" selected>Não Agrupar</option>
            <option value="empresa">Empresa</option>
            <option value="nucleo">Núcleo</option></select></label>
        <span style="margin-left:auto"></span>
        <button type="submit" class="ccm-exec">Executar</button>
    </div>
</form>
<div class="ccm-grid"><table class="tabela"><thead><tr>
    <th>Código</th><th>Nome</th><th>Espécie</th><th>Finalidade</th>
    <th>Empresa</th><th>Filial</th><th>Núcleo</th><th>CNPJ Filial</th>
    <th>SCP</th><th>Classe</th><th>Grupo</th><th>Base</th>
</tr></thead><tbody id="ccm-linhas"></tbody></table></div>
<p class="ccm-status" id="ccm-status"></p>
</div>
<div class="ccm-actions">
    <button type="button" class="ccm-ok" id="ccm-ok" disabled>Confirmar</button>
    <button type="button" class="ccm-cancel" id="ccm-cancel">Cancelar</button>
</div>
</dialog>
<script>
(function () {
    var dlg = document.getElementById('ccm-dlg'),
        form = document.getElementById('ccm-form'),
        linhas = document.getElementById('ccm-linhas'),
        status = document.getElementById('ccm-status'),
        ok = document.getElementById('ccm-ok'),
        cancel = document.getElementById('ccm-cancel'),
        selecionado = null, opts = {}, combos = {}, req = null;
    var URL = <?= json_encode(url('consulta-ccusto'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    function carregarCombos() {
        var chave = (opts.ctx || '') + '|' + (opts.base || 'CONV');
        if (combos[chave]) { preencherCombos(combos[chave]); return Promise.resolve(); }
        return fetch(URL + '?opcoes=1&base=' + encodeURIComponent(opts.base || 'CONV')
                + '&ctx=' + encodeURIComponent(opts.ctx || ''))
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) { throw new Error(j.erro || 'erro'); }
                combos[chave] = j.opcoes;
                preencherCombos(j.opcoes);
            });
    }
    function preencherCombos(op) {
        // base unica: usa direto; TODAS: mescla as listas das duas bases
        var bases = Object.keys(op), m = {};
        ['empresas','filiais','gnucleos','nucleos','especies','classes','grupos']
            .forEach(function (k) {
                m[k] = {};
                bases.forEach(function (b) {
                    (op[b][k] || []).forEach(function (o) {
                        var ch = (o.emp || '') + '|' + o.cod + '|' + (o.gnn || '') + '|' + (o.classe || '');
                        m[k][ch] = o;
                    });
                });
            });
        fill('empresa', m.empresas);
        fill('filial', m.filiais, function (o) { return o.emp; });
        fill('gnucleo', m.gnucleos);
        fill('nucleo', m.nucleos, function (o) { return o.gnn; });
        fill('especie', m.especies);
        fill('classe', m.classes);
        fill('grupo', m.grupos, function (o) { return o.classe; });
    }
    function fill(nome, mapa, dataAttr) {
        var sel = form.elements[nome];
        sel.options.length = 1;
        Object.keys(mapa).forEach(function (ch) {
            var o = mapa[ch], op = document.createElement('option');
            op.value = o.cod;
            op.textContent = o.cod + ' - ' + o.nome;
            if (dataAttr) { op.dataset.rel = dataAttr(o) || ''; }
            sel.appendChild(op);
        });
    }
    // combos dependentes: filial x empresa, nucleo x grupo, grupo x classe
    function filtra(filho, pai) {
        var sel = form.elements[filho], v = form.elements[pai].value;
        Array.prototype.forEach.call(sel.options, function (o, i) {
            if (i === 0) { return; }
            o.hidden = v !== '' && (o.dataset.rel || '') !== v;
        });
        if (sel.selectedOptions.length && sel.selectedOptions[0].hidden) { sel.value = ''; }
    }
    form.elements.empresa.addEventListener('change', function () { filtra('filial', 'empresa'); });
    form.elements.gnucleo.addEventListener('change', function () { filtra('nucleo', 'gnucleo'); });
    form.elements.classe.addEventListener('change', function () { filtra('grupo', 'classe'); });
    function marcar(tr, row) {
        linhas.querySelectorAll('.ccm-sel').forEach(function (o) { o.classList.remove('ccm-sel'); });
        tr.classList.add('ccm-sel');
        selecionado = row;
        ok.disabled = false;
    }
    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        if (req) { req.abort(); }
        req = new AbortController();
        linhas.replaceChildren();
        selecionado = null;
        ok.disabled = true;
        status.textContent = 'Consultando...';
        var p = new URLSearchParams(new FormData(form));
        p.set('base', opts.base || 'CONV');
        p.set('ctx', opts.ctx || '');
        fetch(URL + '?' + p, {signal: req.signal})
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) { throw new Error(j.erro || 'erro'); }
                j.linhas.forEach(function (r) {
                    var tr = document.createElement('tr');
                    [r.Centro_CodC, r.Centro_Nome, r.EspCentro_Titulo,
                     r.Centro_Finalidade, r.Empresa_Nome, r.Filial_Nome,
                     r.Nucleo_Nome, r.Filial_CGC, r.SCP,
                     r.ClasseCentro_Titulo, r.GrupoCentro_Titulo, r.base
                    ].forEach(function (v) {
                        var td = document.createElement('td');
                        td.textContent = v || '';
                        tr.append(td);
                    });
                    var row = {codigo: (r.Centro_CodC || '').trim(),
                        nome: r.Centro_Nome, especie: r.EspCentro_Titulo,
                        finalidade: r.Centro_Finalidade, empresa: r.Empresa_Nome,
                        filial: r.Filial_Nome, nucleo: r.Nucleo_Nome,
                        cgc: r.Filial_CGC, scp: r.SCP,
                        classe: r.ClasseCentro_Titulo, grupo: r.GrupoCentro_Titulo,
                        inativo: r.Centro_Inativo, base: r.base};
                    tr.addEventListener('click', function () { marcar(tr, row); });
                    tr.addEventListener('dblclick', function () {
                        marcar(tr, row);
                        confirmar();
                    });
                    linhas.append(tr);
                });
                status.textContent = j.linhas.length + ' registros'
                    + (j.linhas.length >= 300 ? ' (limite — refine os filtros)' : '');
            })
            .catch(function (e) {
                if (e.name !== 'AbortError') { status.textContent = e.message; }
            });
    });
    function confirmar() {
        if (!selecionado) { return; }
        dlg.close();
        if (opts.onSelect) { opts.onSelect(selecionado); }
    }
    ok.addEventListener('click', confirmar);
    cancel.addEventListener('click', function () { dlg.close(); });
    // API publica
    window.ccAbrir = function (o) {
        opts = o || {};
        selecionado = null;
        ok.disabled = true;
        linhas.replaceChildren();
        status.textContent = 'Carregando filtros...';
        form.reset();
        form.elements.inativos.value = 'nao';
        dlg.showModal();
        carregarCombos()
            .then(function () { status.textContent = 'Informe os filtros e clique em Executar.'; })
            .catch(function (e) { status.textContent = e.message; });
    };
})();
</script>
