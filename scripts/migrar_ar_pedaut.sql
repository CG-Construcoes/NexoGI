-- 2026-12-10: regra do /ar-fila — NF de pedido AINDA NAO AUTORIZADO fica
-- importada na fila com observacao (PedAutObs) e evento gravado em
-- msoft.AR_Auditoria (permanente — sobrevive a limpeza da fila).
-- Idempotente. Executar contra o CGGestao.
IF NOT EXISTS (SELECT 1 FROM sys.columns
    WHERE object_id = OBJECT_ID('msoft.AR_Temp') AND name = 'PedAutObs')
    ALTER TABLE msoft.AR_Temp ADD PedAutObs varchar(200) NULL;
GO
IF OBJECT_ID('msoft.AR_Auditoria') IS NULL
CREATE TABLE msoft.AR_Auditoria (
    AR_Audit_Id          int IDENTITY(1,1) PRIMARY KEY,
    AR_Temp_Id           int            NOT NULL,
    Base                 char(4)        NOT NULL,
    Centro_Cod           varchar(20)    NOT NULL,
    Pedido_CentroNumero  int            NOT NULL,
    NF_Chave             char(44)       NULL,
    Obs                  varchar(400)   NOT NULL,
    Usuario              varchar(100)   NULL,
    CriadoEm             datetime2      NOT NULL DEFAULT sysdatetime()
);
GO
