<?php // /ar-transmitir — notas concluidas no aparelho (IndexedDB) aguardando envio. ?>
<style>
.atr {max-width:560px;margin:0 auto;padding:14px;
    font-family:Inter,"Segoe UI",Arial,sans-serif;color:#172b45}
.atr h1 {font-size:19px;margin:4px 0 6px;color:#1e3a5f}
.atr .voltar {display:inline-block;font-size:14px;font-weight:700;
    color:#1d4ed8;text-decoration:none;padding:6px 0}
.atr .sub {font-size:12px;color:#5d7185;margin:0 0 8px}
.atr .aviso {margin-top:10px;padding:10px 12px;background:#eff6ff;
    border:1px solid #bfdbfe;border-radius:8px;color:#1e40af;
    font-size:13px;line-height:1.5}
.atr #atr-off {margin-top:10px;padding:8px 12px;background:#fffbeb;
    border:1px solid #fde68a;border-radius:8px;color:#92400e;
    font-size:13px;font-weight:600}
.atr #atr-off[hidden] {display:none}
.atr #atr-top {display:flex;align-items:center;justify-content:space-between;
    margin-top:14px;min-height:44px}
.atr #atr-qtde {font-size:13px;font-weight:700;color:#33475c}
.atr #atr-tudo {height:44px;padding:0 18px;font-size:14px;font-weight:700;
    border-radius:8px;border:1px solid #1d4ed8;color:#fff;cursor:pointer;
    background:linear-gradient(180deg,#2563eb,#1d4ed8)}
.atr #atr-tudo[hidden] {display:none}
.atr .card {border:1px solid #fca5a5;border-radius:10px;background:#fff;
    padding:12px;margin-top:12px}
.atr .card.ok {border-color:#86efac;background:#f0fdf4}
.atr .card .t1 {font-size:15px;font-weight:700;display:flex;
    align-items:center;gap:8px}
.atr .card .t1 .ico {font-size:17px}
.atr .card.pend .t1 .ico {color:#dc2626}
.atr .card.ok .t1 .ico {color:#16a34a}
.atr .card .t2 {font-size:12px;color:#5d7185;margin-top:3px;
    word-break:break-all}
.atr .card .pbar {height:10px;background:#dbe4ee;border-radius:5px;
    overflow:hidden;margin-top:10px}
.atr .card .pbar[hidden] {display:none}
.atr .card .pfill {height:100%;width:0;background:#2563eb;
    transition:width .15s}
.atr .card .st {margin:8px 0 0;font-size:13px;font-weight:600;min-height:16px}
.atr .card .st.ok {color:#15803d}
.atr .card .st.erro {color:#b91c1c}
.atr .card .ac {display:flex;gap:8px;margin-top:10px}
.atr .card .ac button {flex:1;height:46px;font-size:14px;font-weight:700;
    border-radius:8px;border:1px solid #9db2c4;background:#eef3f8;
    color:#33475c;cursor:pointer}
.atr .card .ac button.env {background:#2563eb;border-color:#2563eb;color:#fff}
.atr .card .ac button.del {flex:0 0 58px}
.atr .card .ac button:disabled {opacity:.45}
.atr .vazio {margin-top:40px;text-align:center;color:#5d7185;font-size:14px}
</style>

<div class="atr">
<a href="<?= url('menu') ?>" class="voltar">&#8592; Voltar</a>
<h1>&#10514; Transmitir Notas</h1>
<div class="aviso">Esta tela exibe apenas os arquivos temporários que foram
digitalizados enquanto o equipamento estava sem internet.</div>
<div id="atr-off" hidden>Sem conexão — as notas ficam guardadas
neste aparelho até a internet voltar.</div>
<div id="atr-top">
    <span id="atr-qtde"></span>
    <button type="button" id="atr-tudo" hidden>&#8635; Sincronizar</button>
</div>
<div id="atr-lista"></div>
</div>

<script src="<?= url('static/js/ar_local.js') ?>"></script>
<script>
(function () {
    var lista = document.getElementById('atr-lista'),
        qtde = document.getElementById('atr-qtde'),
        btnTudo = document.getElementById('atr-tudo'),
        urlSalvar = <?= json_encode(url('ar-foto-salvar')) ?>,
        itens = [], enviando = false;

    function duasCasas(v) { return (v < 10 ? '0' : '') + v; }
    function fmtData(ts) {
        var d = new Date(ts);
        return duasCasas(d.getDate()) + '/' + duasCasas(d.getMonth() + 1)
            + ' ' + duasCasas(d.getHours()) + ':' + duasCasas(d.getMinutes());
    }
    function resumo(n) {
        var p = [];
        if ((n.fotos || []).length) {
            p.push(n.fotos.length + (n.fotos.length === 1
                ? ' foto' : ' fotos'));
        }
        if (n.pdfFile) { p.push('PDF'); }
        if ((n.boletos || []).length) { p.push(n.boletos.length + ' boleto(s)'); }
        if (n.bolPdf) { p.push('PDF de boletos'); }
        return p.join(' + ');
    }
    function pendentes() {
        return itens.filter(function (n) { return n.stt !== 'ok'; });
    }
    function desenhar() {
        lista.replaceChildren();
        var pend = pendentes();
        qtde.textContent = pend.length
            ? pend.length + (pend.length === 1
                ? ' nota pendente' : ' notas pendentes')
            : (itens.length ? '' : '');
        btnTudo.hidden = pend.length < 1;
        if (!itens.length) {
            var v = document.createElement('div');
            v.className = 'vazio';
            v.textContent = 'Nenhuma nota aguardando transmissão '
                + 'neste aparelho.';
            lista.append(v);
            return;
        }
        itens.forEach(function (n) { lista.append(card(n)); });
    }
    function card(n) {
        var c = document.createElement('div');
        c.className = 'card ' + (n.stt === 'ok' ? 'ok' : 'pend');
        c.dataset.id = n.id;
        var t1 = document.createElement('div');
        t1.className = 't1';
        var ico = document.createElement('span');
        ico.className = 'ico';
        ico.textContent = n.stt === 'ok' ? '➜' : '●';
        var ttl = document.createElement('span');
        ttl.textContent = 'Pedido ' + n.pedido + ' — '
            + (n.centroNome || n.centro);
        t1.append(ico); t1.append(ttl);
        var t2 = document.createElement('div');
        t2.className = 't2';
        t2.textContent = (n.chave ? 'Chave: ' + n.chave + ' | ' : '')
            + resumo(n) + ' | ' + fmtData(n.criadoEm);
        var pb = document.createElement('div');
        pb.className = 'pbar'; pb.hidden = true;
        var pf = document.createElement('div');
        pf.className = 'pfill'; pb.append(pf);
        var st = document.createElement('p');
        st.className = 'st' + (n.stt === 'ok' ? ' ok'
            : (n.stt === 'erro' ? ' erro' : ' erro'));
        st.textContent = n.stt === 'ok'
            ? '➜ Concluído — registro #' + (n.regId || '')
                + (n.chave ? ' | chave: ' + n.chave : '')
            : (n.stt === 'erro'
                ? '✖ Pendente — ' + (n.stMsg || 'falha na sincronização')
                : '✖ Pendente de sincronização');
        var ac = document.createElement('div');
        ac.className = 'ac';
        var be = document.createElement('button');
        be.type = 'button'; be.className = 'env';
        be.textContent = '⇪ Sincronizar';
        var bd = document.createElement('button');
        bd.type = 'button'; bd.className = 'del';
        bd.textContent = '✕';
        var ui = {pb: pb, pf: pf, st: st, be: be, bd: bd};
        if (n.stt === 'ok') {
            ac.hidden = true;
        } else {
            be.addEventListener('click', function () {
                transmitir(n, ui, false, false);
            });
            bd.addEventListener('click', function () {
                if (!confirm('Descartar esta nota do aparelho?\n'
                    + 'Pedido ' + n.pedido + ' — ' + resumo(n))) { return; }
                ARLocal.remover(n.id).then(function () {
                    itens = itens.filter(function (x) { return x.id !== n.id; });
                    desenhar();
                });
            });
        }
        ac.append(be); ac.append(bd);
        c.append(t1); c.append(t2); c.append(pb); c.append(st); c.append(ac);
        return c;
    }
    // envia uma nota; devolve Promise que resolve quando termina
    // (sucesso, confirmacao recusada ou erro — nunca rejeita)
    function transmitir(n, ui, forcar, lote) {
        return new Promise(function (res) {
            if (!navigator.onLine) {
                ui.st.className = 'st erro';
                ui.st.textContent = '✖ Pendente — sem conexão, a nota '
                    + 'fica guardada até a internet voltar.';
                n.stt = 'erro'; n.stMsg = 'sem conexão';
                res();
                return;
            }
            ui.be.disabled = true; ui.bd.disabled = true;
            ui.pb.hidden = false; ui.pf.style.width = '0%';
            ui.st.className = 'st'; ui.st.textContent = 'Sincronizando…';
            var xhr = new XMLHttpRequest();
            xhr.open('POST', urlSalvar);
            xhr.upload.onprogress = function (e) {
                if (e.lengthComputable) {
                    var p = Math.round(e.loaded / e.total * 100);
                    ui.pf.style.width = p + '%';
                    ui.st.textContent = 'Sincronizando… ' + p + '%';
                }
            };
            xhr.upload.onload = function () {
                ui.pf.style.width = '100%';
                ui.st.textContent = 'Processando no servidor…';
            };
            xhr.onload = function () {
                var j = null;
                try { j = JSON.parse(xhr.responseText); } catch (e) {}
                if (xhr.status === 200 && j && j.ok) {
                    // confirmado pelo servidor -> apaga do aparelho e
                    // marca a linha em verde (fica visivel ate sair da tela)
                    n.stt = 'ok'; n.regId = j.id;
                    ui.st.className = 'st ok';
                    ui.st.textContent = '➜ Concluído — registro #' + j.id
                        + (j.chave ? ' | chave: ' + j.chave : '');
                    ARLocal.remover(n.id).then(function () {
                        var c = lista.querySelector('[data-id="' + n.id + '"]');
                        if (c) {
                            c.classList.remove('pend');
                            c.classList.add('ok');
                            var i2 = c.querySelector('.ico');
                            if (i2) { i2.textContent = '➜'; }
                            var ac = c.querySelector('.ac');
                            if (ac) { ac.hidden = true; }
                        }
                        res();
                    });
                } else if (j && j.confirma) {
                    ui.be.disabled = false; ui.bd.disabled = false;
                    ui.st.textContent = '';
                    if (!lote && confirm(j.aviso)) {
                        transmitir(n, ui, true, lote).then(res);
                    } else {
                        n.stt = 'erro';
                        n.stMsg = lote ? 'precisa de confirmação'
                            : 'sincronização cancelada';
                        ui.st.className = 'st erro';
                        ui.st.textContent = '✖ Pendente — ' + n.stMsg
                            + (lote ? ' — sincronize esta nota '
                                + 'individualmente.' : '.');
                        res();
                    }
                } else {
                    n.stt = 'erro';
                    n.stMsg = (j && j.erro)
                        ? j.erro
                        : 'falha na sincronização (' + xhr.status + ')';
                    ui.be.disabled = false; ui.bd.disabled = false;
                    ui.st.className = 'st erro';
                    ui.st.textContent = '✖ Pendente — ' + n.stMsg;
                    res();
                }
            };
            xhr.onerror = function () {
                n.stt = 'erro'; n.stMsg = 'falha de rede';
                ui.be.disabled = false; ui.bd.disabled = false;
                ui.st.className = 'st erro';
                ui.st.textContent = '✖ Pendente — falha de rede, '
                    + 'confira a conexão e tente de novo.';
                res();
            };
            xhr.send(ARLocal.montarFd(n, forcar));
        });
    }
    // Sincronizar: envia todas as pendentes em sequencia; a que pedir
    // confirmacao de duplicidade fica pendente p/ resolver individual
    btnTudo.addEventListener('click', function () {
        if (enviando) { return; }
        var fila = pendentes();
        if (!fila.length) { return; }
        enviando = true;
        btnTudo.disabled = true;
        var i = 0;
        function prox() {
            if (i >= fila.length) {
                enviando = false;
                btnTudo.disabled = false;
                desenhar();
                return;
            }
            var n = fila[i++],
                c = lista.querySelector('[data-id="' + n.id + '"]');
            if (!c) { prox(); return; }
            var ui = {
                pb: c.querySelector('.pbar'),
                pf: c.querySelector('.pfill'),
                st: c.querySelector('.st'),
                be: c.querySelector('.env'),
                bd: c.querySelector('.del')
            };
            transmitir(n, ui, false, true).then(prox);
        }
        prox();
    });
    // aviso de offline + reabilita quando a conexao volta
    var offAviso = document.getElementById('atr-off');
    function atualizarRede() {
        offAviso.hidden = navigator.onLine;
        btnTudo.disabled = !navigator.onLine;
    }
    window.addEventListener('online', atualizarRede);
    window.addEventListener('offline', atualizarRede);
    atualizarRede();
    if (!window.ARLocal) {
        lista.textContent = 'Este navegador não tem suporte ao '
            + 'armazenamento local (IndexedDB).';
        return;
    }
    ARLocal.listar().then(function (l) {
        itens = (l || []).sort(function (a, b) {
            return a.criadoEm - b.criadoEm;
        });
        itens.forEach(function (n) { n.stt = n.stt || 'pend'; });
        desenhar();
    }).catch(function () {
        lista.textContent = 'Não consegui ler as notas guardadas '
            + 'neste aparelho.';
    });
})();
</script>
