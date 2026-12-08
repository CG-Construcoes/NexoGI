<?php // /dev-evolucao — evolucao semanal do software + nota de curadoria ?>
<style>
.dev {display:flex;flex-direction:column;gap:10px;min-width:0;font-size:12px}
.dev .nota {font-size:12px;color:#5d7185;margin:4px 0 10px}
.dev .topo {display:flex;gap:12px;align-items:center}
.dev .links {margin-left:auto;display:flex;gap:12px}
.dev .links a {font-size:12px;color:#1d4ed8;font-weight:700;text-decoration:none}
.dev .links a:hover {text-decoration:underline}
.dev .sem {border:1px solid #a8bdd0;border-radius:7px;background:#fff;margin-bottom:12px}
.dev .sem h3 {margin:0;padding:8px 12px;font-size:13px;color:#fff;
    background:#0f2942;border-radius:6px 6px 0 0;display:flex;gap:12px;align-items:center}
.dev .sem h3 .cnt {font-size:11px;font-weight:400;color:#bfdbfe;margin-left:auto}
.dev .sem .corpo {display:grid;grid-template-columns:1fr 1fr;gap:0}
.dev .grp {padding:10px 14px}
.dev .grp + .grp {border-left:1px solid #dbe4ee}
.dev .grp h4 {margin:0 0 6px;font-size:11.5px;text-transform:uppercase;letter-spacing:.4px}
.dev .grp.c h4 {color:#15803d}
.dev .grp.t h4 {color:#b45309}
.dev .item {padding:4px 0;border-bottom:1px dashed #e2e8f0}
.dev .item:last-child {border-bottom:none}
.dev .item .t {font-weight:700;color:#172b45}
.dev .item .m {font-size:10.5px;color:#5d7185}
.dev .item .g {font-size:10.5px;color:#15803d}
.dev .chip {font-size:10px;font-weight:700;padding:1px 6px;border-radius:9px;
    background:#dbe4ee;color:#33475c}
.dev .notaBox {padding:10px 14px;border-top:1px solid #dbe4ee}
.dev .notaBox label {font-size:10.5px;font-weight:700;color:#33475c;
    text-transform:uppercase;display:block;margin-bottom:4px}
.dev .notaBox textarea {width:100%;box-sizing:border-box;border:1px solid #a8bdd0;
    border-radius:5px;padding:6px 8px;font-size:12px;font-family:inherit;
    min-height:54px;resize:vertical}
.dev .notaBox button {margin-top:6px;height:26px;padding:0 12px;font-size:11.5px;
    font-weight:700;border-radius:5px;border:1px solid #1d4ed8;cursor:pointer;
    background:#fff;color:#1d4ed8}
.dev .notaBox button:hover {background:#1d4ed8;color:#fff}
.dev .notaBox .ok {color:#15803d;font-size:11px;font-weight:700;margin-left:8px}
.dev .vazio {color:#8fa3b8;font-size:11.5px;padding:6px 0}
</style>
<div class="dev">
    <div class="topo">
        <div class="nota">Evolução do NexoGI semana a semana — gerada
            automaticamente pelas movimentações do quadro. Escreva a nota de
            curadoria em cada semana (ela entra na apresentação).</div>
        <div class="links">
            <a href="/dev-kanban">← Quadro</a>
            <a href="/dev-apresentacao">Gerar apresentação →</a>
        </div>
    </div>
    <?php if (!$semanas): ?>
        <div class="vazio">Nenhuma movimentação nas últimas <?= (int) $nSemanas ?> semanas.</div>
    <?php endif; ?>
    <?php foreach ($semanas as $s): ?>
    <div class="sem">
        <h3>Semana de <?= e(date('d/m/Y', strtotime($s['segunda']))) ?>
            <span class="cnt"><?= count($s['concluidos']) ?> concluído(s) ·
                <?= count($s['emTeste']) ?> em teste</span>
        </h3>
        <div class="corpo">
            <div class="grp c">
                <h4>Concluídas</h4>
                <?php foreach ($s['concluidos'] as $c): ?>
                <div class="item">
                    <div class="t"><?= e($c['Titulo']) ?></div>
                    <div class="m"><span class="chip"><?= e($c['Tipo']) ?></span>
                        <?= e($c['Area']) ?> · <?= e(substr((string)$c['ConcluidoEm'],0,10)) ?></div>
                    <?php if ($c['Ganho']): ?><div class="g">→ <?= e($c['Ganho']) ?></div><?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if (!$s['concluidos']): ?><div class="vazio">—</div><?php endif; ?>
            </div>
            <div class="grp t">
                <h4>Entraram em teste</h4>
                <?php foreach ($s['emTeste'] as $c): ?>
                <div class="item">
                    <div class="t"><?= e($c['Titulo']) ?></div>
                    <div class="m"><span class="chip"><?= e($c['Tipo']) ?></span>
                        <?= e($c['Area']) ?> · <?= e(substr((string)$c['TesteEm'],0,10)) ?></div>
                </div>
                <?php endforeach; ?>
                <?php if (!$s['emTeste']): ?><div class="vazio">—</div><?php endif; ?>
            </div>
        </div>
        <div class="notaBox">
            <label>Nota da semana (curadoria — entra no resumo da apresentação)</label>
            <textarea data-seg="<?= e($s['segunda']) ?>"><?= e((string) $s['nota']) ?></textarea>
            <button type="button" data-salvar="<?= e($s['segunda']) ?>">Salvar nota</button>
            <span class="ok" data-ok="<?= e($s['segunda']) ?>"></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<script>
const URL_NOTA = <?= json_encode($urlNota) ?>;
document.querySelectorAll('[data-salvar]').forEach(b => b.onclick = async () => {
    const seg = b.dataset.salvar;
    const fd = new FormData();
    fd.append('segunda', seg);
    fd.append('nota', document.querySelector(`textarea[data-seg="${seg}"]`).value);
    const r = await fetch(URL_NOTA, {method:'POST', body:fd}).then(x=>x.json()).catch(()=>null);
    const ok = document.querySelector(`[data-ok="${seg}"]`);
    ok.textContent = r && r.ok ? '✔ salvo' : 'falhou';
    setTimeout(() => ok.textContent = '', 3000);
});
</script>
