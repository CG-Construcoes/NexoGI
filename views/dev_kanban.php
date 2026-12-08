<?php // /dev-kanban — board de desenvolvimento (msoft.Dev_Card, CGGestao) ?>
<style>
.dkb {display:flex;flex-direction:column;gap:10px;min-width:0;font-size:12px}
.dkb .nota {font-size:12px;color:#5d7185;margin:4px 0 10px}
.dkb .board {display:grid;grid-template-columns:repeat(5,minmax(215px,1fr));
    gap:10px;align-items:start}
.dkb .col {background:#eef2f7;border:1px solid #a8bdd0;border-radius:7px;
    min-height:120px;display:flex;flex-direction:column}
.dkb .col.over {outline:2px dashed #2563eb;outline-offset:-2px}
.dkb .col h3 {margin:0;padding:7px 10px;font-size:11.5px;color:#33475c;
    text-transform:uppercase;letter-spacing:.4px;border-bottom:1px solid #a8bdd0;
    display:flex;justify-content:space-between}
.dkb .col h3 .n {font-weight:400;color:#5d7185}
.dkb .cards {display:flex;flex-direction:column;gap:7px;padding:8px}
.dkb .card {background:#fff;border:1px solid #c6d3e0;border-radius:6px;
    padding:7px 9px;cursor:pointer;box-shadow:0 1px 2px rgba(15,41,66,.06)}
.dkb .card:hover {border-color:#2563eb}
.dkb .card.drag {opacity:.45}
.dkb .card .t {font-weight:700;color:#172b45;font-size:12.5px;margin-bottom:3px}
.dkb .card .meta {display:flex;flex-wrap:wrap;gap:4px;align-items:center}
.dkb .chip {font-size:10px;font-weight:700;padding:1px 6px;border-radius:9px;
    background:#dbe4ee;color:#33475c}
.dkb .chip.tipo {background:#e0e7ff;color:#1d4ed8}
.dkb .chip.anx {background:#dcfce7;color:#15803d}
.dkb .card .resp {font-size:10.5px;color:#5d7185;margin-top:3px}
.dkb .card .ganho {font-size:10.5px;color:#15803d;margin-top:3px;
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dkb .topo {display:flex;gap:10px;align-items:center;margin-bottom:4px}
.dkb button.novo {height:30px;padding:0 14px;font-size:12.5px;font-weight:700;
    border-radius:6px;border:1px solid #1d4ed8;cursor:pointer;color:#fff;
    background:linear-gradient(180deg,#2563eb,#1d4ed8)}
.dkb .links {margin-left:auto;display:flex;gap:12px}
.dkb .links a {font-size:12px;color:#1d4ed8;font-weight:700;text-decoration:none}
.dkb .links a:hover {text-decoration:underline}
/* modal */
.dkb .mback {position:fixed;inset:0;background:rgba(15,41,66,.45);display:none;
    align-items:flex-start;justify-content:center;z-index:60;padding:30px 12px}
.dkb .mback.on {display:flex}
.dkb .modal {background:#fff;border-radius:8px;width:640px;max-width:100%;
    max-height:90vh;overflow:auto;padding:16px 18px;position:relative}
.dkb .modal h3 {margin:0 0 10px;font-size:16px;color:#172b45}
.dkb .modal label {display:block;font-size:10.5px;font-weight:700;color:#33475c;
    text-transform:uppercase;margin:8px 0 2px}
.dkb .modal input[type=text],.dkb .modal textarea,.dkb .modal select {
    width:100%;box-sizing:border-box;border:1px solid #a8bdd0;border-radius:5px;
    padding:5px 8px;font-size:12.5px;font-family:inherit}
.dkb .modal textarea {min-height:70px;resize:vertical}
.dkb .mrow {display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
.dkb .macao {display:flex;gap:8px;margin-top:14px;align-items:center}
.dkb .macao button {height:30px;padding:0 14px;font-size:12.5px;font-weight:700;
    border-radius:6px;cursor:pointer;border:1px solid #1d4ed8}
.dkb .macao .salvar {background:linear-gradient(180deg,#2563eb,#1d4ed8);color:#fff}
.dkb .macao .sec {background:#fff;color:#1d4ed8}
.dkb .macao .exc {background:#fff;color:#b91c1c;border-color:#b91c1c;margin-left:auto}
.dkb .mclose {position:absolute;top:8px;right:10px;border:none;background:none;
    font-size:20px;cursor:pointer;color:#5d7185}
.dkb .anexos {display:flex;flex-wrap:wrap;gap:8px;margin-top:6px}
.dkb .anexos .ax {position:relative}
.dkb .anexos img {width:110px;height:70px;object-fit:cover;border:1px solid #a8bdd0;
    border-radius:5px;display:block}
.dkb .anexos .ax button {position:absolute;top:2px;right:2px;width:18px;height:18px;
    border:none;border-radius:4px;background:rgba(185,28,28,.9);color:#fff;
    font-size:11px;cursor:pointer;line-height:1}
.dkb .timeline {margin-top:10px;border-top:1px solid #dbe4ee;padding-top:8px;
    max-height:160px;overflow:auto}
.dkb .timeline .ev {font-size:11px;color:#33475c;padding:2px 0}
.dkb .timeline .ev .dh {color:#8fa3b8;font-size:10px;margin-right:6px}
.dkb .card .datas {font-size:10px;color:#8fa3b8;margin-top:3px;
    display:flex;gap:5px;align-items:center;flex-wrap:wrap}
.dkb .chip.prazo {background:#fef3c7;color:#92400e}
.dkb .chip.atrasado {background:#fecaca;color:#b91c1c}
.dkb .novoev {display:flex;gap:6px;margin-top:12px}
.dkb .novoev input {flex:1;border:1px solid #a8bdd0;border-radius:5px;
    padding:5px 8px;font-size:12.5px;font-family:inherit}
.dkb .novoev button {height:28px;padding:0 12px;font-size:12px;font-weight:700;
    border-radius:6px;cursor:pointer;border:1px solid #1d4ed8;background:#fff;
    color:#1d4ed8}
.dkb .mmsg {font-size:12px;font-weight:700;margin-top:8px;min-height:15px}
.dkb .mmsg.ok {color:#15803d}.dkb .mmsg.erro {color:#b91c1c}
</style>
<div class="dkb">
    <div class="nota">Quadro de desenvolvimento do NexoGI — arraste os cards entre
        as colunas. Clique no card para editar, anexar prints e ver o histórico.</div>
    <div class="topo">
        <button class="novo" type="button" id="dkb-novo">+ Novo card</button>
        <div class="links">
            <a href="/dev-evolucao">Evolução semanal →</a>
            <a href="/dev-apresentacao">Gerar apresentação →</a>
        </div>
    </div>
    <div class="board" id="dkb-board"></div>
    <div class="mback" id="dkb-mback">
    <div class="modal">
        <button class="mclose" type="button" id="dkb-mclose">×</button>
        <h3 id="dkb-mtit">Card</h3>
        <input type="hidden" id="dkb-f-id">
        <label>Título</label>
        <input type="text" id="dkb-f-titulo" maxlength="200">
        <label>Descrição</label>
        <textarea id="dkb-f-desc"></textarea>
        <div class="mrow">
            <div>
                <label>Área / Módulo</label>
                <input type="text" id="dkb-f-area" maxlength="60"
                       placeholder="Financeiro, Scanner...">
            </div>
            <div>
                <label>Tipo</label>
                <select id="dkb-f-tipo"></select>
            </div>
            <div>
                <label>Responsável</label>
                <input type="text" id="dkb-f-resp" maxlength="80">
            </div>
            <div>
                <label>Prazo</label>
                <input type="date" id="dkb-f-prazo">
            </div>
        </div>
        <label>Ganho esperado (aparece na apresentação)</label>
        <input type="text" id="dkb-f-ganho" maxlength="300">
        <div id="dkb-anx-bloco" style="display:none">
            <label>Screenshots (viram imagens dos slides)</label>
            <input type="file" id="dkb-f-anx" accept="image/*" multiple>
            <div class="anexos" id="dkb-anexos"></div>
        </div>
        <div class="macao">
            <button class="salvar" type="button" id="dkb-salvar">Salvar</button>
            <button class="sec" type="button" id="dkb-fechar">Fechar</button>
            <button class="exc" type="button" id="dkb-excluir" style="display:none">Excluir</button>
        </div>
        <div class="mmsg" id="dkb-mmsg"></div>
        <div class="novoev" id="dkb-ev-bloco" style="display:none">
            <input type="text" id="dkb-f-evento" maxlength="300"
                   placeholder="Novo evento / atualização...">
            <button type="button" id="dkb-ev-add">Registrar</button>
        </div>
        <div class="timeline" id="dkb-tl" style="display:none"></div>
    </div>
    </div>
</div>

<script>
const DKB = <?= json_encode($dadosJs, JSON_UNESCAPED_UNICODE) ?>;
const COLS = DKB.colunas;
const URL = DKB.urls;
const board = document.getElementById('dkb-board');
let cards = DKB.cards;

const esc = s => String(s ?? '').replace(/[&<>"']/g,
    c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

function fmtData(s) {
    s = (s || '').substring(0, 10);
    return s.length === 10 ? s.split('-').reverse().join('/') : '';
}

function cardHtml(c) {
    const chips = [`<span class="chip tipo">${esc(c.Tipo)}</span>`];
    if (c.Area) chips.push(`<span class="chip">${esc(c.Area)}</span>`);
    if (+c.Anexos > 0) chips.push(`<span class="chip anx">📷 ${c.Anexos}</span>`);
    const stDt = c.Coluna === 'Concluido' ? c.ConcluidoEm
        : c.Coluna === 'Em Teste' ? c.TesteEm
        : c.Coluna === 'Em Andamento' ? c.AndamentoEm
        : c.Coluna === 'A Fazer' ? c.AFazerEm : c.CriadoEm;
    const stLbl = c.Coluna === 'Concluido' ? 'concluído'
        : c.Coluna === 'Em Teste' ? 'em teste'
        : c.Coluna === 'Em Andamento' ? 'em andamento'
        : c.Coluna === 'A Fazer' ? 'a fazer' : 'criado';
    let prazo = '';
    if (c.Prazo) {
        const hoje = new Date().toISOString().substring(0, 10);
        const venc = c.Coluna !== 'Concluido'
            && (c.Prazo || '').substring(0, 10) < hoje;
        prazo = `<span class="chip ${venc ? 'atrasado' : 'prazo'}">🗓 ${fmtData(c.Prazo)}${venc ? ' (vencido)' : ''}</span>`;
    }
    const datas = stDt || prazo
        ? `<div class="datas">${stDt ? stLbl + ' ' + fmtData(stDt) : ''} ${prazo}</div>` : '';
    return `<div class="card" draggable="true" data-id="${c.Card_Id}">
        <div class="t">${esc(c.Titulo)}</div>
        <div class="meta">${chips.join('')}</div>
        ${c.Responsavel ? `<div class="resp">👤 ${esc(c.Responsavel)}</div>` : ''}
        ${c.Ganho ? `<div class="ganho">→ ${esc(c.Ganho)}</div>` : ''}
        ${datas}
    </div>`;
}

function render() {
    board.innerHTML = '';
    for (const col of COLS) {
        const lista = cards[col] || [];
        const div = document.createElement('div');
        div.className = 'col'; div.dataset.col = col;
        div.innerHTML = `<h3>${esc(col)} <span class="n">${lista.length}</span></h3>
            <div class="cards">${lista.map(cardHtml).join('')}</div>`;
        div.addEventListener('dragover', e => { e.preventDefault(); div.classList.add('over'); });
        div.addEventListener('dragleave', () => div.classList.remove('over'));
        div.addEventListener('drop', onDrop);
        board.appendChild(div);
    }
    board.querySelectorAll('.card').forEach(el => {
        el.addEventListener('dragstart', e => {
            el.classList.add('drag');
            e.dataTransfer.setData('text/plain', el.dataset.id);
        });
        el.addEventListener('dragend', () => el.classList.remove('drag'));
        el.addEventListener('click', () => abrirCard(+el.dataset.id));
    });
}

function onDrop(e) {
    e.preventDefault();
    const div = e.currentTarget;
    div.classList.remove('over');
    const id = +e.dataTransfer.getData('text/plain');
    const coluna = div.dataset.col;
    moverCard(id, coluna);
}

async function moverCard(id, coluna) {
    // acha e move local
    let card = null;
    for (const c of COLS) {
        const i = (cards[c] || []).findIndex(x => +x.Card_Id === id);
        if (i >= 0) { card = cards[c].splice(i, 1)[0]; break; }
    }
    if (!card || card.Coluna === coluna) { render(); return; }
    const de = card.Coluna;
    card.Coluna = coluna;
    cards[coluna].unshift(card);
    render();
    const fd = new FormData();
    fd.append('id', id); fd.append('coluna', coluna);
    const r = await fetch(URL.mover, {method: 'POST', body: fd}).then(x => x.json()).catch(() => null);
    if (!r || !r.ok) {
        alert(r && r.msg ? r.msg : 'Falha ao mover o card.');
        card.Coluna = de;
        cards[coluna] = cards[coluna].filter(x => +x.Card_Id !== id);
        cards[de].unshift(card);
        render();
    }
}

/* ---------- modal ---------- */
const mb = document.getElementById('dkb-mback');
const mmsg = document.getElementById('dkb-mmsg');
const selTipo = document.getElementById('dkb-f-tipo');
selTipo.innerHTML = DKB.tipos.map(t => `<option>${esc(t)}</option>`).join('');

function fechar() { mb.classList.remove('on'); mmsg.textContent = ''; }
document.getElementById('dkb-mclose').onclick = fechar;
document.getElementById('dkb-fechar').onclick = fechar;
mb.addEventListener('click', e => { if (e.target === mb) fechar(); });

document.getElementById('dkb-novo').onclick = () => {
    document.getElementById('dkb-mtit').textContent = 'Novo card';
    document.getElementById('dkb-f-id').value = '';
    for (const f of ['titulo','desc','area','resp','ganho','prazo','evento'])
        document.getElementById('dkb-f-' + f).value = '';
    document.getElementById('dkb-ev-bloco').style.display = 'none';
    document.getElementById('dkb-anx-bloco').style.display = 'none';
    document.getElementById('dkb-excluir').style.display = 'none';
    document.getElementById('dkb-tl').style.display = 'none';
    mb.classList.add('on');
};

async function abrirCard(id) {
    const r = await fetch(URL.get + '?id=' + id).then(x => x.json()).catch(() => null);
    if (!r || !r.ok) { alert(r && r.msg ? r.msg : 'Falha ao abrir o card.'); return; }
    const c = r.card;
    document.getElementById('dkb-mtit').textContent = 'Card #' + c.Card_Id;
    document.getElementById('dkb-f-id').value = c.Card_Id;
    document.getElementById('dkb-f-titulo').value = c.Titulo || '';
    document.getElementById('dkb-f-desc').value = c.Descricao || '';
    document.getElementById('dkb-f-area').value = c.Area || '';
    document.getElementById('dkb-f-tipo').value = c.Tipo || 'Tela';
    document.getElementById('dkb-f-resp').value = c.Responsavel || '';
    document.getElementById('dkb-f-ganho').value = c.Ganho || '';
    document.getElementById('dkb-f-prazo').value = (c.Prazo || '').substring(0, 10);
    document.getElementById('dkb-ev-bloco').style.display = '';
    document.getElementById('dkb-f-evento').value = '';
    document.getElementById('dkb-anx-bloco').style.display = '';
    document.getElementById('dkb-excluir').style.display = '';
    renderAnexos(c.anexos || []);
    renderTimeline(c.eventos || []);
    mb.classList.add('on');
}

function renderAnexos(lista) {
    document.getElementById('dkb-anexos').innerHTML = lista.map(a =>
        `<div class="ax"><img src="${URL.anexo}?id=${a.Anexo_Id}" alt="">
         <button type="button" data-ax="${a.Anexo_Id}">×</button></div>`).join('');
    document.querySelectorAll('#dkb-anexos .ax button').forEach(b =>
        b.onclick = async () => {
            if (!confirm('Remover este anexo?')) return;
            const fd = new FormData(); fd.append('id', b.dataset.ax);
            const r = await fetch(URL.anexoDel, {method:'POST', body:fd}).then(x=>x.json());
            if (r.ok) b.parentElement.remove();
        });
}

function renderTimeline(evs) {
    const tl = document.getElementById('dkb-tl');
    tl.style.display = evs.length ? '' : 'none';
    tl.innerHTML = evs.map(e => {
        const dh = (e.DhEvento || '').replace('T',' ').substring(0,16);
        let txt = e.Texto || '';
        if (e.Tipo === 'coluna') txt = `${e.DeValor} → ${e.ParaValor}`;
        else if (e.Tipo === 'campo' && e.DeValor !== null)
            txt = `alterado: ${e.DeValor} → ${e.ParaValor}`;
        return `<div class="ev"><span class="dh">${esc(dh)}</span>${esc(txt)}
            ${e.UsuarioNome ? ' · ' + esc(e.UsuarioNome) : ''}</div>`;
    }).join('');
}

async function salvar() {
    const id = document.getElementById('dkb-f-id').value;
    const fd = new FormData();
    if (id) fd.append('id', id);
    fd.append('titulo', document.getElementById('dkb-f-titulo').value);
    fd.append('descricao', document.getElementById('dkb-f-desc').value);
    fd.append('area', document.getElementById('dkb-f-area').value);
    fd.append('tipo', document.getElementById('dkb-f-tipo').value);
    fd.append('responsavel', document.getElementById('dkb-f-resp').value);
    fd.append('ganho', document.getElementById('dkb-f-ganho').value);
    fd.append('prazo', document.getElementById('dkb-f-prazo').value);
    const r = await fetch(id ? URL.salvar : URL.criar,
        {method:'POST', body:fd}).then(x=>x.json()).catch(()=>null);
    if (!r || !r.ok) {
        mmsg.className = 'mmsg erro';
        mmsg.textContent = r && r.msg ? r.msg : 'Falha ao salvar.';
        return;
    }
    location.reload();
}
document.getElementById('dkb-salvar').onclick = salvar;

document.getElementById('dkb-ev-add').onclick = async () => {
    const id = document.getElementById('dkb-f-id').value;
    const inp = document.getElementById('dkb-f-evento');
    if (!id || !inp.value.trim()) return;
    const fd = new FormData();
    fd.append('id', id); fd.append('texto', inp.value.trim());
    const r = await fetch(URL.evento, {method:'POST', body:fd})
        .then(x=>x.json()).catch(()=>null);
    if (r && r.ok) { inp.value = ''; abrirCard(+id); }
    else alert(r && r.msg ? r.msg : 'Falha ao registrar o evento.');
};
document.getElementById('dkb-f-evento').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); document.getElementById('dkb-ev-add').click(); }
});

document.getElementById('dkb-excluir').onclick = async () => {
    const id = document.getElementById('dkb-f-id').value;
    if (!id || !confirm('Excluir este card do quadro?')) return;
    const fd = new FormData(); fd.append('id', id);
    const r = await fetch(URL.excluir, {method:'POST', body:fd}).then(x=>x.json());
    if (r.ok) location.reload();
};

document.getElementById('dkb-f-anx').addEventListener('change', async e => {
    const id = document.getElementById('dkb-f-id').value;
    if (!id) return;
    for (const f of e.target.files) {
        const fd = new FormData();
        fd.append('id', id); fd.append('anexo', f);
        await fetch(URL.anexoAdd, {method:'POST', body:fd}).then(x=>x.json());
    }
    e.target.value = '';
    abrirCard(+id); // recarrega anexos + timeline
});

render();
</script>
