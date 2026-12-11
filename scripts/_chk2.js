
document.getElementById('rari-cc').addEventListener('click', function () {
    ccAbrir({
        base: document.getElementById('rari-base').value,
        ctx: 'ar',
        onSelect: function (row) {
            var inp = document.getElementById('rari-centro');
            inp.value = row.nome || row.codigo;
            inp.title = row.codigo || '';
            inp.dataset.codigo = row.codigo;
            inp.dataset.nome = row.nome || '';
            inp.dispatchEvent(new Event('change'));
        }
    });
});
document.getElementById('rari-fo').addEventListener('click', function () {
    foAbrir({
        base: document.getElementById('rari-base').value,
        ctx: 'ar',
        onSelect: function (row) {
            var inp = document.getElementById('rari-fornecedor');
            inp.value = row.codigo;
            inp.title = row.razao || '';
            document.getElementById('rari-forn-nome').value = row.razao || '';
            document.getElementById('rari-forn-cnpj').value = row.cpfcnpj || '';
        }
    });
});
document.getElementById('rari-no').addEventListener('click', function () {
    nfAbrir({
        base: document.getElementById('rari-base').value,
        ctx: 'ar',
        es: 'E',
        onSelect: function (row) {
            var inp = document.getElementById('rari-natop');
            inp.value = (row.codigo + ' ' + (row.titulo || '')).trim();
            inp.title = row.titulo || '';
            inp.dataset.codigo = row.codigo;
        }
    });
});


