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
    display:flex;justify-content:space-between;cursor:help}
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
    align-items:center;justify-content:center;z-index:1500;padding:12px}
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
.dkb .colrow {display:flex;align-items:center;gap:8px;margin:0 0 4px}
.dkb .colrow label {margin:0}
.dkb .colrow select {width:auto;min-width:170px}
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
/* prioridade */
.dkb .chip.pri-Baixa {background:#e2e8f0;color:#475569}
.dkb .chip.pri-Media {background:#dbeafe;color:#1d4ed8}
.dkb .chip.pri-Alta {background:#ffedd5;color:#c2410c}
.dkb .chip.pri-Critica {background:#fecaca;color:#b91c1c}
.dkb .chip.etq {background:#f3e8ff;color:#7e22ce}
.dkb .chip.trf {background:#ecfccb;color:#4d7c0f}
/* tooltip do hover: ultimos 3 eventos do card */
.dkb-tip {position:fixed;z-index:80;background:#fff;border:1px solid #a8bdd0;
    border-radius:7px;box-shadow:0 6px 18px rgba(15,41,66,.25);padding:8px 10px;
    max-width:300px;pointer-events:none;display:none;font-size:11px;color:#33475c}
.dkb-tip .tip-t {font-weight:700;color:#172b45;margin-bottom:4px;font-size:11.5px}
.dkb-tip .ev {padding:1.5px 0;border-top:1px dashed #e2e8f0}
.dkb-tip .ev:first-of-type {border-top:none}
.dkb-tip .dh {color:#8fa3b8;font-size:10px;margin-right:5px}
.dkb-tip .vazio {color:#8fa3b8;font-style:italic}
/* checklist de tarefas no modal */
.dkb .tarefas {margin-top:6px}
.dkb .tarefa {display:flex;align-items:center;gap:7px;padding:3px 4px;
    border-radius:5px;font-size:12.5px}
.dkb .tarefa:hover {background:#f1f5f9}
.dkb .tarefa input[type=checkbox] {width:15px;height:15px;accent-color:#2563eb;
    cursor:pointer;margin:0}
.dkb .tarefa .tx {flex:1}
.dkb .tarefa.feita .tx {text-decoration:line-through;color:#8fa3b8}
.dkb .tarefa .del {border:none;background:none;color:#b91c1c;font-size:14px;
    cursor:pointer;padding:0 3px;visibility:hidden}
.dkb .tarefa:hover .del {visibility:visible}
.dkb .tarefas-add {display:flex;gap:6px;margin-top:4px}
.dkb .tarefas-add input {flex:1;border:1px solid #a8bdd0;border-radius:5px;
    padding:4px 8px;font-size:12.5px;font-family:inherit}
.dkb .tarefas-add button {height:26px;padding:0 10px;font-size:12px;font-weight:700;
    border-radius:6px;cursor:pointer;border:1px solid #1d4ed8;background:#fff;
    color:#1d4ed8}
/* descricao em markdown */
.dkb .desc-tabs {display:flex;gap:4px;margin:8px 0 3px}
.dkb .desc-tabs button {border:1px solid #a8bdd0;background:#fff;color:#33475c;
    font-size:10.5px;font-weight:700;text-transform:uppercase;border-radius:5px;
    padding:2px 10px;cursor:pointer}
.dkb .desc-tabs button.on {background:#2563eb;border-color:#2563eb;color:#fff}
.dkb .desc-md {border:1px solid #dbe4ee;border-radius:6px;background:#f8fafc;
    padding:8px 10px;font-size:12.5px;min-height:70px;display:none}
.dkb .desc-md h1,.dkb .desc-md h2,.dkb .desc-md h3 {margin:6px 0 3px;
    font-size:13px;color:#172b45}
.dkb .desc-md ul {margin:3px 0 3px 18px;padding:0}
.dkb .desc-md code {background:#e2e8f0;border-radius:3px;padding:0 4px;
    font-size:11.5px}
.dkb .desc-md blockquote {border-left:3px solid #a8bdd0;margin:4px 0;
    padding:2px 8px;color:#5d7185}
.dkb .desc-md a {color:#1d4ed8}
/* arquivados */
.dkb .arq-toggle {font-size:12px;color:#33475c;display:flex;gap:6px;
    align-items:center;cursor:pointer}
.dkb .arq-sec {margin-top:10px;border-top:1px dashed #a8bdd0;padding-top:8px}
.dkb .arq-sec h4 {margin:0 0 6px;font-size:11.5px;color:#5d7185;
    text-transform:uppercase;letter-spacing:.4px}
.dkb .arq-sec .cards {display:flex;flex-direction:column;gap:7px;
    max-width:520px}
.dkb .card.arquivado {opacity:.72;background:#f1f5f9}
.dkb .macao .arq {background:#fff;color:#92400e;border-color:#92400e}
.dkb input:disabled,.dkb textarea:disabled,.dkb select:disabled {
    background:#f1f5f9;color:#5d7185}
</style>
<div class="dkb">
    <div class="nota">Quadro de desenvolvimento do NexoGI — arraste os cards entre
        as colunas. Clique no card para editar, anexar prints e ver o histórico.</div>
    <div class="topo">
        <button class="novo" type="button" id="dkb-novo">+ Novo card</button>
        <label class="arq-toggle"><input type="checkbox" id="dkb-mostr-arq">
            Arquivados <span id="dkb-arq-n"></span></label>
        <select id="dkb-filtro-resp" title="Filtrar cards por responsável"
            style="height:28px;border:1px solid #a8bdd0;border-radius:5px;font-size:12px">
            <option value="">👤 Todos</option>
        </select>
        <div class="links">
            <a href="/dev-evolucao">Evolução semanal →</a>
            <a href="/dev-apresentacao">Gerar apresentação →</a>
        </div>
    </div>
    <div class="board" id="dkb-board"></div>
    <div class="arq-sec" id="dkb-arq" hidden>
        <h4>Arquivados</h4>
        <div class="cards" id="dkb-arq-cards"></div>
    </div>
    <div class="dkb-tip" id="dkb-tip"></div>
    <div class="mback" id="dkb-mback">
    <div class="modal">
        <button class="mclose" type="button" id="dkb-mclose">×</button>
        <h3 id="dkb-mtit">Card</h3>
        <div class="colrow" id="dkb-colrow">
            <label for="dkb-f-col">Coluna</label>
            <select id="dkb-f-col"></select>
        </div>
        <input type="hidden" id="dkb-f-id">
        <label>Título</label>
        <input type="text" id="dkb-f-titulo" maxlength="200">
        <label>Descrição</label>
        <div class="desc-tabs">
            <button type="button" id="dkb-desc-edt" class="on">Editar</button>
            <button type="button" id="dkb-desc-ver">Visualizar</button>
        </div>
        <textarea id="dkb-f-desc"
            placeholder="Aceita **negrito**, *itálico*, `código`, listas com '-' e [links](url)"></textarea>
        <div class="desc-md" id="dkb-desc-md"></div>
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
                <input type="text" id="dkb-f-resp" maxlength="80" list="dkb-resp-list"
                       placeholder="Quem executa">
                <datalist id="dkb-resp-list"></datalist>
            </div>
            <div>
                <label>Prazo</label>
                <input type="date" id="dkb-f-prazo">
            </div>
            <div>
                <label>Prioridade</label>
                <select id="dkb-f-prio"></select>
            </div>
            <div>
                <label>Etiquetas (vírgulas)</label>
                <input type="text" id="dkb-f-etq" maxlength="200"
                       placeholder="urgente, backend...">
            </div>
        </div>
        <div class="tarefas" id="dkb-trf-bloco" style="display:none">
            <label>Checklist de tarefas</label>
            <div id="dkb-tarefas"></div>
            <div class="tarefas-add">
                <input type="text" id="dkb-f-tarefa" maxlength="300"
                       placeholder="Nova subtarefa... (Enter adiciona)">
                <button type="button" id="dkb-trf-add">+</button>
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
            <button class="arq" type="button" id="dkb-arquivar" style="display:none">Arquivar</button>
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
const EDIT = !!DKB.podeEditar;
let ARQUIVADOS = DKB.arquivados || [];

/* colaboracao: responsaveis = usuarios ativos do sistema + valores legados nos cards */
function respsNosCards() {
    const s = new Set();
    const add = c => { const r = (c.Responsavel || '').trim(); if (r) s.add(r); };
    for (const col of COLS) (cards[col] || []).forEach(add);
    ARQUIVADOS.forEach(add);
    return [...s];
}
const RESP_UNIAO = [...new Set([...(DKB.pessoas || []), ...respsNosCards()])].sort();
document.getElementById('dkb-resp-list').innerHTML =
    RESP_UNIAO.map(r => `<option value="${esc(r)}">`).join('');
const selFiltroResp = document.getElementById('dkb-filtro-resp');
function montaFiltroResp() {
    const atual = selFiltroResp.value;
    const lista = respsNosCards().sort();
    selFiltroResp.innerHTML = '<option value="">👤 Todos</option>' +
        lista.map(r => `<option value="${esc(r)}"${r === atual ? ' selected' : ''}>${esc(r)}</option>`).join('');
}
montaFiltroResp();
selFiltroResp.addEventListener('change', render);
function passaFiltro(c) {
    return !selFiltroResp.value || (c.Responsavel || '').trim() === selFiltroResp.value;
}

/* markdown minimo da descricao (escapa antes — nunca injeta HTML cru) */
function mdRender(src) {
    let h = esc(src || '');
    h = h.replace(/^### (.*)$/gm, '<h3>$1</h3>')
         .replace(/^## (.*)$/gm, '<h2>$1</h2>')
         .replace(/^# (.*)$/gm, '<h1>$1</h1>')
         .replace(/\*\*([^*]+)\*\*/g, '<b>$1</b>')
         .replace(/\*([^*\n]+)\*/g, '<i>$1</i>')
         .replace(/`([^`]+)`/g, '<code>$1</code>')
         .replace(/~~([^~]+)~~/g, '<s>$1</s>')
         .replace(/\[([^\]]+)\]\((https?:[^\s)]+)\)/g,
                  '<a href="$2" target="_blank" rel="noopener">$1</a>')
         .replace(/^&gt; (.*)$/gm, '<blockquote>$1</blockquote>');
    h = h.split(/\n(?=(?:- |\\* ))/).map(part =>
        /^\s*(?:- |\* )/m.test(part)
            ? '<ul>' + part.split('\n').map(l =>
                /^\s*(?:- |\* )(.*)$/.test(l)
                    ? '<li>' + l.replace(/^\s*(?:- |\* )/, '') + '</li>' : l)
              .join('') + '</ul>' : part).join('\n');
    return h.replace(/\n/g, '<br>');
}

/* texto de um evento (timeline + tooltip) */
function fmtEvento(e) {
    let txt = e.Texto || '';
    if (e.Tipo === 'coluna') txt = `${e.DeValor} → ${e.ParaValor}`;
    else if (e.Tipo === 'campo' && e.DeValor !== null)
        txt = `alterado: ${e.DeValor} → ${e.ParaValor}`;
    return txt;
}

function fmtData(s) {
    s = (s || '').substring(0, 10);
    return s.length === 10 ? s.split('-').reverse().join('/') : '';
}

function cardHtml(c) {
    const chips = [`<span class="chip tipo">${esc(c.Tipo)}</span>`];
    const pri = c.Prioridade || 'Media';
    if (pri !== 'Media') chips.push(`<span class="chip pri-${pri}">${esc(pri)}</span>`);
    (c.Etiquetas || '').split(',').map(t => t.trim()).filter(Boolean)
        .forEach(t => chips.push(`<span class="chip etq">${esc(t)}</span>`));
    if (+c.TarefasTot > 0)
        chips.push(`<span class="chip trf">✓ ${c.TarefasFeitas}/${c.TarefasTot}</span>`);
    if (c.Area) chips.push(`<span class="chip">${esc(c.Area)}</span>`);
    if (+c.Anexos > 0) chips.push(`<span class="chip anx">📷 ${c.Anexos}</span>`);
    const stDt = c.Coluna === 'Concluido' ? c.ConcluidoEm
        : c.Coluna === 'Teste Alfa' ? c.TesteEm
        : c.Coluna === 'Teste Beta' ? c.BetaEm
        : c.Coluna === 'Em Andamento' ? c.AndamentoEm : c.CriadoEm;
    const stLbl = c.Coluna === 'Concluido' ? 'concluído'
        : c.Coluna === 'Teste Alfa' ? 'teste alfa'
        : c.Coluna === 'Teste Beta' ? 'teste beta'
        : c.Coluna === 'Em Andamento' ? 'em andamento' : 'criado';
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
    montaFiltroResp();
    board.innerHTML = '';
    for (const col of COLS) {
        const lista = (cards[col] || []).filter(passaFiltro);
        const div = document.createElement('div');
        div.className = 'col'; div.dataset.col = col;
        div.innerHTML = `<h3>${esc(col)} <span class="n">${lista.length}</span></h3>
            <div class="cards">${lista.map(cardHtml).join('')}</div>`;
        div.addEventListener('dragover', e => { e.preventDefault(); div.classList.add('over'); });
        div.addEventListener('dragleave', () => div.classList.remove('over'));
        div.addEventListener('drop', onDrop);
        board.appendChild(div);
        bindColTip(div.querySelector('h3'), col);
    }
    board.querySelectorAll('.card').forEach(el => {
        if (EDIT) {
            el.addEventListener('dragstart', e => {
                el.classList.add('drag');
                e.dataTransfer.setData('text/plain', el.dataset.id);
            });
            el.addEventListener('dragend', () => el.classList.remove('drag'));
        } else {
            el.draggable = false;
            el.style.cursor = 'default';
        }
        el.addEventListener('click', () => abrirCard(+el.dataset.id));
        bindTip(el);
    });
    // arquivados (somente leitura + tooltip)
    const arqSec = document.getElementById('dkb-arq');
    document.getElementById('dkb-arq-n').textContent =
        ARQUIVADOS.length ? `(${ARQUIVADOS.length})` : '';
    const mostrar = document.getElementById('dkb-mostr-arq').checked;
    arqSec.hidden = !mostrar || !ARQUIVADOS.length;
    if (!arqSec.hidden) {
        document.getElementById('dkb-arq-cards').innerHTML =
            ARQUIVADOS.filter(passaFiltro).map(c => cardHtml(c)
                .replace('class="card"', 'class="card arquivado"')).join('');
        document.querySelectorAll('#dkb-arq-cards .card').forEach(el => {
            el.draggable = false;
            el.addEventListener('click', () => abrirCard(+el.dataset.id));
            bindTip(el);
        });
    }
}

/* tooltip: ultimas 3 atividades do card no hover */
const tip = document.getElementById('dkb-tip');
function findCard(id) {
    for (const c of COLS)
        for (const x of (cards[c] || [])) if (+x.Card_Id === id) return x;
    return ARQUIVADOS.find(x => +x.Card_Id === id) || null;
}
function bindTip(el) {
    el.addEventListener('mouseenter', () => {
        const c = findCard(+el.dataset.id);
        if (!c) return;
        const evs = c.Ultimos || [];
        tip.innerHTML = `<div class="tip-t">${esc(c.Titulo)}</div>` +
            (evs.length
                ? evs.map(e => {
                    const dh = (e.DhEvento || '').replace('T',' ').substring(5,16);
                    return `<div class="ev"><span class="dh">${esc(dh)}</span>` +
                        esc(fmtEvento(e)) +
                        (e.UsuarioNome ? ' · ' + esc(e.UsuarioNome) : '') + '</div>';
                  }).join('')
                : '<div class="vazio">Sem atividades registradas.</div>');
        tip.style.display = 'block';
        const r = el.getBoundingClientRect(), tw = 300;
        let x = r.right + 8, y = r.top;
        if (x + tw > innerWidth - 8) x = r.left - tw - 8;
        if (x < 8) x = 8;
        y = Math.min(y, innerHeight - tip.offsetHeight - 10);
        tip.style.left = x + 'px'; tip.style.top = Math.max(8, y) + 'px';
    });
    el.addEventListener('mouseleave', () => { tip.style.display = 'none'; });
    el.addEventListener('dragstart', () => { tip.style.display = 'none'; });
}
/* tooltip do titulo da coluna: descricao da fase */
function bindColTip(el, col) {
    const desc = DKB.descricoes[col];
    if (!desc) return;
    el.addEventListener('mouseenter', () => {
        tip.innerHTML = `<div class="tip-t">${esc(col)}</div>` + esc(desc);
        tip.style.display = 'block';
        const r = el.getBoundingClientRect(), tw = 300;
        let x = Math.min(r.left, innerWidth - tw - 8);
        tip.style.left = Math.max(8, x) + 'px';
        tip.style.top = (r.bottom + 6) + 'px';
    });
    el.addEventListener('mouseleave', () => { tip.style.display = 'none'; });
}
document.getElementById('dkb-mostr-arq')
    .addEventListener('change', render);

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

if (!EDIT) document.getElementById('dkb-novo').style.display = 'none';
const selPrio = document.getElementById('dkb-f-prio');
selPrio.innerHTML = (DKB.prioridades || ['Media'])
    .map(p => `<option>${esc(p)}</option>`).join('');

/* troca de coluna direto no card */
const selCol = document.getElementById('dkb-f-col');
selCol.innerHTML = COLS.map(c => `<option>${esc(c)}</option>`).join('');
selCol.addEventListener('change', () => {
    const id = +document.getElementById('dkb-f-id').value;
    if (!id) return;
    moverCard(id, selCol.value).then(() => {
        // reflete a coluna real do card apos a tentativa (reverte se falhou)
        for (const c of COLS) {
            if ((cards[c] || []).some(x => +x.Card_Id === id)) { selCol.value = c; break; }
        }
    });
});

document.getElementById('dkb-novo').onclick = () => {
    document.getElementById('dkb-mtit').textContent = 'Novo card';
    document.getElementById('dkb-colrow').style.display = 'none';
    document.getElementById('dkb-f-id').value = '';
    for (const f of ['titulo','desc','area','resp','ganho','prazo','evento','etq','tarefa'])
        document.getElementById('dkb-f-' + f).value = '';
    document.getElementById('dkb-f-resp').value = (DKB.euNome || '').split(' ')[0];
    selPrio.value = 'Media';
    document.getElementById('dkb-ev-bloco').style.display = 'none';
    document.getElementById('dkb-anx-bloco').style.display = 'none';
    document.getElementById('dkb-excluir').style.display = 'none';
    document.getElementById('dkb-arquivar').style.display = 'none';
    document.getElementById('dkb-tl').style.display = 'none';
    document.getElementById('dkb-trf-bloco').style.display = 'none';
    document.getElementById('dkb-tarefas').innerHTML = '';
    mostrarDescEdt();
    mb.classList.add('on');
};

async function abrirCard(id) {
    const r = await fetch(URL.get + '?id=' + id).then(x => x.json()).catch(() => null);
    if (!r || !r.ok) { alert(r && r.msg ? r.msg : 'Falha ao abrir o card.'); return; }
    const c = r.card;
    document.getElementById('dkb-mtit').textContent = 'Card #' + c.Card_Id;
    document.getElementById('dkb-colrow').style.display = '';
    selCol.value = c.Coluna;
    document.getElementById('dkb-f-id').value = c.Card_Id;
    document.getElementById('dkb-f-titulo').value = c.Titulo || '';
    document.getElementById('dkb-f-desc').value = c.Descricao || '';
    document.getElementById('dkb-f-area').value = c.Area || '';
    document.getElementById('dkb-f-tipo').value = c.Tipo || 'Tela';
    document.getElementById('dkb-f-resp').value = c.Responsavel || '';
    document.getElementById('dkb-f-ganho').value = c.Ganho || '';
    document.getElementById('dkb-f-prazo').value = (c.Prazo || '').substring(0, 10);
    selPrio.value = c.Prioridade || 'Media';
    document.getElementById('dkb-f-etq').value = c.Etiquetas || '';
    document.getElementById('dkb-ev-bloco').style.display = EDIT ? '' : 'none';
    document.getElementById('dkb-f-evento').value = '';
    document.getElementById('dkb-anx-bloco').style.display = EDIT ? '' : 'none';
    document.getElementById('dkb-excluir').style.display = EDIT ? '' : 'none';
    const btnArq = document.getElementById('dkb-arquivar');
    btnArq.style.display = EDIT ? '' : 'none';
    btnArq.textContent = +c.Arquivado ? 'Desarquivar' : 'Arquivar';
    btnArq.dataset.arq = +c.Arquivado ? '0' : '1';
    document.getElementById('dkb-trf-bloco').style.display = '';
    renderTarefas(c.Tarefas);
    renderAnexos(c.anexos || []);
    renderTimeline(c.eventos || []);
    mostrarDescEdt();
    // leitura: trava campos quando o usuario so tem consulta
    for (const f of ['titulo','desc','area','resp','ganho','prazo','etq','tipo'])
        document.getElementById('dkb-f-' + f).disabled = !EDIT;
    selPrio.disabled = !EDIT;
    selCol.disabled = !EDIT || +c.Arquivado > 0;
    document.getElementById('dkb-salvar').style.display = EDIT ? '' : 'none';
    mb.classList.add('on');
}

/* descricao: aba editar/visualizar (markdown) */
function mostrarDescEdt() {
    document.getElementById('dkb-f-desc').style.display = '';
    document.getElementById('dkb-desc-md').style.display = 'none';
    document.getElementById('dkb-desc-edt').classList.add('on');
    document.getElementById('dkb-desc-ver').classList.remove('on');
}
document.getElementById('dkb-desc-edt').onclick = mostrarDescEdt;
document.getElementById('dkb-desc-ver').onclick = () => {
    document.getElementById('dkb-desc-md').innerHTML =
        mdRender(document.getElementById('dkb-f-desc').value);
    document.getElementById('dkb-f-desc').style.display = 'none';
    document.getElementById('dkb-desc-md').style.display = '';
    document.getElementById('dkb-desc-ver').classList.add('on');
    document.getElementById('dkb-desc-edt').classList.remove('on');
};

/* checklist de tarefas no modal */
function renderTarefas(json) {
    let t = [];
    try { t = JSON.parse(json || '[]') || []; } catch (e) {}
    const box = document.getElementById('dkb-tarefas');
    box.innerHTML = t.map(x =>
        `<div class="tarefa ${x.feito ? 'feita' : ''}">
            <input type="checkbox" data-t="${x.id}" ${x.feito ? 'checked' : ''}
                ${EDIT ? '' : 'disabled'}>
            <span class="tx">${esc(x.texto)}</span>
            ${EDIT ? `<button type="button" class="del" data-t="${x.id}">×</button>` : ''}
         </div>`).join('');
    box.querySelectorAll('input[type=checkbox]').forEach(cb =>
        cb.onchange = () => tarefaAcao('toggle', +cb.dataset.t));
    box.querySelectorAll('.del').forEach(b =>
        b.onclick = () => tarefaAcao('del', +b.dataset.t));
}
async function tarefaAcao(op, tarefaId, texto) {
    const id = document.getElementById('dkb-f-id').value;
    if (!id) return;
    const urls = {add: URL.tarefaAdd, toggle: URL.tarefaToggle, del: URL.tarefaDel};
    const fd = new FormData();
    fd.append('id', id); fd.append('tarefa', tarefaId);
    if (texto) fd.append('texto', texto);
    const r = await fetch(urls[op], {method:'POST', body:fd})
        .then(x=>x.json()).catch(()=>null);
    if (!r || !r.ok) { alert(r && r.msg ? r.msg : 'Falha na tarefa.'); abrirCard(+id); return; }
    // atualiza card em memoria (chip x/y) e reabre modal
    const g = await fetch(URL.get + '?id=' + id).then(x=>x.json()).catch(()=>null);
    if (g && g.ok) syncCardMemoria(g.card);
    abrirCard(+id);
}
document.getElementById('dkb-trf-add').onclick = () => {
    const inp = document.getElementById('dkb-f-tarefa');
    if (inp.value.trim()) { tarefaAcao('add', 0, inp.value.trim()); inp.value = ''; }
};
document.getElementById('dkb-f-tarefa').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); document.getElementById('dkb-trf-add').click(); }
});

function syncCardMemoria(c) {
    for (const col of COLS) {
        const i = (cards[col] || []).findIndex(x => +x.Card_Id === +c.Card_Id);
        if (i >= 0) { cards[col][i] = Object.assign(cards[col][i], c); render(); return; }
    }
    const i = ARQUIVADOS.findIndex(x => +x.Card_Id === +c.Card_Id);
    if (i >= 0) { ARQUIVADOS[i] = Object.assign(ARQUIVADOS[i], c); render(); }
}

/* arquivar / desarquivar */
document.getElementById('dkb-arquivar').onclick = async () => {
    const id = document.getElementById('dkb-f-id').value;
    const arq = document.getElementById('dkb-arquivar').dataset.arq;
    if (!id || !confirm(arq === '1' ? 'Arquivar este card?' : 'Voltar o card ao quadro?'))
        return;
    const fd = new FormData(); fd.append('id', id); fd.append('arq', arq);
    const r = await fetch(URL.arquivar, {method:'POST', body:fd}).then(x=>x.json());
    if (r.ok) location.reload();
    else alert(r && r.msg ? r.msg : 'Falha ao arquivar.');
};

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
    fd.append('prioridade', selPrio.value);
    fd.append('etiquetas', document.getElementById('dkb-f-etq').value);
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
