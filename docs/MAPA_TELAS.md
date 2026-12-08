# Mapa de Telas — Msoft

> **GERADO AUTOMATICAMENTE** por `scripts/gerar_mapa_telas.php` — não editar.
> Atualizado em 04/12/2026 13:47.

## Índice por grupo de menu

| Menu | Tela | Slug/rota | Permissão | Estado |
|---|---|---|---|---|
| Atividades | Atividades | `/atividades` | atividades | pronta |
| Engenharia > Previsões | Medições | `/medicoes` | medicoes | pronta |
| Financeiro > Caixas e Bancos | Posição de Contas | `/posicao-contas` | posicao-contas | pronta |
| Financeiro > Contas a Pagar | Relatório de Contas a Pagar | `/contas-pagar` | contas-pagar | pronta |
| Financeiro > Contas a Pagar | Agenda de Pagamentos | `/agenda-pagamentos` | agenda-pagamentos | pronta |
| Financeiro > Prestação de Serviço | Relatório de Faturamento | `/faturamento` | faturamento | pronta |
| Financeiro > Fluxo de Caixa | Grupos de Centros | `/fluxo-caixa-grupos` | fluxo-caixa-grupos | pronta |
| Financeiro > Fluxo de Caixa | Aportes a Retornar | `/fluxo-caixa-aportes` | fluxo-caixa-aportes | pronta |
| Financeiro > Diretoria | DRE por Ano | `/dre-ano` | dre-ano | pronta |
| Financeiro > Diretoria | DRE Mensal | `/dre-mes` | dre-mes | pronta |
| Financeiro > Diretoria | Acompanhamento Financeiro | `/acompanhamentofinanceiro` | fluxo-caixa | pronta |
| Financeiro > Relatorios | Relatorio Economico | `/relatorio-economico` | relatorio-economico | pronta |
| Financeiro > Relatorios | Relatorio Financeiro | `/relatorio-financeiro` | relatorio-financeiro | pronta |
| Suprimentos > Cadastros | Insumos | — | — | em breve |
| Suprimentos > Cadastros | Credor | — | — | em breve |
| Suprimentos > Solicitacoes | Registro de Solicitacao | `/solicitacao` | solicitacao | pronta |
| Suprimentos > Solicitacoes | Matriz de Prioridades | `/matriz-prioridades` | matriz-prioridades | pronta |
| Suprimentos > Solicitacoes | Follow-up das Solicitacoes | `/followup-solicitacoes` | followup-solicitacoes | pronta |
| Suprimentos > Coletas | Coleta de Precos | `/coleta` | coleta | pronta |
| Suprimentos > Pedidos | Follow-up dos Pedidos | `/followup-pedidos` | followup-pedidos | pronta |
| Suprimentos > Pedidos | Ultimas Compras | `/ultimas-compras` | ultimas-compras | pronta |
| Suprimentos > Aviso de Recebimento | AR de Materiais e Serviços | `/registro-ar` | registro-ar | pronta |
| Scanner | Registrar N.F. | `/registrar-nf` | ar-digital | pronta |
| Scanner | Transmitir | `/ar-transmitir` | ar-digital | pronta |
| Scanner | Pedidos Importados | `/ar-fila` | ar-fila | pronta |
| Indicadores | Comercial | — | — | em breve |
| Indicadores | Contabilidade | — | — | em breve |
| Indicadores | Engenharia | — | — | em breve |
| Indicadores | Estoque | — | — | em breve |
| Indicadores | Financeiro | — | — | em breve |
| Indicadores | Suprimentos | `/indicadores-suprimentos` | indicadores-suprimentos | pronta |
| Em Desenvolvimento | Consulta de Insumos | `/dev-insumos` | — | 🧪 beta |
| Em Desenvolvimento | Plano de Suprimento | `/dev-plano` | — | 🧪 beta |
| Em Desenvolvimento | Avaliação de Fornecedores | `/dev-avaliacao` | — | 🧪 beta |
| Em Desenvolvimento | Comparativo de Preços da Coleta | `/dev-comparativo` | — | 🧪 beta |
| Em Desenvolvimento | Tabelas Gerais | `/dev-tabelas` | — | 🧪 beta |
| Em Desenvolvimento | Histórico de Preços por Fornecedor | `/dev-precos` | — | 🧪 beta |
| Configuracoes | Painel de Configuracoes | `/configuracoes` | — | pronta |
| Configuracoes | Usuarios e Acessos | `/usuarios` | — | pronta |
| Configuracoes | Grupos de Permissao | `/grupos-usuarios` | — | pronta |
| Configuracoes | Funções | `/funcoes` | — | pronta |
| Configuracoes | Dicas | `/dicas` | — | pronta |

## Rotas (cases do index.php)

### `/login` — (sem item no menu)

- **case**: `public/index.php` linha 84
- **view(s)**: `views/login.php`
- **funções**: `app/auth.php` (`usuario_logado`, `autenticar`) + `app/helpers.php` (`redirecionar`, `csrf_valido`, `render`)
- **tabelas/procs**: `Usuarios`

### `/cadastro` — (sem item no menu)

- **case**: `public/index.php` linha 102
- **funções**: `app/helpers.php` (`redirecionar`)

### `/acesso` — (sem item no menu)

- **case**: `public/index.php` linha 106
- **view(s)**: `views/acesso.php`
- **funções**: `app/auth.php` (`usuario_logado`) + `app/helpers.php` (`redirecionar`, `csrf_valido`, `render`) + `app/acesso.php` (`processar_pedido_acesso`)
- **tabelas/procs**: `Usuarios`

### `/definir-senha` — (sem item no menu)

