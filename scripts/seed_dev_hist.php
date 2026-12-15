<?php
// Reseed historico do roadmap — apaga os cards de exemplo e recria com
// datas reais (git log / CHANGELOG), entao a evolucao semanal sai pronta.
require '/var/www/msoft/app/bootstrap.php';

execute('DELETE FROM msoft.Dev_CardEvento');
execute('DELETE FROM msoft.Dev_CardAnexo');
execute('DELETE FROM msoft.Dev_Semana');
execute('DELETE FROM msoft.Dev_Card');
execute('DBCC CHECKIDENT (\'msoft.Dev_Card\', RESEED, 0)');

$eu = (int) (query("SELECT TOP 1 Id FROM msoft.Usuarios WHERE Admin = 1", [])[0]['Id'] ?? 0);

// [titulo, area, tipo, ganho, coluna, data_conclusao|'data_teste', backlog_ordem]
$cards = [
    // ----- concluidas, com data real de entrega (git log) -----
    ['Relatório de Contas a Pagar', 'Financeiro', 'Tela',
        'Consulta completa das obrigações por fornecedor/obra', 'Concluido', '2026-10-15'],
    ['Agenda de Pagamentos', 'Financeiro', 'Tela',
        'Programação de pagamentos alinhada ao ERP', 'Concluido', '2026-10-16'],
    ['Relatório de Faturamento (Prestação de Serviço)', 'Financeiro', 'Tela',
        'Faturamento por período com filtros do legado', 'Concluido', '2026-10-16'],
    ['DRE por Ano e DRE Mensal', 'Diretoria', 'Tela',
        'DRE ao vivo das procedures (sem esperar refresh do Power BI)', 'Concluido', '2026-10-20'],
    ['Acompanhamento Financeiro (7 seções)', 'Financeiro', 'Tela',
        'Saldo por centro + previsões + contas a pagar numa tela só', 'Concluido', '2026-10-21'],
    ['Follow-up das Solicitações', 'Suprimentos', 'Tela',
        'Fila de compras com atraso, ordenação e bandas por grupo', 'Concluido', '2026-10-23'],
    ['Controle de Atividades (módulo completo)', 'Gestão', 'Tela',
        'Atividades com vínculos ERP item a item, gestores e dois relógios', 'Concluido', '2026-10-27'],
    ['Fluxo de caixa: filtro Filial+Centro na proc', 'Financeiro', 'Melhoria',
        'Total por centro bate 100% com o relatório do ERP', 'Concluido', '2026-10-28'],
    ['Otimização das procedures dos relatórios', 'Infra', 'Melhoria',
        'Execução paralela e menos round-trips — telas pesadas mais rápidas', 'Concluido', '2026-11-03'],
    ['Infra Laminas/Composer + skill Delphi-SQL-toPHP', 'Infra', 'Infra',
        'Base para portar rotinas ERP e gerar arquivos (pptx)', 'Concluido', '2026-11-03'],
    ['Últimas Compras, Solicitação e Coleta', 'Suprimentos', 'Tela',
        'Ciclo de compra completo (trace + print da tela Delphi)', 'Concluido', '2026-11-06'],
    ['Isolamento ERP por ambiente (treino)', 'Infra', 'Infra',
        'Treino fora de sistemacg.com — produção e teste separados', 'Concluido', '2026-11-09'],
    ['Acompanhamento: detalhe expansível + PDF', 'Financeiro', 'Melhoria',
        'Drill por grupo e exportação para reunião', 'Concluido', '2026-11-12'],
    ['Registro de AR — consulta', 'Scanner', 'Tela',
        'Consulta de recebimentos (AR) com filtros e modal de detalhe', 'Concluido', '2026-11-16'],
    ['Acompanhamento: modal de centros e avulsos', 'Financeiro', 'Melhoria',
        'Detalhe do item 3 por centro de custo', 'Concluido', '2026-11-25'],
    ['Captura mobile de NF + fila de importação', 'Scanner', 'Tela',
        'Foto/QR/XML da nota no celular direto para a fila de conferência', 'Concluido', '2026-12-01'],
        ['Inclusão de AR (layout + divergências)', 'Scanner', 'Tela',
        'Conferência item a item pedido x nota antes de gravar', 'Concluido', '2026-12-02'],
    ['Captura offline (PWA) no Registrar N.F.', 'Scanner', 'Melhoria',
        'Obra sem internet não para — tela abre do cache do aparelho', 'Concluido', '2026-12-04'],
    ['Tela Transmitir — fila offline no aparelho', 'Scanner', 'Tela',
        'Notas guardadas no IndexedDB; apagadas só após confirmação do servidor', 'Concluido', '2026-12-04'],
    ['Fila AR self-service', 'Scanner', 'Rotina',
        'Anexar XML, retry e editar chave sem chamar o suporte', 'Concluido', '2026-12-04'],
    ['Log de uso da API meudanfe', 'Scanner', 'Infra',
        'Conferir os créditos cobrados pela API (R$0,03 por busca)', 'Concluido', '2026-12-04'],
    ['Restrição de centros de custo por grupo', 'Configurações', 'Rotina',
        'Administrativo da obra só vê os centros da obra; matriz vê tudo', 'Concluido', '2026-12-04'],
    ['Roadmap — kanban + evolução + apresentação', 'Configurações', 'Tela',
        'Gestão do desenvolvimento dentro do próprio sistema', 'Concluido', '2026-12-04'],

    // ----- em teste -----
    ['Gravação do AR no ERP (ar-incluir-gravar)', 'Scanner', 'Rotina',
        'Fim do lançamento manual — nota entra conferida (itens 2100, Sped_CHV_NFE, CHV_NFE_CV)',
        'Teste Alfa', '2026-12-04'],

    // ----- backlog -----
    ['Teste e2e com NF-e real (fila → inclusão → gravação)', 'Scanner', 'Rotina',
        'Validar o pipeline completo com uma nota de verdade', 'Backlog', null],
    ['Port spProcBaixaPrevisaoPedido (baixa de previsão)', 'Scanner', 'Rotina',
        'Gravação baixa a previsão do pedido como o ERP faz', 'Backlog', null],
    ['Restrição por obra nas consultas/relatórios', 'Configurações', 'Melhoria',
        'Filtrar linhas por centro (hoje só o picker é restrito)', 'Backlog', null],
    ['Comparação de preços de insumos (SEINFRA/SINAPI/últimas compras)', 'Suprimentos', 'Rotina',
        'Comprar com referência de mercado — economia direta na obra', 'Backlog', null],
    ['Escrita direta nas bases do ERP', 'Infra', 'Infra',
        'Hoje só lemos; escrever elimina retrabalho no Delphi', 'Backlog', null],
    ['Indicadores: Comercial, Contabilidade, Engenharia, Estoque, Financeiro', 'Diretoria', 'Tela',
        'Painéis de resultado por setor', 'Backlog', null],
    ['Minha senha (troca pelo próprio usuário)', 'Configurações', 'Melhoria',
        'Usuário troca a própria senha sem acionar o admin', 'Backlog', null],
];

