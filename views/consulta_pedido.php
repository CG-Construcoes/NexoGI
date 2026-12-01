<?php
/**
 * Subconsulta padrao: Pedidos (pedidos_query).
 * Depende dos estilos .ccm definidos em views/consulta_ccusto.php.
 * Incluir 1x na pagina: require ROOT . '/views/consulta_pedido.php';
 * Uso:  peAbrir({base:'CONV'|'MGA'|'TODAS', ctx:'ar'|'',
 *               onSelect:function(row){ ... }});
 * row: {numero, numeroCentro, data, fornecedor, creCod, centro, nucleo,
 *       total, autorizado, base}
 */
?>
<dialog id="pem-dlg" class="ccm" aria-labelledby="pem-titulo">
<h2 class="ccm-h2" id="pem-titulo">Consulta Pedidos</h2>
<div class="ccm-body">
<form id="pem-form">
    <div class="row">
        <label class="w1">Nº Pedido<input name="pedido" autocomplete="off"></label>
        <label class="grow2 grow">Fornecedor<span class="lup-wrap"><input name="fornecedor"
            autocomplete="off"><button type="button" id="pem-fo"
            title="Consultar Fornecedor" aria-label="Consultar Fornecedor"><svg
            width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" aria-hidden="true"><circle
            cx="10" cy="10" r="6"></circle><path d="m15 15 5 5"></path></svg></button></span></label>
        <label class="grow">Centro de Negócio<span class="lup-wrap"><input name="centro"
            autocomplete="off"><button type="button" id="pem-cc"
            title="Consultar Centro de Negócio" aria-label="Consultar Centro de Negócio"><svg
            width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" aria-hidden="true"><circle
            cx="10" cy="10" r="6"></circle><path d="m15 15 5 5"></path></svg></button></span></label>
        <label class="w1">Núcleo<input name="nucleo" autocomplete="off"></label>
    </div>
    <div class="row">
        <label class="w1">De<input type="date" name="data_ini"></label>
        <label class="w1">Até<input type="date" name="data_fim"></label>
        <label class="w2">Situação<select name="situacao">
            <option value="" selected>Todos</option>
            <option value="aut">Autorizados</option>
            <option value="naut">Não Autorizados</option></select></label>
        <span style="margin-left:auto"></span>
        <button type="submit" class="ccm-exec">Executar</button>
    </div>
</form>
<div class="ccm-grid"><table class="tabela"><thead><tr>
    <th>Nº Pedido</th><th>Nº Centro</th><th>Data</th><th>Fornecedor</th>
    <th>Centro de Negócio</th><th>Núcleo</th><th>Total</th>
    <th>Situação</th><th>Base</th>
</tr></thead><tbody id="pem-linhas"></tbody></table></div>
<p class="ccm-status" id="pem-status"></p>
</div>
<div class="ccm-actions">
    <button type="button" class="ccm-ok" id="pem-ok" disabled>Confirmar</button>
    <button type="button" class="ccm-cancel" id="pem-cancel">Cancelar</button>
</div>
</dialog>
<script>
(function () {
    var dlg = document.getElementById('pem-dlg'),
        form = document.getElementById('pem-form'),
        linhas = document.getElementById('pem-linhas'),
        status = document.getElementById('pem-status'),
        ok = document.getElementById('pem-ok'),
        cancel = document.getElementById('pem-cancel'),
        selecionado = null, opts = {}, req = null;
    var URL = <?= json_encode(url('consulta-pedido'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var fData = function (s) {
        if (!s) { return ''; }
        var d = (s.date || s).substring(0, 10).split('-');
        return d.length === 3 ? d[2] + '/' + d[1] + '/' + d[0] : s;
    };
    var fNum = function (v) {
        return Number(v || 0).toLocaleString('pt-BR',
            {minimumFractionDigits: 2, maximumFractionDigits: 2});
    };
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
        if (opts.pendentes) { p.set('pendentes', '1'); }
        fetch(URL + '?' + p, {signal: req.signal})
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) { throw new Error(j.erro || 'erro'); }
                j.linhas.forEach(function (r) {
                    var tr = document.createElement('tr');
                    [opts.centroNum ? r.Pedido_CentroNumero : r.Pedido_Numero,
                     opts.centroNum ? r.Pedido_Numero : r.Pedido_CentroNumero,
                     fData(r.Pedido_Data),
                     r.Fornecedor, r.Centro,
                     (r.Nucleo_Cod || '') + (r.Nucleo_Nome ? ' ' + r.Nucleo_Nome : ''),
                     fNum(r.Total_Pedido),
                     r.Instrucao_Data ? 'Autorizado' : 'Não autorizado',
                     r.Base
                    ].forEach(function (v, ix) {
                        var td = document.createElement('td');
                        if (ix === 6) { td.className = 'col-valor'; }
                        td.textContent = v == null ? '' : v;
                        tr.append(td);
                    });
                    var row = {numero: opts.centroNum
                            ? (r.Pedido_CentroNumero || '')
                            : r.Pedido_Numero,
                        numeroCentro: r.Pedido_CentroNumero,
                        data: r.Pedido_Data, fornecedor: r.Fornecedor,
                        creCod: (r.Cre_Cod || '').trim(),
                        centro: r.Centro, nucleo: r.Nucleo_Nome,
                        total: r.Total_Pedido,
                        autorizado: !!r.Instrucao_Data, base: r.Base};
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
    // lupas: abrem as subconsultas padrao quando a pagina as inclui
    document.getElementById('pem-fo').addEventListener('click', function () {
        if (typeof foAbrir !== 'function') { return; }
        foAbrir({
            base: opts.base || 'CONV', ctx: opts.ctx || '',
            onSelect: function (row) {
                form.elements.fornecedor.value = row.codigo;
            }
        });
    });
    document.getElementById('pem-cc').addEventListener('click', function () {
        if (typeof ccAbrir !== 'function') { return; }
        ccAbrir({
            base: opts.base || 'CONV', ctx: opts.ctx || '',
            onSelect: function (row) {
                form.elements.centro.value = row.nome || row.codigo;
            }
        });
    });
    // API publica
    window.peAbrir = function (o) {
        opts = o || {};
        selecionado = null;
        ok.disabled = true;
        linhas.replaceChildren();
        form.reset();
        status.textContent = 'Informe os filtros e clique em Executar.';
        dlg.showModal();
        if (opts.centro) {
            form.elements.centro.value = opts.centro;
            form.requestSubmit();
        }
    };
})();
</script>
