# Changelog — Msoft-PHP / NexoGI

Resumo do que mudou em cada PR (acumulativo, do mais recente ao mais antigo).
Manter atualizado: ao fechar um PR, registrar aqui as alterações desde o PR
anterior antes de abrir o próximo.

---

## PR #32 — 2026-12-04 (captura offline + Transmitir, endurecimento da chave, fila self-service, log meudanfe)

**Registrar N.F.** (`/registrar-nf`)
- 2 botões: **✔ Concluir** (guarda a nota no aparelho — IndexedDB, fotos como
  Blob) e **⇪ Concluir e Transmitir** (envio imediato)
- Botão **⌨ Digitar Chave** — aceita colar formatado, valida localmente,
  prioridade sobre o OCR da foto
- Sem internet no envio: oferece guardar no aparelho automaticamente
- Lista de centros de custo cacheada em `localStorage` por base (funciona offline)

**Scanner → Transmitir** (`/ar-transmitir`, nova tela)
- Lista as notas guardadas **no aparelho** com aviso "arquivos temporários
  digitalizados sem internet"; transmite individual ou em lote
- **Apaga do celular só após confirmação `ok` do servidor**; duplicidade
  pede confirmação e reenvia; falhas ficam vermelhas até concluir
- Banner offline + botão desabilitado sem conexão (eventos online/offline)
- `public/static/js/ar_local.js` — wrapper IndexedDB + `montarFd()` compartilhado

**PWA / offline**
- `sw.js` v2: precache das 9 libs do scanner + `/registrar-nf` e
  `/ar-transmitir` em network-first com fallback ao cache — a tela abre
  no almoxarifado sem rede (instalável como app pelo manifest)
- Libs do scanner versionadas em `public/static/js/` (quagga, jsQR,
  tesseract, ZXing, eng.traineddata)

**Validação de chave endurecida** (`ar_chave_valida`)
- 44 dígitos: mês 01–12 + modelo 55/65 + DV; 50 dígitos (NFS-e) aceita —
  destravou chave de 50 que era descartada na captura
- Aplicada no POST da captura, no `af_importar` (falha cedo, sem queimar
  SEFAZ/meudanfe) e no scanner JS
- `af_importar`: chave ausente/inválida → zera a gravada e reescaneia a NF
  anexada (`af_processar`) antes de falhar

**Fila `/ar-fila` — operador resolve sem sair da tela**
- **anexar** (coluna XML): upload manual do XML → grava + reimporta na hora
  (`ar-temp-xml`); fallback para quando SEFAZ não libera
- **↻**: retry da importação — `af_importar($id, $forcar=true)`
- **✎** (coluna Chave): edita a chave na linha, valida cliente+servidor,
  limpa o erro (`ar-temp-chave`)
- Clique na linha abre `/registro-ar-incluir?temp=<id>` pré-preenchida;
  botão **← Voltar** (history.back com fallback ao menu)

**Inclusão do AR**
- `?temp=<id>`: busca o registro, preenche Base/Centro/Pedido e roda o
  `carregarReg` — divergências exibidas automaticamente
- `af_get` devolve `temXml`/`temImp` (não refaz conversão/importação)
- Grid "Itens do Documento": pedido informado e **não encontrado** → grid
  vazio (flag `pedFalhou`) em vez de mostrar a NF inteira; aviso vermelho
  "Não foram encontrados itens compatíveis entre pedido e nota fiscal..."
- `app/registro_ar_gravar.php` — port da gravação do AR a partir dos
  traces do ERP (documento, itens série 2100, parcelas, `Sped_CHV_NFE`,
  `CHV_NFE_CV`) — em teste

**meudanfe**
- `meudanfe_baixar($chave, $ctx)`: log de uso em `msoft.AR_Meudanfe_Log`
  (centro, pedido, usuário, chave, operação `get`/`add`, resultado) —
  INSERT protegido, nunca quebra o fluxo; `scripts/criar_ar_meudanfe_log.sql`
- Chave da API renovada no `.env` (conta com créditos — `add` custa R$0,03)

**Infra**
- `scripts/backup_para_drive.ps1`: `/MIR` → `/E` — o backup **nunca mais
  apaga** nada no Drive (incidente de 03/12 que removeu traces/)

---

## PR #31 — 2026-12-02 (desempenho da importação + Acompanhamento sempre atualizado)