$ordem = 0;
foreach ($cards as $c) {
    [$tit, $area, $tipo, $ganho, $col, $dt] = $c;
    $stamp = $dt ?: date('Y-m-d H:i:s');
    $row = query(
        'INSERT INTO msoft.Dev_Card (Titulo, Descricao, Coluna, Area, Tipo, Ganho,
            Responsavel, Ordem, CriadoPor, CriadoEm, AFazerEm, AndamentoEm, TesteEm,
            ConcluidoEm, Excluido)
         OUTPUT INSERTED.Card_Id
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)',
        [$tit, '', $col, $area, $tipo, $ganho, 'Misrain', $ordem++, $eu ?: null,
            $stamp,
            $dt ? $stamp : null,
            in_array($col, ['Em Andamento', 'Teste Alfa', 'Teste Beta', 'Concluido'], true) ? $stamp : null,
            in_array($col, ['Teste Alfa', 'Teste Beta', 'Concluido'], true) ? $stamp : null,
            $col === 'Concluido' ? $stamp : null]
    );
    $id = (int) $row[0]['Card_Id'];
    execute('INSERT INTO msoft.Dev_CardEvento (Card_Id, Usuario_Id, DhEvento, Tipo, Texto, DeValor, ParaValor)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$id, $eu ?: null, $stamp, 'mover',
            "Seed historico — $col" . ($dt ? " em $dt" : ''), null, $col]);
    echo "#$id $col | $tit\n";
}

// notas de curadoria por semana (segundas-feiras)
$notas = [
    '2026-10-13' => 'Semana do financeiro: contas a pagar, agenda de pagamentos e faturamento.',
    '2026-10-20' => 'DRE ao vivo + acompanhamento financeiro + follow-up de compras.',
    '2026-10-27' => 'Controle de Atividades completo e fluxo de caixa alinhado ao ERP.',
    '2026-11-03' => 'Ciclo de compras completo + isolamento treino/produção + infra Laminas.',
    '2026-11-10' => 'Acompanhamento com drill e PDF; consulta de AR.',
    '2026-11-24' => 'Detalhe por centro no acompanhamento.',
    '2026-12-01' => 'Ciclo AR: captura mobile, fila de importação, inclusão e modo offline (PWA).',
];
foreach ($notas as $seg => $nota) {
    execute('INSERT INTO msoft.Dev_Semana (Segunda, Nota) VALUES (?, ?)', [$seg, $nota]);
}
echo 'semanas: ' . count($notas) . " notas\n";
echo "reseed ok\n";