- **case**: `public/index.php` linha 120
- **view(s)**: `views/definir_senha.php`
- **funções**: `app/acesso.php` (`validar_token_senha`, `definir_senha_por_token`) + `app/helpers.php` (`csrf_valido`, `render`)
- **tabelas/procs**: `TokensSenha`, `Usuarios`

### `/configuracoes` — Painel de Configuracoes

- **case**: `public/index.php` linha 144

### `/usuarios` — Usuarios e Acessos

- **case**: `public/index.php` linha 145
- **gate**: `exigir_admin`
- **view(s)**: `views/configuracoes.php`
- **funções**: `app/auth.php` (`exigir_admin`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/usuarios.php` (`criar_usuario_sistema`, `usuario_get`, `telas_disponiveis`, `listar_usuarios`)
- **tabelas/procs**: `Usuarios`, `Funcoes`

### `/grupos-usuarios` — Grupos de Permissao

- **case**: `public/index.php` linha 167
- **gate**: `exigir_admin`
- **view(s)**: `views/grupos_usuarios.php`
- **funções**: `app/auth.php` (`exigir_admin`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/usuario_grupos.php` (`ug_excluir`, `ug_salvar_telas`, `ug_validar`, `ug_atualizar`, `ug_inserir`, `ug_get`, `ug_listar`, `ug_telas`, `ug_membros`) + `app/usuarios.php` (`telas_disponiveis_agrupadas`)
- **tabelas/procs**: `UsuarioGrupo`, `UsuarioGrupoTelas`, `UsuarioGrupoMembro`, `Usuarios`

### `/funcoes` — Funções

- **case**: `public/index.php` linha 215
- **gate**: `exigir_admin`
- **view(s)**: `views/funcoes.php`
- **funções**: `app/auth.php` (`exigir_admin`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/funcoes.php` (`fun_excluir`, `fun_validar`, `fun_atualizar`, `fun_inserir`, `fun_listar`, `fun_get`)
- **tabelas/procs**: `Usuarios`, `Funcoes`

### `/dicas` — Dicas

- **case**: `public/index.php` linha 251
- **gate**: `exigir_admin`
- **view(s)**: `views/dicas.php`
- **funções**: `app/auth.php` (`exigir_admin`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/dicas.php` (`dc_excluir`, `dc_validar`, `dc_atualizar`, `dc_inserir`, `dc_listar`, `dc_get`)
- **tabelas/procs**: `Dica`

### `/dica` — (sem item no menu)

- **case**: `public/index.php` linha 287
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/dicas.php` (`dc_aleatoria`)
- **tabelas/procs**: `Dica`

### `/atividade/status` — (sem item no menu)

- **case**: `public/index.php` linha 300
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/helpers.php` (`csrf_valido`, `csrf_token`) + `app/atividades.php` (`atv_eu`, `atv_mudar_status`, `atv_comentar`)
- **tabelas/procs**: `Usuarios`, `Funcoes`, `Atividades`

### `/atividade/cor` — (sem item no menu)

- **case**: `public/index.php` linha 322
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/helpers.php` (`csrf_valido`, `csrf_token`) + `app/atividades.php` (`atv_definir_cor`, `atv_eu`)
- **tabelas/procs**: `Atividades`, `Usuarios`, `Funcoes`

### `/atividade/vinculos` — (sem item no menu)

- **case**: `public/index.php` linha 338
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/atividades.php` (`atv_vinc_combo`, `atv_vinculos_busca`)
- **tabelas/procs**: `Empresa`, `Centro_de_Custo`, `centro_de_custo`, `Solicitacao_de_Compra_Itens`, `Solicitacao_de_Compra`, `Coleta_de_Preco_Itens`, `Pedido_Item`, `Pedido`, `Aviso_de_Recebimento`

### `/pedidos` — (sem item no menu)

- **case**: `public/index.php` linha 360 — permissão `followup-pedidos`
- **funções**: `app/helpers.php` (`redirecionar`)

### `/followup-pedidos` — Follow-up dos Pedidos

- **case**: `public/index.php` linha 364 — permissão `followup-pedidos`
- **gate**: `exigir_login`
- **view(s)**: `views/pedidos.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/helpers.php` (`render`) + `app/pedidos.php` (`dados_tela_pedidos`)

### `/solicitacao` — Registro de Solicitacao

- **case**: `public/index.php` linha 386 — permissão `solicitacao`
- **gate**: `exigir_login`
- **view(s)**: `views/solicitacao.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/ultimas_compras.php` (`uc_bases`) + `app/solicitacao.php` (`sol_localizar`, `sol_cabecalho`, `sol_itens`, `sol_centros`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Solicitacao_de_Compra`, `Centro_de_Custo`, `Solicitante`, `Tipo_Solicitacao_Compra`, `Departamento_Solicitacao_Compra`, `InsumoSub`, `Solicitacao_de_Compra_Itens`, `Insumo`

### `/coleta` — Coleta de Precos

- **case**: `public/index.php` linha 403 — permissão `coleta`
- **gate**: `exigir_login`
- **view(s)**: `views/coleta.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/ultimas_compras.php` (`uc_bases`) + `app/coleta.php` (`col_cabecalho`, `col_itens`, `col_fornecedores`, `col_precos`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Coleta_de_Preco`, `InsumoSub`, `Coleta_de_Preco_Itens`, `Coleta_de_Preco_Fornecedores`, `Credor`, `Coleta_de_Preco_Insumos`, `Insumo`, `Coleta_de_Preco_Precos`

### `/pedidos/detalhe` — (sem item no menu)

- **case**: `public/index.php` linha 422 — permissão `followup-pedidos`
- **gate**: `exigir_login`
- **view(s)**: `views/pedido_detalhe.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/pedidos.php` (`pedido_detalhe`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Pedido`, `Credor`, `Municipios`, `Centro_de_Custo`, `Filial`, `Cadastro_de_Obras`, `InsumoSub`, `Pedido_Item`, `Solicitacao_de_Compra_Itens`, `Solicitacao_de_Compra`, `Insumo`

### `/pedidos/imprimir` — (sem item no menu)

- **case**: `public/index.php` linha 430 — permissão `followup-pedidos`
- **gate**: `exigir_login`
- **view(s)**: `views/pedido_impressao.php.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/pedido_impressao.php` (`dados_impressao_pedidos`, `pedidos_da_url`)

### `/ultimas-compras` — Ultimas Compras

- **case**: `public/index.php` linha 436 — permissão `ultimas-compras`
- **gate**: `exigir_login`
- **view(s)**: `views/ultimas_compras.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/ultimas_compras.php` (`uc_bases`) + `app/helpers.php` (`render`)

### `/ultimas-compras/busca` — (sem item no menu)

- **case**: `public/index.php` linha 446 — permissão `ultimas-compras`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/ultimas_compras.php` (`uc_insumos_grupo`)
- **tabelas/procs**: `Insumo`

### `/ultimas-compras/itens` — (sem item no menu)

- **case**: `public/index.php` linha 459 — permissão `ultimas-compras`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/ultimas_compras.php` (`uc_itens_comprados`)
- **tabelas/procs**: `InsumoSub`, `Insumo`, `Documento_de_Entrada_Item`, `Solicitacao_de_Compra_Itens`

### `/ultimas-compras/compras` — (sem item no menu)

- **case**: `public/index.php` linha 472 — permissão `ultimas-compras`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/ultimas_compras.php` (`uc_ultimas`)
- **tabelas/procs**: `Documento_de_Entrada_Item`, `Documento_de_Devolucao_Item`, `Documento_de_Entrada`, `Pedido_Item`, `Contrato_Execucao`, `Centro_de_Custo`, `Solicitacao_de_Compra_Itens`, `Credor`, `Aviso_de_Recebimento`, `Projeto_CentrodeCusto`, `Projeto`, `Pedido`, `InsumoSub`, `Insumo`

### `/indicadores-suprimentos` — Suprimentos

- **case**: `public/index.php` linha 487 — permissão `indicadores-suprimentos`
- **gate**: `exigir_login`
- **view(s)**: `views/indicadores_suprimentos.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/helpers.php` (`render`)

### `/indicador-pedidos-prazo` — (sem item no menu)

- **case**: `public/index.php` linha 493 — permissão `indicadores-suprimentos`
- **gate**: `exigir_login`
- **view(s)**: `views/indicador_pedidos_prazo.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/helpers.php` (`render`) + `app/indicadores.php` (`dados_indicador_pedidos_prazo`)

### `/indicador-pedidos-prazo/pedidos` — (sem item no menu)

- **case**: `public/index.php` linha 506 — permissão `indicadores-suprimentos`
- **gate**: `exigir_login`
- **view(s)**: `views/indicador_pedidos_prazo_lista.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/indicadores.php` (`dados_indicador_pedidos_prazo`) + `app/helpers.php` (`render`)

### `/relatorio-economico` — Relatorio Economico

- **case**: `public/index.php` linha 517 — permissão `relatorio-economico`
- **gate**: `exigir_login`
- **view(s)**: `views/relatorio_economico.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/relatorio_economico.php` (`relatorio_economico_dados`, `relatorio_economico_centros`, `relatorio_economico_nucleos`, `relatorio_economico_empresas`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `spMovEconomicoDetalhe`, `Centro_de_Custo`, `Nucleo_de_Negocio`, `Empresa`

### `/matriz-prioridades` — Matriz de Prioridades

- **case**: `public/index.php` linha 582 — permissão `matriz-prioridades`
- **gate**: `exigir_login`, `exigir_tela`
- **view(s)**: `views/matriz_prioridades.php`
- **funções**: `app/auth.php` (`exigir_login`, `exigir_tela`, `usuario_pode`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/matriz_prioridades.php` (`mp_excluir`, `mp_validar`, `mp_atualizar`, `mp_inserir`, `mp_get`, `mp_listar`, `mp_centros`)
- **tabelas/procs**: `MatrizPrioridades`

### `/followup-solicitacoes` — Follow-up das Solicitacoes

- **case**: `public/index.php` linha 625 — permissão `followup-solicitacoes`
- **gate**: `exigir_login`
- **view(s)**: `views/followup_solicitacoes.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/followup_solicitacoes.php` (`flw_combos`, `flw_resolver`, `flw_dados`, `flw_enriquecer`, `flw_agrupar`) + `app/helpers.php` (`render`)

### `/atividades` — Atividades

- **case**: `public/index.php` linha 691 — permissão `atividades`
- **gate**: `exigir_login`
- **view(s)**: `views/atividades.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/atividades.php` (`atv_eu`, `atv_listar`, `atv_e_gestor`, `atv_usuarios`, `atv_setores`) + `app/helpers.php` (`render`, `consumir_aviso`)
- **tabelas/procs**: `Usuarios`, `Funcoes`, `AtividadeParticipantes`, `AtividadeApontamentos`, `AtividadeEventos`, `Atividades`

### `/atividade` — (sem item no menu)

- **case**: `public/index.php` linha 727 — permissão `atividades`
- **gate**: `exigir_login`
- **view(s)**: `views/erro404.php`, `views/erro403.php`, `views/atividade.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/atividades.php` (`atv_eu`, `atv_e_gestor`, `atv_criar`, `atv_mudar_status`, `atv_trabalhar`, `atv_comentar`, `atv_transferir`, `atv_participante_add`, `atv_participante_remover`, `atv_vinculo_add`, `atv_vinculo_remover`, `atv_excluir`, `atv_carregar`, `atv_pode_ver`, `atv_e_gestor_da`, `atv_participantes`, `atv_eventos`, `atv_apontamentos`, `atv_trabalhado`, `atv_apont_aberto`, `atv_usuarios`, `atv_setores`, `atv_usuarios_para_atribuir`, `atv_vinculos`) + `app/helpers.php` (`redirecionar`, `csrf_valido`, `definir_aviso`, `render`, `consumir_aviso`)
- **tabelas/procs**: `Usuarios`, `Funcoes`, `Atividades`, `AtividadeVinculos`, `AtividadeApontamentos`, `AtividadeParticipantes`, `InsumoSub`, `AtividadeEventos`

### `/medicoes` — Medições

- **case**: `public/index.php` linha 848 — permissão `medicoes`
- **gate**: `exigir_login`, `exigir_tela`
- **view(s)**: `views/medicoes.php`
- **funções**: `app/auth.php` (`exigir_login`, `exigir_tela`, `usuario_pode`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/medicoes.php` (`med_incluir_centro`, `med_excluir_centro`, `med_incluir_medicao`, `med_atualizar_medicao`, `med_excluir_medicao`, `med_get_centro`, `med_get_medicao`, `med_listar`, `med_medicoes`) + `app/matriz_prioridades.php` (`mp_centros`)
- **tabelas/procs**: `PrevisaoMedicaoCentro`, `PrevisaoMedicao`

### `/fluxo-caixa-grupos` — Grupos de Centros

- **case**: `public/index.php` linha 910 — permissão `fluxo-caixa-grupos`
- **gate**: `exigir_login`, `exigir_tela`
- **view(s)**: `views/fluxo_caixa_grupos.php`
- **funções**: `app/auth.php` (`exigir_login`, `exigir_tela`, `usuario_pode`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/fluxo_caixa.php` (`fc_excluir`, `fc_incluir_avulso`, `fc_excluir_avulso`, `fc_incluir_centros`, `fc_excluir_centro`, `fc_validar`, `fc_atualizar`, `fc_inserir`, `fc_get`, `fc_listar`, `fc_centros`, `fc_centros_em_grupos`, `fc_centros_do_grupo`, `fc_avulsos_do_grupo`)
- **tabelas/procs**: `FluxoCaixa_Grupo`, `GrupoCentro_Avulso`, `GruposSaldos`, `FluxoCaixa_Centros`, `FluxoCaixa_GrupoOrdem`

### `/fluxo-caixa-aportes` — Aportes a Retornar

- **case**: `public/index.php` linha 996 — permissão `fluxo-caixa-aportes`
- **gate**: `exigir_login`, `exigir_tela`
- **view(s)**: `views/fluxo_caixa_aportes.php`
- **funções**: `app/auth.php` (`exigir_login`, `exigir_tela`, `usuario_pode`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `render`, `consumir_aviso`) + `app/fluxo_caixa_aportes.php` (`fca_get`, `fca_excluir`, `fca_validar`, `fca_atualizar`, `fca_inserir`, `fca_listar_grupos`, `fca_aportes_do_grupo`) + `app/fluxo_caixa.php` (`fc_get`)
- **tabelas/procs**: `GrupoCentro_Aporte`, `FluxoCaixa_Grupo`, `FluxoCaixa_GrupoOrdem`

### `/acompanhamentofinanceiro` — Acompanhamento Financeiro

- **case**: `public/index.php` linha 1055 — permissão `fluxo-caixa`

### `/fluxo-caixa` — (sem item no menu)

- **case**: `public/index.php` linha 1056 — permissão `fluxo-caixa`
- **gate**: `exigir_login`, `exigir_tela`
- **view(s)**: `views/fluxo_caixa.php`
- **funções**: `app/auth.php` (`exigir_login`, `exigir_tela`, `usuario_pode`) + `app/fluxo_caixa_saldos.php` (`fcs_saldos_por_centro`, `fcs_mover`, `fcs_reordenar`, `fcs_exibir_definir`, `fcs_exibir_todos`, `fcs_valor`, `fcs_salvar_avulsos`, `fcs_bases_post`, `fcs_pagar_calcular_salvar`, `fcs_listar`, `fcs_aportes_calcular_salvar`, `fcs_projecao_calcular_salvar`, `fcs_posicao_calcular_salvar`, `fcs_atualizar_saldos`, `fcs_grupos_visiveis`, `fcs_pagar_salvo`, `fcs_receber_dados`, `fcs_posicao_salva`, `fcs_aportes_salvo`, `fcs_centros_por_grupo`, `fcs_avulsos_por_grupo`, `fcs_bases_salvas`) + `app/helpers.php` (`csrf_valido`, `definir_aviso`, `redirecionar`, `data_br`, `render`, `consumir_aviso`) + `app/db.php` (`query`, `execute`) + `app/fluxo_caixa.php` (`fc_incluir_avulso`, `fc_excluir_avulso`, `fc_incluir_centros`, `fc_excluir_centro`, `fc_centros`, `fc_centros_do_grupo`, `fc_avulsos_do_grupo`, `fc_avulso_rotulo`, `fc_centros_em_grupos`)
- **tabelas/procs**: `GrupoCentro_Avulso`, `GruposSaldos`, `GruposSaldosCentro`, `FluxoCaixa_Grupo`, `FluxoCaixa_GrupoOrdem`, `FluxoCaixa_Centros`, `FluxoCaixa_Pagar`, `INFORMATION_SCHEMA`, `FluxoCaixa_PagarCentro`, `FluxoCaixa_Aportes`, `GrupoCentro_Aporte`, `FluxoCaixa_Posicao`, `FluxoCaixa_PosicaoDetalhe`, `PrevisaoMedicao`, `PrevisaoMedicaoCentro`

### `/fluxo-caixa/imprimir` — (sem item no menu)

- **case**: `public/index.php` linha 1364 — permissão `fluxo-caixa`
- **gate**: `exigir_login`
- **view(s)**: `views/fluxo_caixa_impressao.php.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/fluxo_caixa_saldos.php` (`fcs_valor`, `fcs_salvar_avulsos`, `fcs_relatorio_impressao`) + `app/db.php` (`query`)
- **tabelas/procs**: `GrupoCentro_Avulso`

### `/fluxo-caixa/resumo` — (sem item no menu)

- **case**: `public/index.php` linha 1406 — permissão `fluxo-caixa`
- **gate**: `exigir_login`
- **view(s)**: `views/fluxo_caixa_resumo.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/fluxo_caixa_saldos.php` (`fcs_listar`, `fcs_grupos_visiveis`, `fcs_pagar_sem_zeros`, `fcs_pagar_salvo`, `fcs_receber_dados`, `fcs_posicao_salva`, `fcs_aportes_salvo`) + `app/helpers.php` (`render`, `consumir_aviso`)
- **tabelas/procs**: `FluxoCaixa_Grupo`, `FluxoCaixa_Centros`, `GrupoCentro_Avulso`, `GruposSaldos`, `FluxoCaixa_GrupoOrdem`, `FluxoCaixa_Pagar`, `INFORMATION_SCHEMA`, `FluxoCaixa_PagarCentro`, `PrevisaoMedicao`, `PrevisaoMedicaoCentro`, `FluxoCaixa_Posicao`, `FluxoCaixa_Aportes`

### `/fluxo-caixa/pdf` — (sem item no menu)

- **case**: `public/index.php` linha 1423 — permissão `fluxo-caixa`
- **gate**: `exigir_login`
- **view(s)**: `views/fluxo_caixa_pdf.php.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/fluxo_caixa_saldos.php` (`fcs_grupos_visiveis`, `fcs_listar`, `fcs_pagar_sem_zeros`, `fcs_pagar_salvo`, `fcs_receber_dados`, `fcs_posicao_salva`, `fcs_aportes_salvo`, `fcs_posicao_detalhe`, `fcs_bases_salvas`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `FluxoCaixa_Grupo`, `FluxoCaixa_Centros`, `GrupoCentro_Avulso`, `GruposSaldos`, `FluxoCaixa_GrupoOrdem`, `FluxoCaixa_Pagar`, `INFORMATION_SCHEMA`, `FluxoCaixa_PagarCentro`, `PrevisaoMedicao`, `PrevisaoMedicaoCentro`, `FluxoCaixa_Posicao`, `FluxoCaixa_Aportes`, `FluxoCaixa_PosicaoDetalhe`

### `/fluxo-caixa-grupos/relatorio` — (sem item no menu)

- **case**: `public/index.php` linha 1447 — permissão `fluxo-caixa-grupos`
- **gate**: `exigir_login`
- **view(s)**: `views/fluxo_caixa_relatorio.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/helpers.php` (`render`) + `app/fluxo_caixa.php` (`fc_relatorio`)
- **tabelas/procs**: `FluxoCaixa_Centros`

### `/registro-ar` — AR de Materiais e Serviços

- **case**: `public/index.php` linha 1453 — permissão `registro-ar`
- **gate**: `exigir_login`
- **view(s)**: `views/registro_ar.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `rar_banco`, `rar_consultar`, `rar_opcoes`, `rar_buscar`, `rar_descrever_filtros`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Aviso_de_Recebimento`, `Cadastro_de_Obras`, `Credor`, `Centro_de_Custo`, `Documento_de_Entrada`, `Documento_de_Entrada_Item`, `InsumoSub`, `Titulos_a_Pagar`, `Especie_de_Titulos_Apagar`

### `/registro-ar-incluir` — (sem item no menu)

- **case**: `public/index.php` linha 1513 — permissão `registro-ar`
- **gate**: `exigir_login`
- **view(s)**: `views/registro_ar_incluir.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/helpers.php` (`render`)

### `/consulta-ccusto` — (sem item no menu)

- **case**: `public/index.php` linha 1527
- **gate**: `exigir_login`
- **funções**: `app/bootstrap.php` (`env`) + `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `rar_banco`) + `app/consultas.php` (`cc_opcoes`, `cc_buscar`)
- **tabelas/procs**: `Empresa`, `Filial`, `Grupo_Nucleo_de_Negocio`, `Nucleo_de_Negocio`, `Especie_de_Centro_de_Custo`, `Classe_Centro_de_Custo`, `Grupo_Centro_de_Custo`, `Empresa_CentrodeCusto_SCP`, `Centro_de_Custo`

### `/consulta-fornecedor` — (sem item no menu)

- **case**: `public/index.php` linha 1577
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `rar_banco`) + `app/bootstrap.php` (`env`) + `app/consultas.php` (`fo_opcoes`, `fo_buscar`)
- **tabelas/procs**: `Especie_de_Credor`, `QAvaliacao_Especificidade`, `Credor`

### `/consulta-natureza` — (sem item no menu)

- **case**: `public/index.php` linha 1624
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `rar_banco`) + `app/bootstrap.php` (`env`) + `app/consultas.php` (`nf_buscar`)
- **tabelas/procs**: `Natureza_Fiscal`

### `/consulta-municipio` — (sem item no menu)

- **case**: `public/index.php` linha 1661
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `rar_banco`) + `app/bootstrap.php` (`env`) + `app/consultas.php` (`mu_opcoes`)
- **tabelas/procs**: `Municipios`

### `/consulta-pedido` — (sem item no menu)

- **case**: `public/index.php` linha 1684
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `rar_banco`) + `app/bootstrap.php` (`env`) + `app/pedidos.php` (`pedidos_query`)
- **tabelas/procs**: `Pedido_Item`, `Solicitacao_de_Compra_Itens`, `Insumo`, `InsumoSub`, `Documento_de_Entrada_Item`, `Pedido`, `Credor`, `Centro_de_Custo`, `Nucleo_de_Negocio`

### `/ar-pedido-itens` — (sem item no menu)

- **case**: `public/index.php` linha 1723
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `rar_banco`) + `app/pedidos.php` (`pedido_detalhe`)
- **tabelas/procs**: `Pedido`, `Credor`, `Municipios`, `Centro_de_Custo`, `Filial`, `Cadastro_de_Obras`, `InsumoSub`, `Pedido_Item`, `Solicitacao_de_Compra_Itens`, `Solicitacao_de_Compra`, `Insumo`

### `/ar-alias` — (sem item no menu)

- **case**: `public/index.php` linha 1762
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/insumo_alias.php` (`ia_salvar`, `ia_mapa`)

### `/ar-foto` — (sem item no menu)

- **case**: `public/index.php` linha 1800 — permissão `ar-digital`

### `/ar-digital` — (sem item no menu)

- **case**: `public/index.php` linha 1801 — permissão `ar-digital`
- **funções**: `app/helpers.php` (`redirecionar`)

### `/registrar-nf` — Registrar N.F.

- **case**: `public/index.php` linha 1806 — permissão `ar-digital`
- **gate**: `exigir_login`
- **view(s)**: `views/ar_foto.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/helpers.php` (`render`)

### `/ar-transmitir` — Transmitir

- **case**: `public/index.php` linha 1814 — permissão `ar-digital`
- **gate**: `exigir_login`
- **view(s)**: `views/ar_transmitir.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/helpers.php` (`render`)

### `/ar-fila` — Pedidos Importados

- **case**: `public/index.php` linha 1822 — permissão `ar-fila`
- **gate**: `exigir_login`
- **view(s)**: `views/ar_fila.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/helpers.php` (`render`) + `app/ar_foto.php` (`af_listar_tudo`)
- **tabelas/procs**: `AR_Temp`, `AR_Imp`

### `/ar-chave-ler` — (sem item no menu)

- **case**: `public/index.php` linha 1830 — permissão `ar-digital`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_chave_da_foto`)

