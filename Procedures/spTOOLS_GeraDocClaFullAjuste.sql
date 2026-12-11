USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spTOOLS_GeraDocClaFullAjuste]    Data do Script: 09/12/2026 17:40:08 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE PROCEDURE [dbo].[spTOOLS_GeraDocClaFullAjuste] @ValorBase NUMERIC(13, 2)
	,@titapag_numero INT
	,@parorccen_gid CHAR(1)
AS
BEGIN
	DECLARE @difAjuste NUMERIC(13, 2)

	SELECT @difAjuste = @ValorBase - (
			SELECT sum(parorccen_total)
			FROM #rateio_parorccen_1 r_poc
			WHERE titapag_numero = @titapag_numero
				AND parorccen_gid = @parorccen_gid
			)

	UPDATE #rateio_parorccen_1
	SET parorccen_total = #rateio_parorccen_1.parorccen_total + @difAjuste
	FROM #rateio_parorccen_1
	INNER JOIN (
		SELECT TOP 1 *
		FROM #rateio_parorccen_1
		WHERE titapag_numero = @titapag_numero
			AND parorccen_gid = @parorccen_gid
		ORDER BY parorccen_total DESC
		) r_poc_1 ON (
			#rateio_parorccen_1.titapag_numero = r_poc_1.titapag_numero
			AND #rateio_parorccen_1.parorccen_gid = r_poc_1.parorccen_gid
			AND #rateio_parorccen_1.assunto_origem = r_poc_1.assunto_origem
			AND #rateio_parorccen_1.assunto_cod = r_poc_1.assunto_cod
			AND #rateio_parorccen_1.go_cod = r_poc_1.go_cod
			AND #rateio_parorccen_1.subgo_cod = r_poc_1.subgo_cod
			AND #rateio_parorccen_1.empresa_cod = r_poc_1.empresa_cod
			AND #rateio_parorccen_1.filial_cod = r_poc_1.filial_cod
			AND #rateio_parorccen_1.centro_cod = r_poc_1.centro_cod
			)
END
GO

