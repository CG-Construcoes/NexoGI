<?php
// Seed do quadro de desenvolvimento com o backlog real (rodar 1x apos o DDL).
// php scripts/seed_dev_kanban.php
require __DIR__ . '/../app/bootstrap.php';

$_SESSION['usuario'] = 'misrain@cgconstrucoes.com';
if (query('SELECT COUNT(*) AS n FROM msoft.Dev_Card')[0]['n'] > 0) {
    echo "quadro ja tem cards — seed ignorado\n";
    exit;
}

$cards = [
    // concluidos recentes (aparecem na primeira evolucao/apresentacao)
    ['Tela Transmitir — fila offline no aparelho', 'Scanner', 'Tela',
     'Captura funciona sem internet; nota apagada so apos confirmacao do servidor',
     'Concluido', 'Notas guardadas no IndexedDB; Scanner > Transmitir sincroniza em lote.'],
    ['Captura offline (PWA) no Registrar N.F.', 'Scanner', 'Melhoria',
     'Obra sem cobertura nao para — app abre do cache',
     'Concluido', 'sw.js v2: precache das libs do scanner + telas network-first.'],
    ['Fila AR self-service (anexar XML, retry, editar chave)', 'Scanner', 'Rotina',
     'Operador resolve erros de importacao sem chamar o suporte',
     'Concluido', 'Acoes por linha na fila + inclusao pre-preenchida no clique.'],
    ['Grid de itens so com itens casados com o pedido', 'Scanner', 'Bugfix',
     'Divergencia real: itens sem match ficam so no painel de divergencias',
     'Concluido', 'Flag pedFalhou + aviso de itens incompativeis.'],
    ['Log de uso da API meudanfe', 'Scanner', 'Infra',
     'Conferir os creditos cobrados pela API (R$0,03 por busca)',
     'Concluido', 'msoft.AR_Meudanfe_Log: centro, pedido, usuario, chave, operacao.'],
    // em teste
    ['Gravacao do AR no ERP (ar-incluir-gravar)', 'Suprimentos', 'Rotina',
     'Fim do lancamento manual de recebimento — nota entra conferida',
     'Em Teste', 'Port do trace: documento, itens 2100, parcelas, Sped_CHV_NFE, CHV_NFE_CV.'],
    // a fazer / backlog
    ['Comparacao de precos de insumos (SEINFRA/SINAPI/ultimas compras)', 'Suprimentos', 'Rotina',
     'Negociacao com base em referencia de mercado',
     'A Fazer', 'Cruzar de-para de insumos com bases publicas e historico CG.'],
    ['Escrita direta nas bases do ERP', 'Infra', 'Infra',
     'Abre caminho para baixas, lancamentos e cadastros pelo NexoGI',
     'Backlog', 'Decisao estrategica: grants + auditoria.'],
    ['Indicadores: Comercial, Contabilidade, Engenharia, Estoque, Financeiro', 'Indicadores', 'Tela',
     'Painel gerencial completo por diretoria',
     'Backlog', 'Suprimentos pronto; replicar o modelo.'],
    ['Minha senha (troca pelo proprio usuario)', 'Administracao', 'Melhoria',
     'Autoatendimento — menos chamados de senha',
     'Backlog', 'Form simples: senha atual + nova; reusa TokensSenha.'],
];

foreach ($cards as [$titulo, $area, $tipo, $ganho, $coluna, $desc]) {
    $id = devk_criar(['titulo' => $titulo, 'descricao' => $desc, 'area' => $area,
        'tipo' => $tipo, 'ganho' => $ganho, 'responsavel' => 'Misrain']);
    if ($coluna !== 'Backlog') {
        devk_mover($id, $coluna);
    }
    echo "$id $titulo\n";
}
echo "seed ok\n";
