USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraDocumento_de_Entrada_Item_Cla_FatDir]    Data do Script: 09/12/2026 17:33:13 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE PROCEDURE [dbo].[spGeraDocumento_de_Entrada_Item_Cla_FatDir]

   @Ent_Numero INT

 AS

 BEGIN

   SET NOCOUNT ON;

   IF OBJECT_ID('tempdb..#Rateio') IS NOT NULL DROP TABLE #Rateio;

   DELETE FROM dbo.Documento_de_Entrada_Item_Cla_FatDir WHERE Ent_Numero = @Ent_Numero;

   /* gate: so gera se houver ao menos 1 item de faturamento direto no documento */

   IF NOT EXISTS (SELECT 1

                    FROM dbo.Documento_de_Entrada_Item DocIte

                    INNER JOIN dbo.Pedido_Associado PedAss

                       ON  PedAss.Pedido_Numero  = DocIte.Pedido_Numero

                       AND PedAss.PedItem_Numero = DocIte.PedItem_Numero

                    WHERE DocIte.Ent_Numero = @Ent_Numero)

     RETURN;

   ;WITH CTE_EntFatDirApl AS (

     /* itens FatDir do documento: valor por (item, centro de ORIGEM da aplicacao Apl); */

     /* guarda a chave do item FatDir (pedido/item) para casar com os itens de eng associados */

     SELECT

       DocIte.EntItem_Numero,

       DocIte.Pedido_Numero  AS FatPedido_Numero,

       DocIte.PedItem_Numero AS FatItem_Numero,

       Apl.Empresa_Cod, Apl.Filial_Cod, Apl.Centro_Cod,

       ValorApl = SUM(ISNULL(Apl.EntItemApl_Valor, 0))

     FROM dbo.Documento_de_Entrada_Item DocIte

     INNER JOIN dbo.Documento_de_Entrada_Item_Apl Apl

        ON  Apl.Ent_Numero = DocIte.Ent_Numero

        AND Apl.EntItem_Numero = DocIte.EntItem_Numero

     WHERE DocIte.Ent_Numero = @Ent_Numero

       AND EXISTS (SELECT 1 FROM dbo.Pedido_Associado PA

                    WHERE PA.Pedido_Numero  = DocIte.Pedido_Numero

                      AND PA.PedItem_Numero = DocIte.PedItem_Numero)

     GROUP BY DocIte.EntItem_Numero, DocIte.Pedido_Numero, DocIte.PedItem_Numero,

              Apl.Empresa_Cod, Apl.Filial_Cod, Apl.Centro_Cod

   ),

   CTE_ItensEngBase AS (

     /* itens de engenharia associados a CADA item FatDir do documento (um item pode ter varios pedidos de eng) */

     SELECT

       PedAss.Pedido_Numero  AS FatPedido_Numero,

       PedAss.PedItem_Numero AS FatItem_Numero,

       SolIt.Insumo_Cod,

       Assunto_Origem = 'SUP',

       Assunto_Cod    = Ins.ClaIns_Cod,

       GO_Cod         = Ins.ClaIns_Cod + Ins.GruIns_Cod,

       SubGO_Cod      = '000' + Ins.CarIns_Cod,

       ValorItemEng   = ROUND(Eng.PedItem_Quantidade * ROUND(Eng.PedItem_PrecoInsumo, 6)

                              * (1 + ISNULL(Eng.PedItem_AliqIPI, 0) / 100.0), 2)

     FROM dbo.Pedido_Associado PedAss

     INNER JOIN dbo.Pedido_Item                 Eng   ON Eng.Pedido_Numero = PedAss.Pedido_Numero_Associado

     INNER JOIN dbo.Solicitacao_de_Compra_Itens SolIt ON  SolIt.Solic_Numero     = Eng.Solic_Numero

                                                      AND SolIt.SolicItem_Numero = Eng.SolicItem_Numero

     INNER JOIN dbo.Insumo                      Ins   ON Ins.Insumo_Cod = SolIt.Insumo_Cod

     WHERE EXISTS (SELECT 1 FROM dbo.Documento_de_Entrada_Item DI

                    WHERE DI.Ent_Numero = @Ent_Numero

                      AND DI.Pedido_Numero  = PedAss.Pedido_Numero

                      AND DI.PedItem_Numero = PedAss.PedItem_Numero)

   ),

   CTE_ItensEng AS (

     /* peso do item de eng = valor do item / total dos itens de eng do MESMO item FatDir */

     /* (pool sobre todos os pedidos de eng associados; distribui o valor do item uma unica vez) */

     SELECT *,

       PercItem = ISNULL(ValorItemEng

                  / NULLIF(SUM(ValorItemEng) OVER (PARTITION BY FatPedido_Numero, FatItem_Numero), 0), 0)

     FROM CTE_ItensEngBase

   )

   SELECT

     SeqPar = ROW_NUMBER() OVER (PARTITION BY F.EntItem_Numero, F.Empresa_Cod, F.Filial_Cod, F.Centro_Cod

                                 ORDER BY E.Assunto_Origem, E.Assunto_Cod, E.GO_Cod, E.SubGO_Cod, E.Insumo_Cod),

     F.EntItem_Numero,

     E.Insumo_Cod, F.Empresa_Cod, F.Filial_Cod, F.Centro_Cod,

     E.Assunto_Origem, E.Assunto_Cod, E.GO_Cod, E.SubGO_Cod,

     F.ValorApl,

     Valor = ROUND(F.ValorApl * E.PercItem, 2)

   INTO #Rateio

   FROM CTE_EntFatDirApl F

   INNER JOIN CTE_ItensEng E ON E.FatPedido_Numero = F.FatPedido_Numero

                            AND E.FatItem_Numero  = F.FatItem_Numero;

   /* ajuste de residuo na 1a linha de cada (item, centro de origem), para fechar a soma com o valor da aplicacao */

   UPDATE R

      SET R.Valor = R.Valor + R.ValorApl

                  - (SELECT SUM(R1.Valor) FROM #Rateio R1

                      WHERE R1.EntItem_Numero = R.EntItem_Numero

                        AND R1.Empresa_Cod = R.Empresa_Cod AND R1.Filial_Cod = R.Filial_Cod

                        AND R1.Centro_Cod = R.Centro_Cod)

   FROM #Rateio R

   WHERE R.SeqPar = 1

     AND R.ValorApl <> (SELECT SUM(R1.Valor) FROM #Rateio R1

                          WHERE R1.EntItem_Numero = R.EntItem_Numero

                            AND R1.Empresa_Cod = R.Empresa_Cod AND R1.Filial_Cod = R.Filial_Cod

                            AND R1.Centro_Cod = R.Centro_Cod);

   /* itens FatDir: valor de cada aplicacao rateado nos itens do pedido de engenharia (centro = ORIGEM) */

   INSERT INTO dbo.Documento_de_Entrada_Item_Cla_FatDir

     (Ent_Numero, EntItem_Numero, Insumo_Cod,

      Empresa_Cod, Filial_Cod, Centro_Cod,

      Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod, Valor)

   SELECT

      @Ent_Numero, EntItem_Numero, Insumo_Cod,

      Empresa_Cod, Filial_Cod, Centro_Cod,

      Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod,

      Valor = SUM(Valor)

   FROM #Rateio

   GROUP BY EntItem_Numero, Insumo_Cod,

            Empresa_Cod, Filial_Cod, Centro_Cod,

            Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod;

   /* itens normais: espelha a origem (classificacao gravada no item + centro/valor da aplicacao Apl) */

   INSERT INTO dbo.Documento_de_Entrada_Item_Cla_FatDir

     (Ent_Numero, EntItem_Numero, Insumo_Cod,

      Empresa_Cod, Filial_Cod, Centro_Cod,

      Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod, Valor)

   SELECT

      DocIte.Ent_Numero, DocIte.EntItem_Numero, ISNULL(DocIte.Insumo_Cod, 0),

      Apl.Empresa_Cod, Apl.Filial_Cod, Apl.Centro_Cod,

      DocIte.Assunto_Origem, DocIte.Assunto_Cod, DocIte.GO_Cod, DocIte.SubGO_Cod,

      Valor = SUM(ISNULL(Apl.EntItemApl_Valor, 0))

   FROM dbo.Documento_de_Entrada_Item DocIte

   INNER JOIN dbo.Documento_de_Entrada_Item_Apl Apl

      ON  Apl.Ent_Numero = DocIte.Ent_Numero

      AND Apl.EntItem_Numero = DocIte.EntItem_Numero

   WHERE DocIte.Ent_Numero = @Ent_Numero

     AND DocIte.Assunto_Origem IS NOT NULL

     AND NOT EXISTS (SELECT 1 FROM dbo.Pedido_Associado PA

                      WHERE PA.Pedido_Numero = DocIte.Pedido_Numero

                        AND PA.PedItem_Numero = DocIte.PedItem_Numero)

   GROUP BY DocIte.Ent_Numero, DocIte.EntItem_Numero, DocIte.Insumo_Cod,

            Apl.Empresa_Cod, Apl.Filial_Cod, Apl.Centro_Cod,

            DocIte.Assunto_Origem, DocIte.Assunto_Cod, DocIte.GO_Cod, DocIte.SubGO_Cod;

 END
GO

