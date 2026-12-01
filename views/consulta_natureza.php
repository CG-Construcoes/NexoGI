<?php
/**
 * Subconsulta padrao: Natureza da Operacao (Natureza_Fiscal).
 * Depende dos estilos .ccm definidos em views/consulta_ccusto.php.
 * Incluir 1x na pagina: require ROOT . '/views/consulta_natureza.php';
 * Uso:  nfAbrir({base:'CONV'|'MGA'|'TODAS', ctx:'ar'|'',
 *               es:'E'|'S', origem:'1'|'2'|'3'|'', opcoes:'%SM/%',
 *               onSelect:function(row){ ... }});
 * row: {codigo, titulo, origem, es, base}
 */
?>
<dialog id="nfm-dlg" class="ccm" aria-labelledby="nfm-titulo">
<h2 class="ccm-h2" id="nfm-titulo">Naturezas de Operações Fiscais</h2>
<div class="ccm-body">
<div id="nfm-faixa" style="margin:-4px 0 8px;padding:5px 10px;background:#1b7f8a;
    color:#fff;font-size:12px;font-weight:700;letter-spacing:.4px;border-radius:4px;
    text-align:center"></div>
<form id="nfm-form">
    <input type="hidden" name="es">
    <input type="hidden" name="opcoes">
    <div class="row">
        <label class="w2">Origem<select name="origem">
            <option value="" selected>Todas</option>
            <option value="1">Dentro do Estado</option>
            <option value="2">Fora do Estado</option>
            <option value="3">Exterior</option></select></label>
        <label class="w1">Código<input name="codigo" autocomplete="off"></label>
        <label class="grow2 grow">Natureza da Operação<input name="nome" autocomplete="off"></label>
        <button type="submit" class="ccm-exec">Executar</button>
    </div>
</form>
<div class="ccm-grid"><table class="tabela"><thead><tr>
    <th>Código</th><th>Natureza de Operação</th><th>Origem</th><th>Base</th>
</tr></thead><tbody id="nfm-linhas"></tbody></table></div>
<p class="ccm-status" id="nfm-status"></p>
</div>
<div class="ccm-actions">
    <button type="button" class="ccm-ok" id="nfm-ok" disabled>Confirmar</button>
    <button type="button" class="ccm-cancel" id="nfm-cancel">Cancelar</button>
</div>
</dialog>
<script>
(function () {
    var dlg = document.getElementById('nfm-dlg'),
        form = document.getElementById('nfm-form'),
        linhas = document.getElementById('nfm-linhas'),
        status = document.getElementById('nfm-status'),
        faixa = document.getElementById('nfm-faixa'),
        ok = document.getElementById('nfm-ok'),
        cancel = document.getElementById('nfm-cancel'),
        selecionado = null, opts = {}, req = null;
    var URL = <?= json_encode(url('consulta-natureza'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var ORIGENS = {'1': 'DENTRO DO ESTADO', '2': 'FORA DO ESTADO', '3': 'EXTERIOR'};
    function tituloFaixa() {
        var lado = (form.elements.es.value || 'E') === 'E' ? 'ENTRADAS' : 'SAÍDAS',
            o = form.elements.origem.value;
        return o === '' ? lado : lado + ' COM ORIGEM ' + ORIGENS[o];
    }
    function marcar(tr, row) {
        linhas.querySelectorAll('.ccm-sel').forEach(function (o) { o.classList.remove('ccm-sel'); });
        tr.classList.add('ccm-sel');
        selecionado = row;
        ok.disabled = false;
    }
    form.elements.origem.addEventListener('change', function () {
        faixa.textContent = tituloFaixa();
    });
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
                    [r.Nop_Cod, r.Nop_Titulo, ORIGENS[r.Nop_Origem] || r.Nop_Origem,
                     r.base
                    ].forEach(function (v) {
                        var td = document.createElement('td');
                        td.textContent = v || '';
                        tr.append(td);
                    });
                    var row = {codigo: (r.Nop_Cod || '').trim(),
                        titulo: r.Nop_Titulo, origem: r.Nop_Origem,
                        es: r.Nop_ES, base: r.base};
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
    window.nfAbrir = function (o) {
        opts = o || {};
        selecionado = null;
        ok.disabled = true;
        linhas.replaceChildren();
        form.reset();
        form.elements.es.value = opts.es || 'E';
        form.elements.opcoes.value = opts.opcoes || '%SM/%';
        form.elements.origem.value = opts.origem || '';
        faixa.textContent = tituloFaixa();
        status.textContent = 'Informe os filtros e clique em Executar.';
        dlg.showModal();
    };
})();
</script>