### `/ar-foto-salvar` — (sem item no menu)

- **case**: `public/index.php` linha 1853 — permissão `ar-digital`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `ar_chave_valida`) + `app/ar_foto.php` (`af_fotos_zip`, `af_xml_chave`, `af_chave_da_foto`, `af_nf_duplicada`, `af_existentes`, `af_salvar`, `af_blob_salvar`)
- **tabelas/procs**: `AR_Temp`, `AR_Imp`

### `/ar-temp` — (sem item no menu)

- **case**: `public/index.php` linha 1983 — permissão `ar-digital`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_listar`)
- **tabelas/procs**: `AR_Temp`, `AR_Imp`

### `/ar-temp-reg` — (sem item no menu)

- **case**: `public/index.php` linha 2004 — permissão `ar-digital`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_get`)
- **tabelas/procs**: `AR_Imp`, `AR_Temp`

### `/ar-temp-converter` — (sem item no menu)

- **case**: `public/index.php` linha 2020 — permissão `ar-digital`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_processar`)
- **tabelas/procs**: `AR_Temp`

### `/ar-temp-importar` — (sem item no menu)

- **case**: `public/index.php` linha 2041 — permissão `ar-fila`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_importar`)
- **tabelas/procs**: `AR_Temp`

### `/ar-temp-xml` — (sem item no menu)

