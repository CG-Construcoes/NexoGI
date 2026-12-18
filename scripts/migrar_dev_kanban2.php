<?php
// Migracao 2 do Gestor de Tarefas: prioridade, etiquetas, arquivamento
// e subtarefas (coluna JSON em Dev_Card — o login do app nao tem
// CREATE TABLE, apenas ALTER no schema msoft). Idempotente. Rodar:
//   php scripts/migrar_dev_kanban2.php
require __DIR__ . '/../app/bootstrap.php';

execute("
IF COL_LENGTH('msoft.Dev_Card', 'Prioridade') IS NULL
    ALTER TABLE msoft.Dev_Card ADD Prioridade VARCHAR(10) NOT NULL
        CONSTRAINT DF_Dev_Card_Prioridade DEFAULT 'Media';
IF COL_LENGTH('msoft.Dev_Card', 'Etiquetas') IS NULL
    ALTER TABLE msoft.Dev_Card ADD Etiquetas NVARCHAR(200) NULL;
IF COL_LENGTH('msoft.Dev_Card', 'Arquivado') IS NULL
    ALTER TABLE msoft.Dev_Card ADD Arquivado BIT NOT NULL
        CONSTRAINT DF_Dev_Card_Arquivado DEFAULT 0;
IF COL_LENGTH('msoft.Dev_Card', 'ArquivadoEm') IS NULL
    ALTER TABLE msoft.Dev_Card ADD ArquivadoEm DATETIME NULL;
IF COL_LENGTH('msoft.Dev_Card', 'Tarefas') IS NULL
    ALTER TABLE msoft.Dev_Card ADD Tarefas NVARCHAR(MAX) NULL;
");

echo "migrar_dev_kanban2: ok\n";
