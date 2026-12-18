<?php
// Migracao 3 do Gestor de Tarefas: coluna 'Em Teste' -> 'Teste Alfa',
// nova etapa 'Teste Beta' (campo BetaEm) e 'A Fazer' removida do board
// (cards nela voltam para o Backlog). Idempotente. Rodar:
//   php scripts/migrar_dev_kanban3.php
require __DIR__ . '/../app/bootstrap.php';

execute("IF COL_LENGTH('msoft.Dev_Card','BetaEm') IS NULL
         ALTER TABLE msoft.Dev_Card ADD BetaEm DATETIME NULL;");
execute("UPDATE msoft.Dev_Card SET Coluna = 'Teste Alfa' WHERE Coluna = 'Em Teste';");
execute("UPDATE msoft.Dev_Card SET Coluna = 'Backlog' WHERE Coluna = 'A Fazer';");

echo "migrar_dev_kanban3: ok\n";
