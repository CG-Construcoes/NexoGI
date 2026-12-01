-- ============================================================
-- AR_Temp — fila temporaria das NFs fotografadas/anexadas pelo
-- celular (tela /ar-foto), aguardando uso na inclusao do Registro
-- de AR. Varios registros podem existir para o mesmo pedido
-- (varias NFs). Registros NAO sao apagados apos o carregamento.
-- Executar contra o CGGestao (SSMS).
-- ============================================================
IF OBJECT_ID('msoft.AR_Temp') IS NOT NULL DROP TABLE msoft.AR_Temp;
GO
CREATE TABLE msoft.AR_Temp (
    AR_Temp_Id           int IDENTITY(1,1) PRIMARY KEY,
    Base                 char(4)        NOT NULL,            -- CONV / MGA
    Centro_Cod           varchar(20)    NOT NULL,            -- composto Emp+Fil+Centro
    Centro_Nome          varchar(200)   NULL,
    Pedido_CentroNumero  int            NOT NULL,            -- numero do pedido por centro
    NF_Chave             char(44)       NULL,                -- chave de acesso extraida
    NF_Pdf               varbinary(max) NULL,                -- 1 PDF com as fotos da NF
    NF_Xml               varbinary(max) NULL,                -- XML da NF-e (bytes UTF-8)
    Campos               nvarchar(max)  NULL,                -- JSON com campos extras da tela
    Usuario              varchar(100)   NULL,
    CriadoEm             datetime2      NOT NULL DEFAULT sysdatetime()
);
GO
CREATE INDEX IX_AR_Temp_Pedido
    ON msoft.AR_Temp (Base, Centro_Cod, Pedido_CentroNumero);
GO
