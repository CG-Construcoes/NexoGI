USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spLiberaaSequenciaRange]    Data do Script: 09/12/2026 17:34:53 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE PROCEDURE [dbo].[spLiberaaSequenciaRange] @Seq_NomeTabela CHAR(64)
	,@Seq_Range CHAR(64)
	,@Seq_Numero INT
AS
DECLARE @Seq_NomeTabelaUPPER CHAR(64)

SELECT @Seq_NomeTabelaUPPER = UPPER(@Seq_NomeTabela)

IF NOT EXISTS (
		SELECT *
		FROM SequenciaisRangeLiberados
		WHERE Seq_NomeTabela = @Seq_NomeTabelaUPPER
			AND Seq_Range = @Seq_Range
			AND Seq_Numero = @Seq_Numero
		)
BEGIN
	INSERT INTO SequenciaisRangeLiberados (
		Seq_NomeTabela
		,Seq_Range
		,Seq_Numero
		)
	VALUES (
		@Seq_NomeTabelaUPPER
		,@Seq_Range
		,@Seq_Numero
		)
END
GO

