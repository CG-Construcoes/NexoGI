-- Insumo_Alias por base: de-para aprendido entre o item da NF do fornecedor
-- (cProd) e o insumo-sub do pedido. Vive no CGGestao (banco de gestao) — NAO
-- nas bases ERP. Uma tabela por base ERP para nao inchar: 
-- msoft.Insumo_Alias_CONV e msoft.Insumo_Alias_MGA.
-- Unico por (Fornecedor, cProd) em cada tabela.

-- 1) Remove a versao anterior (tabela unica com coluna Base)
IF OBJECT_ID('msoft.Insumo_Alias') IS NOT NULL
BEGIN
    DROP TABLE msoft.Insumo_Alias;
END
GO

-- 2) Base CONV
IF OBJECT_ID('msoft.Insumo_Alias_CONV') IS NULL
BEGIN
    CREATE TABLE msoft.Insumo_Alias_CONV (
        InsumoAlias_Id  int IDENTITY(1,1) NOT NULL,
        Cre_Cod         varchar(10)  NOT NULL,  -- codigo do credor/fornecedor
        cProd           varchar(60)  NOT NULL,  -- codigo do produto na NF (do fornecedor)
        xProd           varchar(250) NULL,      -- descricao do produto na NF (auditoria)
        Insumo_CodC     varchar(20)  NOT NULL,  -- '000564-005' (insumo-sub do pedido)
        Ped_ItemEspec   varchar(250) NULL,      -- especificacao do item do pedido (auditoria)
        Usuario         varchar(60)  NULL,
        CriadoEm        datetime2    NOT NULL CONSTRAINT DF_IA_CONV_CriadoEm
                            DEFAULT SYSDATETIME(),
        AlteradoEm      datetime2    NULL,
        CONSTRAINT PK_Insumo_Alias_CONV PRIMARY KEY CLUSTERED (InsumoAlias_Id),
        CONSTRAINT UQ_Insumo_Alias_CONV UNIQUE NONCLUSTERED (Cre_Cod, cProd)
    );
END
GO

-- 3) Base MGA
IF OBJECT_ID('msoft.Insumo_Alias_MGA') IS NULL
BEGIN
    CREATE TABLE msoft.Insumo_Alias_MGA (
        InsumoAlias_Id  int IDENTITY(1,1) NOT NULL,
        Cre_Cod         varchar(10)  NOT NULL,
        cProd           varchar(60)  NOT NULL,
        xProd           varchar(250) NULL,
        Insumo_CodC     varchar(20)  NOT NULL,
        Ped_ItemEspec   varchar(250) NULL,
        Usuario         varchar(60)  NULL,
        CriadoEm        datetime2    NOT NULL CONSTRAINT DF_IA_MGA_CriadoEm
                            DEFAULT SYSDATETIME(),
        AlteradoEm      datetime2    NULL,
        CONSTRAINT PK_Insumo_Alias_MGA PRIMARY KEY CLUSTERED (InsumoAlias_Id),
        CONSTRAINT UQ_Insumo_Alias_MGA UNIQUE NONCLUSTERED (Cre_Cod, cProd)
    );
END
GO
