USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraSequenciaRangeEx]    Data do Script: 09/12/2026 17:26:24 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

CREATE PROCEDURE [dbo].[spGeraSequenciaRangeEx] @Seq_NomeTabela CHAR(64)
	,@Seq_Range CHAR(64)
	,@Seq_Numero INT OUTPUT
AS
BEGIN
	SET NOCOUNT ON;
	SET XACT_ABORT ON;

	DECLARE @ERROR BIT;
	DECLARE @NEWCODE BIGINT;
	DECLARE @NEWCODELIBERADO BIGINT;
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
		SET @NEWCODELIBERADO = - 1;

		BEGIN TRY
			SET @SQLCMD = 'SELECT TOP 1 @RC = Seq_Numero FROM SequenciaisRangeLiberados WITH(NOLOCK) WHERE Seq_NomeTabela = ' + '''' + RTRIM(LTRIM(upper(@Seq_NomeTabela))) + '''' + ' AND Seq_Range = ' + '''' + RTRIM(LTRIM(upper(@Seq_Range))) + '''' + ' ORDER BY Seq_Numero ';
			SET @PARAMDEF = '@RC INT OUTPUT';

			EXEC SP_EXECUTESQL @SQLCMD
				,@PARAMDEF
				,@RC = @NEWCODELIBERADO OUTPUT;

			SET @NEWCODELIBERADO = COALESCE(@NEWCODELIBERADO, 0);

			IF (@NEWCODELIBERADO > 1)
			BEGIN
				SET @Seq_Numero = @NEWCODELIBERADO;

				DELETE
				FROM SequenciaisRangeLiberados
				WHERE RTRIM(LTRIM(upper(Seq_NomeTabela))) = RTRIM(LTRIM(upper(@Seq_NomeTabela)))
					AND RTRIM(LTRIM(upper(Seq_Range))) = RTRIM(LTRIM(upper(@Seq_Range)))
					AND Seq_Numero = @Seq_Numero

				IF @TRANCOUNT = 0
					COMMIT

				RETURN @Seq_Numero;
			END
			ELSE
			BEGIN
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
			END
		END TRY

		BEGIN CATCH
			IF @TRANCOUNT = 0
				ROLLBACK

			SET @Seq_Numero = - 2;
		END CATCH;
	END;

	SET NOCOUNT OFF;
END;
GO

