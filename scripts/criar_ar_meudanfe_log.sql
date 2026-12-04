-- msoft.AR_Meudanfe_Log — log de uso da API do meudanfe.
-- Uma linha por chamada de meudanfe_baixar() na fila AR: serve para
-- conferir o saldo e os descontos cobrados pelo serviço (a busca por
-- chave nova — 'add' — é a operação paga; o 'get' de nota já
-- pesquisada é grátis).
IF NOT EXISTS (SELECT 1 FROM sys.tables t
    JOIN sys.schemas s ON s.schema_id = t.schema_id
    WHERE s.name = 'msoft' AND t.name = 'AR_Meudanfe_Log')
CREATE TABLE msoft.AR_Meudanfe_Log (
    Log_Id      INT IDENTITY(1,1) NOT NULL
        CONSTRAINT PK_AR_Meudanfe_Log PRIMARY KEY,
    Centro_Cod  VARCHAR(20) NOT NULL,
    Pedido      INT         NOT NULL,
    Usuario     VARCHAR(80) NOT NULL,
    NF_Chave    VARCHAR(50) NOT NULL,
    Operacao    VARCHAR(10) NOT NULL,
    Resultado   VARCHAR(40) NOT NULL,
    CriadoEm    DATETIME    NOT NULL
        CONSTRAINT DF_AR_MeudanfeLog_Criado DEFAULT (GETDATE())
);
GO
