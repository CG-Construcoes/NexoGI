<?php
declare(strict_types=1);

/**
 * Tabelas Gerais (dev) — consulta livre aos dominios/cadastros auxiliares
 * do ERP (unidades, classificacoes de insumo, especies, naturezas,
 * solicitantes, usuarios, cliches...). Renderizacao generica de colunas.
 */

const DEV_TABELAS = [
    'unidade'      => ['Unidade',                        'Unidades de Medida',            'Unid_Cod'],
    'classe'       => ['Classe_de_Insumos',              'Classes de Insumos',            'ClaIns_Cod'],
    'grupo'        => ['Grupo_de_Insumos',               'Grupos de Insumos',             'ClaIns_Cod, GruIns_Cod'],
    'caract'       => ['Caracterizacao_de_Insumos',      'Caracterizações de Insumos',    'ClaIns_Cod, GruIns_Cod, CarIns_Cod'],
    'nucleo'       => ['Nucleo_de_Negocio',              'Núcleos de Negócio',            'Nucleo_Cod'],
    'gruponucleo'  => ['Grupo_Nucleo_de_Negocio',        'Grupos de Núcleo de Negócio',   'GrupoNucleo_Cod'],
    'espcred'      => ['Especie_de_Credor',              'Espécies de Credor',            'Esp_Cod'],
    'esptit'       => ['Especie_de_Titulos',             'Espécies de Títulos (pagamento)','EspTit_Cod'],
    'natfis'       => ['Natureza_Fiscal',                'Naturezas de Operação',         'Nop_Cod'],
    'tipsol'       => ['Tipo_Solicitacao_Compra',        'Tipos de Solicitação de Compra','TipSol_Codigo'],
    'depsol'       => ['Departamento_Solicitacao_Compra','Departamentos de Solicitação',  'DepSol_Codigo'],
    'solicitante'  => ['Solicitante',                    'Solicitantes',                  'Solicitante_Cod'],
    'usuarios'     => ['Usuarios',                       'Usuários do ERP',               'Login'],
    'cliche'       => ['Observacao_Cliche',              'Clichês de Observação',         'Obs_Aplicacao, Obs_Numero'],
    'especen'      => ['Especie_de_Centro_de_Custo',     'Espécies de Centro de Custo',   'EspCentro_Cod'],
    'classecentro' => ['Classe_Centro_de_Custo',         'Classes de Centro de Custo',    'ClasseCentro_Cod'],
    'grupocentro'  => ['Grupo_Centro_de_Custo',          'Grupos de Centro de Custo',     'GrupoCentro_Cod'],
];

function dev_tabela_linhas(string $base, string $chave): array
{
    $db = dev_db($base);
    $cfg = DEV_TABELAS[$chave] ?? null;
    if ($db === '' || !$cfg) { return []; }
    [$tab, , $ord] = $cfg;
    return query("SELECT TOP 2000 * FROM [$db].dbo.[$tab] ORDER BY $ord");
}

/** Filtro textual no cliente (aplica sobre todas as colunas da linha). */
function dev_tabela_filtrar(array $linhas, string $q): array
{
    $q = mb_strtolower(trim($q));
    if ($q === '') { return $linhas; }
    return array_values(array_filter($linhas, function ($r) use ($q) {
        foreach ($r as $v) {
            if ($v !== null && str_contains(mb_strtolower((string) $v), $q)) {
                return true;
            }
        }
        return false;
    }));
}
