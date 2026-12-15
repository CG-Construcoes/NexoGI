<style>
.ped-leg {font-size:12px}
.ped-leg .ped-tit {margin:0 0 8px;font-size:16px;color:#172b45}
.ped-leg .ped-cab {border:1px solid #a8bdd0;border-radius:5px;background:#eef2f7;
    padding:8px 10px;margin-bottom:10px}
.ped-leg .linha {display:flex;gap:8px;align-items:flex-end;margin-bottom:6px}
.ped-leg .linha:last-child {margin-bottom:0}
.ped-leg .campo {display:flex;flex-direction:column;gap:2px;min-width:0}
.ped-leg .campo label {font-size:10px;font-weight:700;color:#33475c;
    text-transform:uppercase;letter-spacing:.3px}
.ped-leg .campo input {border:1px solid #9db2c8;background:#fff;border-radius:3px;
    padding:3px 6px;font-size:11.5px;color:#172b45;width:100%;box-sizing:border-box}
.ped-leg .campo input[readonly] {cursor:default}
.ped-leg .combo {display:flex;gap:4px}
.ped-leg .combo .cod {width:95px;min-width:95px;text-align:right}
.ped-leg .combo .nm {flex:1;min-width:0}
.ped-leg .uf {border-top:1px dashed #a8bdd0;padding-top:6px;margin-top:2px}
.ped-leg .uf-tit {font-size:10.5px;font-weight:700;color:#1d4ed8;
    align-self:center;margin-right:6px}
/* grade de itens — padrao da consulta */
.ped-leg .itens-tit {font-size:11.5px;font-weight:700;color:#33475c;
    text-transform:uppercase;letter-spacing:.4px;margin:2px 0 4px;text-align:center}
.ped-leg .itens-total {display:flex;justify-content:flex-end;margin-top:4px}
.ped-leg .itens-total span {background:#dbe4ee;border:1px solid #a8bdd0;
    border-radius:4px;padding:3px 14px;font-weight:700;font-size:12.5px;color:#172b45}
/* linhas de botoes do legado */
.ped-leg .bts {display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;align-items:center}
.ped-leg .bts button, .ped-leg .bts .st, .ped-leg .bts a.bt {border:1px solid #a8bdd0;
    background:#fff;color:#33475c;border-radius:4px;padding:3px 10px;
    font-size:11px;font-weight:700;cursor:pointer;text-decoration:none;
    display:inline-flex;align-items:center;gap:4px}
.ped-leg .bts button:disabled {opacity:.55;cursor:not-allowed}
.ped-leg .bts .st-aut {background:#2563eb;border-color:#1d4ed8;color:#fff}
.ped-leg .bts .st-sco {background:#ffedd5;border-color:#c2410c;color:#c2410c}
.ped-leg .bts .num {border:1px solid #a8bdd0;background:#fff;border-radius:4px;
    padding:3px 10px;font-size:11px;color:#172b45;text-align:right}
.ped-leg .bts .num b {margin-left:4px}
.ped-leg .bts .sep {width:14px}
.ped-leg .rodape {display:flex;justify-content:space-between;align-items:flex-end;
    margin-top:10px;border-top:1px solid #dbe4ee;padding-top:8px;flex-wrap:wrap;gap:10px}
.ped-leg .audit {font-size:10.5px;color:#5d7185;line-height:1.5}
.ped-leg .audit b {color:#33475c}
.ped-leg .bts-fim {display:flex;gap:6px;align-items:center;flex-wrap:wrap}
.ped-leg .bts-fim .tot {background:#dbe4ee;border:1px solid #a8bdd0;border-radius:4px;
    padding:3px 14px;font-weight:700;font-size:12.5px;color:#172b45;margin-left:8px}
.ped-leg .td-c {text-align:center}
/* dialogo cronograma (Cond. Fornec. e Crono. Entrega) */
.crono-back {position:fixed;inset:0;background:rgba(15,30,45,.45);z-index:1500;
    display:flex;align-items:center;justify-content:center;padding:14px}
.crono-back[hidden] {display:none}
.crono-box {background:#eef2f7;border:1px solid #7d99b5;border-radius:6px;
    width:min(1100px,97vw);max-height:93vh;overflow:auto;padding:10px 12px;
    box-shadow:0 12px 36px rgba(0,0,0,.35);font-size:11.5px}
.crono-tit {font-size:13px;font-weight:700;color:#172b45;margin:0 0 8px}
.crono-grupos {display:flex;gap:8px;flex-wrap:wrap;align-items:stretch}
.crono-grupos fieldset {border:1px solid #a8bdd0;border-radius:4px;padding:6px 8px 8px;
    margin:0;flex:1;min-width:280px;background:#f7fafd}
.crono-grupos legend {font-size:10px;font-weight:700;color:#33475c;
    text-transform:uppercase;letter-spacing:.3px;padding:0 4px}
.crono-grupos .campo {display:flex;flex-direction:column;gap:2px;min-width:0}
.crono-grupos .campo label {font-size:9.5px;font-weight:700;color:#33475c;
    text-transform:uppercase;letter-spacing:.2px}
.crono-grupos input, .crono-grupos .falso-input {border:1px solid #9db2c8;background:#fff;
    border-radius:3px;padding:2px 6px;font-size:11px;color:#172b45;width:100%;
    box-sizing:border-box}
.crono-linha {display:flex;gap:6px;align-items:flex-end;margin-bottom:5px}
.crono-linha:last-child {margin-bottom:0}
.crono-chk {display:flex;align-items:center;gap:4px;font-size:10.5px;color:#33475c;
    font-weight:700}
.crono-chk input[type=checkbox], .crono-radios input[type=radio] {flex:0 0 auto;width:auto}
/* codigo estreito dentro do dialogo (cod de 2-6 chars) */
.crono-grupos .combo .cod {width:44px;min-width:44px}
.crono-grupos .combo .nm {flex:1;min-width:0}
.crono-grupos .g-prev {flex:0 0 295px}
.crono-grupos .g-prazo {flex:1.45;min-width:360px}
.crono-grupos .g-transp {flex:1;min-width:330px}
.crono-radios {display:flex;gap:10px;font-size:10.5px;color:#33475c;font-weight:700;
    align-items:center;flex-wrap:wrap}
.crono-sec {font-size:11px;font-weight:700;color:#fff;background:#1d6e63;
    text-align:center;padding:3px 8px;border-radius:3px;margin:9px 0 0}
.crono-tab {width:100%;border-collapse:collapse;margin-top:0;background:#fff}
.crono-tab th, .crono-tab td {border:1px solid #b7c6d6;padding:2px 6px;font-size:10.5px;
    text-align:center;white-space:nowrap}
.crono-tab th {background:#dbe4ee;color:#33475c;font-weight:700}
.crono-tab td.esq {text-align:left}
.crono-tab td.num {text-align:right}
.crono-rod {display:flex;justify-content:space-between;align-items:center;
    margin-top:10px;gap:10px;flex-wrap:wrap}
</style>
<div class="pagina-lista ped-leg">
<?php if (!$det): ?>
    <h2 class="ped-tit">Pedido não encontrado</h2>
    <p class="vazio">Verifique o número do pedido e a base informada.</p>
<?php else:
    $c = $det['cab'];
    $semColeta = trim((string) ($c['Coleta_Numero'] ?? '')) === '';
    $autorizado = trim((string) ($c['Autorizante'] ?? '')) !== ''
        || !empty($c['Instrucao_Data']);
    $totalItens = array_sum(array_map(fn($i) => (float) $i['Total_Item'], $det['itens']));
    $totalPedido = $totalItens - (float) ($c['Pedido_DescPed'] ?? 0)
        + (float) ($c['Pedido_FreteTotal'] ?? 0);
    $numExib = $c['Pedido_CentroNumero'] ?: $c['Pedido_Numero'];
?>
    <h2 class="ped-tit">Pedido Nº <?= e($numExib) ?> — <?= e($c['Centro_CodC']) ?>
        <span class="badge badge-<?= $det['base'] === 'CONV' ? 'ativo' : 'pendente' ?>"><?= e($det['base']) ?></span>
    </h2>

    <div class="ped-cab">
        <div class="linha">
            <div class="campo" style="width:80px">
                <label>Nº Pedido</label>
                <input readonly value="<?= e($numExib) ?>">
            </div>
            <div class="campo" style="flex:2.2;min-width:230px">
                <label>Centro de Negócio</label>
                <div class="combo">
                    <input class="cod" readonly value="<?= e($c['Centro_CodC']) ?>">
                    <input class="nm" readonly value="<?= e($c['Centro_Nome'] ?? '') ?>">
                </div>
            </div>
            <div class="campo" style="width:90px">
                <label>Data do Pedido</label>
                <input readonly value="<?= e(data_br($c['Pedido_Data'])) ?>">
            </div>
            <div class="campo" style="width:90px">
                <label>Data de Validade</label>
                <input readonly value="<?= e(data_br($c['Pedido_DataFinal'])) ?>">
            </div>
            <div class="campo" style="flex:2;min-width:210px">
                <label>Fornecedor</label>
                <div class="combo">
                    <input class="cod" readonly value="<?= e($c['Cre_Cod'] ?? '') ?>">
                    <input class="nm" readonly value="<?= e($c['Fornecedor'] ?? '') ?>">
                </div>
            </div>
            <div class="campo" style="width:80px">
                <label>Nº Coleta</label>
                <input readonly value="<?= e(trim((string) $c['Coleta_Numero'])) ?>">
            </div>
            <div class="campo" style="width:80px">
                <label>Fornec.Col.</label>
                <input readonly value="<?= e(trim((string) $c['ColForn_Numero'])) ?>">
            </div>
        </div>
        <div class="linha">
            <div class="campo" style="width:150px">
                <input readonly value="<?= e(fmt_cnpj($c['CNPJ_Filial'])) ?>">
            </div>
            <div class="campo" style="width:90px">
                <input readonly value="<?= e(trim((string) $c['CodMun_Filial'])) ?>">
            </div>
            <div class="campo" style="flex:1"></div>
            <div class="campo" style="width:150px">
                <input readonly value="<?= e(fmt_cnpj($c['CNPJ_Forn'])) ?>">
            </div>
            <div class="campo" style="width:90px">
                <input readonly value="<?= e(trim((string) $c['CodMun_Forn'])) ?>">
            </div>
        </div>
        <?php if (trim((string) ($c['Obra_Numero'] ?? '')) !== ''): ?>
        <div class="linha">
            <div class="campo" style="width:70px">
                <label>Obra Nº ID</label>
                <input readonly value="<?= e($c['Obra_Numero']) ?>">
            </div>
            <div class="campo" style="width:90px">
                <label>CNO</label>
                <input readonly value="<?= e($c['Obra_Cno'] ?? '') ?>">
            </div>
            <div class="campo" style="flex:1;min-width:150px">
                <label>&nbsp;</label>
                <input readonly value="<?= e($c['Obra_Nome'] ?? '') ?>">
            </div>
        </div>
        <?php endif; ?>
        <div class="linha uf">
            <span class="uf-tit">UF e Município de Consumo — Fato Gerador de Débitos
                (Vendas) do IS, IBS e CBS</span>
            <div class="campo" style="width:80px">
                <label>Estado/UF</label>
                <input readonly value="<?= e($c['UFPrestacao']) ?>">
            </div>
            <div class="campo" style="width:110px">
                <label>Município</label>
                <input readonly value="<?= e($c['MunicipioPrest_Nome'] ?: $c['MunicipioPrestacao']) ?>">
            </div>
            <div class="campo" style="width:110px">
                <label>Código IBGE</label>
                <input readonly value="<?= e($c['CodigoLocalPrestacao']) ?>">
            </div>
        </div>
    </div>

    <div class="itens-tit">Itens do Pedido</div>
    <table class="tabela tabela-ficha">
        <thead>
            <tr>
                <th>Item</th>
                <th>Sol</th>
                <th>Sr</th>
                <th>Especificação</th>
                <th>Insumo.Sub</th>
                <th>Ec</th>
                <th>Unid</th>
                <th class="td-num">Quantidade</th>
                <th class="td-num">PcUnit Inicial</th>
                <th class="td-num">% Desc</th>
                <th class="td-num">PcUnit Insumo</th>
                <th class="td-num">% IPI</th>
                <th class="td-num">Total do Item</th>
                <th>Entrega Pedido</th>
                <th>Entrega Solicitação</th>
                <th>DtcEmp</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($det['itens'] as $it): ?>
            <tr>
                <td><?= e($it['PedItem_Item']) ?></td>
                <td><?= e(trim((string) $it['Solicitacao_ID']) !== '' && trim((string) $it['Solicitacao_ID']) !== '/' ? $it['Solicitacao_ID'] : '-') ?></td>
                <td class="td-c"><?= e($it['SolicItem_Situacao']) ?></td>
                <td><?= e($it['Especificacao']) ?></td>
                <td><?= e($it['Insumo_CodC']) ?></td>
                <td class="td-c"><?= e($it['CarIns_Cod']) ?></td>
                <td class="td-c"><?= e($it['Unid_Cod']) ?></td>
                <td class="td-num"><?= e(br($it['PedItem_Quantidade'], 4)) ?></td>
                <td class="td-num"><?= e(br($it['PedItem_PrecoDig'], 6)) ?></td>
                <td class="td-num"><?= e(br($it['PedItem_PercDesc'] ?? 0, 2)) ?></td>
                <td class="td-num"><?= e(br($it['PedItem_PrecoInsumo'], 6)) ?></td>
                <td class="td-num"><?= e(br($it['PedItem_AliqIPI'] ?? 0, 2)) ?></td>
                <td class="td-num"><?= e(br($it['Total_Item'], 2)) ?></td>
                <td><?= e(data_br($it['PedItem_DataEntrega'])) ?></td>
                <td><?= e(data_br($it['SolicItem_DataEntrega'])) ?></td>
                <td><?= e(trim((string) ($it['Orc_Cod'] ?? '')) !== '' && trim((string) $it['Orc_Cod']) !== '0' ? $it['Orc_Cod'] : '') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$det['itens']): ?>
            <tr><td colspan="16" class="vazio">Nenhum item neste pedido.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="itens-total"><span><?= e(br($totalItens)) ?></span></div>

    <div class="bts">
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Associar Item do Pedido a um Pedido com Contrato para Desconto do Insumo</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Obs</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Obs do Pedido</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Coleta</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">AR's</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Link Orç</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Imagens</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Comunic.Fornec.</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">U.Compras</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Preço Orç.</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Preço Depósito</button>
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Baixas/Parcelas do Empenho</button>
        <button type="button" id="bt-crono" title="Cronograma de Entrega do Pedido de Compras">Cond. Fornec. e Crono. Entrega</button>
    </div>
    <div class="bts">
        <button type="button" disabled title="Indisponível nesta etapa de consulta">Adiantam</button>
        <?php if ($autorizado): ?>
        <span class="st st-aut" title="<?= e($c['Autorizante'] ?? '') ?><?= !empty($c['Instrucao_Data']) ? ' · ' . e(data_br($c['Instrucao_Data'])) : '' ?>">Autorizado</span>
        <?php endif; ?>
        <?php if ($semColeta): ?>
        <span class="st st-sco">Sem Coleta</span>
        <?php endif; ?>
        <span class="sep"></span>
        <span class="num">Desconto Pedido <b><?= e(br($c['Pedido_DescPed'] ?? 0)) ?></b></span>
        <span class="num">Frete <b><?= e(br($c['Pedido_FreteTotal'] ?? 0)) ?></b></span>
    </div>

    <div class="rodape">
        <div class="audit">
            Criado por <b><?= e(trim(($c['CriadoEm'] ? data_br(substr((string) $c['CriadoEm'], 0, 10)) . ' ' . substr((string) $c['CriadoEm'], 11, 8) : '') . ' ' . ($c['CriadoPor'] ?? ''))) ?></b><br>
            Última alteração por: <b><?= e(trim(($c['AlteradoEm'] ? data_br(substr((string) $c['AlteradoEm'], 0, 10)) . ' ' . substr((string) $c['AlteradoEm'], 11, 8) : '') . ' ' . ($c['AlteradoPor'] ?? ''))) ?></b>
        </div>
        <div class="bts-fim bts">
            <button type="button" disabled title="Indisponível nesta etapa de consulta">Obs</button>
            <button type="button" disabled title="Indisponível nesta etapa de consulta">Aj.Linha</button>
            <button type="button" disabled title="Indisponível nesta etapa de consulta">Contrato</button>
            <button type="button" disabled title="Indisponível nesta etapa de consulta">Solicitação</button>
            <a class="bt" href="<?= e(url('pedidos')) ?>?base=<?= e($det['base']) ?>">✓ Ok</a>
            <a class="bt" href="<?= e(url('pedidos')) ?>?base=<?= e($det['base']) ?>">✗ Cancela</a>
            <button type="button" disabled title="Indisponível nesta etapa de consulta">Contrato</button>
            <a class="bt" href="<?= e(url('pedidos/imprimir')) ?>?p=<?= e($det['base'] . ':' . $c['Pedido_Numero']) ?>" title="Impressão do pedido">🖨</a>
            <a class="bt" href="<?= e(url('pedidos/imprimir')) ?>?p=<?= e($det['base'] . ':' . $c['Pedido_Numero']) ?>">Pedido</a>
            <span class="tot">Total Pedido&nbsp;&nbsp;<?= e(br($totalPedido)) ?></span>
            <a class="bt" href="<?= e(url('pedidos')) ?>?base=<?= e($det['base']) ?>">🚪 Sair</a>
        </div>
    </div>

<?php
    // dados do dialogo "Cond. Fornec. e Crono. Entrega" (somente leitura)
    $fmtPrazo = function ($v) {
        $v = trim((string) $v);
        return $v === '' ? '' : implode('/', str_split($v, 3));
    };
    $foraMap = ['N' => 'N-Sem Deslocamento', 'S' => 'S-Fora a Semana',
        'Q' => 'Q-Fora a Quinzena', 'M' => 'M-Fora o Mês'];
    $iniMap = ['F' => 'Faturamento', 'P' => 'Pedido', 'E' => 'Entrega'];
    $foraCod = trim((string) ($c['PedForn_PrazoFora'] ?? ''));
    $iniCod = trim((string) ($c['PedForn_PrazoInicio'] ?? ''));
    $ctrCod = trim((string) ($c['PedForn_CTR'] ?? ''));
    $classDoc = trim((string) ($c['Pedido_ClassDocCondForn'] ?? '')); // S=classificado, T=hibrido, demais=a classificar

    $datasIt = [];
    $porItemData = [];
    foreach ($det['cronoItens'] as $r) {
        $d = substr((string) $r['CronoPedItem_Data'], 0, 10);
        $datasIt[$d] = true;
        $porItemData[(int) $r['PedItem_Numero']][$d] = $r;
    }
    $datasIt = array_keys($datasIt);
    sort($datasIt);
    $itPorNum = [];
    foreach ($det['itens'] as $it) {
        $itPorNum[(int) $it['PedItem_Numero']] = $it;
    }
    $numsCrono = array_keys($porItemData);
    sort($numsCrono);
?>
<div id="crono-back" class="crono-back" hidden>
    <div class="crono-box">
        <h3 class="crono-tit">Cronograma de Entrega do Pedido de Compras</h3>
        <div class="crono-grupos">
            <fieldset class="g-prev">
                <legend>Previsão de Entrega</legend>
                <div class="crono-linha">
                    <div class="campo" style="width:110px">
                        <label>Valor do Pedido</label>
                        <input readonly value="<?= e(br($totalPedido)) ?>">
                    </div>
                    <div class="campo" style="width:95px">
                        <label>Data de Entrega</label>
                        <input readonly value="<?= e(data_br($c['Pedido_PrevDataEnt'] ?? null)) ?>">
                    </div>
                </div>
                <div class="crono-linha">
                    <div class="campo" style="width:110px">
                        <label>Periodicidade</label>
                        <input readonly value="<?= e($c['Pedido_PrevPeriod'] ?? '') ?>">
                    </div>
                    <div class="campo" style="width:95px">
                        <label>Núm. de Entregas</label>
                        <input readonly value="<?= e($c['Pedido_PrevNumEnt'] ?? '') ?>">
                    </div>
                </div>
                <div class="crono-linha">
                    <span class="crono-chk"><input type="checkbox" disabled <?= trim((string) ($c['Pedido_PrevUsaPeriodMes'] ?? '')) === 'S' ? 'checked' : '' ?>> Período de 01 mês</span>
                </div>
                <div class="crono-linha">
                    <span class="crono-chk"><input type="checkbox" disabled <?= trim((string) ($c['Pedido_EmpenhoPorItem'] ?? '')) === 'S' ? 'checked' : '' ?>> Empenhos pela Data de Entrega dos Itens</span>
                </div>
            </fieldset>
            <fieldset class="g-prazo">
                <legend>Condições de Fornecimento - Prazo</legend>
                <div class="crono-linha">
                    <div class="campo" style="flex:1">
                        <label>Dias</label>
                        <input readonly value="<?= e($fmtPrazo($c['PedForn_PrazoDias'] ?? '')) ?>">
                    </div>
                    <div class="campo" style="flex:1">
                        <label>Fora</label>
                        <input readonly value="<?= e($foraMap[$foraCod] ?? $foraCod) ?>">
                    </div>
                </div>
                <div class="crono-linha">
                    <div class="campo" style="flex:1">
                        <label>Perc (%)</label>
                        <input readonly value="<?= e($fmtPrazo($c['PedForn_PrazoPerc'] ?? '')) ?>">
                    </div>
                    <div class="campo" style="flex:1">
                        <label>Início</label>
                        <input readonly value="<?= e($iniMap[$iniCod] ?? $iniCod) ?>">
                    </div>
                </div>
                <div class="crono-linha" style="align-items:center">
                    <div class="campo" style="width:78px">
                        <label>Ou Nº Parc. Iguais</label>
                        <input readonly value="<?= e($c['PedForn_NumParc'] ?? '') ?>">
                    </div>
                    <span class="crono-chk"><input type="checkbox" disabled <?= trim((string) ($c['PedForn_UsaDiaFixo'] ?? '')) === 'S' ? 'checked' : '' ?>> Dia Fixo</span>
                    <div class="campo" style="width:45px">
                        <input readonly value="<?= e($c['PedForn_DiaFixo'] ?? '') ?>">
                    </div>
                    <span class="crono-chk" style="flex:1"><input type="checkbox" disabled <?= trim((string) ($c['PedForn_AjustaParaSexta'] ?? '')) === 'S' ? 'checked' : '' ?>> Ajustar para Sexta-Feira se Final de Semana</span>
                </div>
                <div class="crono-linha">
                    <div class="campo" style="flex:1.2">
                        <label>Espécie de Pagto</label>
                        <div class="combo">
                            <input class="cod" readonly value="<?= e(trim((string) ($c['EspTit_Cod'] ?? ''))) ?>">
                            <input class="nm" readonly value="<?= e($c['EspTit_Titulo'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="campo" style="flex:1.2">
                        <label>Contato</label>
                        <div class="combo">
                            <input class="cod" readonly value="<?= e(trim((string) ($c['CreCom_Seq'] ?? ''))) ?>">
                            <input class="nm" readonly value="<?= e($c['Contato'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset class="g-transp">
                <legend>Condições de Fornecimento - Transporte</legend>
                <div class="crono-linha">
                    <div class="campo" style="width:60px">
                        <label>CTR</label>
                        <input readonly value="<?= e($ctrCod === '' ? '' : ($ctrCod === 'C' ? 'CIF' : 'FOB')) ?>">
                    </div>
                    <div class="campo" style="flex:1">
                        <label>Transportador</label>
                        <input readonly value="<?= e(trim(trim((string) ($c['Frete_Cre_Cod'] ?? '')) . ' ' . ($c['Transportador'] ?? ''))) ?>">
                    </div>
                </div>
                <div class="crono-linha">
                    <div class="campo" style="width:70px">
                        <label>Peso</label>
                        <input readonly value="<?= e($c['FretePeso'] !== null && $c['FretePeso'] !== '' ? br($c['FretePeso'], 4) : '') ?>">
                    </div>
                    <div class="campo" style="width:50px">
                        <label>Unid</label>
                        <input readonly value="<?= e(trim((string) ($c['FretePeso_Unid_Cod'] ?? ''))) ?>">
                    </div>
                    <div class="campo" style="width:90px">
                        <label>Preço Unitário</label>
                        <input readonly value="<?= e($c['FretePeso_PrUnit'] !== null && $c['FretePeso_PrUnit'] !== '' ? br($c['FretePeso_PrUnit'], 6) : '') ?>">
                    </div>
                    <div class="campo" style="width:90px">
                        <label>Valor Frete</label>
                        <input readonly value="<?= e(br($c['FretePeso_Valor'] ?? 0)) ?>">
                    </div>
                    <div class="campo" style="width:85px">
                        <label>Data</label>
                        <input readonly value="<?= e(data_br($c['PedForn_DataEntrega'] ?? null)) ?>">
                    </div>
                </div>
                <div class="crono-linha">
                    <label style="font-size:9.5px;font-weight:700;color:#33475c;text-transform:uppercase">Classificação do Documento</label>
                    <span class="crono-radios">
                        <span><input type="radio" name="clsdoc" disabled <?= $classDoc === 'S' ? 'checked' : '' ?>> Classificado</span>
                        <span><input type="radio" name="clsdoc" disabled <?= $classDoc !== 'S' && $classDoc !== 'T' ? 'checked' : '' ?>> A Classificar</span>
                        <span><input type="radio" name="clsdoc" disabled <?= $classDoc === 'T' ? 'checked' : '' ?>> Híbrido</span>
                    </span>
                </div>
                <div class="crono-linha">
                    <div class="campo" style="flex:1">
                        <label>Obs da Condição</label>
                        <input readonly value="<?= e($c['ObsCondForn'] ?? '') ?>">
                    </div>
                </div>
            </fieldset>
        </div>

        <div class="crono-sec">Cronograma de Entrega (Pedido)</div>
        <table class="crono-tab">
            <thead>
                <tr>
                    <th style="width:24px"></th>
                    <?php foreach ($det['crono'] as $r): ?>
                    <th colspan="2"><?= e(data_br($r['CronoPed_Data'])) ?></th>
                    <?php endforeach; ?>
                    <?php if (!$det['crono']): ?><th>—</th><?php endif; ?>
                </tr>
                <tr>
                    <th></th>
                    <?php foreach ($det['crono'] as $r): ?>
                    <th>%</th><th>Valor</th>
                    <?php endforeach; ?>
                    <?php if (!$det['crono']): ?><th>—</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <?php foreach ($det['crono'] as $r): ?>
                    <td class="num"><?= e(br($r['CronoPed_Perc'], 4)) ?></td>
                    <td class="num"><?= e(br($r['CronoPed_Valor'], 2)) ?></td>
                    <?php endforeach; ?>
                    <?php if (!$det['crono']): ?><td class="vazio">Sem cronograma registrado.</td><?php endif; ?>
                </tr>
            </tbody>
        </table>

        <div class="crono-sec">Cronograma de Entrega (Itens do Pedido)</div>
        <table class="crono-tab">
            <thead>
                <tr>
                    <th rowspan="2">Item</th>
                    <th rowspan="2">Insumo</th>
                    <th rowspan="2">Especificação</th>
                    <?php foreach ($datasIt as $d): ?>
                    <th colspan="3"><?= e(data_br($d)) ?></th>
                    <?php endforeach; ?>
                    <?php if (!$datasIt): ?><th>—</th><?php endif; ?>
                </tr>
                <tr>
                    <?php foreach ($datasIt as $d): ?>
                    <th>Quantidade</th><th>%</th><th>Valor</th>
                    <?php endforeach; ?>
                    <?php if (!$datasIt): ?><th>—</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($numsCrono as $num):
                    $it = $itPorNum[$num] ?? null; ?>
                <tr>
                    <td><?= e($it['PedItem_Item'] ?? str_pad((string) $num, 3, '0', STR_PAD_LEFT)) ?></td>
                    <td><?= e(str_replace('-', '', (string) ($it['Insumo_CodC'] ?? ''))) ?></td>
                    <td class="esq"><?= e($it['Especificacao'] ?? '') ?></td>
                    <?php foreach ($datasIt as $d):
                        $r = $porItemData[$num][$d] ?? null; ?>
                    <td class="num"><?= $r ? e(br($r['CronoPedItem_Quantidade'], 4)) : '' ?></td>
                    <td class="num"><?= $r ? e(br($r['CronoPedItem_Perc'], 4)) : '' ?></td>
                    <td class="num"><?= $r ? e(br($r['CronoPedItem_Valor'], 2)) : '' ?></td>
                    <?php endforeach; ?>
                    <?php if (!$datasIt): ?><td></td><?php endif; ?>
                </tr>
                <?php endforeach; ?>
                <?php if (!$numsCrono): ?>
                <tr><td colspan="6" class="vazio">Sem cronograma por item registrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="crono-sec">Previsão de Pagamento de Parcelas</div>
        <table class="crono-tab">
            <thead>
                <tr>
                    <th style="width:24px"></th>
                    <?php foreach ($det['parcelas'] as $r): ?>
                    <th><?= e(data_br($r['CronoPedPar_Data'])) ?></th>
                    <?php endforeach; ?>
                    <?php if (!$det['parcelas']): ?><th>—</th><?php endif; ?>
                </tr>
                <tr>
                    <th></th>
                    <?php foreach ($det['parcelas'] as $r): ?>
                    <th>Valor</th>
                    <?php endforeach; ?>
                    <?php if (!$det['parcelas']): ?><th>—</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <?php foreach ($det['parcelas'] as $r): ?>
                    <td class="num"><?= e(br($r['CronoPedPar_Valor'], 2)) ?></td>
                    <?php endforeach; ?>
                    <?php if (!$det['parcelas']): ?><td class="vazio">Sem parcelas previstas.</td><?php endif; ?>
                </tr>
            </tbody>
        </table>

        <div class="crono-rod">
            <span class="crono-chk"><input type="checkbox" disabled> Ajusta Linha</span>
            <span class="bts" style="margin:0">
                <button type="button" disabled title="Somente leitura nesta consulta">✓ Ok</button>
                <button type="button" disabled title="Somente leitura nesta consulta">✗ Cancela</button>
                <button type="button" disabled title="Somente leitura nesta consulta">Recalcular Valores</button>
                <button type="button" disabled title="Somente leitura nesta consulta">Zerar Valores</button>
                <button type="button" id="crono-fechar">🚪 Sair</button>
            </span>
        </div>
    </div>
</div>
<script>
(function () {
    var back = document.getElementById('crono-back');
    document.getElementById('bt-crono').addEventListener('click', function () {
        back.hidden = false;
    });
    document.getElementById('crono-fechar').addEventListener('click', function () {
        back.hidden = true;
    });
    back.addEventListener('click', function (ev) {
        if (ev.target === back) back.hidden = true;
    });
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') back.hidden = true;
    });
})();
</script>
<?php endif; ?>
</div>