- **case**: `public/index.php` linha 2240 — permissão `ar-fila`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_xml_atualizar`)
- **tabelas/procs**: `AR_Temp`

### `/ar-temp-chave` — (sem item no menu)

- **case**: `public/index.php` linha 2102 — permissão `ar-fila`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`, `ar_chave_valida`) + `app/db.php` (`execute`)
- **tabelas/procs**: `AR_Temp`

### `/ar-imp-reg` — (sem item no menu)

- **case**: `public/index.php` linha 2130 — permissão `registro-ar`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_imp_get`) + `app/db.php` (`query`)
- **tabelas/procs**: `AR_Temp`, `AR_Imp`, `AR_Imp_Item`, `AR_Imp_Parc`, `AR_Imp_Div`

### `/ar-incluir-gravar` — (sem item no menu)

- **case**: `public/index.php` linha 2155 — permissão `registro-ar`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/registro_ar_gravar.php` (`rarg_incluir`)
- **tabelas/procs**: `Pedido_Item`, `Solicitacao_de_Compra_Itens`, `Insumo`, `Credor`, `Documentos_Digitalizados_Item`, `Documento_de_Entrada`

### `/ar-temp-limpar` — (sem item no menu)

- **case**: `public/index.php` linha 2179 — permissão `ar-digital`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_limpar`)
- **tabelas/procs**: `AR_Imp`, `AR_Temp`

### `/ar-temp-excluir` — (sem item no menu)

- **case**: `public/index.php` linha 2204 — permissão `ar-fila`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_excluir`)
- **tabelas/procs**: `AR_Imp`, `AR_Temp`

