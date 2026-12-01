<?php
/**
 * Subconsulta padrao: Fornecedor ("Consulta Credores" do legado).
 * Incluir 1x na pagina: require ROOT . '/views/consulta_fornecedor.php';
 * Uso:  foAbrir({base:'CONV'|'MGA'|'TODAS', ctx:'ar'|'',
 *               onSelect:function(row){ ... }});
 * row: {codigo, razao, fantasia, cpfcnpj, inscricao, especie,
 *       especificidade, pais, uf, municipio, base}
 */
?>
<dialog id="fom-dlg" class="ccm" aria-labelledby="fom-titulo">
<h2 class="ccm-h2" id="fom-titulo">Consulta Credores</h2>
<div class="ccm-body">
<form id="fom-form">
    <div class="row">
        <label class="w1">Código<input name="codigo" autocomplete="off"></label>
        <label class="grow2 grow">Razão Social<input name="razao" autocomplete="off"></label>
        <label class="w2">Espécie de Credor<select name="especie"><option value=""></option></select></label>
        <label class="w1">CPF/CNPJ<input name="cpfcnpj" autocomplete="off"></label>
    </div>
    <div class="row">
        <label class="grow2 grow">Nome Fantasia<input name="fantasia" autocomplete="off"></label>
        <label class="w1">Inscrição Estadual<input name="inscricao" autocomplete="off"></label>
        <span style="margin-left:auto"></span>
        <button type="submit" class="ccm-exec">Executar</button>
    </div>
</form>
<div class="ccm-grid"><table class="tabela"><thead><tr>
    <th>Código</th><th>Razão Social</th><th>Especificidade</th><th>País</th>
    <th>UF</th><th>CNPJ/CPF</th><th>Inscrição Estadual</th><th>Espécie de Credor</th>
    <th>Nome Fantasia</th><th>Município</th><th>Base</th>
</tr></thead><tbody id="fom-linhas"></tbody></table></div>
<p class="ccm-status" id="fom-status"></p>
</div>
<div class="ccm-actions">
    <button type="button" class="ccm-ok" id="fom-ok" disabled>Confirmar</button>
    <button type="button" class="ccm-cancel" id="fom-cancel">Cancelar</button>
</div>
</dialog>
<script>
(function () {
    var dlg = document.getElementById('fom-dlg'),
        form = document.getElementById('fom-form'),
        linhas = document.getElementById('fom-linhas'),
        status = document.getElementById('fom-status'),
        ok = document.getElementById('fom-ok'),
        cancel = document.getElementById('fom-cancel'),
        selecionado = null, opts = {}, combos = {}, req = null;
    var URL = <?= json_encode(url('consulta-fornecedor'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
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
        var sel = form.elements.especie;
        sel.options.length = 1;
        var vistos = {};
        Object.keys(op).forEach(function (b) {
            (op[b].especies || []).forEach(function (o) {
                if (vistos[o.cod]) { return; }
                vistos[o.cod] = 1;
                var op2 = document.createElement('option');
                op2.value = o.cod;
                op2.textContent = o.cod + ' - ' + o.nome;
                sel.appendChild(op2);
            });
        });
    }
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
                    [r.Cre_Cod, r.Cre_RazSoc, r.Especificidade, r.Pais_Cod,
                     r.UF_Sigla, r.Cre_CGCCPF, r.Cre_InscricaoEstadual,
                     r.Esp_Titulo, r.Cre_Fantasia, r.Municipio_Cod, r.base
                    ].forEach(function (v) {
                        var td = document.createElement('td');
                        td.textContent = v || '';
                        tr.append(td);
                    });
                    var row = {codigo: (r.Cre_Cod || '').trim(),
                        razao: r.Cre_RazSoc, fantasia: r.Cre_Fantasia,
                        cpfcnpj: r.Cre_CGCCPF, inscricao: r.Cre_InscricaoEstadual,
                        especie: r.Esp_Titulo, especificidade: r.Especificidade,
                        pais: r.Pais_Cod, uf: r.UF_Sigla,
                        municipio: r.Municipio_Cod, base: r.base};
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
    window.foAbrir = function (o) {
        opts = o || {};
        selecionado = null;
        ok.disabled = true;
        linhas.replaceChildren();
        status.textContent = 'Carregando filtros...';
        form.reset();
        dlg.showModal();
        carregarCombos()
            .then(function () { status.textContent = 'Informe os filtros e clique em Executar.'; })
            .catch(function (e) { status.textContent = e.message; });
    };
})();
</script>
