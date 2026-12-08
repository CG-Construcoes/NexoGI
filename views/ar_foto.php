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
.arf .cc-combo {display:flex;gap:6px}
.arf .cc-combo input {flex:1;min-width:0}
.arf .cc-combo button {flex:0 0 46px;height:46px;margin:0;padding:0;
    font-size:20px;line-height:1}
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
.arf #arf-chavebtn {width:100%;height:52px;font-size:15px;font-weight:700;
    border-radius:8px;border:1px solid #1d4ed8;color:#fff;cursor:pointer;
    background:linear-gradient(180deg,#2563eb,#1d4ed8)}
.arf #arf-chavebox {margin-top:10px;display:flex;gap:12px;align-items:center}
.arf #arf-chavebox[hidden] {display:none}
.arf #arf-chavethumb {width:110px;height:82px;object-fit:cover;
    border:1px solid #a3b3c4;border-radius:6px}
.arf #arf-chavemsg {margin:0;font-size:13px;font-weight:600}
.arf #arf-chavemsg.ok {color:#15803d;word-break:break-all}
.arf #arf-digbox {margin-top:10px;display:flex;gap:8px}
.arf #arf-digbox[hidden] {display:none}
.arf #arf-chavedig {flex:1;height:40px;padding:0 10px;font-size:15px;
    font-family:monospace;border:1px solid #94a3b8;border-radius:6px}
.arf #arf-digok {height:40px;padding:0 14px;font-size:14px;font-weight:700;
    border:1px solid #1d4ed8;border-radius:6px;background:#1d4ed8;
    color:#fff;cursor:pointer}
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
.arf .scan {position:fixed;inset:0;background:#0b1523;z-index:60;display:flex;
    flex-direction:column;align-items:center;justify-content:center}
.arf .scan[hidden] {display:none}
.arf .scan video {width:100%;height:100%;object-fit:cover;position:absolute;
    inset:0}
.arf .scan-mira {position:absolute;left:6%;right:6%;top:32%;height:34%;
    border:2.5px dashed #dc2626;border-radius:10px;
    box-shadow:0 0 0 9999px rgba(11,21,35,.55)}
.arf .scan.foto .scan-mira, .arf .scan.foto .scan-laser {display:none}
.arf .scan-laser {position:absolute;left:8%;right:8%;height:3px;top:34%;
    background:#dc2626;border-radius:2px;
    box-shadow:0 0 8px 2px rgba(220,38,38,.85);
    animation:arlaser 2s ease-in-out infinite}
@keyframes arlaser {0%,100% {transform:translateY(0)}
    50% {transform:translateY(29vh)}}
.arf .scan-msg {position:absolute;bottom:120px;left:10%;right:10%;
    text-align:center;color:#fff;font-size:14px;font-weight:600;
    text-shadow:0 1px 4px rgba(0,0,0,.8)}
.arf .scan-btns {position:absolute;bottom:26px;left:10%;right:10%;
    display:flex;gap:10px}
.arf .scan-btns button {flex:1;height:50px;font-size:14px;font-weight:700;
    border-radius:8px;border:1px solid #fff;background:rgba(255,255,255,.14);
    color:#fff}
.arf .scan-btns button.atv {background:#2563eb;border-color:#2563eb}
.arf .scan-modos {position:absolute;top:14px;left:8%;right:8%;display:flex;
    gap:8px;z-index:2}
.arf .scan-modos button {flex:1;height:42px;font-size:13px;font-weight:700;
    border-radius:8px;border:1px solid #fff;background:rgba(255,255,255,.14);
    color:#fff}
.arf .scan-modos button.atv {background:#2563eb;border-color:#2563eb}
.arf .scan.foto .scan-modos {display:none}
.arf #arf-pendwrap[hidden] {display:none}
.arf .pend-bar {display:flex;align-items:center;gap:8px;background:#fffbeb;
    border:1px solid #fde68a;border-radius:8px;color:#92400e;
    font-size:13px;font-weight:600;padding:8px 12px;margin-bottom:12px}
.arf .pend-bar .pend-sync {margin-left:auto;height:36px;padding:0 14px;
    font-size:13px;font-weight:700;border-radius:8px;border:1px solid #1d4ed8;
    color:#fff;cursor:pointer;background:linear-gradient(180deg,#2563eb,#1d4ed8)}
.arf .pend-bar .pend-tog {width:36px;height:36px;border-radius:8px;
    border:1px solid #d5c07a;background:transparent;color:#92400e;
    font-size:13px;cursor:pointer}
.arf .pend-lista[hidden] {display:none}
.arf .pend-card {border:1px solid #fca5a5;border-radius:10px;background:#fff;
    padding:10px;margin-bottom:8px}
.arf .pend-card.ok {border-color:#86efac;background:#f0fdf4}
.arf .pend-card .t1 {font-size:14px;font-weight:700;display:flex;
    gap:8px;align-items:center}
.arf .pend-card .t2 {font-size:12px;color:#5d7185;margin-top:2px;
    word-break:break-all}
.arf .pend-card .pbar {height:8px;background:#dbe4ee;border-radius:4px;
    overflow:hidden;margin-top:8px}
.arf .pend-card .pbar[hidden] {display:none}
.arf .pend-card .pfill {height:100%;width:0;background:#2563eb;
    transition:width .15s}
.arf .pend-card .st {margin:6px 0 0;font-size:13px;font-weight:600;
    min-height:16px}
.arf .pend-card .st.ok {color:#15803d}
.arf .pend-card .st.erro {color:#b91c1c}
.arf .pend-card .ac {display:flex;gap:8px;margin-top:8px}
.arf .pend-card .ac button {flex:1;height:42px;font-size:13px;font-weight:700;
    border-radius:8px;border:1px solid #9db2c4;background:#eef3f8;
    color:#33475c;cursor:pointer}
.arf .pend-card .ac button.env {background:#2563eb;border-color:#2563eb;
    color:#fff}
.arf .pend-card .ac button.del {flex:0 0 50px}
.arf .pend-card .ac button:disabled {opacity:.45}
</style>

<div class="arf">
<a href="<?= url('menu') ?>" class="voltar">&#8592; Voltar</a>
<h1>&#128247; Registrar N.F. — Recebimento</h1>
<p class="sub">Fotografe a nota (1 ou mais páginas) ou anexe o PDF.
Ela ficará disponível para carregar na inclusão do Registro de AR.</p>

<div id="arf-pendwrap" hidden>
    <div class="pend-bar">
        <span>&#10514; <b id="arf-pendqtd"></b> aguardando envio neste aparelho</span>
        <button type="button" class="pend-sync" id="arf-pendsync">&#8635; Sincronizar</button>
        <button type="button" class="pend-tog" id="arf-pendtog">&#9662;</button>
    </div>
    <div class="pend-lista" id="arf-pendlista" hidden></div>
</div>

<label>Base</label>
<select id="arf-base"><option value="CONV">Conv</option>
    <option value="MGA">MGA</option></select>

<label>Centro de Custo</label>
<div class="cc-combo">
<input id="arf-centro" autocomplete="off" placeholder="Digite nome ou código">
<button type="button" id="arf-centro-seta" tabindex="-1"
    aria-label="Abrir lista de centros">&#9662;</button>
</div>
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
<p class="guia">Aponte a câmera para o código de barras ou os 44 números
da chave — ou fotografe bem de perto só a área da chave.</p>
<div class="btns">
    <button type="button" id="arf-scanbtn">&#128250; Ler pela Câmera</button>
    <button type="button" id="arf-chavebtn">&#128247; Foto da Chave</button>
    <button type="button" id="arf-digbtn">&#9000; Digitar Chave</button>
</div>
<div id="arf-digbox" hidden>
    <input type="text" id="arf-chavedig" inputmode="numeric" maxlength="60"
        placeholder="Digite a chave de acesso (44 ou 50 dígitos)">
    <button type="button" id="arf-digok">Confirmar</button>
</div>
<input type="file" id="arf-chavefile" accept="image/*" capture="environment" hidden>
<div id="arf-chavebox" hidden>
    <img id="arf-chavethumb" alt="">
    <p id="arf-chavemsg"></p>
</div>

<div class="scan" id="arf-scan" hidden>
    <video id="arf-scanvid" playsinline muted autoplay></video>
    <div class="scan-mira"></div>
    <div class="scan-laser"></div>
    <div class="scan-modos" id="arf-scanmodos">
        <button type="button" data-modo="barra" class="atv">Cód. barras</button>
        <button type="button" data-modo="qr">QR Code</button>
    </div>
    <p class="scan-msg" id="arf-scanmsg">Aponte para o código de barras da chave</p>
    <div class="scan-btns">
        <button type="button" id="arf-scanler" hidden>&#128247; Tirar foto e ler</button>
        <button type="button" id="arf-scanfoto" hidden>&#128247; Capturar</button>
        <button type="button" id="arf-scancancel">Concluir</button>
    </div>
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
<div class="thumbs" id="arf-thumbsbol"></div>

<div class="btns" style="margin-top:20px">
    <button type="button" id="arf-local">&#10004; Concluir</button>
    <button type="button" class="pri" id="arf-salvar"
        style="flex:1.6">&#10514; Concluir e Transmitir</button>
</div>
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
<script src="<?= url('static/js/quagga.min.js') ?>"></script>
<script src="<?= url('static/js/jsqr.js') ?>"></script>
<script src="<?= url('static/js/tesseract.min.js') ?>"></script>
<script src="<?= url('static/js/ar_local.js') ?>"></script>
<script>
(function () {
    var baseSel = document.getElementById('arf-base'),
        centroInp = document.getElementById('arf-centro'),
        centroSeta = document.getElementById('arf-centro-seta'),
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
        arqs = document.getElementById('arf-arqs'),
        msg = document.getElementById('arf-msg'),
        conf = document.getElementById('arf-conf'),
        btnSalvar = document.getElementById('arf-salvar'),
        btnLocal = document.getElementById('arf-local'),
        fotos = [], pdfFile = null, boletos = [], bolPdf = null,
        chaveFile = null, chaveOk = '',
        centros = [], centroCod = '', centroNome = '',
        voltar = false;

    // digito verificador mod11 da chave de 44 digitos (mesma regra do php)
    function chaveDvOk(k) {
        var mm = parseInt(k.substr(4, 2), 10);
        if (mm < 1 || mm > 12) { return false; }
        var mod = k.substr(20, 2);
        if (mod !== '55' && mod !== '65') { return false; }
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
    // no PC, "Foto da Chave" abre o scanner (webcam le o codigo de
    // barras direto); sem webcam ou no celular, input/arquivo nativo
    document.getElementById('arf-chavebtn').addEventListener('click',
        function () {
            if (!ehMobile() && temCamera()) {
                abrirScan(function () { inChave.click(); });
            } else {
                inChave.click();
            }
        });
    // digitacao manual: se scanner/foto nao leem, o operador abre a nota
    // e digita a chave — mesma validacao local (mes/modelo/DV; 50 NFS-e)
    var digBox = document.getElementById('arf-digbox'),
        digInp = document.getElementById('arf-chavedig');
    document.getElementById('arf-digbtn').addEventListener('click',
        function () {
            digBox.hidden = !digBox.hidden;
            if (!digBox.hidden) { digInp.focus(); }
        });
    function confirmarChaveDig() {
        var d = chaveDoTexto(digInp.value);
        if (!d) {
            chaveBox.hidden = false;
            chaveThumb.hidden = true;
            chaveMsg.className = '';
            chaveMsg.textContent = 'Chave inválida — confira os dígitos '
                + '(44 para NF-e, 50 para NFS-e).';
            digInp.focus();
            return;
        }
        digBox.hidden = true;
        chaveOk = d;
        chaveBox.hidden = false;
        chaveThumb.hidden = !chaveFile;
        chaveMsg.className = 'ok';
        chaveMsg.textContent = '✔ Chave: ' + d;
    }
    document.getElementById('arf-digok').addEventListener('click',
        confirmarChaveDig);
    digInp.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); confirmarChaveDig(); }
    });
    // cadeia local para uma imagem estatica: Quagga (1D) -> jsQR ->
    // ZXing (multi). Resolve a chave ou null (sem tocar no servidor).
    function lerChaveDaImagem(urlImg) {
        return new Promise(function (resolve) {
            var done = false;
            function fim(d) {
                if (!done) { done = true; resolve(d); }
            }
            function tentaQr() {
                var im = new Image();
                im.onload = function () {
                    var cv = document.createElement('canvas');
                    cv.width = Math.min(im.naturalWidth, 1600);
                    cv.height = Math.round(im.naturalHeight
                        * cv.width / im.naturalWidth);
                    var ctx = cv.getContext('2d');
                    ctx.drawImage(im, 0, 0, cv.width, cv.height);
                    if (window.jsQR) {
                        var img = ctx.getImageData(0, 0, cv.width,
                                cv.height),
                            q = jsQR(img.data, cv.width, cv.height),
                            d = q && q.data ? chaveDoTexto(q.data) : null;
                        if (d) { return fim(d); }
                    }
                    tentaZxing();
                };
                im.onerror = tentaZxing;
                im.src = urlImg;
            }
            function tentaZxing() {
                if (!window.ZXing) { return fim(null); }
                new ZXing.BrowserMultiFormatReader()
                    .decodeFromImageUrl(urlImg)
                    .then(function (r) { fim(chaveDoTexto(r.getText())); })
                    .catch(function () { fim(null); });
            }
            if (window.Quagga) {
                Quagga.decodeSingle({src: urlImg, numOfWorkers: 0,
                    locate: true,
                    decoder: {readers: ['code_128_reader', 'i2of5_reader',
                        'ean_reader', 'code_39_reader',
                        'codabar_reader']}},
                    function (res) {
                        var d = chaveDoTexto(res && res.codeResult
                            && res.codeResult.code);
                        if (d) { return fim(d); }
                        tentaQr();
                    });
            } else { tentaQr(); }
        });
    }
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
            chaveThumb.hidden = false;
            chaveThumb.src = URL.createObjectURL(c);
            var u = URL.createObjectURL(c);
            lerChaveDaImagem(u).then(function (d) {
                URL.revokeObjectURL(u);
                if (d) {
                    chaveOk = d;
                    chaveMsg.className = 'ok';
                    chaveMsg.textContent = '✔ Chave: ' + d;
                    return;
                }
                // sem leitura no aparelho: o servidor tenta o OCR
                // da foto na hora e devolve a chave se achar
                chaveMsg.textContent = 'Lendo a chave no servidor…';
                var fd2 = new FormData();
                fd2.append('foto', c, 'chave.jpg');
                fetch(<?= json_encode(url('ar-chave-ler')) ?>,
                        {method: 'POST', body: fd2})
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        if (j.ok && j.chave) {
                            chaveOk = j.chave;
                            chaveMsg.className = 'ok';
                            chaveMsg.textContent = '✔ Chave: ' + j.chave;
                        } else {
                            chaveMsg.textContent =
                                'Foto anexada — a chave será lida '
                                + 'na fila de importação.';
                        }
                    })
                    .catch(function () {
                        chaveMsg.textContent =
                            'Foto anexada — a chave será lida '
                            + 'na fila de importação.';
                    });
            });
        });
    });

    // leitor de camera: UM stream, 3 motores —
    //   barra: Quagga2 (Code128 do DANFE) por frame a cada 350ms
    //   qr:    jsQR por frame a cada 300ms (QR de NFC-e traz a chave)
    //   foto -> OCR: Tesseract.js no frame capturado, toque "Tirar foto e ler"
    var scanEl = document.getElementById('arf-scan'),
        scanVid = document.getElementById('arf-scanvid'),
        scanMsg = document.getElementById('arf-scanmsg'),
        scanLerBtn = document.getElementById('arf-scanler'),
        scanFotoBtn = document.getElementById('arf-scanfoto'),
        scanTimer = null, scanBusy = false,
        // 'scan' = leitura da chave | 'foto' = captura de imagem (PC/webcam)
        scanModo = 'scan', scanFotoCb = null, scanFotoN = 0,
        scanMotor = 'barra', zxingReader = null, cameraReabrindo = false,
        // BarcodeDetector nativo (Chrome/Android le no hardware —
        // muito mais rapido que qualquer lib JS por frame)
        bdDet = (function () {
            try {
                return 'BarcodeDetector' in window
                    ? new BarcodeDetector({formats: ['code_128',
                        'code_39', 'itf', 'codabar', 'ean_13']})
                    : null;
            } catch (e) { return null; }
        })();

    // touch = celular (input nativo abre a camera em alta resolucao);
    // desktop = webcam via overlay
    function ehMobile() {
        return 'ontouchstart' in window || navigator.maxTouchPoints > 0;
    }
    function temCamera() {
        return !!(navigator.mediaDevices
            && navigator.mediaDevices.getUserMedia);
    }

    function scanSucesso(d) {
        fecharScan();
        chaveOk = d;
        chaveBox.hidden = false;
        chaveThumb.hidden = !chaveFile;
        chaveMsg.className = 'ok';
        chaveMsg.textContent = '✔ Chave: ' + d;
    }
    function tocarVideo() {
        var p = scanVid.play();
        if (p && p.catch) { p.catch(function () {}); }
    }
    function fecharScan() {
        scanEl.hidden = true;
        pararZxing();
        if (scanTimer) { clearInterval(scanTimer); scanTimer = null; }
        if (scanVid.srcObject) {
            scanVid.srcObject.getTracks().forEach(function (t) { t.stop(); });
            scanVid.srcObject = null;
        }
        scanBusy = false;
        scanModo = 'scan'; scanFotoCb = null; scanFotoN = 0;
        scanMotor = 'barra'; ultimoLido = '';
        scanFotoBtn.hidden = true; scanLerBtn.hidden = true;
        scanEl.classList.remove('foto');
    }
    // modo captura: abre a webcam, cada toque em Capturar gera uma foto
    // (pages/boletos no PC); continua aberta para varias capturas
    function abrirFoto(cb, fallback) {
        if (!temCamera()) { fallback(); return; }
        scanModo = 'foto'; scanFotoCb = cb; scanFotoN = 0;
        scanFotoBtn.hidden = false; scanLerBtn.hidden = true;
        scanEl.classList.add('foto');
        scanEl.hidden = false;
        scanMsg.textContent = 'Enquadre a nota/boleto e toque em Capturar';
        navigator.mediaDevices.getUserMedia(
                {video: {facingMode: 'environment'}, audio: false})
            .then(function (st) {
                scanVid.srcObject = st;
                scanVid.onloadedmetadata = tocarVideo;
                tocarVideo();
            })
            .catch(function () { fecharScan(); fallback(); });
    }
    scanFotoBtn.addEventListener('click', function () {
        if (scanModo !== 'foto' || !scanFotoCb || !scanVid.videoWidth) {
            return;
        }
        var cv = document.createElement('canvas'),
            w = Math.min(scanVid.videoWidth, 1600),
            h = Math.round(scanVid.videoHeight * w / scanVid.videoWidth);
        cv.width = w; cv.height = h;
        cv.getContext('2d').drawImage(scanVid, 0, 0, w, h);
        cv.toBlob(function (b) {
            if (!b) { return; }
            scanFotoCb(b);
            scanFotoN++;
            scanMsg.textContent = '✔ ' + scanFotoN
                + (scanFotoN === 1 ? ' foto capturada' : ' fotos capturadas')
                + ' — capture outra ou toque em Concluir';
        }, 'image/jpeg', 0.85);
    });
    // frame do video -> canvas (compartilhado pelos 3 motores)
    function frameCanvas(maxW) {
        if (!scanVid.videoWidth) { return null; }
        var w = Math.min(scanVid.videoWidth, maxW || 1400),
            h = Math.round(scanVid.videoHeight * w / scanVid.videoWidth),
            cv = document.createElement('canvas');
        cv.width = w; cv.height = h;
        cv.getContext('2d').drawImage(scanVid, 0, 0, w, h);
        return cv;
    }
    // extrai a chave de qualquer texto: 44 com DV; 50 (NFS-e);
    // textos maiores (URL de QR) -> janela deslizante de 44 com DV
    function chaveDoTexto(t) {
        var d = String(t || '').replace(/\D/g, ''), i, s;
        if (d.length === 44) { return chaveDvOk(d) ? d : null; }
        if (d.length === 50) { return d; }
        if (d.length > 44) {
            for (i = 0; i + 44 <= d.length; i++) {
                s = d.substr(i, 44);
                if (chaveDvOk(s)) { return s; }
            }
        }
        return null;
    }
    // feedback: codigo decodificado que nao e a chave da nota
    var ultimoLido = '';
    function leuSemChave(txt) {
        if (scanModo !== 'scan' || !txt) { return; }
        var t = String(txt);
        if (t === ultimoLido) { return; }
        ultimoLido = t;
        scanMsg.textContent = 'Li "' + (t.length > 30 ? t.substr(0, 30) + '…' : t)
            + '" — não é a chave da nota, continue apontando';
    }
    // motor de barras: ZXing com TRY_HARDER lendo o video direto —
    // resolve o primeiro codigo que decodificar; se o texto nao for a
    // chave, reabre o ciclo. Quagga por frame fica como fallback.
    function pararZxing() {
        if (!zxingReader) { return; }
        try { zxingReader.reset(); } catch (e) {}
        zxingReader = null;
        // o reset da ZXing pode parar as tracks do nosso stream —
        // se a camera morreu com o overlay aberto, reabre
        var st = scanVid.srcObject,
            vivo = st && st.getVideoTracks().some(function (t) {
                return t.readyState === 'live';
            });
        if (!vivo && !scanEl.hidden && scanModo === 'scan') {
            cameraReabrindo = true;
            navigator.mediaDevices.getUserMedia(
                    {video: {facingMode: 'environment',
                             width: {ideal: 1920}}, audio: false})
                .then(function (st2) {
                    cameraReabrindo = false;
                    if (scanEl.hidden) {
                        st2.getTracks().forEach(function (t) { t.stop(); });
                        return;
                    }
                    scanVid.srcObject = st2;
                    scanVid.onloadedmetadata = tocarVideo;
                    tocarVideo();
                    // barra via ZXing ficou pendente — recria o reader
                    // e volta o loop por frame com a camera nova
                    if (scanMotor === 'barra' && !bdDet) {
                        if (!zxingReader) { iniciarZxing(); }
                        if (scanTimer) { clearInterval(scanTimer); }
                        scanTimer = setInterval(lerFrame, 300);
                    }
                })
                .catch(function () { cameraReabrindo = false; });
        }
    }
    function iniciarZxing() {
        if (!window.ZXing || !ZXing.BrowserMultiFormatReader) { return false; }
        var hints = new Map();
        try {
            hints.set(ZXing.DecodeHintType.TRY_HARDER, true);
            hints.set(ZXing.DecodeHintType.POSSIBLE_FORMATS, [
                ZXing.BarcodeFormat.CODE_128, ZXing.BarcodeFormat.ITF,
                ZXing.BarcodeFormat.CODE_39, ZXing.BarcodeFormat.CODABAR,
                ZXing.BarcodeFormat.EAN_13]);
        } catch (e) {}
        zxingReader = new ZXing.BrowserMultiFormatReader(hints);
        try { zxingReader.timeBetweenDecodingAttempts = 150; } catch (e) {}
        return true;
    }
    // barras (Quagga2) e QR (jsQR) correm por frame num timer
    function lerFrame() {
        if (scanBusy || scanModo !== 'scan') { return; }
        var cv = frameCanvas(1400);
        if (!cv) { return; }
        if (scanMotor === 'barra' && bdDet) {
            scanBusy = true;
            bdDet.detect(scanVid).then(function (arr) {
                scanBusy = false;
                arr = arr || [];
                for (var i = 0; i < arr.length; i++) {
                    var dd = chaveDoTexto(arr[i].rawValue);
                    if (dd) { scanSucesso(dd); return; }
                }
                if (arr.length) { leuSemChave(arr[0].rawValue); }
            }).catch(function () { scanBusy = false; });
            return;
        }
        if (scanMotor === 'barra' && zxingReader) {
            scanBusy = true;
            try {
                var rz = zxingReader.decode(scanVid),
                    dz = chaveDoTexto(rz && rz.getText ? rz.getText() : '');
                scanBusy = false;
                if (dz) { scanSucesso(dz); return; }
                if (rz && rz.getText) { leuSemChave(rz.getText()); }
            } catch (e) {
                // NotFound = nenhum codigo neste frame — normal, segue tentando
                scanBusy = false;
            }
            return;
        }
        if (scanMotor === 'barra' && window.Quagga) {
            scanBusy = true;
            Quagga.decodeSingle({
                src: cv.toDataURL('image/jpeg', 0.85),
                numOfWorkers: 0, locate: true,
                decoder: {readers: ['code_128_reader', 'i2of5_reader',
                    'ean_reader', 'code_39_reader']}
            }, function (res) {
                scanBusy = false;
                var code = res && res.codeResult && res.codeResult.code,
                    d = chaveDoTexto(code);
                if (d) { scanSucesso(d); return; }
                if (code) { leuSemChave(code); }
            });
        } else if (scanMotor === 'qr' && window.jsQR) {
            var img = cv.getContext('2d')
                        .getImageData(0, 0, cv.width, cv.height),
                q = jsQR(img.data, cv.width, cv.height,
                         {inversionAttempts: 'dontInvert'});
            if (q && q.data) {
                var d2 = chaveDoTexto(q.data);
                if (d2) { scanSucesso(d2); return; }
                leuSemChave(q.data);
            }
        }
    }
    // OCR dos numeros impressos — Tesseract.js local (sem ir ao servidor)
    function lerOcrAgora() {
        if (scanBusy || !window.Tesseract) { return; }
        var cv = frameCanvas(2000);
        if (!cv) { return; }
        scanBusy = true;
        scanMsg.textContent = 'Lendo os números…';
        Tesseract.recognize(cv, 'eng', {
            workerPath: <?= json_encode(url('static/js/tesseract-worker.min.js')) ?>,
            corePath: <?= json_encode(url('static/js/tesseract-core-simd.wasm.js')) ?>,
            langPath: <?= json_encode(url('static/js')) ?>,
            gzip: false,
            tessedit_char_whitelist: '0123456789'
        }).then(function (res) {
            scanBusy = false;
            var d = chaveDoTexto(res && res.data && res.data.text);
            if (d) { scanSucesso(d); return; }
            scanMsg.textContent =
                'Não li a chave — aproxime e toque em Tirar foto e ler';
        }).catch(function () {
            scanBusy = false;
            scanMsg.textContent = 'Falha no OCR — toque em Tirar foto e ler';
        });
    }
    function setMotor(m) {
        scanMotor = m;
        pararZxing();
        if (scanTimer) { clearInterval(scanTimer); scanTimer = null; }
        scanLerBtn.hidden = false;
        document.querySelectorAll('#arf-scanmodos button')
            .forEach(function (b) {
                b.classList.toggle('atv', b.dataset.modo === m);
            });
        if (m === 'barra') {
            ultimoLido = '';
            scanMsg.textContent = 'Aponte para o código de barras da chave'
                + ' (motor: ' + (bdDet ? 'nativo' :
                    (window.ZXing ? 'ZXing' : 'Quagga')) + ')';
            if (cameraReabrindo) {
                scanTimer = setInterval(lerFrame, 180);
            } else if (bdDet) { scanTimer = setInterval(lerFrame, 180); }
            else if (iniciarZxing()) {
                scanTimer = setInterval(lerFrame, 300);
            } else {
                scanTimer = setInterval(lerFrame, 350);
            }
        } else {
            scanMsg.textContent = 'Aponte para o QR Code da nota';
            scanTimer = setInterval(lerFrame, 300);
        }
    }
    document.querySelectorAll('#arf-scanmodos button')
        .forEach(function (b) {
            b.addEventListener('click', function () {
                setMotor(b.dataset.modo);
            });
        });
    scanLerBtn.addEventListener('click', lerOcrAgora);
    function abrirScan(fallback) {
        if (!temCamera()) {
            if (fallback) { fallback(); return; }
            chaveBox.hidden = false;
            chaveMsg.className = '';
            chaveMsg.textContent =
                'Câmera ao vivo indisponível neste acesso '
                + '(precisa de HTTPS) — use a Foto da Chave.';
            return;
        }
        scanModo = 'scan';
        scanEl.classList.remove('foto');
        scanEl.hidden = false;
        scanLerBtn.hidden = false;
        scanMsg.textContent = 'Abrindo a câmera…';
        navigator.mediaDevices.getUserMedia(
                {video: {facingMode: 'environment',
                         width: {ideal: 1920}}, audio: false})
            .then(function (st) {
                scanVid.srcObject = st;
                scanVid.onloadedmetadata = tocarVideo;
                tocarVideo();
                setMotor('barra');
            })
            .catch(function () {
                fecharScan();
                if (fallback) { fallback(); return; }
                chaveBox.hidden = false;
                chaveMsg.textContent =
                    'Não consegui abrir a câmera — use a '
                    + 'Foto da Chave.';
            });
    }
    document.getElementById('arf-scanbtn').addEventListener('click',
        function () { abrirScan(null); });
    document.getElementById('arf-scancancel').addEventListener('click',
        fecharScan);

    // ============ FILA LOCAL (ex-tela Transmitir) ============
    var pendWrap = document.getElementById('arf-pendwrap'),
        pendQtd = document.getElementById('arf-pendqtd'),
        pendLista = document.getElementById('arf-pendlista'),
        pendSync = document.getElementById('arf-pendsync'),
        pendTog = document.getElementById('arf-pendtog'),
        pendItens = [], pendEnviando = false;

    function pendDuas(v) { return (v < 10 ? '0' : '') + v; }
    function pendFmt(ts) {
        var d = new Date(ts);
        return pendDuas(d.getDate()) + '/' + pendDuas(d.getMonth() + 1)
            + ' ' + pendDuas(d.getHours()) + ':' + pendDuas(d.getMinutes());
    }
    function pendResumo(n) {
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
    function pendCarregar() {
        if (!window.ARLocal) { return; }
        ARLocal.listar().then(function (l) {
            pendItens = (l || []).sort(function (a, b) {
                return a.criadoEm - b.criadoEm;
            });
            pendItens.forEach(function (n) { n.stt = n.stt || 'pend'; });
            pendDesenhar();
        }).catch(function () {});
    }
    function pendDesenhar() {
        var pend = pendItens.filter(function (n) { return n.stt !== 'ok'; });
        pendWrap.hidden = !pend.length;
        pendQtd.textContent = pend.length
            + (pend.length === 1 ? ' nota' : ' notas');
        pendSync.disabled = !pend.length;
        pendLista.replaceChildren();
        pend.forEach(function (n) { pendLista.append(pendCard(n)); });
    }
    function pendCard(n) {
        var c = document.createElement('div');
        c.className = 'pend-card ' + (n.stt === 'ok' ? 'ok' : 'pend');
        c.dataset.id = n.id;
        var t1 = document.createElement('div');
        t1.className = 't1';
        var ico = document.createElement('span');
        ico.className = 'ico';
        ico.textContent = n.stt === 'ok' ? '\u279C' : '\u25CF';
        var ttl = document.createElement('span');
        ttl.textContent = 'Pedido ' + n.pedido + ' — '
            + (n.centroNome || n.centro);
        t1.append(ico); t1.append(ttl);
        var t2 = document.createElement('div');
        t2.className = 't2';
        t2.textContent = (n.chave ? 'Chave: ' + n.chave + ' | ' : '')
            + pendResumo(n) + ' | ' + pendFmt(n.criadoEm);
        var pb = document.createElement('div');
        pb.className = 'pbar'; pb.hidden = true;
        var pf = document.createElement('div');
        pf.className = 'pfill'; pb.append(pf);
        var st = document.createElement('p');
        st.className = 'st' + (n.stt === 'ok' ? ' ok' : ' erro');
        st.textContent = n.stt === 'ok'
            ? '\u279C Concluído — registro #' + (n.regId || '')
            : (n.stt === 'erro'
                ? '\u2716 Pendente — ' + (n.stMsg || 'falha na sincronização')
                : '\u2716 Pendente de sincronização');
        var ac = document.createElement('div');
        ac.className = 'ac';
        var be = document.createElement('button');
        be.type = 'button'; be.className = 'env';
        be.textContent = '\u21EA Sincronizar';
        var bd = document.createElement('button');
        bd.type = 'button'; bd.className = 'del';
        bd.textContent = '\u2715';
        var ui = {pb: pb, pf: pf, st: st, be: be, bd: bd};
        if (n.stt === 'ok') {
            ac.hidden = true;
        } else {
            be.addEventListener('click', function () {
                pendTransmitir(n, ui, false, false);
            });
            bd.addEventListener('click', function () {
                if (!confirm('Descartar esta nota do aparelho?\n'
                    + 'Pedido ' + n.pedido + ' — ' + pendResumo(n))) { return; }
                ARLocal.remover(n.id).then(function () {
                    pendItens = pendItens.filter(
                        function (x) { return x.id !== n.id; });
                    pendDesenhar();
                });
            });
        }
        ac.append(be); ac.append(bd);
        c.append(t1); c.append(t2); c.append(pb); c.append(st); c.append(ac);
        return c;
    }
    function pendTransmitir(n, ui, forcar, lote) {
        return new Promise(function (res) {
            if (!navigator.onLine) {
                ui.st.className = 'st erro';
                ui.st.textContent = '\u2716 Pendente — sem conexão, a nota '
                    + 'fica guardada até a internet voltar.';
                n.stt = 'erro'; n.stMsg = 'sem conexão';
                res();
                return;
            }
            ui.be.disabled = true; ui.bd.disabled = true;
            ui.pb.hidden = false; ui.pf.style.width = '0%';
            ui.st.className = 'st'; ui.st.textContent = 'Sincronizando…';
            var xhr = new XMLHttpRequest();
            xhr.open('POST', <?= json_encode(url('ar-foto-salvar')) ?>);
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
                    n.stt = 'ok'; n.regId = j.id;
                    ui.st.className = 'st ok';
                    ui.st.textContent = '\u279C Concluído — registro #' + j.id
                        + (j.chave ? ' | chave: ' + j.chave : '');
                    ARLocal.remover(n.id).then(function () {
                        pendItens = pendItens.filter(
                            function (x) { return x.id !== n.id; });
                        pendDesenhar();
                        res();
                    });
                } else if (j && j.confirma) {
                    ui.be.disabled = false; ui.bd.disabled = false;
                    ui.st.textContent = '';
                    if (!lote && confirm(j.aviso)) {
                        pendTransmitir(n, ui, true, lote).then(res);
                    } else {
                        n.stt = 'erro';
                        n.stMsg = lote ? 'precisa de confirmação'
                            : 'sincronização cancelada';
                        ui.st.className = 'st erro';
                        ui.st.textContent = '\u2716 Pendente — ' + n.stMsg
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
                    ui.st.textContent = '\u2716 Pendente — ' + n.stMsg;
                    res();
                }
            };
            xhr.onerror = function () {
                n.stt = 'erro'; n.stMsg = 'falha de rede';
                ui.be.disabled = false; ui.bd.disabled = false;
                ui.st.className = 'st erro';
                ui.st.textContent = '\u2716 Pendente — falha de rede, '
                    + 'confira a conexão e tente de novo.';
                res();
            };
            xhr.send(ARLocal.montarFd(n, forcar));
        });
    }
    // sincroniza todas em sequencia (duplicidade pede confirmacao so
    // no envio individual)
    function pendSyncTudo() {
        if (pendEnviando) { return; }
        var fila = pendItens.filter(function (n) { return n.stt !== 'ok'; });
        if (!fila.length) { return; }
        pendEnviando = true;
        pendSync.disabled = true;
        var i = 0;
        function prox() {
            if (i >= fila.length) {
                pendEnviando = false;
                pendSync.disabled = false;
                pendDesenhar();
                return;
            }
            var n = fila[i++],
                c = pendLista.querySelector('[data-id="' + n.id + '"]');
            if (!c) { prox(); return; }
            pendTransmitir(n, {
                pb: c.querySelector('.pbar'),
                pf: c.querySelector('.pfill'),
                st: c.querySelector('.st'),
                be: c.querySelector('.env'),
                bd: c.querySelector('.del')
            }, false, true).then(prox);
        }
        prox();
    }
    pendSync.addEventListener('click', function () {
        pendLista.hidden = false;
        pendSyncTudo();
    });
    pendTog.addEventListener('click', function () {
        pendLista.hidden = !pendLista.hidden;
    });
    // internet voltou: recarrega a faixa e tenta sincronizar sozinho
    window.addEventListener('online', function () {
        pendCarregar();
        setTimeout(pendSyncTudo, 1500);
    });
    pendCarregar();

    function carregarCentros() {
        centros = []; centroCod = ''; centroNome = '';
        centroInp.value = '';
        centroInp.placeholder = 'carregando centros…';
        lista.hidden = true;
        var key = 'arf-centros-' + baseSel.value;
        fetch(<?= json_encode(url('consulta-ccusto')) ?> +
                '?ctx=ar&base=' + encodeURIComponent(baseSel.value))
            .then(function (r) { return r.json(); })
            .then(function (j) {
                centros = j.ok ? (j.linhas || []) : [];
                if (centros.length) {
                    try {
                        localStorage.setItem(key, JSON.stringify(centros));
                    } catch (e0) {}
                }
                centroInp.placeholder = centros.length
                    ? 'Digite nome ou código' : '(nenhum centro)';
            })
            .catch(function () {
                // sem rede: usa a lista guardada da ultima vez online
                try {
                    centros = JSON.parse(localStorage.getItem(key)) || [];
                } catch (e1) { centros = []; }
                centroInp.placeholder = centros.length
                    ? 'Digite nome ou código (offline)'
                    : 'erro ao carregar centros';
            });
    }
    baseSel.addEventListener('change', carregarCentros);
    carregarCentros();

    // pesquisa local: digita "mahay" -> lista os centros que contem no
    // codigo ou no nome; um toque escolhe
    // combobox: digita filtra; seta abre a lista inteira (ja restrita
    // aos centros do grupo pelo servidor)
    function mostrarLista() {
        var t = centroInp.value.trim().toLowerCase();
        lista.replaceChildren();
        var ach = centros.filter(function (r) {
            return !t
                || (r.Centro_CodC || '').toLowerCase().indexOf(t) >= 0
                || (r.Centro_Nome || '').toLowerCase().indexOf(t) >= 0;
        });
        if (!ach.length) {
            var d0 = document.createElement('div');
            d0.textContent = 'Nenhum centro encontrado.';
            lista.append(d0);
            lista.hidden = false;
            return;
        }
        ach.slice(0, 80).forEach(function (r) {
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
    }
    centroInp.addEventListener('input', function () {
        centroCod = ''; centroNome = '';
        if (!centroInp.value.trim()) { lista.hidden = true; return; }
        mostrarLista();
    });
    // mousedown preventDefault: nao tira o foco do input (senao o blur
    // esconderia a lista logo apos a seta abrir)
    centroSeta.addEventListener('mousedown', function (ev) {
        ev.preventDefault();
    });
    centroSeta.addEventListener('click', function () {
        if (lista.hidden) { mostrarLista(); } else { lista.hidden = true; }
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
        !boletos.length && !bolPdf && add('🧾 sem boletos');
        function add(t) {
            var d = document.createElement('div');
            d.textContent = t; arqs.append(d);
        }
    }
    document.getElementById('arf-add').addEventListener('click',
        function () {
            if (!ehMobile() && temCamera()) {
                abrirFoto(function (b) {
                    fotos.push(b);
                    renderThumbs(thumbs, fotos); renderArqs();
                }, function () { inFotos.click(); });
            } else {
                inFotos.click();
            }
        });
    document.getElementById('arf-pdfbtn').addEventListener('click',
        function () { inPdf.click(); });
    document.getElementById('arf-bolbtn').addEventListener('click',
        function () {
            if (!ehMobile() && temCamera()) {
                abrirFoto(function (b) {
                    boletos.push(b);
                    renderThumbs(thumbsBol, boletos); renderArqs();
                }, function () { inBol.click(); });
            } else {
                inBol.click();
            }
        });
    document.getElementById('arf-bolpdfbtn').addEventListener('click',
        function () { inBolPdf.click(); });
    inBolPdf.addEventListener('change', function () {
        bolPdf = inBolPdf.files[0] || null; inBolPdf.value = '';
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
        btnLocal.textContent = '← Voltar';
    });

    // valida o formulario — usada pelos dois botoes de conclusao
    function validar() {
        msg.className = ''; msg.textContent = '';
        var ped = parseInt(pedInp.value, 10) || 0;
        if (!centroCod) { msg.className = 'erro';
            msg.textContent = 'Selecione o Centro de Custo na lista.'; return 0; }
        if (ped <= 0) { msg.className = 'erro';
            msg.textContent = 'Informe o número do pedido.'; return 0; }
        if (!fotos.length && !pdfFile) { msg.className = 'erro';
            msg.textContent = 'Anexe ao menos uma foto ou PDF da nota.'; return 0; }
        return ped;
    }

    // Guardar: grava a captura no aparelho (IndexedDB) — a faixa amarela
    // no topo sincroniza quando a internet voltar
    function salvarLocal() {
        var ped = validar();
        if (!ped) { return; }
        if (!window.ARLocal) {
            msg.className = 'erro';
            msg.textContent = 'Este navegador não permite guardar a nota '
                + 'localmente — conecte e transmita.';
            return;
        }
        btnLocal.disabled = true;
        ARLocal.add({
            criadoEm: Date.now(),
            base: baseSel.value, centro: centroCod,
            centroNome: centroNome, pedido: ped,
            chave: chaveOk, chaveFile: chaveFile,
            fotos: fotos.slice(), pdfFile: pdfFile,
            boletos: boletos.slice(), bolPdf: bolPdf
        }).then(function (id) {
            btnLocal.disabled = false;
            msg.className = 'ok';
            msg.textContent = '✔ Nota guardada no aparelho (#' + id + ').'
                + '\nEla fica na faixa amarela acima até sincronizar.';
            conf.hidden = false;
            pendCarregar();
        }).catch(function () {
            btnLocal.disabled = false;
            msg.className = 'erro';
            msg.textContent = 'Não consegui guardar no aparelho.';
        });
    }
    btnLocal.addEventListener('click', function () {
        if (voltar) {
            location.href = <?= json_encode(url('menu')) ?>;
            return;
        }
        salvarLocal();
    });

    // Concluir e Transmitir: sobe para a fila msoft.AR_Temp agora
    btnSalvar.addEventListener('click', function () {
        if (voltar) {
            location.href = <?= json_encode(url('menu')) ?>;
            return;
        }
        if (!validar()) { return; }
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
        fd.append('sembol', (!boletos.length && !bolPdf) ? '1' : '0');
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
            // sem conexao/falha de rede: guarda no aparelho sozinho —
            // a faixa amarela sincroniza quando a internet voltar
            if (window.ARLocal) {
                salvarLocal();
                return;
            }
            msg.className = 'erro';
            msg.textContent = 'Falha de rede no envio.';
        };
        xhr.send(fd);
    }
})();
</script>
