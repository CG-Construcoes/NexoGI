/* GRANT EXECUTE em TODAS as stored procedures de usuario das bases de
 * treino, para o login da aplicacao (claudeai).
 * Executar COM LOGIN ADMIN uma vez em cada base (ou pelos dois blocos).
 * Gerado para: dbTREINO_CV + dbTREINO_MGA — 2026-12-09 */

USE [dbTREINO_CV];
DECLARE @sqlCV NVARCHAR(MAX) = N'';
SELECT @sqlCV = @sqlCV
    + N'GRANT EXECUTE ON ' + QUOTENAME(SCHEMA_NAME(schema_id)) + N'.'
    + QUOTENAME(name) + N' TO [claudeai];' + CHAR(13) + CHAR(10)
FROM sys.procedures
WHERE is_ms_shipped = 0;
EXEC sp_executesql @sqlCV;
GO

USE [dbTREINO_MGA];
DECLARE @sqlMGA NVARCHAR(MAX) = N'';
SELECT @sqlMGA = @sqlMGA
    + N'GRANT EXECUTE ON ' + QUOTENAME(SCHEMA_NAME(schema_id)) + N'.'
    + QUOTENAME(name) + N' TO [claudeai];' + CHAR(13) + CHAR(10)
FROM sys.procedures
WHERE is_ms_shipped = 0;
EXEC sp_executesql @sqlMGA;
GO

/* Opcional — para eu ler o FONTE das procs e conferir os ports PHP
   (sp_helptext/OBJECT_DEFINITION passam a funcionar):
GRANT VIEW DEFINITION TO [claudeai];
-- rodar USE <base> antes, ou GRANT VIEW DEFINITION ON DATABASE::dbTREINO_CV */