### `/ar-temp-pdf` — (sem item no menu)

- **case**: `public/index.php` linha 2225 — permissão `ar-digital`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/registro_ar.php` (`rar_beta_gate`) + `app/ar_foto.php` (`af_pdf`)
- **tabelas/procs**: `AR_Temp`

### `/dre-ano` — DRE por Ano

- **case**: `public/index.php` linha 2263 — permissão `dre-ano`

### `/dre-mes` — DRE Mensal

- **case**: `public/index.php` linha 2264 — permissão `dre-mes`
- **gate**: `exigir_login`
- **view(s)**: `views/dre.php`, `views/dre_excel.php.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/dre.php` (`dre_pivot`, `dre_dados`, `dre_empresas`, `dre_nucleos`, `dre_centros`, `dre_formato`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `em`, `spMovEconomicoDetalhe`, `spMovFinLancamentosDetalhe`, `Vw_Empresa_Ativa`, `Empresa`, `Vw_Centro_Ativo`, `FormatoDRE`

### `/relatorio-financeiro` — Relatorio Financeiro

- **case**: `public/index.php` linha 2347 — permissão `relatorio-financeiro`
- **gate**: `exigir_login`
- **view(s)**: `views/relatorio_financeiro.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/relatorio_financeiro.php` (`relatorio_financeiro_dados`, `relatorio_financeiro_centros`, `relatorio_financeiro_nucleos`, `relatorio_financeiro_empresas`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Empresa`, `Filial`, `spMovFinLancamentosDetalhe`, `Centro_de_Custo`, `Nucleo_de_Negocio`

