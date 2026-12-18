USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraClaTitulos_a_Pagar]    Data do Script: 09/12/2026 17:29:53 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

/*147759 - spGeraClaTitulos_a_Pagar: gera classificacao de origem dos impostos retidos no lancamento */

 CREATE PROCEDURE [dbo].[spGeraClaTitulos_a_Pagar] @Ent_Numero INT

 	,@TitaPag_Numero INT = NULL

 	,@ConsideraParLiq CHAR(1) = 'N'

 AS

 BEGIN

 	IF @titapag_numero IS NULL

 	BEGIN

 		DELETE

 		FROM titulos_a_pagar_classificacao

 		FROM titulos_a_pagar_classificacao

 		INNER JOIN titulos_a_pagar ON (titulos_a_pagar_classificacao.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero)

 		WHERE titulos_a_pagar.ent_numero = @ent_numero

 			AND (titulos_a_pagar.TitaPag_Situacao = 'A' OR (titulos_a_pagar.TitaPag_Situacao = 'L' AND @ConsideraParLiq = 'S'))

 	END

 	ELSE

 	BEGIN

 		DELETE

 		FROM titulos_a_pagar_classificacao

 		FROM titulos_a_pagar_classificacao

 		INNER JOIN titulos_a_pagar ON (titulos_a_pagar_classificacao.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero)

 		WHERE titulos_a_pagar.ent_numero = @ent_numero

 			AND (titulos_a_pagar.TitaPag_Situacao = 'A' OR (titulos_a_pagar.TitaPag_Situacao = 'L' AND @ConsideraParLiq = 'S'))

 			AND titulos_a_pagar.TitaPag_Numero = @titapag_numero

 	END

 	DECLARE @Total_APagar_1 NUMERIC(12, 2)

 	DECLARE @Total_APagar_2 NUMERIC(12, 2)

 	DECLARE @Total_Cla_1 NUMERIC(12, 2)

 	DECLARE @Total_Cla_2 NUMERIC(12, 2)

 	DECLARE @wTitaPag_Numero INT

 		,@wTitaPag_Valor NUMERIC(12, 2)

 		,@wTitaPag_Valor_Acu NUMERIC(12, 2)

 	DECLARE @wEntItem_Numero INT

 		,@wCentro_Cod CHAR(4)

 		,@wInsumo_Cod CHAR(4)

 		,@wEntItem_TotalItem NUMERIC(12, 2)

 		,@wAssunto_Origem CHAR(3)

 		,@wAssunto_Cod CHAR(2)

 		,@wGO_Cod CHAR(4)

 		,@wSubGO_Cod CHAR(6)

 		,@wEmpresa_Cod CHAR(3)

 		,@wFilial_Cod CHAR(2)

 		,@wEntItemApl_Valor NUMERIC(12, 2)

 	SELECT @Total_APagar_1 = sum(ISNULL(EntItem_TotalItemcomIPI, 0))

 	FROM documento_de_entrada_item DocEntIte

 	WHERE Ent_Numero = @Ent_Numero

 		AND (DocEntIte.RemInd_Numero IS NULL)

 	SELECT @Total_APagar_2 = sum(ISNULL(EntItem_TotalItemRp, 0))

 	FROM documento_de_entrada_item DocEntIte

 	WHERE Ent_Numero = @Ent_Numero

 		AND (DocEntIte.RemInd_Numero IS NULL)

 	SELECT @Total_Cla_1 = sum(EntItemApl_Valor)

 	FROM Documento_de_Entrada_Item ei

 		,Documento_de_Entrada_Item_Apl eiapl

 	WHERE eiapl.Ent_Numero = ei.Ent_Numero

 		AND eiapl.EntItem_Numero = ei.EntItem_Numero

 		AND eiapl.Ent_Numero = @Ent_Numero

 		AND ei.EntItem_TotalItemcomIPI <> 0

 		AND (ei.RemInd_Numero IS NULL)

 	SELECT @Total_Cla_2 = sum(EntItemApl_Valor)

 	FROM Documento_de_Entrada_Item ei

 		,Documento_de_Entrada_Item_Apl eiapl

 	WHERE eiapl.Ent_Numero = ei.Ent_Numero

 		AND eiapl.EntItem_Numero = ei.EntItem_Numero

 		AND eiapl.Ent_Numero = @Ent_Numero

 		AND ei.EntItem_TotalItemRp <> 0

 		AND (ei.RemInd_Numero IS NULL)

 	IF @Total_APagar_1 <> 0

 	BEGIN

 		IF @titapag_numero IS NULL

 		BEGIN

 			DECLARE NavTitaPagar CURSOR LOCAL STATIC

 			FOR

 			SELECT TitaPag_Numero

 				,TitaPag_Valor

 			FROM titulos_a_pagar

 			WHERE Ent_Numero = @Ent_Numero

 				AND (

 				     (titulos_a_pagar.TitaPag_Situacao = 'A')

 					  OR

 					  (

 					     (titulos_a_pagar.TitaPag_Situacao = 'L')

 					     AND NOT EXISTS (

 							SELECT *

 							FROM titulos_a_pagar_classificacao

 							WHERE titulos_a_pagar_classificacao.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero)

 					  )

 					)

 				AND TitaPag_NatPag = 'c'

 		END

 		ELSE

 		BEGIN

 			DECLARE NavTitaPagar CURSOR LOCAL STATIC

 			FOR

 			SELECT TitaPag_Numero

 				,TitaPag_Valor

 			FROM titulos_a_pagar

 			WHERE Ent_Numero = @Ent_Numero

 				AND (

 				     (titulos_a_pagar.TitaPag_Situacao = 'A')

 					  OR

 					  (

 					     (titulos_a_pagar.TitaPag_Situacao = 'L')

 					     AND NOT EXISTS (

 							SELECT *

 							FROM titulos_a_pagar_classificacao

 							WHERE titulos_a_pagar_classificacao.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero)

 					  )

 					)

 				AND TitaPag_NatPag = 'c'

 				AND titulos_a_pagar.TitaPag_Numero = @titapag_numero

 		END

 		OPEN NavTitaPagar

 		FETCH NEXT

 		FROM NavTitaPagar

 		INTO @wTitaPag_Numero

 			,@wTitaPag_Valor

 		WHILE @@FETCH_STATUS = 0

 		BEGIN

 			SET @wTitaPag_Valor_Acu = 0

 			DECLARE NavItensApl CURSOR LOCAL STATIC

 			FOR

 			SELECT ei.EntItem_Numero

 				,ei.Insumo_Cod

 				,eiapl.EntItemApl_Valor

 				,ei.Assunto_Origem

 				,ei.Assunto_Cod

 				,ei.GO_Cod

 				,ei.SubGO_Cod

 				,eiapl.Empresa_Cod

 				,eiapl.Filial_Cod

 				,eiapl.Centro_Cod

 			FROM Documento_de_Entrada_Item ei

 				,Documento_de_Entrada_Item_Apl eiapl

 			WHERE eiapl.Ent_Numero = ei.Ent_Numero

 				AND eiapl.EntItem_Numero = ei.EntItem_Numero

 				AND eiapl.Ent_Numero = @Ent_Numero

 				AND ei.EntItem_TotalItemcomIPI <> 0

 				AND (ei.RemInd_Numero IS NULL)

 			OPEN NavItensApl

 			FETCH NEXT

 			FROM NavItensApl

 			INTO @wEntItem_Numero

 				,@wInsumo_Cod

 				,@wEntItem_TotalItem

 				,@wAssunto_Origem

 				,@wAssunto_Cod

 				,@wGO_Cod

 				,@wSubGO_Cod

 				,@wEmpresa_Cod

 				,@wFilial_Cod

 				,@wCentro_Cod

 			WHILE @@FETCH_STATUS = 0

 			BEGIN

 				SELECT @wEntItemApl_Valor = @wEntItem_TotalItem * (@wTitaPag_Valor) / @Total_Cla_1

 				IF NOT EXISTS (

 						SELECT *

 						FROM titulos_a_pagar_classificacao

 						WHERE TitaPag_Numero = @wTitaPag_Numero

 							AND Assunto_Origem = @wAssunto_Origem

 							AND Assunto_Cod = @wAssunto_Cod

 							AND GO_Cod = @wGO_Cod

 							AND SubGO_Cod = @wSubGO_Cod

 							AND Empresa_Cod = @wEmpresa_Cod

 							AND Filial_Cod = @wFilial_Cod

 							AND Centro_Cod = @wCentro_Cod

 						)

 				BEGIN

 					INSERT INTO titulos_a_pagar_classificacao (

 						TitaPag_Numero

 						,Assunto_Origem

 						,Assunto_Cod

 						,GO_Cod

 						,SubGO_Cod

 						,TitaPagCla_Valor

 						,Empresa_Cod

 						,Filial_Cod

 						,Centro_Cod

 						,TitaPagCla_DC

 						)

 					VALUES (

 						@wTitaPag_Numero

 						,@wAssunto_Origem

 						,@wAssunto_Cod

 						,@wGO_Cod

 						,@wSubGO_Cod

 						,@wEntItemApl_Valor

 						,@wEmpresa_Cod

 						,@wFilial_Cod

 						,@wCentro_Cod

 						,'D'

 						)

 				END

 				ELSE

 				BEGIN

 					UPDATE titulos_a_pagar_classificacao

 					SET TitaPagCla_Valor = TitaPagCla_Valor + @wEntItemApl_Valor

 					WHERE TitaPag_Numero = @wTitaPag_Numero

 						AND Assunto_Origem = @wAssunto_Origem

 						AND Assunto_Cod = @wAssunto_Cod

 						AND GO_Cod = @wGO_Cod

 						AND SubGO_Cod = @wSubGO_Cod

 						AND Empresa_Cod = @wEmpresa_Cod

 						AND Filial_Cod = @wFilial_Cod

 						AND Centro_Cod = @wCentro_Cod

 				END

 				SET @wTitaPag_Valor_Acu = @wTitaPag_Valor_Acu + @wEntItemApl_Valor

 				FETCH NEXT

 				FROM NavItensApl

 				INTO @wEntItem_Numero

 					,@wInsumo_Cod

 					,@wEntItem_TotalItem

 					,@wAssunto_Origem

 					,@wAssunto_Cod

 					,@wGO_Cod

 					,@wSubGO_Cod

 					,@wEmpresa_Cod

 					,@wFilial_Cod

 					,@wCentro_Cod

 			END

 			UPDATE titulos_a_pagar_classificacao

 			SET TitaPagCla_Valor = TitaPagCla_Valor + (@wTitaPag_Valor - @wTitaPag_Valor_Acu)

 			WHERE TitaPag_Numero = @wTitaPag_Numero

 				AND Assunto_Origem = @wAssunto_Origem

 				AND Assunto_Cod = @wAssunto_Cod

 				AND GO_Cod = @wGO_Cod

 				AND SubGO_Cod = @wSubGO_Cod

 				AND Empresa_Cod = @wEmpresa_Cod

 				AND Filial_Cod = @wFilial_Cod

 				AND Centro_Cod = @wCentro_Cod

 			CLOSE NavItensApl

 			DEALLOCATE NavItensApl

 			FETCH NEXT

 			FROM NavTitaPagar

 			INTO @wTitaPag_Numero

 				,@wTitaPag_Valor

 		END

 		CLOSE NavTitaPagar

 		DEALLOCATE NavTitaPagar

 	END

 	IF @Total_APagar_2 <> 0

 	BEGIN

 		IF @titapag_numero IS NULL

 		BEGIN

 			DECLARE NavTitaPagar CURSOR LOCAL STATIC

 			FOR

 			SELECT TitaPag_Numero

 				,TitaPag_Valor

 			FROM titulos_a_pagar

 			WHERE Ent_Numero = @Ent_Numero

 				AND (

 				     (titulos_a_pagar.TitaPag_Situacao = 'A')

 					  OR

 					  (

 					     (titulos_a_pagar.TitaPag_Situacao = 'L')

 					     AND NOT EXISTS (

 							SELECT *

 							FROM titulos_a_pagar_classificacao

 							WHERE titulos_a_pagar_classificacao.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero)

 					  )

 					)

 				AND TitaPag_NatPag = 'a'

 		END

 		ELSE

 		BEGIN

 			DECLARE NavTitaPagar CURSOR LOCAL STATIC

 			FOR

 			SELECT TitaPag_Numero

 				,TitaPag_Valor

 			FROM titulos_a_pagar

 			WHERE Ent_Numero = @Ent_Numero

 				AND (

 				     (titulos_a_pagar.TitaPag_Situacao = 'A')

 					  OR

 					  (

 					     (titulos_a_pagar.TitaPag_Situacao = 'L')

 					     AND NOT EXISTS (

 							SELECT *

 							FROM titulos_a_pagar_classificacao

 							WHERE titulos_a_pagar_classificacao.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero)

 					  )

 					)

 				AND TitaPag_NatPag = 'a'

 				AND titulos_a_pagar.TitaPag_Numero = @titapag_numero

 		END

 		OPEN NavTitaPagar

 		FETCH NEXT

 		FROM NavTitaPagar

 		INTO @wTitaPag_Numero

 			,@wTitaPag_Valor

 		WHILE @@FETCH_STATUS = 0

 		BEGIN

 			SET @wTitaPag_Valor_Acu = 0

 			DECLARE NavItensApl CURSOR LOCAL STATIC

 			FOR

 			SELECT ei.EntItem_Numero

 				,ei.Insumo_Cod

 				,eiapl.EntItemApl_Valor

 				,ei.Assunto_Origem

 				,ei.Assunto_Cod

 				,ei.GO_Cod

 				,ei.SubGO_Cod

 				,eiapl.Empresa_Cod

 				,eiapl.Filial_Cod

 				,eiapl.Centro_Cod

 			FROM Documento_de_Entrada_Item ei

 				,Documento_de_Entrada_Item_Apl eiapl

 			WHERE eiapl.Ent_Numero = ei.Ent_Numero

 				AND eiapl.EntItem_Numero = ei.EntItem_Numero

 				AND eiapl.Ent_Numero = @Ent_Numero

 				AND ei.EntItem_TotalItemRp <> 0

 				AND (ei.RemInd_Numero IS NULL)

 			OPEN NavItensApl

 			FETCH NEXT

 			FROM NavItensApl

 			INTO @wEntItem_Numero

 				,@wInsumo_Cod

 				,@wEntItem_TotalItem

 				,@wAssunto_Origem

 				,@wAssunto_Cod

 				,@wGO_Cod

 				,@wSubGO_Cod

 				,@wEmpresa_Cod

 				,@wFilial_Cod

 				,@wCentro_Cod

 			WHILE @@FETCH_STATUS = 0

 			BEGIN

 				SELECT @wEntItemApl_Valor = @wEntItem_TotalItem * (@wTitaPag_Valor) / @Total_Cla_2

 				IF NOT EXISTS (

 						SELECT *

 						FROM titulos_a_pagar_classificacao

 						WHERE TitaPag_Numero = @wTitaPag_Numero

 							AND Assunto_Origem = @wAssunto_Origem

 							AND Assunto_Cod = @wAssunto_Cod

 							AND GO_Cod = @wGO_Cod

 							AND SubGO_Cod = @wSubGO_Cod

 							AND Empresa_Cod = @wEmpresa_Cod

 							AND Filial_Cod = @wFilial_Cod

 							AND Centro_Cod = @wCentro_Cod

 						)

 				BEGIN

 					INSERT INTO titulos_a_pagar_classificacao (

 						TitaPag_Numero

 						,Assunto_Origem

 						,Assunto_Cod

 						,GO_Cod

 						,SubGO_Cod

 						,TitaPagCla_Valor

 						,Empresa_Cod

 						,Filial_Cod

 						,Centro_Cod

 						,TitaPagCla_DC

 						)

 					VALUES (

 						@wTitaPag_Numero

 						,@wAssunto_Origem

 						,@wAssunto_Cod

 						,@wGO_Cod

 						,@wSubGO_Cod

 						,@wEntItemApl_Valor

 						,@wEmpresa_Cod

 						,@wFilial_Cod

 						,@wCentro_Cod

 						,'D'

 						)

 				END

 				ELSE

 				BEGIN

 					UPDATE titulos_a_pagar_classificacao

 					SET TitaPagCla_Valor = TitaPagCla_Valor + @wEntItemApl_Valor

 					WHERE TitaPag_Numero = @wTitaPag_Numero

 						AND Assunto_Origem = @wAssunto_Origem

 						AND Assunto_Cod = @wAssunto_Cod

 						AND GO_Cod = @wGO_Cod

 						AND SubGO_Cod = @wSubGO_Cod

 						AND Empresa_Cod = @wEmpresa_Cod

 						AND Filial_Cod = @wFilial_Cod

 						AND Centro_Cod = @wCentro_Cod

 				END

 				SET @wTitaPag_Valor_Acu = @wTitaPag_Valor_Acu + @wEntItemApl_Valor

 				FETCH NEXT

 				FROM NavItensApl

 				INTO @wEntItem_Numero

 					,@wInsumo_Cod

 					,@wEntItem_TotalItem

 					,@wAssunto_Origem

 					,@wAssunto_Cod

 					,@wGO_Cod

 					,@wSubGO_Cod

 					,@wEmpresa_Cod

 					,@wFilial_Cod

 					,@wCentro_Cod

 			END

 			UPDATE titulos_a_pagar_classificacao

 			SET TitaPagCla_Valor = TitaPagCla_Valor + (@wTitaPag_Valor - @wTitaPag_Valor_Acu)

 			WHERE TitaPag_Numero = @wTitaPag_Numero

 				AND Assunto_Origem = @wAssunto_Origem

 				AND Assunto_Cod = @wAssunto_Cod

 				AND GO_Cod = @wGO_Cod

 				AND SubGO_Cod = @wSubGO_Cod

 				AND Empresa_Cod = @wEmpresa_Cod

 				AND Filial_Cod = @wFilial_Cod

 				AND Centro_Cod = @wCentro_Cod

 			CLOSE NavItensApl

 			DEALLOCATE NavItensApl

 			FETCH NEXT

 			FROM NavTitaPagar

 			INTO @wTitaPag_Numero

 				,@wTitaPag_Valor

 		END

 		CLOSE NavTitaPagar

 		DEALLOCATE NavTitaPagar

 	END

 	EXECUTE dbo.spGeraClaTitulos_a_Pagar_Full @ent_numero

 		,@titapag_numero

 	EXECUTE dbo.spGeraClaTitulos_a_Pagar_Full_C2 @ent_numero

 		,@titapag_numero

 	EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_Numero

 	/* 147759 - Gera a classificacao de origem tambem para os titulos de impostos retidos. */

 	/* Cada imposto tem Ent_Numero proprio e a spGeraClaTitulos_a_Pagar_Origem e por-entrada (INF-12756), */

 	/* entao a chamada so com o Ent_Numero da nota nao cobre os impostos (ficavam sem Verba no pagamento). */

 	DECLARE @Ent_ISS INT, @Ent_INSS INT, @Ent_IRRF INT, @Ent_SS INT, @Ent_PIS INT, @Ent_COFINS INT, @Ent_CSLL INT

 	SELECT @Ent_ISS = Ent_Numero_ISS, @Ent_INSS = Ent_Numero_INSS, @Ent_IRRF = Ent_Numero_IRRF,

 	       @Ent_SS = Ent_Numero_SS, @Ent_PIS = Ent_Numero_PIS, @Ent_COFINS = Ent_Numero_COFINS, @Ent_CSLL = Ent_Numero_CSLL

 	FROM Documento_de_Entrada WHERE Ent_Numero = @Ent_Numero

 	IF ISNULL(@Ent_ISS, 0)    <> 0 EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_ISS

 	IF ISNULL(@Ent_INSS, 0)   <> 0 EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_INSS

 	IF ISNULL(@Ent_IRRF, 0)   <> 0 EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_IRRF

 	IF ISNULL(@Ent_SS, 0)     <> 0 EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_SS

 	IF ISNULL(@Ent_PIS, 0)    <> 0 EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_PIS

 	IF ISNULL(@Ent_COFINS, 0) <> 0 EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_COFINS

 	IF ISNULL(@Ent_CSLL, 0)   <> 0 EXECUTE dbo.spGeraClaTitulos_a_Pagar_Origem @Ent_CSLL

 END
GO

