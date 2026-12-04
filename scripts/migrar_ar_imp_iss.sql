-- 2026-12-03: coluna Valor_ISS em msoft.AR_Imp (ISS retido do XML NFS-e).
-- Idempotente: so adiciona se ainda nao existir.
IF NOT EXISTS (SELECT 1 FROM sys.columns
    WHERE object_id = OBJECT_ID('msoft.AR_Imp') AND name = 'Valor_ISS')
    ALTER TABLE msoft.AR_Imp ADD Valor_ISS decimal(15,2) NULL;
GO