### `/contas-pagar` — Relatório de Contas a Pagar

- **case**: `public/index.php` linha 2413 — permissão `contas-pagar`
- **gate**: `exigir_login`
- **view(s)**: `views/contas_pagar.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/contas_pagar.php` (`cp_dados`, `cp_agrupar`, `cp_empresas`, `cp_credores`, `cp_especies`, `cp_doctipos`, `cp_nucleos`, `cp_grupos_nucleo`) + `app/helpers.php` (`render`) + `app/matriz_prioridades.php` (`mp_centros`)
- **tabelas/procs**: `Movimento_Financeiro`, `titulos_a_pagar`, `Adiantamentos`, `Titulos_a_Pagar`, `Documento_de_Entrada`, `Credor`, `Centro_de_Custo`, `Nucleo_de_Negocio`, `AgenteFinanceiro`, `Empresa`, `Especie_de_Titulos_Apagar`, `Grupo_Nucleo_de_Negocio`

### `/faturamento` — Relatório de Faturamento

- **case**: `public/index.php` linha 2489 — permissão `faturamento`
- **gate**: `exigir_login`
- **view(s)**: `views/faturamento.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/faturamento.php` (`rf_empreendimentos`, `rf_dados`, `rf_agrupar`, `rf_empresa_cabecalho`, `rf_empresas`, `rf_clientes`, `rf_nucleos`, `rf_especies`, `rf_tipos`) + `app/helpers.php` (`render`) + `app/matriz_prioridades.php` (`mp_centros`)
- **tabelas/procs**: `Empreendimento`, `Faturamento`, `Centro_de_Custo`, `Cliente`, `Empresa`, `Filial`, `Nucleo_de_Negocio`

