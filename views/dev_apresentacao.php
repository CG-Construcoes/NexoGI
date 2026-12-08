<?php // /dev-apresentacao — gera o .pptx de desenvolvimento por periodo ?>
<style>
.dap {max-width:560px;font-size:12.5px}
.dap .nota {font-size:12px;color:#5d7185;margin:4px 0 14px}
.dap fieldset {border:1px solid #a8bdd0;border-radius:7px;margin:0;
    padding:12px 14px 14px;background:#eef2f7}
.dap label {display:block;font-size:10.5px;font-weight:700;color:#33475c;
    text-transform:uppercase;margin:10px 0 3px}
.dap input {width:100%;box-sizing:border-box;border:1px solid #a8bdd0;
    border-radius:5px;padding:6px 8px;font-size:12.5px;font-family:inherit}
.dap .row {display:grid;grid-template-columns:1fr 1fr;gap:12px}
.dap button {margin-top:16px;height:34px;padding:0 20px;font-size:13px;
    font-weight:700;border-radius:6px;border:1px solid #1d4ed8;cursor:pointer;
    color:#fff;background:linear-gradient(180deg,#2563eb,#1d4ed8)}
.dap .dica {font-size:11px;color:#5d7185;margin-top:12px;line-height:1.5}
.dap .links {margin-top:14px}
.dap .links a {font-size:12px;color:#1d4ed8;font-weight:700;text-decoration:none}
</style>
<div class="dap">
    <div class="nota">Gera a apresentação de desenvolvimento no mesmo modelo
        da reunião de diretoria — slides de capa, concluídas no período
        (com os prints anexados aos cards), em teste, a iniciar e próximos
        passos.</div>
    <form method="get" action="/dev-pptx">
        <fieldset>
            <label for="dap-tit">Título da reunião</label>
            <input type="text" id="dap-tit" name="titulo"
                   value="NexoGI — Reunião de Desenvolvimento e Planejamento">
            <div class="row">
                <div>
                    <label for="dap-de">Período — de</label>
                    <input type="date" id="dap-de" name="de" value="<?= e($de) ?>">
                </div>
                <div>
                    <label for="dap-ate">até</label>
                    <input type="date" id="dap-ate" name="ate" value="<?= e($ate) ?>">
                </div>
            </div>
            <button type="submit">📊 Gerar apresentação (.pptx)</button>
            <div class="dica">
                O período filtra os cards <b>concluídos</b> (pela data em que
                entraram na coluna Concluído). Cards em teste e no pipeline
                entram sempre. Anexe screenshots aos cards do quadro — eles
                viram as imagens dos slides.
            </div>
            <div class="links"><a href="/dev-kanban">← Voltar ao quadro</a></div>
        </fieldset>
    </form>
</div>
