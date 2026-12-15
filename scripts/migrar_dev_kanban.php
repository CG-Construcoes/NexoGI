<?php
// Migracao: kanban de desenvolvimento (Dev_Card, Dev_CardEvento,
// Dev_CardAnexo, Dev_Semana). Rodar: php scripts/migrar_dev_kanban.php
require __DIR__ . '/../app/bootstrap.php';

execute("
IF OBJECT_ID('msoft.Dev_Card') IS NULL
    CREATE TABLE msoft.Dev_Card (
        Card_Id      INT IDENTITY(1,1) PRIMARY KEY,
        Titulo       NVARCHAR(200) NOT NULL,
        Descricao    NVARCHAR(MAX) NULL,
        Coluna       VARCHAR(15) NOT NULL DEFAULT 'Backlog',
        Area         NVARCHAR(60) NULL,
        Tipo         VARCHAR(15) NOT NULL DEFAULT 'Tela',
        Ganho        NVARCHAR(300) NULL,
        Responsavel  NVARCHAR(80) NULL,
        Ordem        INT NOT NULL DEFAULT 0,
        CriadoPor    INT NOT NULL REFERENCES msoft.Usuarios(Id),
        CriadoEm     DATETIME NOT NULL DEFAULT GETDATE(),
        AFazerEm     DATETIME NULL,
        AndamentoEm  DATETIME NULL,
        TesteEm      DATETIME NULL,
        BetaEm       DATETIME NULL,
        ConcluidoEm  DATETIME NULL,
        Excluido     BIT NOT NULL DEFAULT 0
    );
IF OBJECT_ID('msoft.Dev_CardEvento') IS NULL
    CREATE TABLE msoft.Dev_CardEvento (
        Evento_Id    INT IDENTITY(1,1) PRIMARY KEY,
        Card_Id      INT NOT NULL REFERENCES msoft.Dev_Card(Card_Id) ON DELETE CASCADE,
        Usuario_Id   INT NULL REFERENCES msoft.Usuarios(Id),
        DhEvento     DATETIME NOT NULL DEFAULT GETDATE(),
        Tipo         VARCHAR(15) NOT NULL,
        Texto        NVARCHAR(MAX) NULL,
        DeValor      NVARCHAR(80) NULL,
        ParaValor    NVARCHAR(80) NULL
    );
IF OBJECT_ID('msoft.Dev_CardAnexo') IS NULL
    CREATE TABLE msoft.Dev_CardAnexo (
        Anexo_Id     INT IDENTITY(1,1) PRIMARY KEY,
        Card_Id      INT NOT NULL REFERENCES msoft.Dev_Card(Card_Id) ON DELETE CASCADE,
        Nome         NVARCHAR(120) NOT NULL,
        Conteudo     VARBINARY(MAX) NOT NULL,
        CriadoEm     DATETIME NOT NULL DEFAULT GETDATE()
    );
IF OBJECT_ID('msoft.Dev_Semana') IS NULL
    CREATE TABLE msoft.Dev_Semana (
        Semana_Id    INT IDENTITY(1,1) PRIMARY KEY,
        Segunda      DATE NOT NULL UNIQUE,
        Nota         NVARCHAR(MAX) NULL,
        AtualizadoEm DATETIME NOT NULL DEFAULT GETDATE()
    );
");

echo "migrar_dev_kanban: ok\n";