### `/agenda-pagamentos/col-order` — (sem item no menu)

- **case**: `public/index.php` linha 2551 — permissão `agenda-pagamentos`
- **gate**: `exigir_login`
- **funções**: `app/auth.php` (`exigir_login`) + `app/helpers.php` (`csrf_valido`) + `app/agenda_pagamentos.php` (`ap_salvar_col_order`)

### `/agenda-pagamentos` — Agenda de Pagamentos

- **case**: `public/index.php` linha 2565 — permissão `agenda-pagamentos`
- **gate**: `exigir_login`
- **view(s)**: `views/agenda_pagamentos.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/agenda_pagamentos.php` (`ap_pref`, `ap_dados`, `ap_ordernar`, `ap_status`, `ap_salvar_pref`, `ap_col_order`) + `app/helpers.php` (`render`) + `app/contas_pagar.php` (`cp_empresas`, `cp_credores`, `cp_especies`, `cp_nucleos`) + `app/matriz_prioridades.php` (`mp_centros`)
- **tabelas/procs**: `UsuarioPreferencia`, `sp_ParcelasAgendaPagto`, `Empresa`, `Credor`, `Titulos_a_Pagar`, `Especie_de_Titulos_Apagar`, `Nucleo_de_Negocio`

### `/posicao-contas` — Posição de Contas