(function () {
    // ---------- abas de retencoes ----------
    var tabs = document.getElementById('rari-tabs');
    tabs.querySelectorAll('button[data-tab]').forEach(function (b) {
        b.addEventListener('click', function () {
            tabs.querySelectorAll('button').forEach(function (o) { o.classList.remove('on'); });
            b.classList.add('on');
            document.querySelectorAll('[data-pane]').forEach(function (p) {
                p.hidden = p.dataset.pane !== b.dataset.tab;
            });
        });
    });
    // ---------- sub-abas itens/parcelas ----------
    document.querySelectorAll('.gbtab').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('.gbtab').forEach(function (o) { o.classList.remove('on'); });
            b.classList.add('on');
            document.getElementById('rari-g-itens').hidden = b.dataset.grid !== 'itens';
            document.getElementById('rari-g-parcelas').hidden = b.dataset.grid !== 'parcelas';
        });
    });
    // ---------- helpers ----------
    var fmt = function (v, d) {
        d = d === undefined ? 2 : d;
        return Number(v || 0).toLocaleString('pt-BR',
            { minimumFractionDigits: d, maximumFractionDigits: d });
    };
    var txt = function (pai, sel) {
        var el = pai ? pai.getElementsByTagName(sel)[0] : null;
        return el && el.textContent ? el.textContent.trim() : '';
    };
    var num = function (pai, sel) { return parseFloat(txt(pai, sel)) || 0; };
    var set = function (id, v) {
        var el = document.getElementById(id);
        if (el) { el.value = v; }
    };
    // Combo Municipio: lista vem da base selecionada (consulta-municipio)
    var munSel = document.getElementById('rari-mun'), munCache = {};
    var norm = function (s) {
        return (s || '').normalize('NFD')
            .replace(/[̀-ͯ]/g, '').toUpperCase().trim();
    };
    window.selMunPorNome = function (nome) {
        if (!nome) { munSel.value = ''; return; }
        var n = norm(nome);
        for (var i = 0; i < munSel.options.length; i++) {
            if (norm(munSel.options[i].dataset.nome) === n) {
                munSel.value = munSel.options[i].value;
                return;
            }
        }
        // nao achou na lista: guarda o texto livre para conferencia
        munSel.value = '';
        munSel.title = 'XML: ' + nome;
    };
    function carregaMunicipios() {
        var base = document.getElementById('rari-base').value;
        if (munCache[base]) { preencheMun(munCache[base]); return; }
        munSel.options.length = 1;
        fetch(0 + '?ctx=ar&base=' + base)
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) { throw new Error(j.erro || 'erro'); }
                munCache[base] = j.opcoes;
                preencheMun(j.opcoes);
            })
            .catch(function () {});
    }
    function preencheMun(lista) {
        munSel.options.length = 1;
        lista.forEach(function (m) {
            var o = document.createElement('option');
            o.value = m.cod;
            o.textContent = m.cod + ' - ' + m.nome;
            o.dataset.nome = m.nome;
            o.dataset.ibge = m.ibge || '';
            munSel.appendChild(o);
        });
    }
    munSel.addEventListener('change', function () {
        var o = munSel.selectedOptions[0];
        if (o && o.dataset.ibge) { set('rari-ibge', o.dataset.ibge); }
    });
    document.getElementById('rari-base').addEventListener('change', carregaMunicipios);
    carregaMunicipios();
    var dataISO = function (s) { // '2026-10-23T...' ou '2026-10-23'
        return (s || '').substring(0, 10);
    };
    var dataBR = function (iso) {
        var p = (iso || '').split('-');
        return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : '';
    };
    // ---------- importacao do XML da NF-e ----------
    var btn = document.getElementById('rari-xml-btn');
    var arq = document.getElementById('rari-xml-file');
    var nfItens = []; // itens da NF, guardados p/ comparar com o pedido
    // grid de itens da tela — sempre desenhado a partir de nfItens
    function renderItens() {
        var tb = document.getElementById('rari-itens');
        tb.replaceChildren();
        var tp = 0, td = 0, ti = 0, tc = 0, tv = 0;
        // so entram no documento os itens da NF com item de pedido valido;
        // os demais ficam listados apenas nas Divergencias
        var lista = pedItens.length
            ? nfItens.filter(function (nf) { return !!pedItemPorNum(nf.pedIx); })
            : nfItens;
        lista.forEach(function (it, i) {
            tp += it.vprod; td += it.vdesc; ti += it.vprod;
            tc += it.vprod + it.vipi; tv += it.vipi;
            var tr = document.createElement('tr');
            [String(i + 1).padStart(3, '0'), it.cprod, it.xprod, it.unid,
             fmt(it.qtd, 4), fmt(it.vun, 6), fmt(it.vprod), fmt(it.vdesc),
             fmt(it.vprod), fmt(it.vprod + it.vipi),
             fmt(it.qtd, 4), '', fmt(it.vipi), fmt(it.vun, 6)
            ].forEach(function (v, ix) {
                var c = document.createElement('td');
                if (ix >= 4 && ix !== 11) { c.className = 'col-valor'; }
                c.textContent = v;
                tr.append(c);
            });
            tb.append(tr);
        });
        document.getElementById('rari-t-prod').textContent = fmt(tp);
        document.getElementById('rari-t-desc').textContent = fmt(td);
        document.getElementById('rari-t-item').textContent = fmt(ti);
        document.getElementById('rari-t-ipi').textContent = fmt(tc);
        document.getElementById('rari-t-vipi').textContent = fmt(tv);
        document.getElementById('rari-qtde').textContent =
            lista.length + (lista.length === 1 ? ' item' : ' itens') +
            (lista.length < nfItens.length
                ? ' (' + (nfItens.length - lista.length) + ' em divergência)'
                : '');
    }
    // Regra: XML so importa com o Header 1 (Identificacao) preenchido.
    function header1Faltando() {
        var f = [];
        if (!document.getElementById('rari-centro').value.trim()) { f.push('Centro de Negócio'); }
        if (!document.getElementById('rari-dataar').value) { f.push('Data do AR'); }
        return f;
    }
    btn.addEventListener('click', function () {
        var f = header1Faltando();
        if (f.length) {
            alert('Preencha a Identificação antes de importar o XML.\n\nFaltando: ' + f.join(', '));
            return;
        }
        arq.click();
    });
    arq.addEventListener('change', function () {
        if (!arq.files.length) { return; }
        var rd = new FileReader();
        rd.onload = function () { importar(rd.result); };
        rd.readAsText(arq.files[0]);
        arq.value = '';
    });
    function importar(xml) {
        var doc = new DOMParser().parseFromString(xml, 'text/xml');
        if (doc.getElementsByTagName('parsererror').length) {
            alert('Arquivo XML inválido.');
            return;
        }
        var inf = doc.getElementsByTagName('infNFe')[0];
        if (!inf) {
            alert('Este XML não é uma NF-e (tag infNFe não encontrada).');
            return;
        }
        var ide = inf.getElementsByTagName('ide')[0];
        var emit = inf.getElementsByTagName('emit')[0];
        var dest = inf.getElementsByTagName('dest')[0];
        var tot = inf.getElementsByTagName('ICMSTot')[0];
        var ender = emit ? emit.getElementsByTagName('enderEmit')[0] : null;
        // chave
        var chave = (inf.getAttribute('Id') || '').replace(/^NFe/, '');
        set('rari-chave', chave);
        // ide
        set('rari-docnum', txt(ide, 'nNF'));
        set('rari-serie', txt(ide, 'serie'));
        var emi = dataISO(txt(ide, 'dhEmi') || txt(ide, 'dEmi'));
        set('rari-datadoc', emi);
        set('rari-dataent', emi);
        set('rari-natop', txt(ide, 'natOp'));
        // emitente / destinatario
        var docEmit = txt(emit, 'CNPJ') || txt(emit, 'CPF');
        set('rari-forn-cnpj', docEmit);
        set('rari-forn-nome', txt(emit, 'xNome'));
        // tenta resolver o codigo do credor pelo CNPJ/CPF na base selecionada
        if (docEmit) {
            var d = docEmit.replace(/\D/g, '');
            fetch(0 + '?ctx=ar&base=' +
                    encodeURIComponent(document.getElementById('rari-base').value) +
                    '&cpfcnpj=' + encodeURIComponent(d))
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (!j.ok || !j.linhas.length) { return; }
                    var exata = j.linhas.filter(function (x) {
                        return (x.Cre_CGCCPF || '').replace(/\D/g, '') === d;
                    });
                    var f = exata[0] || j.linhas[0];
                    var inp = document.getElementById('rari-fornecedor');
                    inp.value = (f.Cre_Cod || '').trim();
                    inp.dataset.codigo = (f.Cre_Cod || '').trim();
                    set('rari-forn-nome', f.Cre_RazSoc || '');
                })
                .catch(function () {});
        }
        set('rari-cnpj-adq', dest ? (txt(dest, 'CNPJ') || txt(dest, 'CPF')) : '');
        var uf = txt(ender, 'UF');
        set('rari-uf', uf);
        set('rari-uf-cons', uf);
        selMunPorNome(txt(ender, 'xMun'));
        set('rari-ibge', txt(ender, 'cMun'));
        // totais
        set('rari-valordoc', fmt(num(tot, 'vNF')));
        set('rari-ipi', fmt(num(tot, 'vIPI')));
        set('rari-descprod', fmt(num(tot, 'vDesc')));
        set('rari-descdoc', fmt(num(tot, 'vDesc')));
        set('rari-despaces', fmt(num(tot, 'vOutro')));
        set('rari-vicms', fmt(num(tot, 'vICMS')));
        set('rari-vst', fmt(num(tot, 'vST')));
        // informacoes adicionais
        var infAd = inf.getElementsByTagName('infAdic')[0];
        if (infAd) {
            set('rari-infadic', txt(infAd, 'infCpl') || txt(infAd, 'infAdFisco'));
        }
        // itens -> nfItens; o grid e redesenhado por renderItens()
        var dets = inf.getElementsByTagName('det');
        nfItens = [];
        for (var i = 0; i < dets.length; i++) {
            var prod = dets[i].getElementsByTagName('prod')[0];
            var imp = dets[i].getElementsByTagName('imposto')[0];
            nfItens.push({seq: i, pedIx: i + 1,
                cprod: txt(prod, 'cProd'), xprod: txt(prod, 'xProd'),
                unid: txt(prod, 'uCom'), qtd: num(prod, 'qCom'),
                vun: num(prod, 'vUnCom'), vprod: num(prod, 'vProd'),
                vdesc: num(prod, 'vDesc'),
                vipi: imp ? num(imp, 'vIPI') : 0});
        }
        renderItens();
        // parcelas (cobr/dup)
        var pb = document.getElementById('rari-parcelas');
        pb.replaceChildren();
        var dups = inf.getElementsByTagName('dup'), sp = 0;
        for (var d = 0; d < dups.length; d++) {
            var vp = num(dups[d], 'vDup'); sp += vp;
            var pr = document.createElement('tr');
            [String(d + 1).padStart(3, '0'), '', 'A', 'Boleto Bancário',
             txt(dups[d], 'nDup'), dataBR(dataISO(txt(dups[d], 'dVenc'))),
             fmt(vp), '', ''
            ].forEach(function (v, ix) {
                var c = document.createElement('td');
                if (ix === 6) { c.className = 'col-valor'; }
                c.textContent = v;
                pr.append(c);
            });
            pb.append(pr);
        }
        document.getElementById('rari-t-ptit').textContent = fmt(sp);
        document.getElementById('rari-t-parc').textContent = fmt(sp || num(tot, 'vNF'));
        alert('XML importado com sucesso!\n\nNF ' + txt(ide, 'nNF') + ' — ' +
            dets.length + (dets.length === 1 ? ' item' : ' itens') + ', ' +
            dups.length + (dups.length === 1 ? ' parcela' : ' parcelas') + '.');
        // se veio da fila do celular, devolve o XML importado p/ o registro
        if (tempRegId) {
            fetch(urlTmpXml + '?id=' + encodeURIComponent(tempRegId),
                {method: 'POST', body: xml}).catch(function () {});
        }
        pedirPedido();
    }

    // ---------- comparacao Pedido x NF ----------
    var pedDlg = document.getElementById('rari-ped-dlg'),
        pedNum = document.getElementById('rari-ped-num'),
        pedStatus = document.getElementById('rari-ped-status'),
        cmpDlg = document.getElementById('rari-cmp-dlg');
    function pedirPedido() {
        var cc = document.getElementById('rari-centro');
        pedStatus.textContent = 'Informe o número do Pedido da AR' +
            (cc.value ? ' do centro ' + cc.value : '') + ' para comparar com a NF.';
        pedNum.value = '';
        pedDlg.showModal();
        pedNum.focus();
    }
    document.getElementById('rari-ped-ok').addEventListener('click', function () {
        var p = pedNum.value.trim();
        if (p === '') { pedStatus.textContent = 'Digite o número do pedido.'; return; }
        pedStatus.textContent = 'Consultando pedido ' + p + '...';
        fetch(0 + '?ctx=ar&base=' +
                encodeURIComponent(document.getElementById('rari-base').value) +
                '&pedido=' + encodeURIComponent(p) +
                '&centro=' + encodeURIComponent(
                    document.getElementById('rari-centro').dataset.codigo || ''))
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) { throw new Error(j.erro || 'erro'); }
                pedDlg.close();
                mostrarComparacao(p, j);
            })
            .catch(function (e) { pedStatus.textContent = e.message; });
    });
    document.getElementById('rari-ped-pular').addEventListener('click', function () {
        pedDlg.close();
    });
    document.getElementById('rari-ped-lup').addEventListener('click', function () {
        peAbrir({
            base: document.getElementById('rari-base').value,
            ctx: 'ar',
            pendentes: true,
            centroNum: true,
            centro: document.getElementById('rari-centro').value || '',
            onSelect: function (row) {
                pedNum.value = row.numero;
                document.getElementById('rari-ped-ok').click();
            }
        });
    });
    var pedItens = [];
    function mostrarComparacao(ped, j) {
        pedItens = j.itens;
        pedAtual = ped;
        aplicarAlias();
        document.getElementById('rari-cmp-titulo').textContent =
            'Pedido ' + ped + ' × Nota Fiscal (' + (j.cab.Fornecedor || '') + ')';
        renderCmp();
        cmpDlg.showModal();
    }
    // alinhamento por numero de item: cada linha da NF tem 'pedIx' editavel;
    // codigos repetidos sao permitidos (varios itens da NF -> 1 item do pedido)
    function renderCmp() {
        var tbP = document.getElementById('rari-cmp-ped'),
            tbN = document.getElementById('rari-cmp-nf');
        tbP.replaceChildren();
        tbN.replaceChildren();
        // agrupa itens da NF pelo numero do item do pedido
        var grupos = {};
        nfItens.forEach(function (nf) {
            (grupos[nf.pedIx] = grupos[nf.pedIx] || []).push(nf);
        });
        var usados = {}, difs = 0;
        var linhaPed = function (vals, dif) {
            var trp = document.createElement('tr');
            if (dif) { trp.className = 'cmp-dif'; }
            vals.forEach(function (v, ix) {
                var c = document.createElement('td');
                if (ix >= 3) { c.className = 'col-valor'; }
                c.textContent = v;
                trp.append(c);
            });
            tbP.append(trp);
        };
        for (var i = 0; i < pedItens.length; i++) {
            var pd = pedItens[i],
                num = parseInt(pd.PedItem_Item, 10) || (i + 1),
                g = grupos[num] || [],
                sumQ = 0, sumV = 0;
            usados[num] = 1;
            g.forEach(function (nf) { sumQ += nf.qtd; sumV += nf.vprod; });
            var qp = parseFloat(pd.PedItem_Quantidade || 0),
                tp = parseFloat(pd.Total_Item || 0),
                dif = !g.length || Math.abs(sumQ - qp) > 0.005 || Math.abs(sumV - tp) > 0.01;
            if (dif) { difs++; }
            var linhas = Math.max(g.length, 1);
            for (var k = 0; k < linhas; k++) {
                linhaPed(k === 0
                    ? [pd.PedItem_Item, pd.Insumo_CodC || '', pd.Especificacao || '',
                       fmt(qp, 4), fmt(parseFloat(pd.PedItem_PrecoInsumo || 0)), fmt(tp)]
                    : ['', '', '', '', '', ''], dif);
            }
            g.forEach(function (nf) { tbN.append(linhaNf(nf, dif)); });
            // item do pedido sem linha da NF: buraco vazio para manter o alinhamento
            if (!g.length) {
                var gap = document.createElement('tr');
                gap.className = 'cmp-gap';
                for (var c0 = 0; c0 < 7; c0++) {
                    gap.append(document.createElement('td'));
                }
                tbN.append(gap);
            }
        }
        // itens da NF com numero que nao existe no pedido
        nfItens.forEach(function (nf) {
            if (!usados[nf.pedIx]) {
                linhaPed(['', '', '', '', '', ''], true);
                tbN.append(linhaNf(nf, true));
                difs++;
            }
        });
        document.getElementById('rari-cmp-status').textContent =
            pedItens.length + ' itens no pedido, ' + nfItens.length + ' na NF — ' +
            (difs ? difs + ' inconsistência(s).' : 'tudo confere. ') +
            'Edite o ITEM da NF para o nº do item do pedido; itens repetidos somam. ' +
            'Quantidades acima do pedido são ajustadas ao fechar.';
    }
    // linha da NF: ITEM editavel + dados
    function linhaNf(nf, dif) {
        var trn = document.createElement('tr');
        if (dif) { trn.className = 'cmp-dif'; }
        var td0 = document.createElement('td'),
            inp = document.createElement('input');
        inp.className = 'cmp-item';
        inp.value = String(nf.pedIx).padStart(3, '0');
        inp.inputMode = 'numeric';
        inp.addEventListener('change', function () {
            var v = parseInt(inp.value, 10);
            if (isNaN(v) || v < 1) {
                inp.value = String(nf.pedIx).padStart(3, '0');
                return;
            }
            nf.pedIx = v;
            salvarAlias(nf, v);
            reordenarNf();
        });
        td0.append(inp);
        trn.append(td0);
        [nf.cprod, nf.xprod, nf.unid,
         fmt(nf.qtd, 4), fmt(nf.vun, 6), fmt(nf.vprod)
        ].forEach(function (v, ix) {
            var c = document.createElement('td');
            if (ix >= 3) { c.className = 'col-valor'; }
            c.textContent = v;
            trn.append(c);
        });
        return trn;
    }
    // reordena a NF pelo numero de item digitado (estavel pela ordem original)
    function reordenarNf() {
        nfItens.sort(function (a, b) { return (a.pedIx - b.pedIx) || (a.seq - b.seq); });
        renderItens();
        renderCmp();
        renderDivergencias();
    }
    // ---- Insumo_Alias: de-para aprendido fornecedor+cProd -> insumo ----
    function pedItemPorNum(v) {
        for (var i = 0; i < pedItens.length; i++) {
            if ((parseInt(pedItens[i].PedItem_Item, 10) || (i + 1)) === v) {
                return pedItens[i];
            }
        }
        return null;
    }
    // aplica os alias conhecidos: nf.cProd -> insumo -> item do pedido
    function aplicarAlias() {
        var cre = (document.getElementById('rari-fornecedor').dataset.codigo || '').trim();
        if (!cre || !nfItens.length || !pedItens.length) { return; }
        var cods = nfItens.map(function (n) { return n.cprod || ''; }).join(',');
        fetch(0 + '?ctx=ar&base=' +
                encodeURIComponent(document.getElementById('rari-base').value) +
                '&cre=' + encodeURIComponent(cre) +
                '&cprods=' + encodeURIComponent(cods))
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok || !j.mapa) { return; }
                var mudou = false;
                nfItens.forEach(function (nf) {
                    var a = j.mapa[nf.cprod];
                    if (!a) { return; }
                    var pd = null;
                    pedItens.forEach(function (p) {
                        if ((p.Insumo_CodC || '') === a.insumo) { pd = p; }
                    });
                    var v = pd ? (parseInt(pd.PedItem_Item, 10) || 0) : 0;
                    if (v && nf.pedIx !== v) { nf.pedIx = v; mudou = true; }
                });
                if (mudou) { reordenarNf(); }
            })
            .catch(function () {});
    }
    // grava a associacao quando o usuario aponta o item do pedido
    function salvarAlias(nf, v) {
        var pd = pedItemPorNum(v);
        var cre = (document.getElementById('rari-fornecedor').dataset.codigo || '').trim();
        if (!pd || !cre || !(nf.cprod || '')) { return; }
        fetch(0 + '?ctx=ar', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                base: document.getElementById('rari-base').value,
                cre: cre, cprod: nf.cprod, xprod: nf.xprod || '',
                insumo: pd.Insumo_CodC || '', espec: pd.Especificacao || ''
            })
        }).catch(function () {});
    }
    // regra: soma das qtds da NF de um item > qtd do pedido -> limita ao pedido
    // (reescala todos os itens do grupo na mesma proporcao); menor -> fica a da NF
    function aplicarLimitePedido() {
        var qp = {}, g = {}, ajustados = 0;
        pedItens.forEach(function (pd, i) {
            qp[parseInt(pd.PedItem_Item, 10) || (i + 1)] =
                parseFloat(pd.PedItem_Quantidade || 0);
        });
        nfItens.forEach(function (nf) { (g[nf.pedIx] = g[nf.pedIx] || []).push(nf); });
        Object.keys(g).forEach(function (k) {
            var limite = qp[k] || 0, itens = g[k], sq = 0;
            itens.forEach(function (nf) { sq += nf.qtd; });
            if (limite > 0 && sq > limite + 0.000001) {
                var f = limite / sq;
                itens.forEach(function (nf) {
                    nf.qtd *= f;
                    nf.vprod = nf.qtd * nf.vun;
                    nf.vipi *= f;
                    nf.vdesc *= f;
                });
                ajustados += itens.length;
            }
        });
        return ajustados;
    }
    cmpDlg.addEventListener('close', function () {
        if (aplicarLimitePedido()) { renderItens(); }
        renderDivergencias();
    });
    // ---- Divergencias Pedido x NF: grid fixo abaixo dos itens ----
    var pedAtual = '';
    function renderDivergencias() {
        var sec = document.getElementById('rari-g-div');
        if (!pedItens.length) { sec.hidden = true; return; }
        sec.hidden = false;
        document.getElementById('rari-div-ped').textContent = pedAtual;
        var tb = document.getElementById('rari-div-itens'),
            status = document.getElementById('rari-div-status'), difs = 0;
        tb.replaceChildren();
        // agrupa NF por item do pedido
        var grupos = {};
        nfItens.forEach(function (nf) {
            (grupos[nf.pedIx] = grupos[nf.pedIx] || []).push(nf);
        });
        var usados = {};
        var linha = function (vals) {
            var tr = document.createElement('tr');
            tr.className = 'cmp-dif';
            vals.forEach(function (v, ix) {
                var c = document.createElement('td');
                if (ix >= 3 && ix <= 8) { c.className = 'col-valor'; }
                c.textContent = v;
                tr.append(c);
            });
            tb.append(tr);
            difs++;
        };
        pedItens.forEach(function (pd, i) {
            var num = parseInt(pd.PedItem_Item, 10) || (i + 1),
                g = grupos[num] || [], sq = 0, sv = 0;
            usados[num] = 1;
            g.forEach(function (nf) { sq += nf.qtd; sv += nf.vprod; });
            var qp = parseFloat(pd.PedItem_Quantidade || 0),
                tp = parseFloat(pd.Total_Item || 0),
                falta = !g.length,
                difQ = Math.abs(sq - qp) > 0.005,
                difV = Math.abs(sv - tp) > 0.01;
            if (!falta && !difQ && !difV) { return; }
            var obs = falta ? 'Sem item na NF'
                : (difQ && difV) ? 'Quantidade e valor divergentes'
                : difQ ? 'Quantidade divergente' : 'Valor divergente';
            linha([pd.PedItem_Item, pd.Insumo_CodC || '', pd.Especificacao || '',
                   fmt(qp, 4), fmt(sq, 4), fmt(sq - qp, 4),
                   fmt(tp), fmt(sv), fmt(sv - tp), obs]);
        });
        // itens da NF sem item correspondente no pedido
        nfItens.forEach(function (nf) {
            if (usados[nf.pedIx]) { return; }
            linha(['—', nf.cprod, nf.xprod, '', fmt(nf.qtd, 4), '',
                   '', fmt(nf.vprod), '', 'Item da NF sem item ' + nf.pedIx + ' no pedido']);
        });
        status.textContent = difs
            ? difs + ' divergência(s) entre o pedido e a nota fiscal.'
            : 'Nenhuma divergência — quantidades e valores conferem com o pedido.';
    }
    // impressao das divergencias em nova janela
    document.getElementById('rari-div-print').addEventListener('click', function () {
        var w = window.open('', '_blank');
        if (!w) { return; }
        var esc = function (s) {
            return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;');
        }, h = '';
        document.querySelectorAll('#rari-div-itens tr').forEach(function (tr) {
            h += '<tr>' + Array.prototype.map.call(tr.cells, function (c) {
                return '<td>' + esc(c.textContent) + '</td>';
            }).join('') + '</tr>';
        });
        w.document.write('<!doctype html><html><head><meta charset="utf-8">'
            + '<title>Divergências — Pedido ' + esc(pedAtual) + '</title>'
            + '<style>body{font-family:Arial,sans-serif;font-size:11px;color:#000}'
            + 'table{border-collapse:collapse;width:100%;margin-top:8px}'
            + 'th{border:1px solid #888;background:#dde7f0;padding:4px 6px;text-align:left}'
            + 'td{border:1px solid #888;padding:3px 6px}'
            + 'p{font-size:11px;margin:6px 0}</style></head><body>'
            + '<h3>Divergências — Pedido ' + esc(pedAtual) + ' × Nota Fiscal</h3>'
            + '<p>Emitido em ' + new Date().toLocaleString('pt-BR') + '</p>'
            + '<table><thead><tr><th>Item</th><th>Insumo/Cód.</th><th>Descrição</th>'
            + '<th>Qtd. Pedido</th><th>Qtd. NF</th><th>Dif. Qtd.</th>'
            + '<th>Total Pedido</th><th>Total NF</th><th>Dif. Valor</th>'
            + '<th>Divergência</th></tr></thead><tbody>' + h + '</tbody></table>'
            + '<p>' + esc(document.getElementById('rari-div-status').textContent) + '</p>'
            + '</body></html>');
        w.document.close();
        w.focus();
        w.print();
    });
    // ---------- fila do celular (msoft.AR_Temp): botao Carregar ----------
    var pedInpC = document.getElementById('rari-pedido'),
        tmpDlg = document.getElementById('rari-tmp-dlg'),
        tempRegId = null,
        urlTmp = 0,
        urlTmpConv = 0,
        urlTmpImp = 0,
        urlTmpReg = 0,
        urlTmpPdf = 0,
        urlTmpXml = 0;
    function centroCodigo() {
        return document.getElementById('rari-centro').dataset.codigo || '';
    }
    function buscarFila() {
        return fetch(urlTmp + '?base=' + encodeURIComponent(
                    document.getElementById('rari-base').value)
                + '&centro=' + encodeURIComponent(centroCodigo())
                + '&pedido=' + encodeURIComponent(pedInpC.value.trim()))
            .then(function (r) { return r.json(); });
    }
    // ao mudar pedido/centro/base: 1 NF utilizavel na fila -> carrega
    // direto; varias -> abre a lista p/ escolher; nenhuma -> nada faz
    function checarTemp() {
        if (!pedInpC.value.trim() || !centroCodigo()) { return; }
        buscarFila().then(function (j) {
            var usaveis = j.ok ? j.regs.filter(function (r) {
                return !!(r.temXml || r.NF_Chave || r.temPdf);
            }) : [];
            if (usaveis.length === 1
                    && tempRegId !== usaveis[0].AR_Temp_Id) {
                carregarReg(usaveis[0].AR_Temp_Id, usaveis[0]);
            } else if (usaveis.length > 1) {
                abrirNfs();
            }
        }).catch(function () {});
    }
    pedInpC.addEventListener('change', checarTemp);
    document.getElementById('rari-centro').addEventListener('change', checarTemp);
    document.getElementById('rari-base').addEventListener('change', checarTemp);
    // ---------- dialog "Nota Fiscal": lista os anexos do pedido ----------
    var inFotos = document.getElementById('rari-tmp-fotos'),
        inPdf = document.getElementById('rari-tmp-pdffile');
    function listarFila() {
        var st = document.getElementById('rari-tmp-status');
        st.textContent = 'Consultando…';
        buscarFila().then(function (j) {
            var tb = document.getElementById('rari-tmp-linhas');
            tb.replaceChildren();
            st.textContent = j.ok && j.regs.length
                ? '' : 'Nenhuma NF anexada a este pedido.';
            (j.regs || []).forEach(function (r) {
                var tr = document.createElement('tr');
                [r.AR_Temp_Id, r.CriadoEm, r.Usuario || '',
                 r.NF_Chave || '—'].forEach(function (v) {
                    var c = document.createElement('td');
                    c.textContent = v;
                    tr.append(c);
                });
                var cPdf = document.createElement('td');
                if (r.temPdf) {
                    var a = document.createElement('a');
                    a.href = urlTmpPdf + '?id=' + r.AR_Temp_Id;
                    a.target = '_blank';
                    a.textContent = 'ver';
                    cPdf.append(a);
                }
                tr.append(cPdf);
                var cB = document.createElement('td');
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'ccm-exec';
                b.style.height = '22px';
                b.style.padding = '0 10px';
                b.textContent = 'Carregar';
                b.disabled = !(r.NF_Chave || r.temPdf || r.temXml);
                b.title = b.disabled ? 'Sem NF anexada' : '';
                b.addEventListener('click', function () {
                    tmpDlg.close();
                    carregarReg(r.AR_Temp_Id, r);
                });
                cB.append(b);
                tr.append(cB);
                tb.append(tr);
            });
        }).catch(function () {
            st.textContent = 'Falha ao consultar a fila.';
        });
    }
    function abrirNfs() {
        if (!centroCodigo() || !pedInpC.value.trim()) {
            alert('Selecione o Centro de Negócio e informe o Nº do Pedido.');
            return;
        }
        document.getElementById('rari-tmp-titulo').textContent =
            'NFs do Pedido ' + pedInpC.value.trim();
        listarFila();
        tmpDlg.showModal();
    }
    document.getElementById('rari-nfbtn').addEventListener('click', abrirNfs);
    // anexar fotos/pdf direto da tela — mesmo pipeline do celular
    document.getElementById('rari-tmp-foto').addEventListener('click',
        function () { inFotos.click(); });
    document.getElementById('rari-tmp-pdf').addEventListener('click',
        function () { inPdf.click(); });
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
    function anexarNf() {
        var st = document.getElementById('rari-tmp-status');
        var fs = Array.prototype.slice.call(inFotos.files),
            pd = inPdf.files[0] || null;
        inFotos.value = ''; inPdf.value = '';
        if (!fs.length && !pd) { return; }
        st.textContent = 'Enviando…';
        Promise.all(fs.map(comprimir)).then(function (lista) {
            var fd = new FormData();
            fd.append('base', document.getElementById('rari-base').value);
            fd.append('centro', centroCodigo());
            fd.append('centroNome',
                document.getElementById('rari-centro').value);
            fd.append('pedido', pedInpC.value.trim());
            lista.forEach(function (f) {
                fd.append('fotos[]', f, f.name || 'foto.jpg');
            });
            if (pd) { fd.append('pdf', pd); }
            fetch(0,
                    {method: 'POST', body: fd})
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    if (!j.ok) { throw new Error(j.erro || 'Falha ao salvar.'); }
                    listarFila();
                })
                .catch(function (e) { st.textContent = e.message; });
        });
    }
    inFotos.addEventListener('change', anexarNf);
    inPdf.addEventListener('change', anexarNf);
    // ---------- Carregar: so consome o que o "Importar Dados" da fila
    // ja preparou (rota ar-imp-reg devolve AR_Imp + itens + parcelas +
    // divergencias — nada de re-parsear XML no cliente) ----------
    var urlImpReg = 0,
        btnPdf = document.getElementById('rari-pdfbtn');
    btnPdf.addEventListener('click', function () {
        if (tempRegId) {
            window.open(urlTmpPdf + '?id=' + tempRegId, '_blank');
        }
    });
    function resolverFornecedor(doc) {
        var d = String(doc || '').replace(/\D/g, '');
        if (!d) { return; }
        fetch(0 + '?ctx=ar&base=' +
                encodeURIComponent(document.getElementById('rari-base').value) +
                '&cpfcnpj=' + encodeURIComponent(d))
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok || !j.linhas.length) { return; }
                var exata = j.linhas.filter(function (x) {
                    return (x.Cre_CGCCPF || '').replace(/\D/g, '') === d;
                });
                var f = exata[0] || j.linhas[0];
                var inp = document.getElementById('rari-fornecedor');
                inp.value = (f.Cre_Cod || '').trim();
                inp.dataset.codigo = (f.Cre_Cod || '').trim();
                set('rari-forn-nome', f.Cre_RazSoc || '');
            })
            .catch(function () {});
    }
    function renderDivergenciasImp(divs) {
        var sec = document.getElementById('rari-g-div'),
            tb = document.getElementById('rari-div-itens');
        document.getElementById('rari-div-ped').textContent = pedAtual || '';
        tb.replaceChildren();
        sec.hidden = !divs || !divs.length;
        (divs || []).forEach(function (d) {
            var tr = document.createElement('tr');
            tr.className = 'cmp-dif';
            [d.Ped_Item, d.Codigo, d.Descricao,
             fmtN(d.Qtd_Ped, 4), fmtN(d.Qtd_NF, 4), fmtN(d.Dif_Qtd, 4),
             fmtN(d.Tot_Ped), fmtN(d.Tot_NF), fmtN(d.Dif_Val), d.Obs
            ].forEach(function (v, ix) {
                var c = document.createElement('td');
                if (ix >= 3 && ix <= 8) { c.className = 'col-valor'; }
                c.textContent = v === null ? '' : v;
                tr.append(c);
            });
            tb.append(tr);
        });
        document.getElementById('rari-div-status').textContent =
            divs && divs.length
                ? divs.length + ' divergência(s) entre o pedido e a nota fiscal.'
                : 'Nenhuma divergência — quantidades e valores conferem.';
    }
    function fmtN(v, casas) {
        if (v === null || v === undefined || v === '') { return ''; }
        return fmt(parseFloat(v), casas || 2);
    }
    function preencherImp(imp, reg) {
        set('rari-chave', imp.NF_Chave || reg.NF_Chave || '');
        set('rari-docnum', imp.Doc_Numero || '');
        set('rari-serie', imp.Doc_Serie || '');
        var dt = (imp.Doc_Data || '').substring(0, 10);
        set('rari-datadoc', dt);
        set('rari-dataent', dt);
        set('rari-natop', imp.NatOp || '');
        set('rari-forn-cnpj', imp.Emit_Doc || '');
        set('rari-forn-nome', imp.Emit_Nome || '');
        set('rari-cnpj-adq', imp.Dest_Doc || '');
        set('rari-uf', imp.UF || '');
        set('rari-uf-cons', imp.UF || '');
        set('rari-ibge', imp.Municipio_Cod || '');
        set('rari-valordoc', fmtN(imp.Valor_NF));
        set('rari-ipi', fmtN(imp.Valor_IPI));
        set('rari-descprod', fmtN(imp.Valor_Desc));
        set('rari-descdoc', fmtN(imp.Valor_Desc));
        set('rari-despaces', fmtN(imp.Valor_Outras));
        set('rari-vicms', fmtN(imp.Valor_ICMS));
        set('rari-vst', fmtN(imp.Valor_ST));
        set('rari-infadic', imp.InfAdic || '');
        resolverFornecedor(imp.Emit_Doc);
        // itens (Ped_Item ja calculado no servidor: ordem + alias)
        nfItens = (imp.itens || []).map(function (it) {
            return {seq: +it.Seq, pedIx: +it.Ped_Item,
                cprod: it.cProd, xprod: it.xProd, unid: it.Unid,
                qtd: +it.Qtd, vun: +it.Vlr_Unit, vprod: +it.Vlr_Prod,
                vdesc: +it.Vlr_Desc, vipi: +it.Vlr_IPI};
        });
        renderItens();
        // parcelas
        var pb = document.getElementById('rari-parcelas'), sp = 0;
        pb.replaceChildren();
        (imp.parcs || []).forEach(function (p, i) {
            var vp = parseFloat(p.vDup) || 0; sp += vp;
            var pr = document.createElement('tr');
            [String(i + 1).padStart(3, '0'), '', 'A', 'Boleto Bancário',
             p.nDup || '', dataBR(p.dVenc || ''), fmt(vp), '', ''
            ].forEach(function (v, ix) {
                var c = document.createElement('td');
                if (ix === 6) { c.className = 'col-valor'; }
                c.textContent = v;
                pr.append(c);
            });
            pb.append(pr);
        });
        document.getElementById('rari-t-ptit').textContent = fmt(sp);
        document.getElementById('rari-t-parc').textContent =
            fmt(sp || parseFloat(imp.Valor_NF) || 0);
        // divergencias calculadas na importacao
        renderDivergenciasImp(imp.divs || []);
    }
    // painel de fases do carregamento: pdf das imagens, importacao do
    // xml, status dos boletos e preenchimento da tela
    function bolInfo(reg) {
        try {
            var c = JSON.parse((reg && reg.Campos) || '{}');
            return {n: c.boletos || 0, pdf: !!c.boleto_pdf};
        } catch (e) { return {n: 0, pdf: false}; }
    }
    function fase(id, st, txt) {
        var li = document.getElementById('rari-fase-' + id);
        li.dataset.st = st;
        li.firstElementChild.textContent = txt;
    }
    function carregarReg(id, reg) {
        reg = reg || {};
        var bol = bolInfo(reg);
        document.getElementById('rari-impprog').hidden = false;
        fase('bol', 'ok', (bol.n || bol.pdf)
            ? 'Boletos incluídos: ' + bol.n + ' foto(s)'
                + (bol.pdf ? ' + PDF' : '')
            : 'Nota sem boletos');
        var conv = !!(reg.temPdf && !reg.temXml && !reg.temImp),
            imp = !reg.temImp;
        if (!conv) {
            fase('pdf', 'ok', 'PDF da nota já montado');
        } else {
            fase('pdf', 'run',
                'Convertendo imagens da NF e boletos em PDF…');
        }
        var chain = Promise.resolve();
        if (conv) {
            chain = chain.then(function () {
                return fetch(urlTmpConv + '?id=' + encodeURIComponent(id),
                        {method: 'POST'})
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        fase('pdf', j.ok ? 'ok' : 'err', j.ok
                            ? 'PDF pesquisável gerado (NF + boletos)'
                            : 'Conversão falhou: ' + (j.erro || ''));
                    });
            });
        }
        if (!imp) {
            fase('xml', 'ok', 'Dados do XML já importados');
        } else if (reg.ErroImp) {
            fase('xml', 'err',
                'Importação anterior falhou: ' + reg.ErroImp);
        } else {
            chain = chain.then(function () {
                fase('xml', 'run',
                    'Importando dados do XML '
                    + '(SEFAZ → parse → divergências)…');
                return fetch(urlTmpImp + '?id=' + encodeURIComponent(id),
                        {method: 'POST'})
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        fase('xml', j.ok ? 'ok' : 'err', j.ok
                            ? 'XML importado — ' + (j.div || 0)
                                + ' divergência(s)'
                            : 'Importação falhou: ' + (j.erro || ''));
                    });
            });
        }
        chain.then(function () {
            fase('dados', 'run', 'Carregando dados na tela…');
            tempRegId = id;
            return fetch(urlImpReg + '?id=' + encodeURIComponent(id))
                .then(function (r) { return r.json(); });
        }).then(function (j) {
            fase('dados', 'ok', 'Tela preenchida');
            checarTemp();
            if (!j.ok) {
                alert((j.erro || 'Registro não encontrado.') +
                    '\n\nUse o botão "Importar Dados" na tela Scanner ' +
                    '→ Pedidos Importados.');
                return;
            }
            btnPdf.hidden = false;
            pedAtual = String((j.reg || {}).Pedido_CentroNumero || '');
            if (j.imp) {
                preencherImp(j.imp, j.reg || {});
            } else {
                // nao importada: libera chave + PDF p/ digitacao manual
                set('rari-chave', (j.reg || {}).NF_Chave || '');
                alert('Esta nota não foi importada' +
                    ((j.reg || {}).ErroImp
                        ? ':\n\n✖ ' + j.reg.ErroImp + '\n\n' : '. ') +
                    'PDF e chave liberados — preencha os dados ' +
                    'manualmente a partir do PDF.');
            }
            pedNum.value = pedAtual;
            setTimeout(function () {
                document.getElementById('rari-ped-ok').click();
            }, 50);
        }).catch(function () {
            fase('dados', 'err', 'Falha ao carregar o registro.');
            checarTemp();
            alert('Falha ao carregar o registro.');
        });
    }
    document.getElementById('rari-tmp-fechar').addEventListener('click', function () {
        tmpDlg.close();
    });
    // Concluir: remove da fila temporaria os envios do pedido.
    // (A gravacao real do AR no ERP ainda aguarda o trace de INSERT/UPDATE.)
    document.getElementById('rari-confirmar').addEventListener('click', function () {
        var ped = pedInpC.value.trim();
        if (!centroCodigo() || !ped) {
            alert('Selecione o Centro de Negócio e informe o Nº do Pedido.');
            return;
        }
        // regra: a AR so fecha quando a soma dos itens (prod+ipi-desc +
        // despesas acessorias) bate com o Valor Doc do cabecalho
        if (nfItens.length) {
            var soma = parseFloat((document.getElementById('rari-despaces')
                    .value || '').replace(/\./g, '').replace(',', '.')) || 0;
            nfItens.forEach(function (n) {
                soma += n.vprod + n.vipi - n.vdesc;
            });
            var doc = parseFloat((document.getElementById('rari-valordoc')
                    .value || '').replace(/\./g, '').replace(',', '.')) || 0;
            if (Math.abs(soma - doc) > 0.01) {
                alert('A AR não pode ser incluída: a soma dos itens (' +
                    soma.toLocaleString('pt-BR',
                        {minimumFractionDigits: 2}) + ') não confere com o ' +
                    'Valor Doc do cabeçalho (' +
                    doc.toLocaleString('pt-BR',
                        {minimumFractionDigits: 2}) + ').');
                return;
            }
        }
        if (!confirm('Concluir o AR do pedido ' + ped +
                '?\n\nOs anexos temporários deste pedido serão removidos da fila.')) {
            return;
        }
        var fd = new FormData();
        fd.append('base', document.getElementById('rari-base').value);
        fd.append('centro', centroCodigo());
        fd.append('pedido', ped);
        fetch(0, {method: 'POST', body: fd})
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) { throw new Error(j.erro || 'Falha ao concluir.'); }
                alert('Fila do pedido ' + ped + ' limpa (' +
                    (j.removidos || 0) + ' registro(s) removido(s)).');
                tempRegId = null;
                document.getElementById('rari-impprog').hidden = true;
            })
            .catch(function (e) { alert(e.message); });
    });
    document.getElementById('rari-cmp-fechar').addEventListener('click', function () {
        cmpDlg.close();
    });
})();

