USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spIniciaSequenciaRange]    Data do Script: 09/12/2026 17:34:23 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE PROCEDURE [dbo].[spIniciaSequenciaRange] @Seq_NomeTabela CHAR(64)
	,@Seq_Range CHAR(64)
	,@Seq_Numero INT
AS
DECLARE @Seq_NomeTabelaUPPER CHAR(64)

SELECT @Seq_NomeTabelaUPPER = UPPER(@Seq_NomeTabela)

IF NOT EXISTS (
		SELECT *
		FROM SequenciaisRange
		WHERE Seq_NomeTabela = @Seq_NomeTabelaUPPER
			AND Seq_Range = @Seq_Range
		)
	INSERT INTO SequenciaisRange (
		Seq_NomeTabela
		,Seq_Range
		,Seq_Numero
		)
	VALUES (
		@Seq_NomeTabelaUPPER
		,@Seq_Range
		,@Seq_Numero
		)
ELSE
	UPDATE SequenciaisRange
	SET Seq_Numero = @Seq_Numero
	WHERE Seq_NomeTabela = @Seq_NomeTabelaUPPER
		AND Seq_Range = @Seq_Range
GO

