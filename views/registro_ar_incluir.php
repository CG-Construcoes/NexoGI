<?php // Registro de AR — Incluir (beta): so layout; nenhum acesso ao banco. ?>
<style>
.rari {display:flex;flex-direction:column;gap:10px;min-width:0;font-size:12px}
.rari fieldset {border:1px solid #a8bdd0;border-radius:5px;margin:0;padding:8px 10px 10px;min-width:0;
    background:#eef2f7}
.rari legend {font-size:11px;font-weight:700;color:#1e3a5f;padding:0 6px}
.rari label {display:flex;flex-direction:column;gap:2px;font-size:9.5px;font-weight:600;
    text-transform:uppercase;letter-spacing:.3px;color:#33475c;min-width:0}
.rari input,.rari select,.rari textarea {box-sizing:border-box;height:24px;font-size:11.5px;
    font-weight:600;
    padding:3px 6px;border:1px solid #a3b3c4;border-radius:4px;background:#fff;color:#172b45;min-width:0}
.rari input[readonly] {background:#f3f6fa}
.rari textarea {height:auto;font-family:inherit}
.rari .row {display:flex;gap:8px;flex-wrap:wrap;align-items:end;margin-bottom:6px}
.rari .row:last-child {margin-bottom:0}
.rari .grow {flex:1;min-width:130px}
.rari .grow2 {flex:2;min-width:220px}
.rari .sm {width:70px;flex:0 0 70px}
.rari .md {width:110px;flex:0 0 110px}
.rari .lg {width:170px;flex:0 0 170px}
.rari .num input {text-align:right}
.rari .chk {flex-direction:row;align-items:center;gap:5px;font-size:11px;text-transform:none;
    color:#172b45;padding-bottom:2px}
.rari .chk input {width:auto;height:auto}
.rari h2.sec {margin:0;padding:7px 12px;background:#397c80;color:#fff;font-size:13px}
.rari .secbox {border:1px solid #a8bdd0;border-radius:5px;overflow:hidden}
.rari .secbody {padding:8px 10px}
.rari-grid {overflow:auto;min-height:0;max-height:42vh}
.rari .tabela {margin:0;font-size:12px;white-space:nowrap;width:100%}
.rari .tabela th {position:sticky;top:0;z-index:1;background:#e2eaf2;
    border-bottom:1px solid #a8bdd0}
.rari .tabela td {border-bottom:1px solid #c4d0dc}
.rari .tabela td,.rari .tabela th {padding:5px 8px}
.rari-tabs {display:flex;gap:2px;border-bottom:1px solid #a3b3c4;align-items:end}
.rari-tabs button {border:1px solid #a3b3c4;border-bottom:0;background:#e9eef4;color:#33475c;
    padding:5px 14px;font-size:11.5px;font-weight:600;border-radius:5px 5px 0 0;cursor:pointer}
.rari-tabs button.on {background:#fff;color:#1e3a5f;position:relative;top:1px}
.rari-tabpane {border:1px solid #a3b3c4;border-top:0;padding:8px 10px 10px;border-radius:0 0 5px 5px;
    background:#fff}
.rari-sub {border:1px solid #b9c8d6;border-radius:4px;padding:6px 8px 8px;margin-bottom:6px;
    background:#f7fafc}
.rari-sub>div:first-child {font-size:10px;font-weight:700;color:#4a6a8a;margin-bottom:5px}
.rari-sub .row {margin-bottom:0}
.rari-bar {display:flex;gap:8px;align-items:center;padding:6px 8px;background:#f5f8fb;
    border:1px solid #a8bdd0;border-radius:5px}
.rari-bar .gbtab {border:1px solid #a3b3c4;background:#e9eef4;padding:4px 14px;font-size:11.5px;
    font-weight:600;border-radius:5px;cursor:pointer;color:#33475c}
.rari-bar .gbtab.on {background:#397c80;color:#fff;border-color:#397c80}
.rari button {cursor:pointer}
.rari button:disabled {opacity:.45;cursor:not-allowed}
.rari .btn-mini {height:24px;padding:2px 10px;border:1px solid #1d4ed8;border-radius:4px;
    background:linear-gradient(180deg,#2563eb,#1d4ed8);color:#fff;font-size:11px;font-weight:600}
.rari .btn-sec {height:24px;padding:2px 10px;border:1px solid #9db2c4;border-radius:4px;
    background:#eef3f8;color:#33475c;font-size:11px;font-weight:600}
.rari .btn-gray {height:24px;padding:2px 10px;border:1px solid #b6c2ce;border-radius:4px;
    background:#dde4ea;color:#33475c;font-size:11px}
.rari-red {color:#c00;font-weight:700;font-size:11px;white-space:nowrap}
.rari-prog {margin:4px 0 8px;border:1px solid #c8d5e2;border-radius:6px;
    background:#f4f8fc;padding:6px 12px;font-size:12px}
.rari-prog ul {list-style:none;margin:0;padding:0}
.rari-prog li {padding:1px 0;color:#33475c}
.rari-prog li::before {content:'· ';font-weight:700}
.rari-prog li[data-st=run]::before {content:'⟳ ';color:#b45309}
.rari-prog li[data-st=ok]::before {content:'✔ ';color:#15803d}
.rari-prog li[data-st=err]::before {content:'✖ ';color:#b91c1c}
.rari-note {font-size:11px;color:#33475c;margin:0}
.rari-log {font-size:11px;color:#5d7185;border-top:1px solid #b9c8d6;padding-top:6px}
.rari .lup-wrap {position:relative;display:block}
.rari .lup-wrap input {width:100%;padding-right:26px}
.rari .lup-wrap button {position:absolute;right:2px;top:50%;transform:translateY(-50%);
    width:22px;height:22px;padding:3px;border:0;background:transparent;cursor:pointer;color:inherit}
.cmp-dif td {background:#fde8e8}
/* buraco: item do pedido sem linha correspondente na NF */
#rari-confirmar:disabled {opacity:.45;cursor:not-allowed;}
.cmp-gap td {background:repeating-linear-gradient(45deg,#fbfbfc,#fbfbfc 6px,
    #eef1f5 6px,#eef1f5 8px)}
.cmp-h td {background:#dceeff;font-weight:700;font-size:10px;text-transform:uppercase;
    color:#1e3a5f;border-bottom:1px solid #a8bdd0}
.cmp-2col {display:flex;gap:12px;align-items:flex-start}
.cmp-2col .cmp-tb {flex:1;min-width:0}
/* linhas niveladas nas duas tabelas (mesma altura e mesmo padding) */
.cmp-2col .cmp-tb thead tr {height:24px}
.cmp-2col .cmp-tb tbody tr {height:26px}
.cmp-2col .cmp-tb td,.cmp-2col .cmp-tb th {padding:2px 6px!important;
    vertical-align:middle;line-height:1.25}
.cmp-btn {height:20px;min-width:24px;padding:0 5px;margin-right:3px;font-size:11px;
    line-height:1;border:1px solid #9db2c4;border-radius:3px;background:#eef3f8;
    color:#33475c;cursor:pointer}
.cmp-btn:disabled {opacity:.35;cursor:default}
/* ganha de .ccm input {height:26px} para nao esticar a linha da NF */
.cmp-2col .cmp-item {width:46px;height:18px;font-size:11px;font-weight:700;
    text-align:center;border:1px solid #a3b3c4;border-radius:3px;background:#fff;
    color:#172b45;padding:0 2px}
.cmp-2col .cmp-qtd {width:64px;text-align:right;
    border-color:#b45309;background:#fffbeb}
.cmp-st {display:flex;align-items:center;gap:8px;padding:7px 10px;
    border-radius:6px;border:1px solid;font-size:12px;margin:8px 0 4px}
.cmp-st .cmp-ico {font-size:20px;line-height:1}
.cmp-st-ok {background:#dcfce7;border-color:#86efac;color:#15803d}
.cmp-st-dif {background:#fee2e2;border-color:#fca5a5;color:#b91c1c}
.cmp-2col .cmp-item:focus {border-color:#2563eb;outline:none}
</style>

<div class="rari">
<p class="rari-note">Inclusão de AR — <strong>em construção</strong>: a tela ainda não grava no banco.
Use o botão <strong>XML</strong> para importar uma NF-e e preencher os campos.</p>

<!-- ============ HEADER 1 — IDENTIFICAÇÃO ============ -->
<fieldset><legend>Identificação</legend>
<div class="row">
    <label class="sm">Base<select id="rari-base"><option value="CONV">Conv</option>
        <option value="MGA">MGA</option></select></label>
    <label class="sm">Nº AR<input readonly placeholder="(auto)"></label>
    <label class="grow2">Centro de Negócio<span class="lup-wrap"><input id="rari-centro"
        placeholder="Código ou nome" autocomplete="off"><button type="button"
        id="rari-cc" title="Consultar Centro de Negócio"
        aria-label="Consultar Centro de Negócio"><svg width="14" height="14"
        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
        aria-hidden="true"><circle cx="10" cy="10" r="6"></circle><path
        d="m15 15 5 5"></path></svg></button></span></label>
    <label class="md">Data do AR<input type="date" id="rari-dataar"
        value="<?= date('Y-m-d') ?>"></label>
    <label class="sm">Nº Pedido<input id="rari-pedido" inputmode="numeric"
        title="Número do pedido no centro"></label>
    <button type="button" class="btn-sec" id="rari-pdfbtn" hidden
        title="Abrir o PDF da nota fiscal">&#128196; PDF</button>
    <label class="sm">Fornecedor<span class="lup-wrap"><input id="rari-fornecedor"
        placeholder="Cód." autocomplete="off"><button type="button" id="rari-fo"
        title="Consultar Fornecedor" aria-label="Consultar Fornecedor"><svg
        width="14" height="14" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" aria-hidden="true"><circle
        cx="10" cy="10" r="6"></circle><path d="m15 15 5 5"></path></svg></button></span></label>
    <label class="grow2">Razão Social<input id="rari-forn-nome" readonly></label>
    <label class="lg">CNPJ<input id="rari-forn-cnpj" readonly></label>
    <label class="sm">Obra Nº ID<input></label>
    <label class="md">CNO da Obra<input></label>
    <label class="md">CIB<input></label>
</div>
<div class="rari-prog" id="rari-impprog" hidden>
    <ul id="rari-impprog-list">
        <li id="rari-fase-pdf" data-st="idle"><span>PDF das imagens: aguardando</span></li>
        <li id="rari-fase-xml" data-st="idle"><span>Importação do XML: aguardando</span></li>
        <li id="rari-fase-bol" data-st="idle"><span>Boletos: aguardando</span></li>
        <li id="rari-fase-dados" data-st="idle"><span>Dados na tela: aguardando</span></li>
    </ul>
</div>
</fieldset>

<!-- ============ HEADER 2 — DADOS DA NOTA FISCAL ============ -->
<fieldset><legend>Documento — Nota Fiscal</legend>
<div class="row">
    <label class="sm">Item<input value="01" readonly></label>
    <label class="md">Tipo Doc<select><option>NF-e</option></select></label>
    <label class="md">Nº do Documento<input id="rari-docnum"></label>
    <label class="sm">Complemento<input></label>
    <label class="sm">Série Doc<input id="rari-serie"></label>
    <label class="md">Data Doc<input type="date" id="rari-datadoc"></label>
    <label class="sm">UF de Origem<select id="rari-uf">
        <option value=""></option><?php foreach (['AC','AL','AM','AP','BA','CE','DF','ES','GO','MA','MG','MS','MT','PA','PB','PE','PI','PR','RJ','RN','RO','RR','RS','SC','SE','SP','TO'] as $uf): ?>
        <option><?= $uf ?></option><?php endforeach; ?></select></label>
    <label class="md num">(*) Valor Doc<input id="rari-valordoc" placeholder="0,00"></label>
    <button type="button" class="btn-mini" id="rari-xml-btn" title="Importar XML da NF-e">&#128194; XML</button>
    <button type="button" class="btn-sec" id="rari-nfbtn" title="NFs anexadas ao pedido (celular ou esta tela)">&#128247; Nota Fiscal</button>
    <input type="file" id="rari-xml-file" accept=".xml,text/xml" hidden>
    <span class="rari-red">2026 (*) Valor Doc sem IBS/CBS</span>
</div>
<div class="row">
    <label class="md">Data de Entrada<input type="date" id="rari-dataent"></label>
    <label class="grow2">Natureza da Operação<span class="lup-wrap"><input
        id="rari-natop" autocomplete="off"><button type="button" id="rari-no"
        title="Consultar Natureza da Operação" aria-label="Consultar Natureza da Operação"><svg
        width="14" height="14" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" aria-hidden="true"><circle
        cx="10" cy="10" r="6"></circle><path d="m15 15 5 5"></path></svg></button></span></label>
    <label class="lg">CNPJ Adquirente na NF<input id="rari-cnpj-adq"></label>
    <label class="sm">CFOP<input id="rari-cfop" size="6"></label>
    <label class="lg">CNPJ SEFAZ NF-e Avulsa<input></label>
    <label class="md">Chave Reduzida<input></label>
    <label class="grow2">Chave NF Eletrônica<input id="rari-chave"
        inputmode="numeric" maxlength="44" placeholder="44 dígitos"></label>
</div>
<div class="row num">
    <label class="md num">a Classificar<input placeholder="0,00"></label>
    <label class="md num">Valor IPI<input id="rari-ipi" placeholder="0,00"></label>
    <label class="md num">Desc. Produtos<input id="rari-descprod" placeholder="0,00"></label>
    <label class="md num">Desp. Acessórias<input id="rari-despaces" placeholder="0,00"></label>
    <label class="md num">Desc. S/Doc<input id="rari-descdoc" placeholder="0,00"></label>
    <label class="md num">Acrésc. S/Doc<input placeholder="0,00"></label>
    <label class="md num">Valor Financiado (Bens)<input placeholder="0,00"></label>
</div>
<div class="row">
    <label class="sm" style="text-transform:none;color:#172b45;font-size:11px">Medição de Serviços</label>
    <button type="button" class="btn-gray" disabled title="Em breve">&#128202; Medições</button>
    <label class="md num">Material Fornecido<input placeholder="0,00"></label>
    <label class="md num">Reajuste<input placeholder="0,00"></label>
    <label class="md num">Retenção<input placeholder="0,00"></label>
    <label class="md num">Descontos na Medição<input placeholder="0,00"></label>
    <label class="grow">Tipo de Tributação<select><option></option></select></label>
</div>
<div class="row">
    <label class="chk"><input type="checkbox">Pago com Cartão de Crédito</label>
    <label class="md">Cartão<select disabled><option></option></select></label>
    <label style="text-transform:none;color:#1e3a5f;font-size:10px;align-self:center">
        UF e Município de Consumo — Fato Gerador de Créditos (Aquisições) do IS, IBS e CBS:</label>
    <label class="sm">Estado/UF<select id="rari-uf-cons">
        <option value=""></option><?php foreach (['AC','AL','AM','AP','BA','CE','DF','ES','GO','MA','MG','MS','MT','PA','PB','PE','PI','PR','RJ','RN','RO','RR','RS','SC','SE','SP','TO'] as $uf): ?>
        <option><?= $uf ?></option><?php endforeach; ?></select></label>
    <label class="md">Município<select id="rari-mun"><option value=""></option></select></label>
    <label class="md">Código IBGE<input id="rari-ibge" size="9"></label>
</div>

</fieldset>

<!-- ============ RETENÇÕES — ABAS ============ -->
<fieldset><legend>Retenções — Impostos e Inf. Adicionais</legend>
<div class="rari-tabs" id="rari-tabs">
    <button type="button" class="on" data-tab="inss">INSS, ISS, IRRF</button>
    <button type="button" data-tab="pis">PIS, COFINS, CSLL</button>
    <button type="button" data-tab="sest">SEST/SENAT</button>
    <button type="button" data-tab="icms">ICMS</button>
    <button type="button" data-tab="inf">Inf. Adicionais</button>
    <span style="margin-left:auto"></span>
    <label class="md num" style="flex-direction:row;align-items:center;gap:6px;font-size:11px">
        Valor dos Serviços no Mês<input placeholder="0,00" readonly></label>
</div>
<div class="rari-tabpane">
<div data-pane="inss">
    <div class="rari-sub"><div>Retenção do INSS</div>
        <div class="row num">
            <label class="sm num">% Base<input placeholder="0,00"></label>
            <label class="md num">Base Cálculo<input placeholder="0,00"></label>
            <label class="sm num">% Aliq<input placeholder="0,00"></label>
            <label class="md num">Cálculo<input placeholder="0,00"></label>
            <label class="md num">Mínimo<input placeholder="0,00"></label>
            <label class="md num">Valor INSS<input placeholder="0,00"></label>
            <label class="md">Retido ou Apresentado<select><option>Apresentado</option><option>Retido</option></select></label>
            <button type="button" class="btn-gray" disabled>...</button>
        </div>
    </div>
    <div class="rari-sub"><div>ISS — Imposto sobre Serviço</div>
        <div class="row num">
            <label class="sm num">% Base<input placeholder="0,00"></label>
            <label class="md num">Base Cálculo<input placeholder="0,00"></label>
            <label class="sm num">% Aliq<input placeholder="0,0000"></label>
            <label class="md num">Valor ISS<input placeholder="0,00"></label>
            <label class="md">Retido ou Apresentado<select><option>Apresentado</option><option>Retido</option></select></label>
            <label class="grow">Município para Recolhimento<select><option></option></select></label>
            <button type="button" class="btn-gray" disabled>...</button>
        </div>
    </div>
    <div class="rari-sub"><div>Retenção do IRRF</div>
        <div class="row num">
            <label class="chk"><input type="checkbox">Pessoa Física</label>
            <label class="md num">Base de Cálculo<input placeholder="0,00"></label>
            <label class="md num">Rendimento Tributável Acumulado<input placeholder="0,00"></label>
            <button type="button" class="btn-gray" disabled>&#128202; Tabela do IRRF</button>
            <label class="sm num">% Base<input placeholder="0,00"></label>
            <label class="md num">Base Cálc Acum<input placeholder="0,00"></label>
            <label class="sm num">% Aliq<input placeholder="0,00"></label>
            <label class="md num">Dedução PF<input placeholder="0,00"></label>
            <label class="md num">Cálculo<input placeholder="0,00"></label>
            <label class="md num">Mínimo<input placeholder="0,00"></label>
        </div>
        <div class="row num" style="margin-top:6px">
            <label class="md num">Retenções Anteriores no mês<input placeholder="0,00"></label>
            <label class="md num">Valor IRRF<input placeholder="0,00"></label>
            <label class="md">Retido ou Apresentado<select><option>Apresentado</option><option>Retido</option></select></label>
            <label class="md">Código IRRF<select><option></option></select></label>
            <button type="button" class="btn-gray" disabled>...</button>
            <label class="grow">Natureza do Rendimento IRRF<select><option></option></select></label>
        </div>
    </div>
</div>
<div data-pane="pis" hidden>
    <?php foreach (['PIS', 'COFINS', 'CSLL'] as $imp): ?>
    <div class="rari-sub"><div><?= e($imp) ?></div>
        <div class="row num">
            <label class="md num">Base Cálculo<input placeholder="0,00"></label>
            <label class="sm num">% Aliq<input placeholder="0,00"></label>
            <label class="md num">Valor <?= e($imp) ?><input placeholder="0,00"></label>
            <label class="md">Retido ou Apresentado<select><option>Apresentado</option><option>Retido</option></select></label>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<div data-pane="sest" hidden>
    <div class="rari-sub"><div>SEST/SENAT — Transporte</div>
        <div class="row num">
            <label class="sm num">% Base<input placeholder="0,00"></label>
            <label class="md num">Base Cálculo<input placeholder="0,00"></label>
            <label class="sm num">% Aliq<input placeholder="0,00"></label>
            <label class="md num">Valor SEST/SENAT<input placeholder="0,00"></label>
            <label class="md">Retido ou Apresentado<select><option>Apresentado</option><option>Retido</option></select></label>
            <button type="button" class="btn-gray" disabled>...</button>
        </div>
    </div>
</div>
<div data-pane="icms" hidden>
    <div class="row">
        <div class="rari-sub grow"><div>ICMS</div>
            <div class="row num">
                <label class="md num">Base Cálculo<input placeholder="0,00"></label>
                <label class="md num">Valor<input id="rari-vicms" placeholder="0,00"></label>
            </div>
        </div>
        <div class="rari-sub grow"><div>ICMS Substituição Tributária</div>
            <div class="row num">
                <label class="md num">Base Cálculo<input placeholder="0,00"></label>
                <label class="md num">Valor<input id="rari-vst" placeholder="0,00"></label>
            </div>
        </div>
        <div class="rari-sub grow"><div>Diferencial de Alíquota</div>
            <div class="row num">
                <label class="md num">Valor<input placeholder="0,00"></label>
            </div>
        </div>
    </div>
</div>
<div data-pane="inf" hidden>
    <textarea id="rari-infadic" rows="5" style="width:100%"></textarea>
</div>
</div>
</fieldset>

<!-- ============ HEADER 3 — REMESSA / TRANSPORTE ============ -->
<fieldset><legend>Nota Fiscal de Simples Remessa / Transporte</legend>
<div class="row">
    <label class="grow">Anterior ou Posterior à Nota Mãe<select><option></option>
        <option>Anterior</option><option>Posterior</option></select></label>
    <label class="grow2">Nota Fiscal Mãe Anterior<input></label>
    <label style="text-transform:none;color:#172b45;font-size:11px;align-self:center">Transporte</label>
    <label class="sm">CTR<input size="5"></label>
    <label class="md">Tipo de Transporte<select><option>Não se Aplica</option><option>CIF</option></select></label>
</div>
</fieldset>

<!-- ============ GRIDS — ITENS / PARCELAS ============ -->
<div class="rari-bar">
    <button type="button" class="gbtab on" data-grid="itens">Itens</button>
    <button type="button" class="gbtab" data-grid="parcelas">Parcelas</button>
    <label class="chk" style="margin-left:10px"><input type="checkbox">Aj Linha</label>
    <span style="margin-left:auto"></span>
    <button type="button" class="btn-gray" disabled>&#128202; IBS CBS por Item</button>
    <button type="button" class="btn-sec" disabled>&#9881; Gera Parcelas</button>
    <span id="rari-qtde" style="font-size:11px;color:#64748b">0 itens</span>
</div>

<div class="secbox" id="rari-g-itens">
    <h2 class="sec">Itens do Documento</h2>
    <div class="rari-grid"><table class="tabela"><thead><tr>
        <th>Item</th><th>Insumo-Sub</th><th>Especificação</th><th>Unida.</th>
        <th class="col-valor">Quantidade</th><th class="col-valor">Pr. Unitário</th>
        <th class="col-valor">Tot. Produto</th><th class="col-valor">Desc. Prod</th>
        <th class="col-valor">Total Item</th><th class="col-valor">Total com IPI</th>
        <th class="col-valor">Qtd. Entrada</th><th>OrçEmp</th>
        <th class="col-valor">Vr. IPI</th><th class="col-valor">Pr. Unit. Entr.</th>
    </tr></thead><tbody id="rari-itens"></tbody>
    <tfoot><tr><th colspan="6">Totais</th>
        <th class="col-valor" id="rari-t-prod">0,00</th>
        <th class="col-valor" id="rari-t-desc">0,00</th>
        <th class="col-valor" id="rari-t-item">0,00</th>
        <th class="col-valor" id="rari-t-ipi">0,00</th>
        <th colspan="2"></th>
        <th class="col-valor" id="rari-t-vipi">0,00</th><th></th></tr></tfoot>
    </table></div>
    <div id="rari-itens-vazio" hidden style="margin:8px 10px;padding:8px 12px;
        background:#fef2f2;border:1px solid #fecaca;border-radius:4px;
        color:#991b1b;font-size:12px;line-height:1.5">
        <b>Não foram encontrados itens compatíveis entre pedido e nota fiscal.</b><br>
        Verifique se a nota fiscal pertence ao pedido ou entre em contato
        com o fornecedor para ajustar a nota caso seja necessário.
    </div>
</div>

<div class="secbox" id="rari-g-parcelas" hidden>
    <h2 class="sec">Parcelas a Pagar — Valor Total a Pagar: R$ <span id="rari-t-parc">0,00</span></h2>
    <div class="rari-grid"><table class="tabela"><thead><tr>
        <th>Nº Parcela</th><th>SPar</th><th>Sit</th><th>Espécie de Título</th>
        <th>Nº Título</th><th>Vencimento</th><th class="col-valor">Valor do Título</th>
        <th>#</th><th>Código de Barra</th>
    </tr></thead><tbody id="rari-parcelas"></tbody>
    <tfoot><tr><th colspan="6">Total</th><th class="col-valor" id="rari-t-ptit">0,00</th>
        <th colspan="2"></th></tr></tfoot>
    </table></div>
</div>

<!-- ============ DIVERGÊNCIAS — PEDIDO × NOTA FISCAL ============ -->
<div class="secbox" id="rari-g-div" hidden>
    <h2 class="sec" style="display:flex;align-items:center;justify-content:space-between">
        <span>Divergências — Pedido <span id="rari-div-ped"></span> × Nota Fiscal</span>
        <button type="button" class="btn-sec" id="rari-div-print"
            style="height:20px;font-size:10px;padding:1px 10px">&#128438; Imprimir</button>
    </h2>
    <div class="rari-grid" style="max-height:32vh"><table class="tabela"><thead><tr>
        <th>Item</th><th>Insumo/Cód.</th><th>Descrição</th>
        <th class="col-valor">Qtd. Pedido</th><th class="col-valor">Qtd. NF</th>
        <th class="col-valor">Dif. Qtd.</th><th class="col-valor">Total Pedido</th>
        <th class="col-valor">Total NF</th><th class="col-valor">Dif. Valor</th>
        <th>Divergência</th>
    </tr></thead><tbody id="rari-div-itens"></tbody></table></div>
    <p id="rari-div-status" style="margin:4px 10px;font-size:11px;color:#33475c"></p>
</div>

<!-- ============ RODAPÉ — LOG + AÇÕES ============ -->
<fieldset><legend>Rodapé</legend>
    <div class="rari-log">Criado por: — | Última alteração: — | Usuário: — | Estação: —</div>
    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:8px">
        <button type="button" class="btn-mini" id="rari-analisar" disabled
            title="Carregue uma Nota Fiscal para comparar">&#9878; Analisar divergências</button>
        <button type="button" class="btn-mini" id="rari-confirmar" disabled>Confirmar</button>
        <a href="<?= e(url('registro-ar')) ?>" class="btn-sec" style="display:inline-flex;align-items:center;text-decoration:none">Cancelar</a>
    </div>
</fieldset>
</div>

<!-- Pedido da AR: pergunta apos importar o XML -->
<dialog id="rari-ped-dlg" class="ccm" style="width:min(520px,96vw)">
<h2 class="ccm-h2">Pedido da AR</h2>
<div class="ccm-body">
    <p class="ccm-status" id="rari-ped-status"></p>
    <div class="row" style="align-items:end">
        <label class="w2">Nº do Pedido<span class="lup-wrap"><input id="rari-ped-num"
            autocomplete="off"><button type="button" id="rari-ped-lup"
            title="Consultar Pedidos" aria-label="Consultar Pedidos"><svg
            width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" aria-hidden="true"><circle
            cx="10" cy="10" r="6"></circle><path d="m15 15 5 5"></path></svg></button></span></label>
        <button type="button" class="ccm-exec" id="rari-ped-ok">Comparar</button>
        <button type="button" class="ccm-cancel" id="rari-ped-pular">Pular</button>
    </div>
</div>
</dialog>

<!-- NFs anexadas ao pedido (celular + esta tela) — fila msoft.AR_Temp -->
<dialog id="rari-tmp-dlg" class="ccm" style="width:min(640px,96vw)">
<h2 class="ccm-h2" id="rari-tmp-titulo">NFs do Pedido</h2>
<div class="ccm-body">
    <p class="ccm-status" id="rari-tmp-status"></p>
    <table class="tabela"><thead><tr>
        <th>#</th><th>Enviado em</th><th>Usuário</th><th>Chave de Acesso</th>
        <th>PDF</th><th></th></tr></thead>
    <tbody id="rari-tmp-linhas"></tbody></table>
    <div class="row" style="margin-top:8px;align-items:end">
        <button type="button" class="btn-sec" id="rari-tmp-foto">&#128247; Anexar fotos</button>
        <button type="button" class="btn-sec" id="rari-tmp-pdf">&#128196; Anexar PDF</button>
        <input type="file" id="rari-tmp-fotos" accept="image/*" multiple hidden>
        <input type="file" id="rari-tmp-pdffile" accept=".pdf,application/pdf" hidden>
    </div>
</div>
<div class="ccm-actions">
    <button type="button" class="ccm-cancel" id="rari-tmp-fechar">Fechar</button>
</div>
</dialog>



<!-- Comparacao itens do Pedido x itens da NF (duas colunas lado a lado) -->
<dialog id="rari-cmp-dlg" class="ccm">
<h2 class="ccm-h2" id="rari-cmp-titulo">Pedido × Nota Fiscal</h2>
<div class="ccm-body">
<div class="ccm-grid"><div class="cmp-2col">
    <table class="tabela cmp-tb"><thead>
        <tr class="cmp-h"><td colspan="6">Itens do Pedido</td></tr>
        <tr><th>Item</th><th>Insumo-Sub</th><th>Especificação</th>
            <th>Qtd.</th><th>Pr. Unitário</th><th>Total</th></tr>
    </thead><tbody id="rari-cmp-ped"></tbody></table>
    <table class="tabela cmp-tb"><thead>
        <tr class="cmp-h"><td colspan="7">Itens da Nota Fiscal</td></tr>
        <tr><th>Item</th><th>Cód. Prod</th><th>Descrição</th><th>Unid.</th>
            <th>Qtd.</th><th>Vl. Unit.</th><th>Total</th></tr>
    </thead><tbody id="rari-cmp-nf"></tbody></table>
</div></div>
<p class="ccm-status" id="rari-cmp-status"></p>
</div>
<div class="ccm-actions">
    <button type="button" class="ccm-cancel" id="rari-cmp-fechar">Fechar</button>
</div>
</dialog>

<?php require ROOT . '/views/consulta_ccusto.php'; ?>
<?php require ROOT . '/views/consulta_fornecedor.php'; ?>
<?php require ROOT . '/views/consulta_natureza.php'; ?>
<?php require ROOT . '/views/consulta_pedido.php'; ?>
<script>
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
</script>
<script>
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
        fetch(<?= json_encode(url('consulta-municipio')) ?> + '?ctx=ar&base=' + base)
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
        // os demais ficam listados apenas nas Divergencias.
        // pedido informado mas nao encontrado -> grade vazia (pedFalhou);
        // sem pedido informado -> mostra a NF inteira ate o operador informar
        var lista = pedItens.length
            ? nfItens.filter(function (nf) { return !!pedItemPorNum(nf.pedIx); })
            : (pedFalhou ? [] : nfItens);
        document.getElementById('rari-itens-vazio').hidden =
            !(nfItens.length && !lista.length &&
              (pedItens.length || pedFalhou));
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
        atualizarConfirmar();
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
            fetch(<?= json_encode(url('consulta-fornecedor')) ?> + '?ctx=ar&base=' +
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
        fetch(<?= json_encode(url('ar-pedido-itens')) ?> + '?ctx=ar&base=' +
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
            .catch(function (e) {
                pedStatus.textContent = e.message;
                pedFalhou = true;
                renderItens();
            });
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
    var pedItens = [], pedFalhou = false;
    function mostrarComparacao(ped, j) {
        pedItens = j.itens;
        pedFalhou = false;
        pedAtual = ped;
        aplicarAlias();
        document.getElementById('rari-cmp-titulo').textContent =
            'Pedido ' + ped + ' × Nota Fiscal (' + (j.cab.Fornecedor || '') + ')';
        renderCmp();
        atualizarConfirmar();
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
        var linhaPed = function (vals, dif, inpQ) {
            var trp = document.createElement('tr');
            if (dif) { trp.className = 'cmp-dif'; }
            vals.forEach(function (v, ix) {
                var c = document.createElement('td');
                if (ix >= 3) { c.className = 'col-valor'; }
                if (ix === 3 && inpQ) { c.append(inpQ); }
                else { c.textContent = v; }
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
                qa = parseFloat(pd.qtdAr || 0) || qp,
                tp = Math.round(qa * parseFloat(pd.PedItem_PrecoInsumo || 0)
                    * 100) / 100,
                dif = !g.length || Math.abs(sumQ - qa) > 0.005
                    || Math.abs(sumV - tp) > 0.01;
            if (dif) { difs++; }
            var linhas = Math.max(g.length, 1);
            for (var k = 0; k < linhas; k++) {
                linhaPed(k === 0
                    ? [pd.PedItem_Item, pd.Insumo_CodC || '', pd.Especificacao || '',
                       fmt(qa, 4), fmt(parseFloat(pd.PedItem_PrecoInsumo || 0)),
                       fmt(tp)]
                    : ['', '', '', '', '', ''], dif,
                    k === 0 ? inputQtdPed(pd, qp) : null);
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
        var stc = document.getElementById('rari-cmp-status');
        stc.className = 'ccm-status cmp-st '
            + (difs ? 'cmp-st-dif' : 'cmp-st-ok');
        stc.innerHTML = '<span class="cmp-ico">'
            + (difs ? '&#9888;' : '&#10004;') + '</span><span>'
            + pedItens.length + ' itens no pedido, ' + nfItens.length
            + ' na NF — '
            + (difs ? '<b>' + difs + ' inconsistência(s)</b> — verifique '
                + 'os itens em vermelho. '
                : '<b>tudo confere</b> — a nota fiscal bate com o pedido. ')
            + 'Edite o ITEM da NF para o nº do item do pedido; itens '
            + 'repetidos somam. Reduza a QTD. do pedido para receber '
            + 'menos nesta AR — o saldo fica pendente no sistema.</span>';
    }
    // QTD. do pedido editavel = quantidade coberta por esta AR;
    // reduzir deixa o restante como saldo pendente no sistema
    function inputQtdPed(pd, qp) {
        var qa = parseFloat(pd.qtdAr || 0) || qp,
            inp = document.createElement('input');
        inp.className = 'cmp-item cmp-qtd';
        inp.value = fmt(qa, 4);
        inp.title = qa < qp
            ? 'Recebendo ' + fmt(qa, 4) + ' de ' + fmt(qp, 4)
                + ' — saldo de ' + fmt(qp - qa, 4)
                + ' fica pendente no sistema'
            : 'Quantidade coberta por esta AR (pedido: ' + fmt(qp, 4)
                + ') — reduza para deixar saldo pendente';
        inp.inputMode = 'decimal';
        inp.addEventListener('change', function () {
            var v = parseFloat(String(inp.value).replace(/\./g, '')
                .replace(',', '.'));
            if (isNaN(v) || v <= 0 || v > qp + 0.000001) {
                alert('A quantidade deve ser maior que zero e no máximo '
                    + 'a do pedido (' + fmt(qp, 4) + ').');
                inp.value = fmt(parseFloat(pd.qtdAr || 0) || qp, 4);
                return;
            }
            pd.qtdAr = v;
            renderCmp();
            renderDivergencias();
            atualizarConfirmar();
        });
        return inp;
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
        fetch(<?= json_encode(url('ar-alias')) ?> + '?ctx=ar&base=' +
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
        fetch(<?= json_encode(url('ar-alias')) ?> + '?ctx=ar', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                base: document.getElementById('rari-base').value,
                cre: cre, cprod: nf.cprod, xprod: nf.xprod || '',
                insumo: pd.Insumo_CodC || '', espec: pd.Especificacao || ''
            })
        }).catch(function () {});
    }
    // regra: soma das qtds ORIGINAIS da NF de um item > qtd da AR do
    // item (QTD. editada no lado do pedido; padrao = qtd do pedido)
    // -> reescala o grupo na mesma proporcao; menor -> restaura os
    // originais (permite voltar a aumentar a qtd depois de reduzir)
    function aplicarLimitePedido() {
        var qp = {}, g = {}, ajustados = 0;
        pedItens.forEach(function (pd, i) {
            qp[parseInt(pd.PedItem_Item, 10) || (i + 1)] =
                parseFloat(pd.qtdAr || 0)
                || parseFloat(pd.PedItem_Quantidade || 0);
        });
        nfItens.forEach(function (nf) {
            if (nf.qtd0 === undefined) {
                nf.qtd0 = nf.qtd; nf.vprod0 = nf.vprod;
                nf.vipi0 = nf.vipi; nf.vdesc0 = nf.vdesc;
            }
            (g[nf.pedIx] = g[nf.pedIx] || []).push(nf);
        });
        Object.keys(g).forEach(function (k) {
            var limite = qp[k] || 0, itens = g[k], sq = 0;
            itens.forEach(function (nf) { sq += nf.qtd0; });
            var f = (limite > 0 && sq > limite + 0.000001)
                ? limite / sq : 1;
            itens.forEach(function (nf) {
                nf.qtd = nf.qtd0 * f;
                nf.vprod = nf.qtd * nf.vun;
                nf.vipi = nf.vipi0 * f;
                nf.vdesc = nf.vdesc0 * f;
            });
            if (f < 1) { ajustados += itens.length; }
        });
        return ajustados;
    }
    // persiste o estado final da comparacao no servidor (ITEM associado
    // + quantidades/valores reescalados): a gravacao do AR os usa
    function sincronizarItens() {
        if (!tempRegId || !nfItens.length) { return Promise.resolve(); }
        var fd = new FormData();
        fd.append('id', tempRegId);
        fd.append('csrf', <?= json_encode(csrf_token()) ?>);
        fd.append('itens', JSON.stringify(nfItens.map(function (nf) {
            return {seq: nf.seq, pedIx: nf.pedIx, qtd: nf.qtd,
                vprod: nf.vprod, vipi: nf.vipi, vdesc: nf.vdesc};
        })));
        return fetch(<?= json_encode(url('ar-imp-itens')) ?>,
                {method: 'POST', body: fd})
            .then(function (r) { return r.json(); })
            .catch(function () { return {ok: false}; });
    }
    cmpDlg.addEventListener('close', function () {
        if (aplicarLimitePedido()) { renderItens(); }
        renderDivergencias();
        sincronizarItens();
        atualizarConfirmar();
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
                qa = parseFloat(pd.qtdAr || 0) || qp,
                tp = Math.round(qa * parseFloat(pd.PedItem_PrecoInsumo || 0)
                    * 100) / 100,
                falta = !g.length,
                difQ = Math.abs(sq - qa) > 0.005,
                difV = Math.abs(sv - tp) > 0.01;
            if (!falta && !difQ && !difV) { return; }
            var obs = falta ? 'Sem item na NF'
                : (difQ && difV) ? 'Quantidade e valor divergentes'
                : difQ ? 'Quantidade divergente' : 'Valor divergente';
            linha([pd.PedItem_Item, pd.Insumo_CodC || '', pd.Especificacao || '',
                   fmt(qa, 4), fmt(sq, 4), fmt(sq - qa, 4),
                   fmt(tp), fmt(sv), fmt(sv - tp), obs]);
        });
        // itens da NF sem item correspondente no pedido
        nfItens.forEach(function (nf) {
            if (usados[nf.pedIx]) { return; }
            linha(['—', nf.cprod, nf.xprod, '', fmt(nf.qtd, 4), '',
                   '', fmt(nf.vprod), '', 'Item da NF sem item ' + nf.pedIx + ' no pedido']);
        });
        status.className = 'cmp-st ' + (difs ? 'cmp-st-dif' : 'cmp-st-ok');
        status.innerHTML = '<span class="cmp-ico">'
            + (difs ? '&#9888;' : '&#10004;') + '</span><span>'
            + (difs
                ? difs + ' <b>divergência(s)</b> entre o pedido e a nota fiscal.'
                : '<b>Nenhuma divergência</b> — quantidades e valores '
                    + 'conferem com o pedido.') + '</span>';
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
        pedAutObs = '',
        urlTmp = <?= json_encode(url('ar-temp')) ?>,
        urlTmpConv = <?= json_encode(url('ar-temp-converter')) ?>,
        urlTmpImp = <?= json_encode(url('ar-temp-importar')) ?>,
        urlTmpReg = <?= json_encode(url('ar-temp-reg')) ?>,
        urlTmpPdf = <?= json_encode(url('ar-temp-pdf')) ?>,
        urlTmpXml = <?= json_encode(url('ar-temp-xml')) ?>;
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
            fetch(<?= json_encode(url('ar-foto-salvar')) ?>,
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
    var urlImpReg = <?= json_encode(url('ar-imp-reg')) ?>,
        btnPdf = document.getElementById('rari-pdfbtn');
    btnPdf.addEventListener('click', function () {
        if (tempRegId) {
            window.open(urlTmpPdf + '?id=' + tempRegId, '_blank');
        }
    });
    function resolverFornecedor(doc) {
        var d = String(doc || '').replace(/\D/g, '');
        if (!d) { return; }
        fetch(<?= json_encode(url('consulta-fornecedor')) ?> + '?ctx=ar&base=' +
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
        pedFalhou = false;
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
            pedAutObs = '';
            atualizarConfirmar();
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
            pedAutObs = (j.reg || {}).PedAutObs || '';
            if (pedAutObs) {
                alert('⚠ ' + pedAutObs + '.\n\nOs dados foram carregados, '
                    + 'mas a AR só poderá ser confirmada após a '
                    + 'autorização do pedido.');
            }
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
    // Gates do botao Confirmar — o botao so liga quando tudo confere:
    // 1) centro + pedido; 2) NF carregada da fila; 3) toda linha da NF
    //    associada a um item do pedido; 4) soma dos itens = Valor Doc.
    // O mesmo teste roda no clique (defesa) e a cada mudanca de estado.
    var btnConf = document.getElementById('rari-confirmar'),
        btnAna = document.getElementById('rari-analisar');
    // reabre a tela comparativa Pedido x NF; se ainda nao foi montada
    // (usuario pulou o passo), roda a comparacao do pedido antes
    btnAna.addEventListener('click', function () {
        if (pedItens.length && nfItens.length) {
            renderCmp();
            cmpDlg.showModal();
        } else if (pedInpC.value.trim()) {
            document.getElementById('rari-ped-ok').click();
        }
    });
    function confirmarMotivos() {
        var m = [];
        if (!centroCodigo() || !pedInpC.value.trim()) {
            m.push('Selecione o Centro de Negócio e informe o Nº do Pedido');
        }
        if (!tempRegId) { m.push('Carregue uma Nota Fiscal da fila'); }
        if (pedAutObs) {
            m.push('Pedido ainda não autorizado — aguarde a autorização '
                + 'do pedido para confirmar a AR');
        }
        if (!nfItens.length) { m.push('A NF não tem itens'); }
        var soltos = nfItens.filter(function (nf) {
            return !pedItemPorNum(nf.pedIx); });
        if (soltos.length) {
            m.push(soltos.length + ' item(ns) da NF ainda sem associação ' +
                'ao pedido (identifique-os na grade de Divergências ' +
                'ou corrija o ITEM na comparação)');
        }
        if (nfItens.length) {
            var soma = parseFloat((document.getElementById('rari-despaces')
                    .value || '').replace(/\./g, '').replace(',', '.')) || 0;
            nfItens.forEach(function (n) {
                soma += n.vprod + n.vipi - n.vdesc;
            });
            var doc = parseFloat((document.getElementById('rari-valordoc')
                    .value || '').replace(/\./g, '').replace(',', '.')) || 0;
            if (Math.abs(soma - doc) > 0.09) {
                m.push('Soma dos itens (' +
                    soma.toLocaleString('pt-BR',
                        {minimumFractionDigits: 2}) + ') não confere com o ' +
                    'Valor Doc (' +
                    doc.toLocaleString('pt-BR',
                        {minimumFractionDigits: 2}) + ')');
            }
        }
        return m;
    }
    function atualizarConfirmar() {
        var m = confirmarMotivos();
        btnAna.disabled = !nfItens.length;
        btnAna.title = nfItens.length
            ? 'Reabrir a comparação Pedido × Nota Fiscal'
            : 'Carregue uma Nota Fiscal para comparar';
        btnConf.disabled = m.length > 0;
        btnConf.title = m.length
            ? 'Para incluir o AR:\n- ' + m.join('\n- ')
            : 'Concluir e gravar o AR';
    }
    ['rari-valordoc', 'rari-despaces'].forEach(function (id) {
        document.getElementById(id).addEventListener('input', atualizarConfirmar);
    });
    pedInpC.addEventListener('change', atualizarConfirmar);
    document.getElementById('rari-centro').addEventListener('change', atualizarConfirmar);
    atualizarConfirmar();
    // Concluir: grava o AR de verdade no ERP (rota ar-incluir-gravar —
    // port do trace de inclusao). Depois remove o registro da fila.
    document.getElementById('rari-confirmar').addEventListener('click', function () {
        // aplica a qtd da AR nos itens da NF; se reescalou, o Valor Doc
        // passa a ser a soma ajustada (e o que sera gravado)
        if (aplicarLimitePedido()) {
            renderItens();
            renderDivergencias();
            var s2 = parseFloat((document.getElementById('rari-despaces')
                    .value || '').replace(/\./g, '').replace(',', '.')) || 0;
            nfItens.forEach(function (n2) {
                s2 += n2.vprod + n2.vipi - n2.vdesc;
            });
            document.getElementById('rari-valordoc').value =
                s2.toLocaleString('pt-BR', {minimumFractionDigits: 2,
                    maximumFractionDigits: 2});
        }
        var ped = pedInpC.value.trim();
        var motivos = confirmarMotivos();
        if (motivos.length) {
            alert('O AR não pode ser incluída:\n\n- ' + motivos.join('\n- '));
            return;
        }
        if (!confirm('Concluir e GRAVAR o AR do pedido ' + ped +
                ' na base ' + document.getElementById('rari-base').value +
                '?\n\nO registro da fila será consumido.')) {
            return;
        }
        var fd = new FormData();
        fd.append('id', tempRegId);
        fd.append('csrf', <?= json_encode(csrf_token()) ?>);
        sincronizarItens().then(function () {
            return fetch(<?= json_encode(url('ar-incluir-gravar')) ?>,
                {method: 'POST', body: fd});
        })
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) { throw new Error(j.erro || 'Falha ao incluir.'); }
                var msg = 'AR ' + j.ar + ' (centro ' + j.ar_cen + ') incluída!\n' +
                    'Documento de Entrada: ' + j.ent + '\n' +
                    'Títulos a pagar: ' + (j.titulos || []).join(', ');
                if (j.avisos && j.avisos.length) {
                    msg += '\n\nAvisos:\n- ' + j.avisos.join('\n- ');
                }
                alert(msg);
                tempRegId = null;
                pedAutObs = '';
                atualizarConfirmar();
                document.getElementById('rari-impprog').hidden = true;
            })
            .catch(function (e) {
                // regra: erro na inclusao cancela o processo — a tela
                // volta ao estado inicial; o registro permanece na
                // fila para nova tentativa (nao precisa refotografar)
                alert(e.message + '\n\nA inclusão foi cancelada. '
                    + 'O registro continua na fila — tente novamente.');
                location.reload();
            });
    });
    document.getElementById('rari-cmp-fechar').addEventListener('click', function () {
        cmpDlg.close();
    });
    // entrada direta pela fila (?temp=<AR_Temp_Id>): busca o registro,
    // preenche base/centro/pedido e carrega a nota na tela
    var tempParam = parseInt(new URLSearchParams(location.search)
            .get('temp') || '0', 10);
    if (tempParam > 0) {
        fetch(urlTmpReg + '?id=' + tempParam)
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (!j.ok) {
                    alert(j.erro || 'Registro da fila não encontrado.');
                    return;
                }
                var reg = j.reg || {},
                    ci = document.getElementById('rari-centro');
                if (reg.Base) {
                    document.getElementById('rari-base').value = reg.Base;
                }
                if (reg.Centro_Cod) {
                    ci.value = reg.Centro_Cod
                        + (reg.Centro_Nome ? ' — ' + reg.Centro_Nome : '');
                    ci.dataset.codigo = reg.Centro_Cod;
                }
                if (reg.Pedido_CentroNumero) {
                    pedInpC.value = reg.Pedido_CentroNumero;
                }
                carregarReg(tempParam, reg);
            })
            .catch(function () {
                alert('Falha ao abrir o registro da fila.');
            });
    }
})();
</script>
