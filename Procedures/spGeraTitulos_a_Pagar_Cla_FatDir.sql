USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraTitulos_a_Pagar_Cla_FatDir]    Data do Script: 09/12/2026 17:33:54 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE PROCEDURE [dbo].[spGeraTitulos_a_Pagar_Cla_FatDir]

   @Ent_Numero INT   /* pode ser o Ent da nota OU de um documento de imposto */

 AS

 BEGIN

   SET NOCOUNT ON;

   IF OBJECT_ID('tempdb..#Rateio') IS NOT NULL DROP TABLE #Rateio;

   DECLARE @Ent_Numero_Orig INT =

     ( SELECT TOP 1 Ent_Numero FROM dbo.Documento_de_Entrada

        WHERE @Ent_Numero > 0

          AND @Ent_Numero IN (Ent_Numero_ISS, Ent_Numero_INSS, Ent_Numero_IRRF,

                              Ent_Numero_SS, Ent_Numero_PIS, Ent_Numero_COFINS, Ent_Numero_CSLL)

        ORDER BY Ent_Numero );

   IF @Ent_Numero_Orig IS NULL SET @Ent_Numero_Orig = @Ent_Numero;

   /* limpa a classificacao dos titulos desta entrada (mesmo que deixe de ser FatDir) */

   DELETE FROM dbo.Titulos_a_Pagar_Cla_FatDir

    WHERE TitaPag_Numero IN (SELECT TitaPag_Numero FROM dbo.Titulos_a_Pagar WHERE Ent_Numero = @Ent_Numero);

   /* gate: so gera se a entrada de origem tiver ao menos 1 item FatDir */

   IF NOT EXISTS (SELECT 1

                    FROM dbo.Documento_de_Entrada_Item DocIte

                    INNER JOIN dbo.Pedido_Associado PedAss

                       ON  PedAss.Pedido_Numero  = DocIte.Pedido_Numero

                       AND PedAss.PedItem_Numero = DocIte.PedItem_Numero

                    WHERE DocIte.Ent_Numero = @Ent_Numero_Orig)

     RETURN;

   ;WITH CTE_Apl AS (

     /* todas as aplicacoes (Apl) da entrada de origem, com peso proporcional ao valor sobre a entrada inteira; */

     /* 1 linha por aplicacao (sem multiplicar por associacao) e a chave do item FatDir (pedido/item) */

     SELECT

       Apl.Ent_Numero, Apl.EntItem_Numero,

       Apl.Empresa_Cod, Apl.Filial_Cod, Apl.Centro_Cod,

       DocIte.Assunto_Origem, DocIte.Assunto_Cod, DocIte.GO_Cod, DocIte.SubGO_Cod,

       FatPedido_Numero = DocIte.Pedido_Numero,

       FatItem_Numero   = DocIte.PedItem_Numero,

       IsFatDir = CASE WHEN EXISTS (SELECT 1 FROM dbo.Pedido_Associado PA

                                     WHERE PA.Pedido_Numero  = DocIte.Pedido_Numero

                                       AND PA.PedItem_Numero = DocIte.PedItem_Numero) THEN 1 ELSE 0 END,

       PercApl = ISNULL(ISNULL(Apl.EntItemApl_Valor, 0)

                 / NULLIF(SUM(ISNULL(Apl.EntItemApl_Valor, 0)) OVER (PARTITION BY Apl.Ent_Numero), 0), 0)

     FROM dbo.Documento_de_Entrada_Item_Apl Apl

     INNER JOIN dbo.Documento_de_Entrada_Item DocIte

        ON  DocIte.Ent_Numero = Apl.Ent_Numero

        AND DocIte.EntItem_Numero = Apl.EntItem_Numero

     WHERE Apl.Ent_Numero = @Ent_Numero_Orig

   ),

   CTE_ItensEngBase AS (

     /* itens de engenharia associados a CADA item FatDir da entrada (um item pode ter varios pedidos de eng) */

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

                    WHERE DI.Ent_Numero = @Ent_Numero_Orig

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

   ),

   CTE_Legs AS (

     /* itens normais: 1 linha por aplicacao (espelha a origem) */

     SELECT

       A.Empresa_Cod, A.Filial_Cod, A.Centro_Cod,

       A.Assunto_Origem, A.Assunto_Cod, A.GO_Cod, A.SubGO_Cod,

       Weight = A.PercApl

     FROM CTE_Apl A

     WHERE A.IsFatDir = 0

       AND A.Assunto_Origem IS NOT NULL

     UNION ALL

     /* itens FatDir: classificacao da engenharia, centro da ORIGEM (aplicacao) */

     SELECT

       A.Empresa_Cod, A.Filial_Cod, A.Centro_Cod,

       E.Assunto_Origem, E.Assunto_Cod, E.GO_Cod, E.SubGO_Cod,

       Weight = A.PercApl * E.PercItem

     FROM CTE_Apl A

     INNER JOIN CTE_ItensEng E ON E.FatPedido_Numero = A.FatPedido_Numero

                              AND E.FatItem_Numero  = A.FatItem_Numero

     WHERE A.IsFatDir = 1

   ),

   CTE_LegsAgg AS (

     SELECT

       Empresa_Cod, Filial_Cod, Centro_Cod,

       Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod,

       Weight = SUM(Weight)

     FROM CTE_Legs

     GROUP BY Empresa_Cod, Filial_Cod, Centro_Cod,

              Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod

   ),

   CTE_ParBase AS (

     /* base do titulo por natureza (mesma decomposicao do molde spGeraClaTitulos_a_Pagar_Origem) */

     SELECT TipoReg = 1, TitaPag_Numero, Valor = ISNULL(TitaPag_Valor,0),             DC = 'D' FROM dbo.Titulos_a_Pagar WHERE Ent_Numero = @Ent_Numero AND ISNULL(TitaPag_Valor,0) <> 0

     UNION ALL SELECT 2, TitaPag_Numero, ISNULL(TitaPag_EncargosFin,0),               'D' FROM dbo.Titulos_a_Pagar WHERE Ent_Numero = @Ent_Numero AND ISNULL(TitaPag_EncargosFin,0) <> 0

     UNION ALL SELECT 3, TitaPag_Numero, ISNULL(TitaPag_Multa,0),                      'D' FROM dbo.Titulos_a_Pagar WHERE Ent_Numero = @Ent_Numero AND ISNULL(TitaPag_Multa,0) <> 0

     UNION ALL SELECT 4, TitaPag_Numero, ISNULL(TitaPag_Acrescimos,0),                 'D' FROM dbo.Titulos_a_Pagar WHERE Ent_Numero = @Ent_Numero AND ISNULL(TitaPag_Acrescimos,0) <> 0

     UNION ALL SELECT 5, TitaPag_Numero, ISNULL(TitaPag_Descontos,0),                  'C' FROM dbo.Titulos_a_Pagar WHERE Ent_Numero = @Ent_Numero AND ISNULL(TitaPag_Descontos,0) <> 0

     UNION ALL SELECT 6, TitaPag_Numero, ISNULL(TitaPag_DescontoAdiantamento,0),       'C' FROM dbo.Titulos_a_Pagar WHERE Ent_Numero = @Ent_Numero AND ISNULL(TitaPag_DescontoAdiantamento,0) <> 0

   )

   SELECT

     SeqPar = ROW_NUMBER() OVER (PARTITION BY Par.TitaPag_Numero, Par.TipoReg

                                 ORDER BY L.Empresa_Cod, L.Filial_Cod, L.Centro_Cod,

                                          L.Assunto_Origem, L.Assunto_Cod, L.GO_Cod, L.SubGO_Cod),

     Par.TipoReg, Par.TitaPag_Numero, Par.DC,

     L.Empresa_Cod, L.Filial_Cod, L.Centro_Cod,

     L.Assunto_Origem, L.Assunto_Cod, L.GO_Cod, L.SubGO_Cod,

     ParValor = Par.Valor,

     Valor = ROUND(Par.Valor * L.Weight, 2)

   INTO #Rateio

   FROM CTE_ParBase Par

   INNER JOIN CTE_LegsAgg L ON 1 = 1;

   /* ajuste de residuo na 1a linha de cada (titulo, natureza), para fechar com o valor integral da natureza */

   UPDATE R

      SET R.Valor = R.Valor + R.ParValor

                  - (SELECT SUM(R1.Valor) FROM #Rateio R1

                      WHERE R1.TitaPag_Numero = R.TitaPag_Numero AND R1.TipoReg = R.TipoReg)

   FROM #Rateio R

   WHERE R.SeqPar = 1

     AND R.ParValor <> (SELECT SUM(R1.Valor) FROM #Rateio R1

                         WHERE R1.TitaPag_Numero = R.TitaPag_Numero AND R1.TipoReg = R.TipoReg);

   /* consolida as naturezas por (titulo, centro, classificacao): valor liquido + sinal D/C (como na origem) */

   INSERT INTO dbo.Titulos_a_Pagar_Cla_FatDir

     (TitaPag_Numero, Empresa_Cod, Filial_Cod, Centro_Cod,

      Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod, TitaPagCla_DC, TitaPagCla_Valor)

   SELECT

      TitaPag_Numero, Empresa_Cod, Filial_Cod, Centro_Cod,

      Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod,

      TitaPagCla_DC = CASE WHEN SUM(CASE WHEN DC = 'D' THEN Valor ELSE -Valor END) > 0 THEN 'D' ELSE 'C' END,

      Valor = ABS(SUM(CASE WHEN DC = 'D' THEN Valor ELSE -Valor END))

   FROM #Rateio

   GROUP BY TitaPag_Numero, Empresa_Cod, Filial_Cod, Centro_Cod,

            Assunto_Origem, Assunto_Cod, GO_Cod, SubGO_Cod

   HAVING SUM(CASE WHEN DC = 'D' THEN Valor ELSE -Valor END) <> 0;

 END
GO

