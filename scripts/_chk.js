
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
                    // sem leitura no aparelho: o servidor tenta o OCR
                    // da foto na hora e devolve a chave se achar
                    chaveMsg.textContent = 'Lendo a chave no servidor…';
                    var fd2 = new FormData();
                    fd2.append('foto', c, 'chave.jpg');
                    fetch(0,
                            {method: 'POST', body: fd2})
                        .then(function (r) { return r.json(); })
                        .then(function (j) {
                            if (j.ok && j.chave) {
                                chaveOk = j.chave;
                                chaveMsg.className = 'ok';
                                chaveMsg.textContent =
                                    '✔ Chave: ' + j.chave;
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

    // leitor de camera: ZXing continuo p/ codigo de barras + botao que
    // manda frames p/ o servidor ler os numeros impressos (OCR)
    var scanEl = document.getElementById('arf-scan'),
        scanVid = document.getElementById('arf-scanvid'),
        scanMsg = document.getElementById('arf-scanmsg'),
        scanOcrBtn = document.getElementById('arf-scanocr'),
        scanFotoBtn = document.getElementById('arf-scanfoto'),
        scanReader = null, scanTimer = null, scanOcrOn = false,
        scanBusy = false,
        // 'scan' = leitura da chave | 'foto' = captura de imagem (PC/webcam)
        scanModo = 'scan', scanFotoCb = null, scanFotoN = 0;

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
        if (scanReader) {
            try { scanReader.reset(); } catch (e) {}
            scanReader = null;
        }
        if (scanVid.srcObject) {
            scanVid.srcObject.getTracks().forEach(function (t) { t.stop(); });
            scanVid.srcObject = null;
        }
        scanOcrOn = false; scanBusy = false;
        scanOcrBtn.classList.remove('atv');
        scanModo = 'scan'; scanFotoCb = null; scanFotoN = 0;
        scanFotoBtn.hidden = true; scanOcrBtn.hidden = false;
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
    function lerFrameOcr() {
        if (scanBusy || !scanVid.videoWidth) { return; }
        scanBusy = true;
        var cv = document.createElement('canvas'),
            w = Math.min(scanVid.videoWidth, 1600),
            h = Math.round(scanVid.videoHeight * w / scanVid.videoWidth);
        cv.width = w; cv.height = h;
        cv.getContext('2d').drawImage(scanVid, 0, 0, w, h);
        cv.toBlob(function (b) {
            if (!b) { scanBusy = false; return; }
            var fd3 = new FormData();
            fd3.append('foto', b, 'frame.jpg');
            fetch(0,
                    {method: 'POST', body: fd3})
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    scanBusy = false;
                    if (j.ok && j.chave) { scanSucesso(j.chave); }
                })
                .catch(function () { scanBusy = false; });
        }, 'image/jpeg', 0.85);
    }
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
        scanMsg.textContent =
            'Aponte para o código de barras da chave';
        try {
            scanReader = new ZXing.BrowserMultiFormatReader();
            scanReader.decodeFromConstraints(
                {video: {facingMode: 'environment'}}, scanVid,
                function (r) {
                    if (!r) { return; }
                    var d = String(r.getText() || '')
                        .replace(/\D/g, '');
                    if (d.length === 44 && chaveDvOk(d)) {
                        scanSucesso(d);
                    }
                }).catch(function () {
                    fecharScan();
                    if (fallback) { fallback(); return; }
                    chaveBox.hidden = false;
                    chaveMsg.textContent =
                        'Não consegui abrir a câmera — use a '
                        + 'Foto da Chave.';
                });
        } catch (e) {
            fecharScan();
            if (fallback) { fallback(); }
        }
    }
    document.getElementById('arf-scanbtn').addEventListener('click',
        function () { abrirScan(null); });
    scanOcrBtn.addEventListener('click', function () {
        scanOcrOn = !scanOcrOn;
        scanOcrBtn.classList.toggle('atv', scanOcrOn);
        if (scanOcrOn) {
            scanMsg.textContent =
                'Enquadre os 44 números da chave e aguarde…';
            lerFrameOcr();
            scanTimer = setInterval(lerFrameOcr, 2200);
        } else {
            scanMsg.textContent =
                'Aponte para o código de barras da chave';
            if (scanTimer) { clearInterval(scanTimer); scanTimer = null; }
        }
    });
    document.getElementById('arf-scancancel').addEventListener('click',
        fecharScan);

    function carregarCentros() {
        centros = []; centroCod = ''; centroNome = '';
        centroInp.value = '';
        centroInp.placeholder = 'carregando centros…';
        lista.hidden = true;
        fetch(0 +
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
    });

    btnSalvar.addEventListener('click', function () {
        if (voltar) {
            location.href = 0;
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
        xhr.open('POST', 0);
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