- **case**: `public/index.php` linha 2651 — permissão `posicao-contas`
- **gate**: `exigir_login`, `exigir_beta`
- **view(s)**: `views/posicao_contas.php`
- **funções**: `app/auth.php` (`exigir_login`) + `app/pedidos.php` (`banco_da_base`) + `app/posicao_contas.php` (`posicao_contas_dados`, `posicao_contas_empresas`, `posicao_contas_tipos`, `posicao_contas_nucleos`, `posicao_contas_agentes`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `AgenteFinanceiroConta`, `AgenteFinanceiro`, `Empresa`, `AgenteFinanceiroTipo`, `Nucleo_de_Negocio`

### `/dev-insumos` — Consulta de Insumos

- **case**: `public/index.php` linha 2703
- **gate**: `exigir_beta`
- **view(s)**: `views/dev_insumos.php`
- **funções**: `app/auth.php` (`exigir_beta`) + `app/dev.php` (`dev_base`) + `app/dev_insumos.php` (`dev_insumos_filtros`, `dev_insumo_detalhe`, `dev_insumos_unidades`, `dev_insumos_listar`, `dev_insumo_subs`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Insumo`, `Classe_de_Insumos`, `Grupo_de_Insumos`, `Caracterizacao_de_Insumos`, `Unidade`, `Solicitante`, `InsumoSub`, `Documento_de_Entrada_Item`, `Solicitacao_de_Compra_Itens`

### `/dev-plano` — Plano de Suprimento

- **case**: `public/index.php` linha 2719
- **gate**: `exigir_beta`
- **view(s)**: `views/dev_plano.php`
- **funções**: `app/auth.php` (`exigir_beta`) + `app/dev.php` (`dev_base`) + `app/dev_plano.php` (`dev_plano_projetos`, `dev_plano_itens`, `dev_plano_resumo`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Projeto`, `Projeto_ItemOrcPlan`, `Projeto_ItemOrcPlanIns`, `Insumo`, `Classe_de_Insumos`, `Grupo_de_Insumos`, `Caracterizacao_de_Insumos`, `Solicitacao_de_Compra_Itens`

### `/dev-avaliacao` — Avaliação de Fornecedores

- **case**: `public/index.php` linha 2747
- **gate**: `exigir_beta`
- **view(s)**: `views/dev_avaliacao.php`
- **funções**: `app/auth.php` (`exigir_beta`) + `app/dev.php` (`dev_base`) + `app/dev_avaliacao.php` (`dev_aval_filtros`, `dev_aval_lista`, `dev_aval_pendentes`, `dev_aval_ranking`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Documento_de_Entrada`, `Credor`, `Documento_de_Entrada_Avaliacao`, `AR_ItensAvaliacao`, `Centro_de_Custo`

### `/dev-comparativo` — Comparativo de Preços da Coleta

- **case**: `public/index.php` linha 2770
- **gate**: `exigir_beta`
- **view(s)**: `views/dev_comparativo.php`
- **funções**: `app/auth.php` (`exigir_beta`) + `app/dev.php` (`dev_base`, `dev_data`) + `app/dev_comparativo.php` (`dev_comp_matriz`, `dev_comp_buscar`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `InsumoSub`, `Coleta_de_Preco_Insumos`, `Insumo`, `Coleta_de_Preco_Precos`, `Coleta_de_Preco_Fornecedores`, `Credor`, `Coleta_de_Preco_Itens`, `Solicitacao_de_Compra_Itens`, `Coleta_de_Preco`

### `/dev-tabelas` — Tabelas Gerais

- **case**: `public/index.php` linha 2797
- **gate**: `exigir_beta`
- **view(s)**: `views/dev_tabelas.php`
- **funções**: `app/auth.php` (`exigir_beta`) + `app/dev.php` (`dev_base`) + `app/dev_tabelas.php` (`dev_tabela_filtrar`, `dev_tabela_linhas`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `dbo`

### `/dev-precos` — Histórico de Preços por Fornecedor

- **case**: `public/index.php` linha 2811
- **gate**: `exigir_beta`
- **view(s)**: `views/dev_precos.php`
- **funções**: `app/auth.php` (`exigir_beta`) + `app/dev.php` (`dev_base`, `dev_data`) + `app/dev_precos.php` (`dev_precos_fornecedores`, `dev_precos_credor`, `dev_precos_lista`) + `app/helpers.php` (`render`)
- **tabelas/procs**: `Credor`, `InsumoSub`, `Documento_de_Entrada_Item`, `Documento_de_Entrada`, `Centro_de_Custo`

### `/logout` — (sem item no menu)

- **case**: `public/index.php` linha 2857
- **funções**: `app/helpers.php` (`redirecionar`)

### `/menu` — (sem item no menu)

- **case**: `public/index.php` linha 2862
- **gate**: `exigir_login`, `is_admin`
- **view(s)**: `views/menu.php`
- **funções**: `app/auth.php` (`exigir_login`, `is_admin`) + `app/helpers.php` (`render`) + `app/usuarios.php` (`pendentes_count`)
- **tabelas/procs**: `Usuarios`, `UsuarioGrupoMembro`, `UsuarioGrupo`

## Inconsistências detectadas

- **Itens prontos no menu sem case**: nenhum
- **Cases sem item no menu**: `login`, `cadastro`, `acesso`, `definir-senha`, `dica`, `atividade/status`, `atividade/cor`, `atividade/vinculos`, `pedidos`, `pedidos/detalhe`, `pedidos/imprimir`, `ultimas-compras/busca`, `ultimas-compras/itens`, `ultimas-compras/compras`, `indicador-pedidos-prazo`, `indicador-pedidos-prazo/pedidos`, `atividade`, `fluxo-caixa`, `fluxo-caixa/imprimir`, `fluxo-caixa/resumo`, `fluxo-caixa/pdf`, `fluxo-caixa-grupos/relatorio`, `registro-ar-incluir`, `consulta-ccusto`, `consulta-fornecedor`, `consulta-natureza`, `consulta-municipio`, `consulta-pedido`, `ar-pedido-itens`, `ar-alias`, `ar-foto`, `ar-digital`, `ar-chave-ler`, `ar-foto-salvar`, `ar-temp`, `ar-temp-reg`, `ar-temp-converter`, `ar-temp-importar`, `ar-temp-xml`, `ar-temp-chave`, `ar-imp-reg`, `ar-incluir-gravar`, `ar-temp-limpar`, `ar-temp-excluir`, `ar-temp-pdf`, `agenda-pagamentos/col-order`, `logout`, `menu`
- **Rotas em $ROTAS_TELA sem case**: nenhum
- **Itens de menu ainda "em breve"**: `insumos`, `credor`, `indicadores-comercial`, `indicadores-contabilidade`, `indicadores-engenharia`, `indicadores-estoque`, `indicadores-financeiro`
