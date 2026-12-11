USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraClaTitulos_a_Pagar_Origem]    Data do Script: 09/12/2026 17:38:00 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

/*INF-12756 */

 CREATE PROCEDURE [dbo].[spGeraClaTitulos_a_Pagar_Origem] @Ent_Numero_Par INT

 AS

 BEGIN

 	IF OBJECT_ID('tempdb..#Titulos_a_Pagar_Classificacao_Origem') IS NOT NULL

 	  DROP TABLE #Titulos_a_Pagar_Classificacao_Origem

 	CREATE TABLE #Titulos_a_Pagar_Classificacao_Origem (

 		SeqPar INT,

 		TitaPag_Numero INT,

 		Assunto_Origem CHAR(3),

 		Assunto_Cod CHAR(2),

 		GO_Cod CHAR(4),

 		SubGO_Cod CHAR(6),

 		

 		TitaPagCla_Valor NUMERIC(12,2),	

 	    

 		TitaPag_Principal NUMERIC(12,2),

 	    TitaPag_EncargosFin NUMERIC(12,2),

 	    TitaPag_Multa NUMERIC(12,2),

 	    TitaPag_Acrescimos NUMERIC(12,2),

 	    TitaPag_Descontos NUMERIC(12,2),

 	    TitaPag_DescontoAdiantamento NUMERIC(12,2),

 	    TitaPag_Principal_Rat NUMERIC(12,2),

 	    TitaPag_EncargosFin_Rat NUMERIC(12,2),

 	    TitaPag_Multa_Rat NUMERIC(12,2),

 	    TitaPag_Acrescimos_Rat NUMERIC(12,2),

 	    TitaPag_Descontos_Rat NUMERIC(12,2),

 	    TitaPag_DescontoAdiantamento_Rat NUMERIC(12,2),

 		Empresa_Cod CHAR(3),

 		Filial_Cod CHAR(2),

 		Centro_Cod CHAR(4))

 		DECLARE @Ent_Numero_Orig INT

 	

 	IF ISNULL(@Ent_Numero_Par, 0) <> 0

 	BEGIN

 		SET @Ent_Numero_Orig = 

 		(

 			SELECT TOP 1 Ent_Numero

 				FROM (

 				SELECT Ent_Numero FROM Documento_de_Entrada WHERE Ent_Numero_ISS = @Ent_Numero_Par

 				UNION

 				SELECT Ent_Numero FROM Documento_de_Entrada WHERE Ent_Numero_INSS = @Ent_Numero_Par

 				UNION

 				SELECT Ent_Numero FROM Documento_de_Entrada WHERE Ent_Numero_IRRF = @Ent_Numero_Par

 				UNION

 				SELECT Ent_Numero FROM Documento_de_Entrada WHERE Ent_Numero_SS = @Ent_Numero_Par

 				UNION

 				SELECT Ent_Numero FROM Documento_de_Entrada WHERE Ent_Numero_PIS = @Ent_Numero_Par

 				UNION

 				SELECT Ent_Numero FROM Documento_de_Entrada WHERE Ent_Numero_COFINS = @Ent_Numero_Par

 				UNION

 				SELECT Ent_Numero FROM Documento_de_Entrada WHERE Ent_Numero_CSLL = @Ent_Numero_Par

 				) 

 		R)

 	END;

 	IF @Ent_Numero_Orig IS NULL

 		SET @Ent_Numero_Orig = @Ent_Numero_Par

 		;WITH CTE_Item

 		AS

 		(

 			SELECT 

 			  DocIteApl.Ent_Numero,

 			  DocIteApl.EntItem_Numero,

 			  DocIteApl.EntItemApl_Item,

 			  DocIte.Assunto_Origem,

    			  DocIte.Assunto_Cod,

    			  DocIte.GO_Cod,

    			  DocIte.SubGO_Cod,

    			  DocIteApl.Empresa_Cod,

    			  DocIteApl.Filial_Cod,

    			  DocIteApl.Centro_Cod,

    			  DocIteApl.EntItemApl_Valor,

 			  PercApl = ISNULL(DocIteApl.EntItemApl_Valor

 						/ NULLIF((SELECT SUM(ISNULL(DocIteApl1.EntItemApl_Valor, 0))

 						   FROM Documento_de_Entrada_Item_Apl DocIteApl1

 						   WHERE DocIteApl1.Ent_Numero = DocIteApl.Ent_Numero), 0), 0)

    			FROM Documento_de_Entrada_Item DocIte

    			INNER JOIN Documento_de_Entrada_Item_Apl DocIteApl ON (DocIteApl.Ent_Numero = DocIte.Ent_Numero

    			  AND DocIteApl.EntItem_Numero = DocIte.EntItem_Numero)

    			WHERE DocIte.Ent_Numero = @Ent_Numero_Orig

 		),

 		CTE_ParBase

 		AS

 		(

 		

 		SELECT

 		    TitaPag_Numero,

 			TitaPag_Principal = ISNULL(TitaPag.TitaPag_Valor, 0),

 	        TitaPag_EncargosFin = ISNULL(TitaPag.TitaPag_EncargosFin, 0),

 	        TitaPag_Multa = ISNULL(TitaPag.TitaPag_Multa, 0),

 	        TitaPag_Acrescimos = ISNULL(TitaPag.TitaPag_Acrescimos, 0),

 	        TitaPag_Descontos = ISNULL(TitaPag.TitaPag_Descontos, 0),

 	        TitaPag_DescontoAdiantamento = ISNULL(TitaPag.TitaPag_DescontoAdiantamento, 0)

 		FROM Titulos_a_Pagar TitaPag

 		WHERE TitaPag.Ent_Numero = @Ent_Numero_Par

 		),

 		CTE_Par

 		AS

 		(

 			SELECT 

 				Item.*,

 				Par.*,

 				TitaPag_Principal_Rat = ISNULL(Par.TitaPag_Principal, 0) * PercApl,

 	            TitaPag_EncargosFin_Rat = ISNULL(Par.TitaPag_EncargosFin, 0) * PercApl,

 	            TitaPag_Multa_Rat = ISNULL(Par.TitaPag_Multa, 0) * PercApl,

 	            TitaPag_Acrescimos_Rat = ISNULL(Par.TitaPag_Acrescimos, 0) * PercApl,

 	            TitaPag_Descontos_Rat = ISNULL(Par.TitaPag_Descontos, 0) * PercApl,

 	            TitaPag_DescontoAdiantamento_Rat = ISNULL(Par.TitaPag_DescontoAdiantamento, 0) * PercApl

 			FROM CTE_ParBase Par

 			OUTER APPLY CTE_Item Item

 			WHERE Item.Assunto_Origem IS NOT NULL

 		)

 	INSERT INTO #Titulos_a_Pagar_Classificacao_Origem (

 	  SeqPar, 

 	  TitaPag_Numero, 

 	  Assunto_Origem, 

 	  Assunto_Cod, 

 	  GO_Cod, 

 	  SubGO_Cod, 

   

 	  TitaPag_Principal, 

 	  TitaPag_EncargosFin, 

 	  TitaPag_Multa, 

 	  TitaPag_Acrescimos, 

 	  TitaPag_Descontos, 

 	  TitaPag_DescontoAdiantamento, 

   

 	  TitaPag_Principal_Rat, 

 	  TitaPag_EncargosFin_Rat, 

 	  TitaPag_Multa_Rat, 

 	  TitaPag_Acrescimos_Rat, 

 	  TitaPag_Descontos_Rat, 

 	  TitaPag_DescontoAdiantamento_Rat, 

   

 	  Empresa_Cod, 

 	  Filial_Cod, 

 	  Centro_Cod)

 	SELECT

 	  SeqPar = ROW_NUMBER() OVER (PARTITION BY TitaPag_Numero ORDER BY TitaPag_Numero), 

 	  TitaPag_Numero, 

 	  Assunto_Origem, 

 	  Assunto_Cod, 

 	  GO_Cod, 

 	  SubGO_Cod, 

   

 	  TitaPag_Principal, 

 	  TitaPag_EncargosFin, 

 	  TitaPag_Multa, 

 	  TitaPag_Acrescimos, 

 	  TitaPag_Descontos, 

 	  TitaPag_DescontoAdiantamento, 

   

 	  TitaPag_Principal_Rat = SUM(TitaPag_Principal_Rat), 

 	  TitaPag_EncargosFin_Rat = SUM(TitaPag_EncargosFin_Rat), 

 	  TitaPag_Multa_Rat = SUM(TitaPag_Multa_Rat), 

 	  TitaPag_Acrescimos_Rat = SUM(TitaPag_Acrescimos_Rat), 

 	  TitaPag_Descontos_Rat = SUM(TitaPag_Descontos_Rat), 

 	  TitaPag_DescontoAdiantamento_Rat = SUM(TitaPag_DescontoAdiantamento_Rat), 

 	  Empresa_Cod, 

 	  Filial_Cod, 

 	  Centro_Cod

 	FROM CTE_Par

 	GROUP BY 

 	  TitaPag_Numero,

 	  TitaPag_Principal,

 	  TitaPag_EncargosFin, 

 	  TitaPag_Multa, 

 	  TitaPag_Acrescimos, 

 	  TitaPag_Descontos, 

 	  TitaPag_DescontoAdiantamento,

 	  Assunto_Origem,

 	  Assunto_Cod,

 	  GO_Cod,

 	  SubGO_Cod,

 	  Empresa_Cod,

 	  Filial_Cod,

 	  Centro_Cod

   

 	/*Principal */

 	UPDATE #Titulos_a_Pagar_Classificacao_Origem

 	SET TitaPag_Principal_Rat = TitaPag_Principal_Rat + TitaPag_Principal 

 					   - (SELECT SUM(T1.TitaPag_Principal_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero) 

 	FROM #Titulos_a_Pagar_Classificacao_Origem T

 	WHERE T.SeqPar = 1

 	AND TitaPag_Principal <> (SELECT SUM(T1.TitaPag_Principal_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero)

 	/*Encargos Financeiros */

 	UPDATE #Titulos_a_Pagar_Classificacao_Origem

 	SET TitaPag_EncargosFin_Rat = TitaPag_EncargosFin_Rat + TitaPag_EncargosFin 

 					   - (SELECT SUM(T1.TitaPag_EncargosFin_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero) 

 	FROM #Titulos_a_Pagar_Classificacao_Origem T

 	WHERE T.SeqPar = 1

 	AND TitaPag_EncargosFin <> (SELECT SUM(T1.TitaPag_EncargosFin_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero)

 	/*Multa */

 	UPDATE #Titulos_a_Pagar_Classificacao_Origem

 	SET TitaPag_Multa_Rat = TitaPag_Multa_Rat + TitaPag_Multa 

 					   - (SELECT SUM(T1.TitaPag_Multa_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero) 

 	FROM #Titulos_a_Pagar_Classificacao_Origem T

 	WHERE T.SeqPar = 1

 	AND TitaPag_Multa <> (SELECT SUM(T1.TitaPag_Multa_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero)

 	/*Acréscimos */

 	UPDATE #Titulos_a_Pagar_Classificacao_Origem

 	SET TitaPag_Acrescimos_Rat = TitaPag_Acrescimos_Rat + TitaPag_Acrescimos

 					   - (SELECT SUM(T1.TitaPag_Acrescimos_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero) 

 	FROM #Titulos_a_Pagar_Classificacao_Origem T

 	WHERE T.SeqPar = 1

 	AND TitaPag_Acrescimos <> (SELECT SUM(T1.TitaPag_Acrescimos_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero)

 	/*Descontos */

 	UPDATE #Titulos_a_Pagar_Classificacao_Origem

 	SET TitaPag_Descontos_Rat = TitaPag_Descontos_Rat + TitaPag_Descontos

 					   - (SELECT SUM(T1.TitaPag_Descontos_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero) 

 	FROM #Titulos_a_Pagar_Classificacao_Origem T

 	WHERE T.SeqPar = 1

 	AND TitaPag_Descontos <> (SELECT SUM(T1.TitaPag_Descontos_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero)

 	/*Desconto Adiantamento */

 	UPDATE #Titulos_a_Pagar_Classificacao_Origem

 	SET TitaPag_DescontoAdiantamento_Rat = TitaPag_DescontoAdiantamento_Rat + TitaPag_DescontoAdiantamento

 					   - (SELECT SUM(T1.TitaPag_DescontoAdiantamento_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero) 

 	FROM #Titulos_a_Pagar_Classificacao_Origem T

 	WHERE T.SeqPar = 1

 	AND TitaPag_DescontoAdiantamento <> (SELECT SUM(T1.TitaPag_DescontoAdiantamento_Rat) 

 						  FROM #Titulos_a_Pagar_Classificacao_Origem T1

 						  WHERE T1.TitaPag_Numero = T.TitaPag_Numero)

 	DELETE FROM Titulos_a_Pagar_Classificacao_Origem WHERE TitaPag_Numero IN (SELECT DISTINCT TitaPag_Numero FROM #Titulos_a_Pagar_Classificacao_Origem)

 	INSERT INTO Titulos_a_Pagar_Classificacao_Origem (

 	  TitaPag_Numero,

       Assunto_Origem,

 	  Assunto_Cod,

 	  GO_Cod,

 	  SubGO_Cod,

 	  

 	  TitaPagCla_Valor,

 	  TitaPagCla_Principal,

 	  TitaPagCla_EncargosFin,

 	  TitaPagCla_Multa,

 	  TitaPagCla_Acrescimos,

 	  TitaPagCla_Descontos,

 	  TitaPagCla_DescontoAdiantamento,

 	 

 	  Empresa_Cod,

 	  Filial_Cod,

 	  Centro_Cod,

 	  TitaPagCla_DC

 	  )

 	SELECT 

 	  TitaPag_Numero,

       Assunto_Origem,

 	  Assunto_Cod,

 	  GO_Cod,

 	  SubGO_Cod,

 	  

 	  TitaPagCla_Valor = ABS(TitaPag_Principal_Rat + TitaPag_EncargosFin_Rat + TitaPag_Multa_Rat + TitaPag_Acrescimos_Rat - TitaPag_Descontos_Rat - TitaPag_DescontoAdiantamento_Rat),

 	  TitaPag_Principal_Rat,

 	  TitaPag_EncargosFin_Rat,

 	  TitaPag_Multa_Rat,

 	  TitaPag_Acrescimos_Rat,

 	  TitaPag_Descontos_Rat,

 	  TitaPag_DescontoAdiantamento_Rat,

 	 

 	  Empresa_Cod,

 	  Filial_Cod,

 	  Centro_Cod,

 	  TitaPagCla_DC = CASE WHEN TitaPag_Principal_Rat + TitaPag_EncargosFin_Rat + TitaPag_Multa_Rat + TitaPag_Acrescimos_Rat - TitaPag_Descontos_Rat - TitaPag_DescontoAdiantamento_Rat > 0 THEN 'D' ELSE 'C' END

 	FROM #Titulos_a_Pagar_Classificacao_Origem

 	  

 END
GO

