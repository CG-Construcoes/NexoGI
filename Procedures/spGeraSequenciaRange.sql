USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraSequenciaRange]    Data do Script: 09/12/2026 17:22:15 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE PROCEDURE [dbo].[spGeraSequenciaRange] @Seq_NomeTabela CHAR(64)
	,@Seq_Range CHAR(64)
	,@Seq_Numero INT OUTPUT
AS
BEGIN
	SET NOCOUNT ON;
	SET XACT_ABORT ON;

	DECLARE @ERROR BIT;
	DECLARE @NEWCODE BIGINT;
	DECLARE @LOCKRESULT INT;
	DECLARE @PARAMDEF NVARCHAR(100);
	DECLARE @SQLCMD NVARCHAR(500);
	DECLARE @RESOURCENAME VARCHAR(100);
	DECLARE @TRANCOUNT INT;

	SET @TRANCOUNT = @@TRANCOUNT;

	IF @TRANCOUNT = 0
		BEGIN TRAN

	SET @RESOURCENAME = 'CODE' + RTRIM(LTRIM(@Seq_NomeTabela)) + RTRIM(LTRIM(@Seq_Range));

	EXEC @LOCKRESULT = SP_GETAPPLOCK @RESOURCE = @RESOURCENAME
		,@LOCKMODE = 'EXCLUSIVE';

	SET @ERROR = 1;

	IF @LOCKRESULT >= 0
	BEGIN
		SET @ERROR = 0;
		SET @NEWCODE = - 1;

		BEGIN TRY
			SET @SQLCMD = 'SELECT @RC = (Seq_Numero + 1) FROM SequenciaisRange WITH(NOLOCK) WHERE Seq_NomeTabela = ' + '''' + RTRIM(LTRIM(upper(@Seq_NomeTabela))) + '''' + ' AND Seq_Range = ' + '''' + RTRIM(LTRIM(upper(@Seq_Range))) + '''';
			SET @PARAMDEF = '@RC INT OUTPUT';

			EXEC SP_EXECUTESQL @SQLCMD
				,@PARAMDEF
				,@RC = @NEWCODE OUTPUT;

			SET @NEWCODE = COALESCE(@NEWCODE, 0);

			IF (@NEWCODE > 0)
			BEGIN
				UPDATE SequenciaisRange
				SET seq_numero = @newcode
				WHERE seq_nometabela = @seq_nometabela
					AND Seq_Range = @Seq_Range;

				SET @seq_numero = @newcode;
			END;
			ELSE
			BEGIN
				INSERT INTO SequenciaisRange (
					seq_nometabela
					,Seq_Range
					,seq_numero
					)
				VALUES (
					UPPER(@Seq_NomeTabela)
					,UPPER(@Seq_Range)
					,1
					);

				SET @Seq_Numero = 1;
			END;

			IF @TRANCOUNT = 0
				COMMIT

			RETURN @Seq_Numero;
		END TRY

		BEGIN CATCH
			SET @Seq_Numero = - 2;

			IF @TRANCOUNT = 0
				ROLLBACK
		END CATCH;
	END;

	SET NOCOUNT OFF;
END;
GO