**Importação de NF (desempenho)**
- PDF das páginas montado **sem OCR**: `af_fotos_pdf` embute os JPEGs via
  dompdf (~0,5s no total vs ~2–5s de tesseract por página). OCR ficou só
  no close-up da chave (`chave.jpg`) e como último recurso em PDF
  escaneado sem chave
- SEFAZ: parada antecipada do loop dos 13 certificados em rejeições que
  não dependem do cert (630/631/632 — prazo/lote) — falha em ~2s em vez
  de ~30–60s

**Registrar N.F.**
- Fase 3 (Boletos): botão 📄 PDF — boleto anexado entra no pacote
  (`boleto.pdf`) e no PDF final da nota

**Acompanhamento Financeiro** (`/fluxo-caixa`)
- Linha atualizada na hora após o cálculo de cada grupo: o ajax devolve
  o saldo gravado e as células Saldo/Última Atualização são preenchidas
- `pageshow`+`persisted` → reload: ao voltar pelo botão do navegador
  (bfcache) a tela recarrega e mostra os valores recalculados

---

## PR #30 — 2026-12 (Registro de AR: captura, fila de importação e inclusão)

**Registrar N.F.** (mobile/PWA, `/registrar-nf` — ex-"AR-Digital")
- Foto da chave com efeito de leitor de código de barras (linha de scan
  animada + cantos de mira); ZXing lê o Code128 no aparelho, fallback OCR
  do close-up no servidor
- Páginas da NF (1+ fotos, compressão no aparelho, ou PDF anexado)
- Boletos (1+ fotos) ou flag "não tem boletos" gravada em `AR_Temp.Campos`
- Upload com barra de progresso real; confirmação quando a NF já foi
  registrada ou o pedido já tem notas (`forcar=1`)

**Pedidos Importados** (`/ar-fila`)
- "Importar Dados" em lote com barra de progresso contínua: PDF
  pesquisável + chave → download do XML pela **SEFAZ (NF-e 44)** e
  **Sefin Nacional (NFS-e 50)** com os 13 certificados A1 (grátis) →
  parse → divergências Pedido × NF no servidor → `AR_Imp*`
- Linhas divergentes em vermelho (fonte); fornecedor + Vl. Pedido na grade
- Erros persistidos em `AR_Temp.ErroImp`: linha amarela + fonte vermelha,
  detalhe na linha inteira abaixo, **não reimporta**; mensagens SEFAZ
  deduplicadas e "fora de prazo" traduzida para texto claro
- Botão ✕ por linha: exclui registro + dados importados (cascade)
- `af_limpar` (Confirmar da inclusão) apaga AR_Temp + AR_Imp do pedido

**Inclusão do AR** (`registro-ar-incluir`)
- Wizard de 4 etapas + meudanfe removidos; "Carregar" só consome dados
  importados (`ar-imp-reg` → `AR_Imp` + itens + parcelas + divergências)
- Nota não importada: libera chave + PDF para digitação manual
- Fechamento: soma(vProd+vIPI−vDesc)+despesas == Valor Doc (±0,01)
- Botões Incluir/Alterar/Excluir preparados (aguarda trace do ERP)

**Infra**
- `app/nfe_sefaz.php`: distDFeInt + manifestação de ciência (sped-nfe);
  REST mTLS Sefin/ADN para NFS-e (sem biblioteca); roteador por tamanho
  da chave; 13 certs A1 em `storage/certs` (senhas só no `.env`)
- Consultas de apoio: `consulta_ccusto`, `consulta_fornecedor`,
  `consulta_natureza`, `consulta_pedido`; de-para `Insumo_Alias_*`
- DDL: `scripts/criar_ar_temp.sql`, `criar_ar_imp.sql`,
  `criar_insumos_alias.sql`, `alt_ar_temp.php` (ErroImp)
- Consulta AR (`registro-ar`): código + descrição lado a lado (centro/
  fornecedor), datas à esquerda, lupas com cor forte
- Tutorial em vídeo: `tutoriais/recebimento-materiais.*`

**Anteriores na mesma branch**: Acompanhamento Financeiro (detalhe
expansível, PDF, contas a pagar alinhado ao ERP), Suprimentos (Últimas
Compras, Solicitação, Coleta), isolamento ERP por ambiente, correções
PDO_ODBC, auto-deploy com aviso de pull travado.

**Pós-merge NexoGI**: rodar os 3 scripts SQL no CGGestao; copiar
`storage/certs` + vars `CERT_*` do `.env`.
