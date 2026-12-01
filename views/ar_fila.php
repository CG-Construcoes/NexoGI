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
.fla tr.div td {color:#b91c1c}
.fla tr.errdet td {background:#fdecec;color:#b91c1c;font-size:11px;
    padding:3px 10px;white-space:normal;word-break:break-word;
    border-top:none}
.fla tr.errf td {background:#fef9c3;color:#b91c1c}
.fla button.del {width:24px;height:22px;padding:0;border:1px solid #dc2626;
    border-radius:5px;background:#fff;color:#dc2626;font-weight:700;
    cursor:pointer;line-height:1}
.fla button.del:hover {background:#dc2626;color:#fff}
.fla .chave {font-family:monospace;font-size:11px}
.fla .vazio {color:#94a3b8;text-align:center;padding:18px}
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
    <button type="button" class="imp" id="fl-importar">&#9193; Importar Dados</button>
    <div class="pbar" id="fl-pbar" hidden><div class="pfill" id="fl-pfill"></div></div>
    <span class="pmsg" id="fl-pmsg"></span>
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
    if ($erro !== '') {
        $st = '✖ Erro';
    } else {
        $st = $importado
            ? ($div > 0 ? '⚠ ' . $div . ' divergência(s)' : '✔ Importado')
            : ($r['temXml'] ? 'XML disponível'
            : ($r['NF_Chave'] ? 'Chave identificada'
            : ($r['temPdf'] ? 'Aguardando importação' : 'Vazio')));
    }
    $need = $importado || $erro !== '' ? 0 : 1;
    $cls = $erro !== '' ? ' class="errf"'
        : ($importado && $div > 0 ? ' class="div"' : '');
    $stCls = $erro !== '' || ($importado && $div > 0) ? 'st st-err' : 'st';
?>
    <tr data-id="<?= (int) $r['AR_Temp_Id'] ?>" data-need="<?= $need ?>"<?= $cls ?>>
        <td><?= (int) $r['AR_Temp_Id'] ?></td>
        <td><?= e($r['Base']) ?></td>
        <td><?= e($r['Centro_Cod']) ?> — <?= e($r['Centro_Nome'] ?? '') ?></td>
        <td><?= (int) $r['Pedido_CentroNumero'] ?></td>
        <td><?= e($r['Ped_Fornecedor'] ?? '—') ?></td>
        <td><?= $r['Ped_Valor'] !== null
            ? number_format((float) $r['Ped_Valor'], 2, ',', '.') : '—' ?></td>
        <td><?= e($r['CriadoEm']) ?></td>
        <td><?= e($r['Usuario'] ?? '') ?></td>
        <td class="chave"><?= e($r['NF_Chave'] ?? '—') ?></td>
        <td><?php if ($r['temPdf']): ?>
            <a href="<?= url('ar-temp-pdf') ?>?id=<?= (int) $r['AR_Temp_Id'] ?>"
               target="_blank">ver</a>
            <?php else: ?>—<?php endif; ?></td>
        <td><?= $r['temXml'] ? '&#10004;' : '—' ?></td>
        <td class="<?= $stCls ?>"><?= e($st) ?></td>
        <td><button type="button" class="del" data-del="<?= (int) $r['AR_Temp_Id'] ?>"
            title="Excluir este registro da fila">&#10005;</button></td>
    </tr>
<?php if ($erro !== ''): ?>
    <tr class="errdet"><td colspan="13">✖ <?= nl2br(e($erro)) ?></td></tr>
<?php endif; ?>
<?php endforeach; ?>
</tbody></table>
</fieldset>
</div>

<script>
(function () {
    var urlImp = <?= json_encode(url('ar-temp-importar')) ?>,
        btn = document.getElementById('fl-importar'),
        pbar = document.getElementById('fl-pbar'),
        pfill = document.getElementById('fl-pfill'),
        pmsg = document.getElementById('fl-pmsg'),
        ultimosErros = [],
        NCOLS = 13,
        urlDel = <?= json_encode(url('ar-temp-excluir')) ?>;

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
                st = tr.querySelector('.st'),
                celChave = tr.querySelector('.chave');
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
                    if (j.ok) {
                        tr.dataset.need = '0';
                        if (j.chave) { celChave.textContent = j.chave; }
                        if (j.forn) {
                            tr.cells[4].textContent = j.forn;
                        }
                        if (j.vlr !== null && j.vlr !== undefined) {
                            tr.cells[5].textContent =
                                Number(j.vlr).toLocaleString('pt-BR',
                                    {minimumFractionDigits: 2,
                                     maximumFractionDigits: 2});
                        }
                        if (j.div > 0) {
                            tr.className = 'div';
                            st.className = 'st st-err';
                            st.textContent = '⚠ ' + j.div + ' divergência(s)';
                            dv++;
                        } else {
                            st.className = 'st st-ok';
                            st.textContent = '✔ Importado';
                        }
                        ok++;
                    } else {
                        var motivo = j.erro || 'Falha na importação';
                        tr.dataset.need = '0';
                        tr.className = 'errf';
                        st.className = 'st st-err';
                        st.textContent = '✖ Erro';
                        detErro(tr, '✖ ' + motivo.split(' | ')
                            .join('\n✖ '));
                        err++;
                        ultimosErros.push({id: tr.dataset.id,
                            base: tr.cells[1].textContent,
                            centro: tr.cells[2].textContent,
                            pedido: tr.cells[3].textContent,
                            motivo: motivo});
                    }
                })
                .catch(function () {
                    tr.dataset.need = '0';
                    tr.className = 'errf';
                    st.className = 'st st-err';
                    st.textContent = '✖ Falha ao importar';
                    detErro(tr, '✖ Falha de comunicação com o servidor');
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
