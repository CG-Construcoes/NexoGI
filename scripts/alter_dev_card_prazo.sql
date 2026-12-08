-- Campo Prazo nos cards do kanban — rodar no SSMS (CGGestao)
IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
               WHERE TABLE_SCHEMA='msoft' AND TABLE_NAME='Dev_Card'
                 AND COLUMN_NAME='Prazo')
    ALTER TABLE msoft.Dev_Card ADD Prazo DATE NULL;
GO
