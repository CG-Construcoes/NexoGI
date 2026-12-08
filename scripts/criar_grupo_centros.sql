-- Restricao de centros de custo por grupo de usuarios — rodar no SSMS (CGGestao)
-- Sem linhas para um grupo = acesso a TODOS os centros (padrao).
IF OBJECT_ID('msoft.UsuarioGrupoCentros') IS NULL
    CREATE TABLE msoft.UsuarioGrupoCentros (
        UsGrupo_Id  INT          NOT NULL
            REFERENCES msoft.UsuarioGrupo (UsGrupo_Id) ON DELETE CASCADE,
        Base        VARCHAR(6)   NOT NULL,   -- 'CONV' | 'MGA'
        Centro_Cod  VARCHAR(12)  NOT NULL,   -- Empresa+Filial+Centro (ex.: CVP010008)
        PRIMARY KEY (UsGrupo_Id, Base, Centro_Cod)
    );
GO
