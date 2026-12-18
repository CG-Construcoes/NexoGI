<?php // /ar-fila — fila de capturas do Registrar N.F. (msoft.AR_Temp, CGGestao) ?>
<style>
.fla .nota {font-size:12px;color:#5d7185;margin:4px 0 12px}
.fla .acoes {display:flex;gap:14px;align-items:center;margin-bottom:10px}
.fla button.imp {height:32px;padding:0 16px;font-size:13px;font-weight:700;
    border-radius:6px;border:1px solid #1d4ed8;cursor:pointer;color:#fff;
    background:linear-gradient(180deg,#2563eb,#1d4ed8)}
.fla button.imp:disabled {opacity:.45}
.fla .pbar {flex:1;max-width:340px;height:14px;background:#dbe4ee;
    border-radius:7px;overflow:hidden}
.fla .pfill {height:100%;width:0;border-radius:7px;transition:width .2s;
    background:linear-gradient(90deg,#2563eb,#1d4ed8)}
.fla .pmsg {font-size:12px;font-weight:700;color:#33475c;min-width:70px}
.fla .st-run {color:#1d4ed8;font-weight:700}
.fla .st-ok {color:#15803d;font-weight:700}
.fla .st-err {color:#b91c1c;font-weight:700}
.fla .st-naut {color:#b45309;font-weight:700}
.fla tr.div td {color:#b91c1c}
.fla tr.errdet td {background:#fdecec;color:#b91c1c;font-size:11px;
    padding:3px 10px;white-space:normal;word-break:break-word;
    border-top:none}
.fla tr.errf td {background:#fef9c3;color:#b91c1c}
.fla button.del {width:24px;height:22px;padding:0;border:1px solid #dc2626;
    border-radius:5px;background:#fff;color:#dc2626;font-weight:700;
    cursor:pointer;line-height:1}
.fla button.del:hover {background:#dc2626;color:#fff}
.fla button.reimp {width:24px;height:22px;padding:0;margin-left:6px;
    border:1px solid #1d4ed8;border-radius:5px;background:#fff;
    color:#1d4ed8;font-weight:700;cursor:pointer;line-height:1;
    vertical-align:middle}
.fla button.reimp:hover {background:#1d4ed8;color:#fff}
.fla button.xmlup {padding:1px 8px;border:1px solid #1d4ed8;
    border-radius:5px;background:#fff;color:#1d4ed8;font-size:11px;
    font-weight:700;cursor:pointer}
.fla button.xmlup:hover {background:#1d4ed8;color:#fff}
.fla button.ched {width:22px;height:20px;padding:0;margin-left:5px;
    border:1px solid #64748b;border-radius:4px;background:#fff;
    color:#33475c;font-weight:700;cursor:pointer;line-height:1;
    vertical-align:middle;font-size:11px}
.fla button.ched:hover {background:#33475c;color:#fff}
.fla .chave {font-family:monospace;font-size:11px}
.fla tbody tr[data-id] {cursor:pointer}
.fla tbody tr[data-id]:hover td {background:#eef4fc}
.fla tbody tr[data-id]:hover.errf td {background:#fef08a}
.fla tbody tr[data-id]:hover.div td {background:#fde8e8}
.fla .vazio {color:#94a3b8;text-align:center;padding:18px}
.fla .flt {display:flex;gap:14px;align-items:end;margin:0 0 8px;
    padding:6px 8px;background:#f4f7fb;border:1px solid #dbe4ee;border-radius:6px}
.fla .flt label {display:flex;flex-direction:column;gap:2px;font-size:11px;
    font-weight:700;color:#33475c}
.fla .flt input {height:24px;width:180px;padding:0 6px;font-size:12px;
    border:1px solid #a3b3c4;border-radius:4px}
.fla .flt .fcnt {font-size:11px;color:#5d7185;margin-left:auto}
</style>

<div class="fla">
<fieldset><legend>Pedidos capturados — fila de importação</legend>
<p class="nota">Cada linha é um pedido com nota fiscal registrada na tela
<strong>Registrar N.F.</strong>. <strong>Importar Dados</strong> processa a
fila sequencialmente: gera o PDF pesquisável e identifica a chave, baixa o
XML pela SEFAZ/Sefin usando os certificados digitais das empresas e grava
os dados da nota junto com as <strong>divergências Pedido × NF</strong>
(linhas divergentes ficam em vermelho).</p>

<div class="acoes">
    <a href="#" class="btn btn-secundario" id="fl-voltar"
        style="text-decoration:none;display:inline-flex;align-items:center">&#8592; Voltar</a>
    <button type="button" class="imp" id="fl-importar">&#9193; Importar Dados</button>
    <div class="pbar" id="fl-pbar" hidden><div class="pfill" id="fl-pfill"></div></div>
    <span class="pmsg" id="fl-pmsg"></span>
</div>

<div class="flt">
    <label>Fornecedor <input id="fl-f-forn" autocomplete="off"
        placeholder="parte do nome"></label>
    <label>Centro de Negócio <input id="fl-f-centro" autocomplete="off"
        placeholder="código ou nome"></label>
    <label>Núcleo <input id="fl-f-nucleo" autocomplete="off"
        placeholder="código ou nome"></label>
    <button type="button" class="btn-sec" id="fl-f-limpar">Limpar</button>
    <span class="fcnt" id="fl-f-count"></span>
</div>

<table class="tabela"><thead><tr>
    <th>#</th><th>Base</th><th>Centro de Custo</th><th>Pedido</th>
    <th>Fornecedor</th><th>Vl. Pedido</th>
    <th>Enviado em</th><th>Usuário</th><th>Chave de Acesso</th>
    <th>PDF</th><th>XML</th><th>Status</th><th></th>
</tr></thead><tbody id="fl-linhas">
<?php if (!$regs): ?>
    <tr><td colspan="13" class="vazio">Fila vazia — nenhuma captura pendente.</td></tr>
<?php endif; ?>
<?php foreach ($regs as $r):
    $importado = !empty($r['ImportadoEm']);
    $div = (int) ($r['QtdDiv'] ?? 0);
    $erro = trim((string) ($r['ErroImp'] ?? ''));
    $naut = trim((string) ($r['PedAutObs'] ?? ''));
    if ($erro !== '') {
        $st = '✖ Erro';
    } else {
        $st = $importado
            ? ($naut !== '' ? '⊘ Pedido não autorizado'
                : ($div > 0 ? '⚠ ' . $div . ' divergência(s)' : '✔ Importado'))
            : ($r['temXml'] ? 'XML disponível'
            : ($r['NF_Chave'] ? 'Chave identificada'
            : ($r['temPdf'] ? 'Aguardando importação' : 'Vazio')));
    }
    $need = $importado || $erro !== '' ? 0 : 1;
    $cls = $erro !== '' ? ' class="errf"'
        : ($importado && $div > 0 ? ' class="div"' : '');
    $stCls = $erro !== '' || ($importado && $div > 0) ? 'st st-err'
        : ($importado && $naut !== '' ? 'st st-naut' : 'st');
?>
    <tr data-id="<?= (int) $r['AR_Temp_Id'] ?>" data-need="<?= $need ?>"<?= $cls ?>
        data-forn="<?= e(mb_strtolower((string) ($r['Ped_Fornecedor'] ?? ''))) ?>"
        data-centro="<?= e(mb_strtolower(
            trim(($r['Centro_Cod'] ?? '') . ' ' . ($r['Centro_Nome'] ?? '')))) ?>"
        data-nucleo="<?= e(mb_strtolower((string) ($r['Nucleo'] ?? ''))) ?>"
        title="Clique para abrir na inclusão de AR">
        <td><?= (int) $r['AR_Temp_Id'] ?></td>
        <td><?= e($r['Base']) ?></td>
        <td><?= e($r['Centro_Cod']) ?> — <?= e($r['Centro_Nome'] ?? '') ?></td>
        <td><?= (int) $r['Pedido_CentroNumero'] ?></td>
        <td><?= e($r['Ped_Fornecedor'] ?? '—') ?></td>
        <td><?= $r['Ped_Valor'] !== null
            ? number_format((float) $r['Ped_Valor'], 2, ',', '.') : '—' ?></td>
        <td><?= e($r['CriadoEm']) ?></td>
        <td><?= e($r['Usuario'] ?? '') ?></td>
        <td class="chave"><span class="chavev"><?= e($r['NF_Chave'] ?? '—')
            ?></span><button type="button" class="ched"
            title="Digitar ou corrigir a chave de acesso">&#9998;</button></td>
        <td><?php if ($r['temPdf']): ?>
            <a href="<?= url('ar-temp-pdf') ?>?id=<?= (int) $r['AR_Temp_Id'] ?>"
               target="_blank">ver</a>
            <?php else: ?>—<?php endif; ?></td>
        <td class="xmlcel"><?= $r['temXml'] ? '&#10004;'
            : '<button type="button" class="xmlup" data-id="'
                . (int) $r['AR_Temp_Id'] . '" title="Anexar o XML baixado '
                . 'manualmente (portal da NF-e, meudanfe)">anexar</button>'
        ?></td>
        <td class="<?= $stCls ?>"><?= e($st) ?><?php if ($erro !== ''): ?>
            <button type="button" class="reimp"
                title="Tentar importar novamente">&#8635;</button>
        <?php endif; ?></td>
        <td><button type="button" class="del" data-del="<?= (int) $r['AR_Temp_Id'] ?>"
            title="Excluir este registro da fila">&#10005;</button></td>
    </tr>
<?php if ($erro !== ''): ?>
    <tr class="errdet"><td colspan="13">✖ <?= nl2br(e($erro)) ?></td></tr>
<?php endif; ?>
<?php endforeach; ?>
</tbody></table>
<input type="file" id="fl-xmlfile" accept=".xml,text/xml" hidden>
</fieldset>
</div>

<script>
(function () {
    var urlImp = <?= json_encode(url('ar-temp-importar')) ?>,
        urlXml = <?= json_encode(url('ar-temp-xml')) ?>,
        urlChave = <?= json_encode(url('ar-temp-chave')) ?>,
        urlInc = <?= json_encode(url('registro-ar-incluir')) ?>,
        btn = document.getElementById('fl-importar'),
        pbar = document.getElementById('fl-pbar'),
        pfill = document.getElementById('fl-pfill'),
        pmsg = document.getElementById('fl-pmsg'),
        ultimosErros = [],
        NCOLS = 13,
        urlDel = <?= json_encode(url('ar-temp-excluir')) ?>;

    // filtros de consulta: fornecedor / centro / nucleo (contem,
    // case-insensitive, no texto ja exibido na linha)
    var fForn = document.getElementById('fl-f-forn'),
        fCen = document.getElementById('fl-f-centro'),
        fNuc = document.getElementById('fl-f-nucleo'),
        fCount = document.getElementById('fl-f-count');
    function norm(s) { return (s || '').toLowerCase(); }
    function filtrar() {
        var a = norm(fForn.value), b = norm(fCen.value),
            c = norm(fNuc.value), vis = 0, tot = 0;
        document.querySelectorAll('#fl-linhas tr[data-id]')
            .forEach(function (tr) {
                var okF = (!a || tr.dataset.forn.indexOf(a) >= 0)
                    && (!b || tr.dataset.centro.indexOf(b) >= 0)
                    && (!c || tr.dataset.nucleo.indexOf(c) >= 0);
                tr.style.display = okF ? '' : 'none';
                var nxt = tr.nextElementSibling;
                if (nxt && nxt.className === 'errdet') {
                    nxt.style.display = okF ? '' : 'none';
                }
                tot++;
                if (okF) { vis++; }
            });
        fCount.textContent = (a || b || c)
            ? vis + ' de ' + tot + ' registro(s)' : '';
    }
    [fForn, fCen, fNuc].forEach(function (i) {
        i.addEventListener('input', filtrar);
    });
    document.getElementById('fl-f-limpar').addEventListener('click',
        function () {
            fForn.value = fCen.value = fNuc.value = '';
            filtrar();
        });

    // voltar a tela anterior; se a fila foi aberta direto, vai ao menu
    document.getElementById('fl-voltar').addEventListener('click',
        function (e) {
            e.preventDefault();
            if (document.referrer
                    && document.referrer.indexOf(location.origin) === 0) {
                history.back();
            } else {
                location.href = <?= json_encode(url('menu')) ?>;
            }
        });

    // excluir registro da fila (nota + dados importados)
    document.querySelectorAll('#fl-linhas button.del').forEach(function (b) {
        b.addEventListener('click', function () {
            var tr = b.closest('tr');
            if (!confirm('Excluir o registro #' + b.dataset.del +
                    ' (pedido ' + tr.cells[3].textContent +
                    ') da fila?\n\nA nota e os dados importados serão ' +
                    'apagados.')) { return; }
            var fd = new FormData();
            fd.append('id', b.dataset.del);
            fetch(urlDel, {method: 'POST', body: fd})
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (!j.ok) { throw new Error(j.erro || 'Falha.'); }
                    limpaDet(tr);
                    tr.remove();
                    if (!document.querySelector(
                            '#fl-linhas tr[data-id]')) {
                        location.reload();
                    }
                })
                .catch(function (e) { alert(e.message); });
        });
    });

    // anexar XML baixado manualmente (portal NF-e / meudanfe) — anexa e
    // ja reimporta o registro com ele
    var xmlFile = document.getElementById('fl-xmlfile'), xmlId = 0;
    document.querySelectorAll('#fl-linhas .xmlup').forEach(function (b) {
        b.addEventListener('click', function () {
            xmlId = b.dataset.id;
            xmlFile.value = '';
            xmlFile.click();
        });
    });
    xmlFile.addEventListener('change', function () {
        if (!xmlFile.files.length || !xmlId) { return; }
        var tr = document.querySelector(
                '#fl-linhas tr[data-id="' + xmlId + '"]'),
            st = tr && tr.querySelector('.st'),
            fd = new FormData();
        fd.append('id', xmlId);
        fd.append('xml', xmlFile.files[0]);
        if (st) { st.className = 'st st-run'; st.textContent = '⟳ Importando…'; }
        fetch(urlXml, {method: 'POST', body: fd})
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!tr) { return; }
                if (j.ok) {
                    tr.querySelector('.xmlcel').innerHTML = '&#10004;';
                }
                aplicaImport(tr, j);
            })
            .catch(function () {
                if (tr) {
                    falhaImp(tr, 'Falha de comunicação com o servidor');
                }
            });
    });

    // Linha de detalhe do erro logo abaixo da nota (ou atualiza a que ja
    // existir). Some com '✖' curto no status + detalhe na linha inteira.
    function detErro(tr, texto) {
        var nxt = tr.nextElementSibling;
        if (nxt && nxt.className === 'errdet') {
            nxt.cells[0].textContent = texto;
            return;
        }
        var trd = document.createElement('tr');
        trd.className = 'errdet';
        var td = document.createElement('td');
        td.colSpan = NCOLS;
        td.textContent = texto;
        trd.appendChild(td);
        tr.parentNode.insertBefore(trd, tr.nextSibling);
    }
    function limpaDet(tr) {
        var nxt = tr.nextElementSibling;
        if (nxt && nxt.className === 'errdet') { nxt.remove(); }
    }

    function novoReimp() {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'reimp';
        b.title = 'Tentar importar novamente';
        b.textContent = '↻';
        return b;
    }
    function falhaImp(tr, motivo) {
        tr.dataset.need = '0';
        tr.className = 'errf';
        var st = tr.querySelector('.st');
        st.className = 'st st-err';
        st.textContent = '✖ Erro ';
        st.appendChild(novoReimp());
        detErro(tr, '✖ ' + String(motivo).split(' | ').join('\n✖ '));
    }
    // aplica o resultado do pipeline (lote, anexo XML ou retry) na linha;
    // devolve 'ok' | 'div' | 'err' p/ os contadores do lote
    function aplicaImport(tr, j) {
        var st = tr.querySelector('.st');
        if (!j.ok) {
            falhaImp(tr, j.erro || 'Falha na importação');
            return 'err';
        }
        tr.dataset.need = '0';
        tr.className = '';
        limpaDet(tr);
        if (j.chave) { tr.querySelector('.chavev').textContent = j.chave; }
        if (j.forn) { tr.cells[4].textContent = j.forn; }
        if (j.vlr !== null && j.vlr !== undefined) {
            tr.cells[5].textContent = Number(j.vlr).toLocaleString('pt-BR',
                {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        if (j.pedAut === false) {
            st.className = 'st st-naut';
            st.textContent = '⊘ Pedido não autorizado'
                + (j.div ? ' · ' + j.div + ' div.' : '');
            return 'ok';
        }
        if (j.div > 0) {
            tr.className = 'div';
            st.className = 'st st-err';
            st.textContent = '⚠ ' + j.div + ' divergência(s)';
            return 'div';
        }
        st.className = 'st st-ok';
        st.textContent = '✔ Importado';
        return 'ok';
    }
    // digitacao da chave na fila: mesma validacao do leitor (44 com
    // mes/modelo/DV; 50 para NFS-e) antes de gravar no registro
    function chaveDigOk(d) {
        if (d.length === 50) { return true; }
        if (d.length !== 44) { return false; }
        var mm = parseInt(d.substr(4, 2), 10);
        if (mm < 1 || mm > 12) { return false; }
        var mod = d.substr(20, 2);
        if (mod !== '55' && mod !== '65') { return false; }
        var soma = 0, peso = 2, i;
        for (i = 42; i >= 0; i--) {
            soma += parseInt(d[i], 10) * peso;
            peso = peso === 9 ? 2 : peso + 1;
        }
        var dv = 11 - (soma % 11);
        if (dv >= 10) { dv = 0; }
        return dv === parseInt(d[43], 10);
    }

    // acoes por linha delegadas no tbody (cobre botoes criados
    // dinamicamente apos uma falha no lote):
    //   ↻ retry — reimporta o registro
    //   ✎ chave — digita/corrige a chave manualmente
    document.getElementById('fl-linhas').addEventListener('click',
        function (e) {
            // clique na nota (fora de botoes/links): abre a tela de
            // inclusao de AR ja preenchida com este registro
            var trNav = e.target.closest('tr[data-id]');
            if (trNav && !e.target.closest('button,a,input,select')) {
                location.href = urlInc + '?temp=' + trNav.dataset.id;
                return;
            }
            var bc = e.target.closest('.ched');
            if (bc) {
                var trc = bc.closest('tr'),
                    atual = trc.querySelector('.chavev').textContent.trim(),
                    t = prompt('Digite a chave de acesso da nota fiscal '
                        + '(44 dígitos — NF-e, ou 50 — NFS-e):',
                        atual === '—' ? '' : atual);
                if (t === null) { return; }
                var d = t.replace(/\D/g, '');
                if (!chaveDigOk(d)) {
                    alert('Chave inválida — confira os dígitos '
                        + '(mês, modelo 55/65 e dígito verificador).');
                    return;
                }
                var fdc = new FormData();
                fdc.append('id', trc.dataset.id);
                fdc.append('chave', d);
                fetch(urlChave, {method: 'POST', body: fdc})
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        if (!j.ok) {
                            alert(j.erro || 'Falha ao gravar a chave.');
                            return;
                        }
                        trc.querySelector('.chavev').textContent = j.chave;
                        // chave corrigida: limpa o estado de erro — a
                        // linha volta para o lote (ou o retry ↻)
                        trc.dataset.need = '1';
                        trc.className = '';
                        limpaDet(trc);
                        var stc = trc.querySelector('.st');
                        stc.className = 'st';
                        stc.textContent = 'Chave identificada';
                    })
                    .catch(function () {
                        alert('Falha de comunicação com o servidor.');
                    });
                return;
            }
            var b = e.target.closest('.reimp');
            if (!b) { return; }
            var tr = b.closest('tr'),
                st = tr.querySelector('.st'),
                fd = new FormData();
            st.className = 'st st-run';
            st.textContent = '⟳ Importando…';
            limpaDet(tr);
            fd.append('id', tr.dataset.id);
            fetch(urlImp, {method: 'POST', body: fd})
                .then(function (r) { return r.json(); })
                .then(function (j) { aplicaImport(tr, j); })
                .catch(function () {
                    falhaImp(tr, 'Falha de comunicação com o servidor');
                });
        });

    btn.addEventListener('click', function () {
        var linhas = Array.prototype.slice.call(
            document.querySelectorAll('#fl-linhas tr[data-need="1"]'));
        if (!linhas.length) {
            pmsg.textContent = 'Nada a processar.';
            return;
        }
        btn.disabled = true;
        pbar.hidden = false;
        ultimosErros = [];
        var i = 0, ok = 0, dv = 0, err = 0, creep = null;
        // avanco continuo dentro da fatia de cada item (100/N da barra):
        // enquanto o servidor processa (SEFAZ/OCR demoram), a barra vai
        // enchendo devagar ate ~95% da fatia; no fim da chamada fecha 100%
        function inicioFatia() {
            var ini = (i - 1) / linhas.length * 100,
                alvo = i / linhas.length * 100 * 0.97;
            pfill.style.width = ini + '%';
            creep = setInterval(function () {
                var w = parseFloat(pfill.style.width) || 0;
                if (w < alvo) {
                    pfill.style.width =
                        Math.min(alvo, w + (alvo - w) * 0.03 + 0.1) + '%';
                }
            }, 150);
        }
        function fimFatia() {
            if (creep) { clearInterval(creep); creep = null; }
            pfill.style.width = i / linhas.length * 100 + '%';
        }
        function proxima() {
            if (i >= linhas.length) {
                fimFatia();
                pmsg.textContent = 'Concluído: ' + ok + ' importado(s)' +
                    (dv ? ', ' + dv + ' com divergência' : '') +
                    (err ? ', ' + err + ' com erro' : '') + '.';
                btn.disabled = false;
                if (ultimosErros.length) {
                    var resumo = ultimosErros.map(function (e) {
                        return '• Pedido ' + e.pedido + ' (' + e.centro +
                            ') — ' + e.motivo;
                    }).join('\n');
                    alert(ultimosErros.length +
                        ' nota(s) fiscal(is) não puderam ser importadas:\n\n' +
                        resumo + '\n\nElas ficam marcadas em amarelo na ' +
                        'lista e não serão importadas de novo.');
                }
                return;
            }
            var tr = linhas[i++],
                st = tr.querySelector('.st');
            st.className = 'st st-run';
            st.textContent = '⟳ Importando…';
            limpaDet(tr);
            inicioFatia();
            pmsg.textContent = i + ' de ' + linhas.length;
            var fd = new FormData();
            fd.append('id', tr.dataset.id);
            fetch(urlImp, {method: 'POST', body: fd})
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    var r = aplicaImport(tr, j);
                    if (r !== 'err') { ok++; }
                    if (r === 'div') { dv++; }
                    if (r === 'err') {
                        err++;
                        ultimosErros.push({id: tr.dataset.id,
                            base: tr.cells[1].textContent,
                            centro: tr.cells[2].textContent,
                            pedido: tr.cells[3].textContent,
                            motivo: j.erro || 'Falha na importação'});
                    }
                })
                .catch(function () {
                    falhaImp(tr, 'Falha de comunicação com o servidor');
                    err++;
                    ultimosErros.push({id: tr.dataset.id,
                        base: tr.cells[1].textContent,
                        centro: tr.cells[2].textContent,
                        pedido: tr.cells[3].textContent,
                        motivo: 'Falha de comunicação com o servidor'});
                })
                .finally(function () { fimFatia(); proxima(); });
        }
        proxima();
    });
})();
</script>
