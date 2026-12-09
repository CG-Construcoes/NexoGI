USE [dbCONV]
GO

/****** Objeto:  StoredProcedure [dbo].[spProcBaixaPrevisaoPedido]    Data do Script: 09/12/2026 16:46:54 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

/*INF-5456 */
CREATE PROCEDURE [dbo].[spProcBaixaPrevisaoPedido] @Pedido_Numero INTEGER
	,@IntOp_Cod CHAR(1)
	,@Ent_Numero INTEGER
	,@EntItem_Numero INTEGER
AS
BEGIN
	DECLARE @Ent_Numero_PREV INTEGER
	DECLARE @OK INTEGER
	DECLARE @TitaPag_Numero_PREV INTEGER
	DECLARE @TitaPag_Valor_PREV NUMERIC(12, 2)
	DECLARE @TitaPag_Descontos_PREV NUMERIC(12, 2)
	DECLARE @TitaPag_Descontos_NEW NUMERIC(12, 2)

	IF @IntOp_Cod = 'E'
	BEGIN
		SELECT @Ent_Numero_PREV = Ent_Numero_PREV
		FROM Previsao_de_Pedidos
		WHERE Pedido_Numero = @Pedido_Numero

		UPDATE Previsao_de_Pedidos
		SET PrevPed_NumerodeBaixas = PrevPed_NumerodeBaixas - 1
		WHERE Pedido_Numero = @Pedido_Numero

		DECLARE navPrevPedBaixa CURSOR LOCAL
		FOR
		SELECT TitaPag_Numero_PREV
			,TitaPag_Descontos
		FROM PREVISAO_DE_PEDIDOS_BAIXAS PPB
		WHERE (PPB.ENT_NUMERO = @Ent_Numero)
			AND (PPB.ENTITEM_NUMERO = @EntItem_Numero)
			AND (PPB.PEDIDO_NUMERO = @Pedido_Numero)
			AND (PPB.Ent_Numero_Prev = @Ent_Numero_PREV)

		OPEN navPrevPedBaixa

		FETCH NEXT
		FROM navPrevPedBaixa
		INTO @TitaPag_Numero_PREV
			,@TitaPag_Descontos_NEW

		WHILE (@@FETCH_STATUS = 0)
		BEGIN
			UPDATE TITULOS_A_PAGAR
			SET TITAPAG_DESCONTOS = TITAPAG_DESCONTOS - ISNULL(@TitaPag_Descontos_NEW, 0)
			WHERE TITAPAG_NUMERO = @TitaPag_Numero_PREV

			UPDATE TITULOS_A_PAGAR
			SET TITAPAG_situacao = CASE 
					WHEN titapag_valor - TITAPAG_DESCONTOS <= 0
						THEN 'L'
					ELSE 'A'
					END
			WHERE TITAPAG_NUMERO = @TitaPag_Numero_PREV

			FETCH NEXT
			FROM navPrevPedBaixa
			INTO @TitaPag_Numero_PREV
				,@TitaPag_Descontos_NEW
		END

		CLOSE navPrevPedBaixa

		DEALLOCATE navPrevPedBaixa

		DELETE
		FROM PREVISAO_DE_PEDIDOS_BAIXAS
		WHERE (ENT_NUMERO = @Ent_Numero)
			AND (ENTITEM_NUMERO = @EntItem_Numero)
			AND (PEDIDO_NUMERO = @Pedido_Numero)

		EXECUTE dbo.spGeraClaTitulos_a_Pagar @Ent_Numero_PREV

		EXECUTE dbo.spGeraNaturezaDocumentodeEntrada @Ent_Numero_PREV
	END

	IF @IntOp_Cod = 'I'
	BEGIN
		UPDATE Previsao_de_Pedidos
		SET PrevPed_NumerodeBaixas = PrevPed_NumerodeBaixas + 1
		WHERE Pedido_Numero = @Pedido_Numero

		DECLARE @Total_APagar_Baixa NUMERIC(12, 2)
		DECLARE @Total_Baixa_Saldo NUMERIC(12, 2)

		SELECT @Total_APagar_Baixa = sum(ISNULL(EntItem_TotalItemcomIPI, 0) + ISNULL(EntItem_TotalItemRp, 0))
		FROM DOCUMENTO_DE_ENTRADA_ITEM DocEntIte
		WHERE Ent_Numero = @Ent_Numero
			AND EntItem_Numero = @EntItem_Numero

		SET @Total_Baixa_Saldo = @Total_APagar_Baixa

		SELECT @Ent_Numero_PREV = Ent_Numero_PREV
		FROM Previsao_de_Pedidos
		WHERE Pedido_Numero = @Pedido_Numero

		IF EXISTS (
				SELECT *
				FROM documento_de_entrada_item DocEntIte
				WHERE (Pedido_Numero = @Pedido_Numero)
					AND (DocEntIte.EntItem_ZeraPrevisao = 'S')
				)
		BEGIN
			DECLARE navTit CURSOR LOCAL
			FOR
			SELECT TitaPag_Numero
				,TitaPag_Valor
				,TitaPag_Descontos
			FROM TITULOS_A_PAGAR T
			WHERE (T.ENT_NUMERO = @Ent_Numero_PREV)
				AND (T.TITAPAG_SITUACAO = 'A')
			ORDER BY TITAPAG_DATAVENCIMENTO

			OPEN navTit

			FETCH NEXT
			FROM navTit
			INTO @TitaPag_Numero_PREV
				,@TitaPag_Valor_PREV
				,@TitaPag_Descontos_PREV

			WHILE (@@FETCH_STATUS = 0)
			BEGIN
				SET @TitaPag_Descontos_NEW = @TitaPag_Valor_PREV - @TitaPag_Descontos_PREV

				INSERT INTO PREVISAO_DE_PEDIDOS_BAIXAS (
					Pedido_Numero
					,Ent_Numero_PREV
					,TitaPag_Numero_PREV
					,Ent_Numero
					,EntItem_Numero
					,TitaPag_Descontos
					)
				VALUES (
					@Pedido_Numero
					,@Ent_Numero_PREV
					,@TitaPag_Numero_PREV
					,@Ent_Numero
					,@EntItem_Numero
					,@TitaPag_Descontos_NEW
					)

				UPDATE TITULOS_A_PAGAR
				SET TITAPAG_SITUACAO = 'L'
				WHERE TITAPAG_NUMERO = @TitaPag_Numero_PREV

				FETCH NEXT
				FROM navTit
				INTO @TitaPag_Numero_PREV
					,@TitaPag_Valor_PREV
					,@TitaPag_Descontos_PREV
			END

			CLOSE navTit

			DEALLOCATE navTit
		END
		ELSE
		BEGIN
			DECLARE navTit CURSOR LOCAL
			FOR
			SELECT TitaPag_Numero
				,TitaPag_Valor
				,TitaPag_Descontos
			FROM TITULOS_A_PAGAR T
			WHERE (T.ENT_NUMERO = @Ent_Numero_PREV)
				AND (T.TITAPAG_SITUACAO = 'A')
			ORDER BY TITAPAG_DATAVENCIMENTO

			OPEN navTit

			FETCH NEXT
			FROM navTit
			INTO @TitaPag_Numero_PREV
				,@TitaPag_Valor_PREV
				,@TitaPag_Descontos_PREV

			WHILE (@@FETCH_STATUS = 0)
				AND (@Total_Baixa_Saldo > 0)
			BEGIN
				IF @Total_Baixa_Saldo < (@TitaPag_Valor_PREV - @TitaPag_Descontos_PREV)
				BEGIN
					SET @TitaPag_Descontos_NEW = @Total_Baixa_Saldo

					INSERT INTO PREVISAO_DE_PEDIDOS_BAIXAS (
						Pedido_Numero
						,Ent_Numero_PREV
						,TitaPag_Numero_PREV
						,Ent_Numero
						,EntItem_Numero
						,TitaPag_Descontos
						)
					VALUES (
						@Pedido_Numero
						,@Ent_Numero_PREV
						,@TitaPag_Numero_PREV
						,@Ent_Numero
						,@EntItem_Numero
						,@TitaPag_Descontos_NEW
						)

					UPDATE TITULOS_A_PAGAR
					SET TITAPAG_DESCONTOS = TITAPAG_DESCONTOS + ISNULL(@TitaPag_Descontos_NEW, 0)
					WHERE TITAPAG_NUMERO = @TitaPag_Numero_PREV

					SET @Total_Baixa_Saldo = 0
				END
				ELSE
				BEGIN
					SET @TitaPag_Descontos_NEW = @TitaPag_Valor_PREV - @TitaPag_Descontos_PREV
					SET @Total_Baixa_Saldo = @Total_Baixa_Saldo - @TitaPag_Descontos_NEW

					INSERT INTO PREVISAO_DE_PEDIDOS_BAIXAS (
						Pedido_Numero
						,Ent_Numero_PREV
						,TitaPag_Numero_PREV
						,Ent_Numero
						,EntItem_Numero
						,TitaPag_Descontos
						)
					VALUES (
						@Pedido_Numero
						,@Ent_Numero_PREV
						,@TitaPag_Numero_PREV
						,@Ent_Numero
						,@EntItem_Numero
						,@TitaPag_Descontos_NEW
						)

					UPDATE TITULOS_A_PAGAR
					SET TITAPAG_DESCONTOS = TITAPAG_DESCONTOS + ISNULL(@TitaPag_Descontos_NEW, 0)
						,TitaPag_Situacao = 'L'
					WHERE TITAPAG_NUMERO = @TitaPag_Numero_PREV
				END

				FETCH NEXT
				FROM navTit
				INTO @TitaPag_Numero_PREV
					,@TitaPag_Valor_PREV
					,@TitaPag_Descontos_PREV
			END

			CLOSE navTit

			DEALLOCATE navTit
		END
	END
END
GO

