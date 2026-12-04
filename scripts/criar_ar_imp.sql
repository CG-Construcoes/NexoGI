-- ============================================================
-- AR_Imp* — dados da NF importados pelo "Importar Dados" da fila
-- (Scanner > Pedidos Importados): cabecalho, itens, parcelas e
-- divergencias Pedido x NF calculadas no servidor.
-- Executar contra o CGGestao (SSMS, login com DDL).
-- ============================================================

-- colunas de controle na fila
IF COL_LENGTH('msoft.AR_Temp', 'ImportadoEm') IS NULL
    ALTER TABLE msoft.AR_Temp ADD ImportadoEm datetime2 NULL;
GO
IF COL_LENGTH('msoft.AR_Temp', 'QtdDiv') IS NULL
    ALTER TABLE msoft.AR_Temp ADD QtdDiv int NULL;
GO

IF OBJECT_ID('msoft.AR_Imp') IS NOT NULL DROP TABLE msoft.AR_Imp;
GO
CREATE TABLE msoft.AR_Imp (
    AR_Imp_Id            int IDENTITY(1,1) PRIMARY KEY,
    AR_Temp_Id           int           NOT NULL,
    Tipo                 varchar(4)    NOT NULL DEFAULT 'nfe', -- nfe / nfse
    NF_Chave             varchar(50)   NULL,
    Doc_Numero           varchar(20)   NULL,                   -- nNF / numero NFS-e
    Doc_Serie            varchar(10)   NULL,
    Doc_Data             datetime2     NULL,                   -- emissao
    NatOp                varchar(120)  NULL,
    Emit_Doc             varchar(20)   NULL,                   -- CNPJ/CPF do emitente
    Emit_Nome            varchar(200)  NULL,
    Dest_Doc             varchar(20)   NULL,                   -- CNPJ/CPF do adquirente/tomador
    UF                   char(2)       NULL,
    Municipio_Cod        varchar(10)   NULL,
    Valor_NF             decimal(15,2) NULL,
    Valor_IPI            decimal(15,2) NULL,
    Valor_Desc           decimal(15,2) NULL,
    Valor_Outras         decimal(15,2) NULL,
    Valor_ICMS           decimal(15,2) NULL,
    Valor_ST             decimal(15,2) NULL,
    Valor_ISS            decimal(15,2) NULL,                   -- ISS retido (NFS-e)
    InfAdic              nvarchar(max) NULL,
    QtdItens             int           NOT NULL DEFAULT 0,
    QtdParc              int           NOT NULL DEFAULT 0,
    QtdDiv               int           NOT NULL DEFAULT 0,
    Ped_Fornecedor       varchar(200)  NULL,                   -- fornecedor do pedido
    Ped_Valor            decimal(15,2) NULL,                   -- valor total do pedido
    Usuario              varchar(100)  NULL,
    CriadoEm             datetime2     NOT NULL DEFAULT sysdatetime()
);
GO
CREATE UNIQUE INDEX UX_AR_Imp_Temp ON msoft.AR_Imp (AR_Temp_Id);
GO

IF OBJECT_ID('msoft.AR_Imp_Item') IS NOT NULL DROP TABLE msoft.AR_Imp_Item;
GO
CREATE TABLE msoft.AR_Imp_Item (
    AR_Imp_Item_Id       int IDENTITY(1,1) PRIMARY KEY,
    AR_Imp_Id            int           NOT NULL
        REFERENCES msoft.AR_Imp (AR_Imp_Id) ON DELETE CASCADE,
    Seq                  int           NOT NULL,              -- ordem no XML
    Ped_Item             int           NOT NULL DEFAULT 0,    -- nº do item do pedido (pedIx)
    cProd                varchar(60)   NULL,
    xProd                varchar(250)  NULL,
    Unid                 varchar(10)   NULL,
    Qtd                  decimal(15,4) NULL,
    Vlr_Unit             decimal(15,6) NULL,
    Vlr_Prod             decimal(15,2) NULL,
    Vlr_Desc             decimal(15,2) NULL,
    Vlr_IPI              decimal(15,2) NULL
);
GO
CREATE INDEX IX_AR_Imp_Item ON msoft.AR_Imp_Item (AR_Imp_Id);
GO

IF OBJECT_ID('msoft.AR_Imp_Parc') IS NOT NULL DROP TABLE msoft.AR_Imp_Parc;
GO
CREATE TABLE msoft.AR_Imp_Parc (
    AR_Imp_Parc_Id       int IDENTITY(1,1) PRIMARY KEY,
    AR_Imp_Id            int           NOT NULL
        REFERENCES msoft.AR_Imp (AR_Imp_Id) ON DELETE CASCADE,
    Seq                  int           NOT NULL,
    nDup                 varchar(20)   NULL,
    dVenc                date          NULL,
    vDup                 decimal(15,2) NULL
);
GO

IF OBJECT_ID('msoft.AR_Imp_Div') IS NOT NULL DROP TABLE msoft.AR_Imp_Div;
GO
CREATE TABLE msoft.AR_Imp_Div (
    AR_Imp_Div_Id        int IDENTITY(1,1) PRIMARY KEY,
    AR_Imp_Id            int           NOT NULL
        REFERENCES msoft.AR_Imp (AR_Imp_Id) ON DELETE CASCADE,
    Ped_Item             varchar(10)   NULL,                  -- item do pedido ('—' p/ NF s/ pedido)
    Codigo               varchar(60)   NULL,                  -- Insumo_CodC ou cProd da NF
    Descricao            varchar(250)  NULL,
    Qtd_Ped              decimal(15,4) NULL,
    Qtd_NF               decimal(15,4) NULL,
    Dif_Qtd              decimal(15,4) NULL,
    Tot_Ped              decimal(15,2) NULL,
    Tot_NF               decimal(15,2) NULL,
    Dif_Val              decimal(15,2) NULL,
    Obs                  varchar(120)  NULL
);
GO
