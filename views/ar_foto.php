<?php // /ar-foto — tela MOBILE: fotografa/anexa a NF na fila msoft.AR_Temp. ?>
<style>
.arf {max-width:520px;margin:0 auto;padding:14px;
    font-family:Inter,"Segoe UI",Arial,sans-serif;color:#172b45}
.arf h1 {font-size:19px;margin:4px 0 6px;color:#1e3a5f}
.arf .voltar {display:inline-block;font-size:14px;font-weight:700;
    color:#1d4ed8;text-decoration:none;padding:6px 0}
.arf .voltar:active {color:#1e40af}
.arf .sub {font-size:12px;color:#5d7185;margin:0 0 8px}
.arf label {display:block;font-size:12px;font-weight:700;margin:14px 0 4px;
    color:#33475c;text-transform:uppercase;letter-spacing:.3px}
.arf select,.arf input {width:100%;box-sizing:border-box;height:46px;
    font-size:16px;padding:6px 10px;border:1px solid #a3b3c4;
    border-radius:8px;background:#fff;color:#172b45}
.arf .lst {border:1px solid #a3b3c4;border-radius:8px;background:#fff;
    margin-top:2px;max-height:220px;overflow:auto}
.arf .lst div {padding:11px 12px;font-size:15px;border-bottom:1px solid #e2eaf2;
    cursor:pointer}
.arf .lst div:last-child {border-bottom:0}
.arf .lst div:active {background:#dceeff}
.arf .btns {display:flex;gap:8px;margin-top:18px}
.arf button {flex:1;height:52px;font-size:15px;font-weight:700;
    border-radius:8px;border:1px solid #9db2c4;background:#eef3f8;
    color:#33475c;cursor:pointer}
.arf button.pri {background:linear-gradient(180deg,#2563eb,#1d4ed8);
    color:#fff;border-color:#1d4ed8}
.arf button:disabled {opacity:.45}
.arf .thumbs {display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
.arf .th {position:relative;width:78px;text-align:center}
.arf .th img {width:78px;height:78px;object-fit:cover;
    border:1px solid #a3b3c4;border-radius:6px}
.arf .th .x {position:absolute;top:-8px;right:-8px;width:22px;height:22px;
    border-radius:50%;border:0;background:#c00;color:#fff;font-size:11px;
    min-width:0;padding:0;line-height:1}
.arf .arqs {margin-top:10px;font-size:13px;color:#33475c}
.arf .arqs div {margin-top:3px}
.arf .ex {width:100%;height:auto;border-radius:8px;margin-top:2px}
.arf .guia {font-size:12px;color:#5d7185;margin:4px 0 8px}
.arf .scanline {animation:arscan 2.4s ease-in-out infinite;
    filter:drop-shadow(0 0 3px rgba(220,38,38,.8))}
@keyframes arscan {0%,100% {transform:translateY(0)}
    50% {transform:translateY(64px)}}
.arf .sembol {display:flex;align-items:center;gap:8px;margin-top:10px;
    font-size:14px;font-weight:600;color:#33475c;
    text-transform:none;letter-spacing:0}
.arf .sembol input {width:20px;height:20px;margin:0}
.arf #arf-chavebtn {width:100%;height:52px;font-size:15px;font-weight:700;
    border-radius:8px;border:1px solid #1d4ed8;color:#fff;cursor:pointer;
    background:linear-gradient(180deg,#2563eb,#1d4ed8)}
.arf #arf-chavebox {margin-top:10px;display:flex;gap:12px;align-items:center}
.arf #arf-chavebox[hidden] {display:none}
.arf #arf-chavethumb {width:110px;height:82px;object-fit:cover;
    border:1px solid #a3b3c4;border-radius:6px}
.arf #arf-chavemsg {margin:0;font-size:13px;font-weight:600}
.arf #arf-chavemsg.ok {color:#15803d;word-break:break-all}
.arf #arf-prog {margin-top:14px}
.arf #arf-prog[hidden] {display:none}
.arf .pbar {height:16px;background:#dbe4ee;border-radius:8px;overflow:hidden}
.arf .pfill {height:100%;width:0;border-radius:8px;
    background:linear-gradient(90deg,#2563eb,#1d4ed8);transition:width .15s}
.arf #arf-pmsg {margin:6px 0 0;font-size:13px;font-weight:700;color:#33475c;
    text-align:center}
.arf #arf-msg {margin-top:12px;font-size:14px;font-weight:600;min-height:20px;
    white-space:pre-line}
.arf .ok {color:#15803d}
.arf .erro {color:#b91c1c}
.conf {position:fixed;inset:0;background:rgba(15,41,66,.5);display:flex;
    align-items:center;justify-content:center;padding:20px}
.conf[hidden] {display:none}
.conf .conf-box {background:#fff;border-radius:12px;padding:22px 18px;
    max-width:360px;width:100%;text-align:center;box-shadow:0 10px 40px rgba(0,0,0,.3)}
.conf p {font-size:16px;font-weight:700;color:#172b45;margin:0 0 18px}
.conf .conf-btns {display:flex;gap:10px}
.conf button {flex:1;height:52px;font-size:16px;font-weight:700;
    border-radius:8px;border:1px solid #9db2c4;cursor:pointer}
.conf #arf-sim {background:#15803d;color:#fff;border-color:#15803d}
.conf #arf-nao {background:#eef3f8;color:#33475c}
</style>

<div class="arf">
<a href="<?= url('menu') ?>" class="voltar">&#8592; Voltar</a>
<h1>&#128247; Registrar N.F. — Recebimento</h1>
<p class="sub">Fotografe a nota (1 ou mais páginas) ou anexe o PDF.
Ela ficará disponível para carregar na inclusão do Registro de AR.</p>

<label>Base</label>
<select id="arf-base"><option value="CONV">Conv</option>
    <option value="MGA">MGA</option></select>

<label>Centro de Custo</label>
<input id="arf-centro" autocomplete="off" placeholder="Digite nome ou código">
<div class="lst" id="arf-lista" hidden></div>

<label>Nº do Pedido</label>
<input id="arf-pedido" type="number" inputmode="numeric" min="1"
    placeholder="Número do pedido no centro">

<label>1 — Chave de Acesso</label>
<svg class="ex" viewBox="0 0 300 96" aria-hidden="true">
    <rect x="5" y="5" width="290" height="86" rx="4" fill="#fff" stroke="#a3b3c4"/>
    <g stroke="#172b45" stroke-width="1.6"><path d="M28 18v34 M33 18v34 M37 18v34
        M44 18v34 M49 18v34 M54 18v34 M61 18v34 M67 18v34 M72 18v34 M79 18v34
        M85 18v34 M90 18v34 M97 18v34 M103 18v34 M108 18v34 M115 18v34
        M121 18v34 M126 18v34"/></g>
    <g stroke="#172b45" stroke-width="3.2"><path d="M40 18v34 M57 18v34
        M75 18v34 M93 18v34 M111 18v34"/></g>
    <text x="150" y="72" text-anchor="middle" font-size="10"
        font-family="monospace" fill="#172b45" textLength="252"
        lengthAdjust="spacingAndGlyphs">3525 0825 1356 7890 1234 5500 1000 1234 5678 9012 3456</text>
    <rect x="14" y="12" width="272" height="70" rx="4" fill="none"
        stroke="#dc2626" stroke-width="2.5" stroke-dasharray="7 5"/>
    <g stroke="#dc2626" stroke-width="3" fill="none">
        <path d="M14 26v-9a5 5 0 0 1 5-5h9"/>
        <path d="M272 12h9a5 5 0 0 1 5 5v9"/>
        <path d="M286 68v9a5 5 0 0 1-5 5h-9"/>
        <path d="M28 82h-9a5 5 0 0 1-5-5v-9"/>
    </g>
    <line class="scanline" x1="20" y1="16" x2="280" y2="16"
        stroke="#dc2626" stroke-width="2" opacity="0.9"/>
</svg>
<p class="guia">Fotografe bem de perto, só a área da chave
(código de barras e os 44 números).</p>
<button type="button" id="arf-chavebtn">&#128247; Foto da Chave</button>
<input type="file" id="arf-chavefile" accept="image/*" capture="environment" hidden>
<div id="arf-chavebox" hidden>
    <img id="arf-chavethumb" alt="">
    <p id="arf-chavemsg"></p>
</div>

<label>2 — Páginas da Nota</label>
<div class="btns">
    <button type="button" id="arf-add">&#128247; Páginas da NF</button>
    <button type="button" id="arf-pdfbtn">&#128196; PDF</button>
</div>
<input type="file" id="arf-fotos" accept="image/*" multiple hidden>
<input type="file" id="arf-pdf" accept=".pdf,application/pdf" hidden>

<div class="thumbs" id="arf-thumbs"></div>
<div class="arqs" id="arf-arqs"></div>

<label>3 — Boletos</label>
<div class="btns">
    <button type="button" id="arf-bolbtn">&#128247; Fotos dos Boletos</button>
    <button type="button" id="arf-bolpdfbtn">&#128196; PDF</button>
</div>
<input type="file" id="arf-boletos" accept="image/*" multiple hidden>
<input type="file" id="arf-bolpdf" accept=".pdf,application/pdf" hidden>
<label class="sembol"><input type="checkbox" id="arf-sembol">
    Esta nota não tem boletos</label>
<div class="thumbs" id="arf-thumbsbol"></div>

<button type="button" class="pri" id="arf-salvar"
    style="width:100%;margin-top:20px">&#10004; Concluir e Salvar</button>
<div id="arf-prog" hidden>
    <div class="pbar"><div class="pfill" id="arf-pfill"></div></div>
    <p id="arf-pmsg"></p>
</div>
<p id="arf-msg"></p>
</div>

<div class="conf" id="arf-conf" hidden>
    <div class="conf-box">
        <p>Deseja anexar outros Pedidos/Notas Fiscais?</p>
        <div class="conf-btns">
            <button type="button" id="arf-sim">Sim</button>
            <button type="button" id="arf-nao">Não</button>
        </div>
    </div>
</div>

<script src="<?= url('static/js/zxing.min.js') ?>"></script>
<script>
(function () {
    var baseSel = document.getElementById('arf-base'),
        centroInp = document.getElementById('arf-centro'),
        lista = document.getElementById('arf-lista'),
        pedInp = document.getElementById('arf-pedido'),
        inFotos = document.getElementById('arf-fotos'),
        inPdf = document.getElementById('arf-pdf'),
        inChave = document.getElementById('arf-chavefile'),
        chaveBox = document.getElementById('arf-chavebox'),
        chaveThumb = document.getElementById('arf-chavethumb'),
        chaveMsg = document.getElementById('arf-chavemsg'),
        thumbs = document.getElementById('arf-thumbs'),
        thumbsBol = document.getElementById('arf-thumbsbol'),
        inBol = document.getElementById('arf-boletos'),
        inBolPdf = document.getElementById('arf-bolpdf'),
        semBol = document.getElementById('arf-sembol'),
        arqs = document.getElementById('arf-arqs'),
        msg = document.getElementById('arf-msg'),
        conf = document.getElementById('arf-conf'),
        btnSalvar = document.getElementById('arf-salvar'),
        fotos = [], pdfFile = null, boletos = [], bolPdf = null,
        chaveFile = null, chaveOk = '',
        centros = [], centroCod = '', centroNome = '',
        voltar = false;

    // digito verificador mod11 da chave de 44 digitos (mesma regra do php)
    function chaveDvOk(k) {
        var soma = 0, peso = 2, i;
        for (i = 42; i >= 0; i--) {
            soma += parseInt(k[i], 10) * peso;
            peso = peso === 9 ? 2 : peso + 1;
        }
        var dv = 11 - (soma % 11);
        if (dv >= 10) { dv = 0; }
        return dv === parseInt(k[43], 10);
    }
    // 1 — foto dedicada da chave: tenta o codigo de barras (ZXing) no
    // aparelho; sem leitura, o servidor faz OCR do close-up no salvar
    document.getElementById('arf-chavebtn').addEventListener('click',
        function () { inChave.click(); });
    inChave.addEventListener('change', function () {
        var f = inChave.files[0];
        inChave.value = '';
        if (!f) { return; }
        chaveBox.hidden = false;
        chaveMsg.className = '';
        chaveMsg.textContent = 'Identificando a chave…';
        comprimir(f).then(function (c) {
            chaveFile = c;
            chaveOk = '';
            chaveThumb.src = URL.createObjectURL(c);
            if (!window.ZXing) {
                chaveMsg.textContent =
                    'Foto anexada — a chave será lida no servidor.';
                return;
            }
            var u = URL.createObjectURL(c);
            new ZXing.BrowserMultiFormatReader().decodeFromImageUrl(u)
                .then(function (r) {
                    URL.revokeObjectURL(u);
                    var d = String(r.getText() || '').replace(/\D/g, '');
                    if (d.length === 44 && chaveDvOk(d)) {
                        chaveOk = d;
                        chaveMsg.className = 'ok';
                        chaveMsg.textContent = '✔ Chave: ' + d;
                    } else {
                        chaveMsg.textContent =
                            'Foto anexada — a chave será lida no servidor.';
                    }
                })
                .catch(function () {
                    URL.revokeObjectURL(u);
                    chaveMsg.textContent =
                        'Foto anexada — a chave será lida no servidor.';
                });
        });
    });

    function carregarCentros() {
        centros = []; centroCod = ''; centroNome = '';
        centroInp.value = '';
        centroInp.placeholder = 'carregando centros…';
        lista.hidden = true;
        fetch(<?= json_encode(url('consulta-ccusto')) ?> +
                '?ctx=ar&base=' + encodeURIComponent(baseSel.value))
            .then(function (r) { return r.json(); })
            .then(function (j) {
                centros = j.ok ? (j.linhas || []) : [];
                centroInp.placeholder = centros.length
                    ? 'Digite nome ou código' : '(nenhum centro)';
            })
            .catch(function () {
                centroInp.placeholder = 'erro ao carregar centros';
            });
    }
    baseSel.addEventListener('change', carregarCentros);
    carregarCentros();

    // pesquisa local: digita "mahay" -> lista os centros que contem no
    // codigo ou no nome; um toque escolhe
    centroInp.addEventListener('input', function () {
        centroCod = ''; centroNome = '';
        var t = centroInp.value.trim().toLowerCase();
        lista.replaceChildren();
        if (!t) { lista.hidden = true; return; }
        var ach = centros.filter(function (r) {
            return (r.Centro_CodC || '').toLowerCase().indexOf(t) >= 0
                || (r.Centro_Nome || '').toLowerCase().indexOf(t) >= 0;
        });
        if (!ach.length) {
            var d0 = document.createElement('div');
            d0.textContent = 'Nenhum centro encontrado.';
            lista.append(d0);
            lista.hidden = false;
            return;
        }
        ach.slice(0, 50).forEach(function (r) {
            var d = document.createElement('div');
            d.textContent = r.Centro_CodC + ' — ' + r.Centro_Nome;
            d.addEventListener('click', function () {
                centroCod = r.Centro_CodC;
                centroNome = r.Centro_Nome;
                centroInp.value = r.Centro_CodC + ' — ' + r.Centro_Nome;
                lista.hidden = true;
            });
            lista.append(d);
        });
        lista.hidden = false;
    });
    centroInp.addEventListener('blur', function () {
        setTimeout(function () { lista.hidden = true; }, 150);
    });

    function renderThumbs(box, arr) {
        box.replaceChildren();
        arr.forEach(function (f, i) {
            var d = document.createElement('div');
            d.className = 'th';
            var img = document.createElement('img');
            img.src = URL.createObjectURL(f);
            d.append(img);
            var x = document.createElement('button');
            x.type = 'button'; x.className = 'x'; x.textContent = '✕';
            x.addEventListener('click', function () {
                arr.splice(i, 1); renderThumbs(box, arr); renderArqs();
            });
            d.append(x);
            box.append(d);
        });
    }
    function renderArqs() {
        arqs.replaceChildren();
        fotos.length && add('📷 ' + fotos.length +
            (fotos.length === 1 ? ' foto da NF' : ' fotos da NF'));
        pdfFile && add('📄 ' + pdfFile.name);
        boletos.length && add('🧾 ' + boletos.length +
            (boletos.length === 1 ? ' boleto' : ' boletos'));
        bolPdf && add('🧾📄 ' + bolPdf.name);
        semBol.checked && add('🧾 sem boletos');
        function add(t) {
            var d = document.createElement('div');
            d.textContent = t; arqs.append(d);
        }
    }
    document.getElementById('arf-add').addEventListener('click',
        function () { inFotos.click(); });
    document.getElementById('arf-pdfbtn').addEventListener('click',
        function () { inPdf.click(); });
    document.getElementById('arf-bolbtn').addEventListener('click',
        function () { inBol.click(); });
    document.getElementById('arf-bolpdfbtn').addEventListener('click',
        function () { inBolPdf.click(); });
    inBolPdf.addEventListener('change', function () {
        bolPdf = inBolPdf.files[0] || null; inBolPdf.value = '';
        renderArqs();
    });
    semBol.addEventListener('change', function () {
        document.getElementById('arf-bolbtn').disabled = semBol.checked;
        document.getElementById('arf-bolpdfbtn').disabled = semBol.checked;
        if (semBol.checked) {
            boletos = []; bolPdf = null;
            renderThumbs(thumbsBol, boletos);
        }
        renderArqs();
    });
    // comprime a foto no aparelho (1600px JPEG) — upload bem mais rapido
    function comprimir(f) {
        return new Promise(function (res) {
            if (!/^image\//.test(f.type) || f.size < 400 * 1024) {
                res(f); return;
            }
            var url = URL.createObjectURL(f);
            var img = new Image();
            img.onload = function () {
                var esc = Math.min(1, 1600 / Math.max(img.width, img.height));
                var cv = document.createElement('canvas');
                cv.width = Math.round(img.width * esc);
                cv.height = Math.round(img.height * esc);
                cv.getContext('2d').drawImage(img, 0, 0, cv.width, cv.height);
                cv.toBlob(function (b) {
                    URL.revokeObjectURL(url);
                    res(b && b.size < f.size
                        ? new File([b], 'foto.jpg', {type: 'image/jpeg'}) : f);
                }, 'image/jpeg', 0.85);
            };
            img.onerror = function () { URL.revokeObjectURL(url); res(f); };
            img.src = url;
        });
    }
    inFotos.addEventListener('change', function () {
        msg.className = ''; msg.textContent = 'Preparando fotos…';
        Promise.all(Array.prototype.map.call(inFotos.files, comprimir))
            .then(function (lista) {
                lista.forEach(function (f) { fotos.push(f); });
                inFotos.value = '';
                msg.textContent = '';
                renderThumbs(thumbs, fotos); renderArqs();
            });
    });
    inPdf.addEventListener('change', function () {
        pdfFile = inPdf.files[0] || null; inPdf.value = ''; renderArqs();
    });
    inBol.addEventListener('change', function () {
        msg.className = ''; msg.textContent = 'Preparando boletos…';
        Promise.all(Array.prototype.map.call(inBol.files, comprimir))
            .then(function (lista) {
                lista.forEach(function (f) { boletos.push(f); });
                inBol.value = '';
                msg.textContent = '';
                renderThumbs(thumbsBol, boletos); renderArqs();
            });
    });

    // pos-salvamento: "Deseja anexar outros Pedidos/Notas Fiscais?"
    document.getElementById('arf-sim').addEventListener('click', function () {
        conf.hidden = true;
        fotos = []; pdfFile = null; boletos = []; bolPdf = null;
        chaveFile = null; chaveOk = '';
        chaveBox.hidden = true;
        semBol.checked = false;
        document.getElementById('arf-bolbtn').disabled = false;
        document.getElementById('arf-bolpdfbtn').disabled = false;
        centroCod = ''; centroNome = '';
        centroInp.value = ''; pedInp.value = '';
        msg.className = ''; msg.textContent = '';
        renderThumbs(thumbs, fotos); renderThumbs(thumbsBol, boletos);
        renderArqs();
        centroInp.focus();
    });
    document.getElementById('arf-nao').addEventListener('click', function () {
        conf.hidden = true;
        voltar = true;
        btnSalvar.textContent = '← Voltar';
    });

    btnSalvar.addEventListener('click', function () {
        if (voltar) {
            location.href = <?= json_encode(url('menu')) ?>;
            return;
        }
        msg.className = ''; msg.textContent = '';
        var ped = parseInt(pedInp.value, 10) || 0;
        if (!centroCod) { msg.className = 'erro';
            msg.textContent = 'Selecione o Centro de Custo na lista.'; return; }
        if (ped <= 0) { msg.className = 'erro';
            msg.textContent = 'Informe o número do pedido.'; return; }
        if (!fotos.length && !pdfFile) { msg.className = 'erro';
            msg.textContent = 'Anexe ao menos uma foto ou PDF da nota.'; return; }
        enviar(false);
    });

    function enviar(forcar) {
        var ped = parseInt(pedInp.value, 10) || 0;
        var fd = new FormData();
        fd.append('base', baseSel.value);
        fd.append('centro', centroCod);
        fd.append('centroNome', centroNome);
        fd.append('pedido', String(ped));
        fotos.forEach(function (f) { fd.append('fotos[]', f, f.name || 'foto.jpg'); });
        if (pdfFile) { fd.append('pdf', pdfFile); }
        boletos.forEach(function (f) { fd.append('boletos[]', f, f.name || 'boleto.jpg'); });
        if (bolPdf) { fd.append('bolpdf', bolPdf); }
        fd.append('sembol', semBol.checked ? '1' : '0');
        if (chaveFile) { fd.append('chaveFoto', chaveFile, 'chave.jpg'); }
        if (chaveOk) { fd.append('chave', chaveOk); }
        if (forcar) { fd.append('forcar', '1'); }
        // XHR (nao fetch): expoe o progresso real do upload
        var prog = document.getElementById('arf-prog'),
            pfill = document.getElementById('arf-pfill'),
            pmsg = document.getElementById('arf-pmsg');
        prog.hidden = false;
        pfill.style.width = '0%';
        pmsg.textContent = 'Enviando…';
        btnSalvar.disabled = true;
        var xhr = new XMLHttpRequest();
        xhr.open('POST', <?= json_encode(url('ar-foto-salvar')) ?>);
        xhr.upload.onprogress = function (e) {
            if (e.lengthComputable) {
                var p = Math.round(e.loaded / e.total * 100);
                pfill.style.width = p + '%';
                pmsg.textContent = 'Enviando… ' + p + '%';
            }
        };
        xhr.upload.onload = function () {
            pfill.style.width = '100%';
            pmsg.textContent = 'Processando no servidor…';
        };
        xhr.onload = function () {
            btnSalvar.disabled = false;
            prog.hidden = true;
            var j = null;
            try { j = JSON.parse(xhr.responseText); } catch (e) {}
            if (xhr.status === 200 && j && j.ok) {
                msg.className = 'ok';
                msg.textContent = 'Salvo! Registro #' + j.id +
                    '\nCarregue na inclusão do Registro de AR.' +
                    (j.chave ? '\nChave: ' + j.chave : '');
                conf.hidden = false;
            } else if (j && j.confirma) {
                // NF repetida ou pedido com outra nota: confirmou -> reenvia
                if (confirm(j.aviso)) { enviar(true); }
            } else {
                msg.className = 'erro';
                msg.textContent = (j && j.erro)
                    ? j.erro : 'Falha ao salvar (' + xhr.status + ').';
            }
        };
        xhr.onerror = function () {
            btnSalvar.disabled = false;
            prog.hidden = true;
            msg.className = 'erro';
            msg.textContent = 'Falha de rede no envio.';
        };
        xhr.send(fd);
    }
})();
</script>
