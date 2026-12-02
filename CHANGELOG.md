# Changelog — Msoft-PHP / NexoGI

Resumo do que mudou em cada PR (acumulativo, do mais recente ao mais antigo).
Manter atualizado: ao fechar um PR, registrar aqui as alterações desde o PR
anterior antes de abrir o próximo.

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
