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
        <button type="button" data-modo="ocr">Números (OCR)</button>
    </div>
    <p class="scan-msg" id="arf-scanmsg">Aponte para o código de barras da chave</p>
    <div class="scan-btns">
        <button type="button" id="arf-scanler" hidden>&#128250; Ler agora</button>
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
    //   ocr:   Tesseract.js NO NAVEGADOR (digitos), toque "Ler agora"
    var scanEl = document.getElementById('arf-scan'),
        scanVid = document.getElementById('arf-scanvid'),
        scanMsg = document.getElementById('arf-scanmsg'),
        scanLerBtn = document.getElementById('arf-scanler'),
        scanFotoBtn = document.getElementById('arf-scanfoto'),
        scanTimer = null, scanBusy = false,
        // 'scan' = leitura da chave | 'foto' = captura de imagem (PC/webcam)
        scanModo = 'scan', scanFotoCb = null, scanFotoN = 0,
        scanMotor = 'barra';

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
    function fecharScan() {
        scanEl.hidden = true;
        if (scanTimer) { clearInterval(scanTimer); scanTimer = null; }
        if (scanVid.srcObject) {
            scanVid.srcObject.getTracks().forEach(function (t) { t.stop(); });
            scanVid.srcObject = null;
        }
        scanBusy = false;
        scanModo = 'scan'; scanFotoCb = null; scanFotoN = 0;
        scanMotor = 'barra';
        scanFotoBtn.hidden = true; scanLerBtn.hidden = true;
        scanEl.classList.remove('foto');
    }
    // modo captura: abre a webcam, cada toque em Capturar gera uma foto
    // (pages/boletos no PC); continua aberta para varias capturas
    function abrirFoto(cb, fallback) {
        if (!temCamera()) { fallback(); return; }
        scanModo = 'foto'; scanFotoCb = cb; scanFotoN = 0;
        scanFotoBtn.hidden = false; scanOcrBtn.hidden = true;
        scanEl.classList.add('foto');
        scanEl.hidden = false;
        scanMsg.textContent = 'Enquadre a nota/boleto e toque em Capturar';
        navigator.mediaDevices.getUserMedia(
                {video: {facingMode: 'environment'}, audio: false})
            .then(function (st) { scanVid.srcObject = st; })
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
    // barras (Quagga2) e QR (jsQR) correm por frame num timer
    function lerFrame() {
        if (scanBusy || scanModo !== 'scan') { return; }
        var cv = frameCanvas(1400);
        if (!cv) { return; }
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
                if (d) { scanSucesso(d); }
            });
        } else if (scanMotor === 'qr' && window.jsQR) {
            var img = cv.getContext('2d')
                        .getImageData(0, 0, cv.width, cv.height),
                q = jsQR(img.data, cv.width, cv.height,
                         {inversionAttempts: 'dontInvert'});
            if (q && q.data) {
                var d2 = chaveDoTexto(q.data);
                if (d2) { scanSucesso(d2); }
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
                'Não li a chave — aproxime e toque em Ler agora';
        }).catch(function () {
            scanBusy = false;
            scanMsg.textContent = 'Falha no OCR — toque em Ler agora';
        });
    }
    function setMotor(m) {
        scanMotor = m;
        if (scanTimer) { clearInterval(scanTimer); scanTimer = null; }
        scanLerBtn.hidden = (m !== 'ocr');
        document.querySelectorAll('#arf-scanmodos button')
            .forEach(function (b) {
                b.classList.toggle('atv', b.dataset.modo === m);
            });
        if (m === 'barra') {
            scanMsg.textContent =
                'Aponte para o código de barras da chave';
            scanTimer = setInterval(lerFrame, 350);
        } else if (m === 'qr') {
            scanMsg.textContent = 'Aponte para o QR Code da nota';
            scanTimer = setInterval(lerFrame, 300);
        } else {
            scanMsg.textContent =
                'Enquadre os números da chave e toque em Ler agora';
            lerOcrAgora();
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
        scanMsg.textContent = 'Abrindo a câmera…';
        navigator.mediaDevices.getUserMedia(
                {video: {facingMode: 'environment',
                         width: {ideal: 1920}}, audio: false})
            .then(function (st) {
                scanVid.srcObject = st;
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

    // Concluir: guarda a captura no aparelho (IndexedDB) para transmitir
    // depois pelo menu Scanner > Transmitir
    btnLocal.addEventListener('click', function () {
        if (voltar) {
            location.href = <?= json_encode(url('menu')) ?>;
            return;
        }
        var ped = validar();
        if (!ped) { return; }
        if (!window.ARLocal) {
            msg.className = 'erro';
            msg.textContent = 'Este navegador não permite guardar a nota '
                + 'localmente — use "Concluir e Transmitir".';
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
                + '\nTransmita em Scanner → Transmitir.';
            conf.hidden = false;
        }).catch(function () {
            btnLocal.disabled = false;
            msg.className = 'erro';
            msg.textContent = 'Não consegui guardar no aparelho — '
                + 'use "Concluir e Transmitir".';
        });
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
            // sem conexao: oferece guardar no aparelho (Scanner > Transmitir)
            if (!navigator.onLine && window.ARLocal &&
                    confirm('Sem conexão com o servidor.\n\n'
                        + 'Guardar a nota no aparelho para transmitir '
                        + 'depois?')) {
                btnLocal.click();
                return;
            }
            msg.className = 'erro';
            msg.textContent = 'Falha de rede no envio.';
        };
        xhr.send(fd);
    }
})();
</script>
