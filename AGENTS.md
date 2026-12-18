# Msoft — ERP interno (versao PHP)

Conversao, tela a tela, do Msoft em Python (`H:\Meu Drive\Msoft`, ver o AGENTS.md de la para
regras de negocio e historico). A versao Python continua funcionando e NAO deve ser alterada.

## Ambiente
- WSL2 `Ubuntu-26.04`, usuario Linux `usuario`; Apache 2.4 + PHP 8.5 (mod_php) + pdo_sqlsrv 5.13.3 + ODBC 18
- Projeto em `/var/www/msoft` (no Windows: `\\wsl.localhost\Ubuntu-26.04\var\www\msoft`)
- Site Apache `msoft.conf`: DocumentRoot `public/`, `FallbackResource /index.php` (sem .htaccess/rewrite,
  para facilitar migrar para outro servidor); acesso em http://localhost
- `.env` (chmod 640) igual ao do Python: DB_SERVER, DB_NAME (CGGestao), DB_ERP_CONV, DB_ERP_MGA, DB_USER, DB_PASSWORD
  e, para e-mail: APP_URL, EMAIL_MODO, SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASSWORD, SMTP_FROM_NAME,
  ADMIN_EMAIL, DOMINIO_PERMITIDO (detalhes na secao "Acesso por e-mail")
- Comandos como root: `wsl.exe -d Ubuntu-26.04 -u root -- <comando>` (a partir do Windows, sem senha)
- **Rede (2026-09-30)**: `C:\Users\Usuario\.wslconfig` com `networkingMode=mirrored`, `hostAddressLoopback=true`
  e `[general] instanceIdleTimeout=-1` (Ubuntu nao desliga por ociosidade). O Ubuntu usa o IP do Windows
  (Wi-Fi, **IP fixo 172.16.1.230**/24, gateway 172.16.1.124, DNS 172.16.1.111; computador `CGCOPNTB06`).
  Acesso pela rede: http://172.16.1.230. Nenhum codigo depende do IP (Apache escuta em todos os enderecos)
- Apache com override `/etc/systemd/system/apache2.service.d/msoft.conf` (Restart=on-failure, apos
  network-online): no boot a rede espelhada pode ficar pronta depois do Apache
- Tarefa agendada do Windows "Msoft - Iniciar Ubuntu (Apache)": no logon roda `wsl -d Ubuntu-26.04 --exec /bin/true`
- Firewall: `H:\Meu Drive\Msoft\msoft-setup\liberar_rede.ps1` (Admin) cria regras `Msoft-HTTP` (Hyper-V + Windows),
  TCP 80, somente redes internas 10/8, 172.16/12, 192.168/16. Regras criadas e acesso de outro PC da rede
  CONFIRMADO pelo usuario em 2026-09-30. O proprio notebook nao abre o proprio IP (limitacao host->WSL):
  no notebook usar http://localhost. A regra Hyper-V nao pode ser removida (Acesso negado), so mantida

## Servidor dedicado NexoGI (2026-10-13)
- O app roda numa maquina Linux dedicada (usuario `suporte`, interface `enp2s0`,
  IP 172.16.1.13/24 DHCP, DNS 172.16.1.111). Projeto em `/home/suporte/Documents/NexoGI`
  (git: github.com/CG-Construcoes/NexoGI). PHP 8.5 + Apache 2.4 (mod_php) +
  PDO_ODBC + ODBC Driver 18 (nesta maquina NAO tem pdo_sqlsrv — `conexao()` cai
  no fallback ODBC).
- **Acesso: https://sistemacg.com** — zona de pesquisa direta `sistemacg.com`
  criada no DNS do AD (VM-CG-SRV001 / 172.16.1.111) com registro A da raiz
  (nome em branco) -> 172.16.1.13. So resolve em maquinas que usam o DNS
  interno; quem nao usa segue pelo IP. NAO criar zona `com` (quebraria todos
  os .com da rede).
- **HTTPS**: certificado autoassinado (SANs `sistemacg.com` + IP 172.16.1.13,
  ~825 dias) em `/etc/ssl/nexogi/` (originais em `/home/suporte/nexogi-tls/`).
  Porta 80 redireciona para 443. Navegadores mostram aviso ate o .crt ser
  instalado como Autoridade de Certificacao Raiz Confiavel nos PCs
  (GPO ou certmgr.msc) — o certificado tem CA:TRUE justamente para isso.
- Site Apache `/etc/apache2/sites-available/nexogi.conf` (copia versionada em
  `scripts/nexogi.apache.conf`): DocumentRoot `public/`, `FallbackResource
  /index.php`, `ServerName sistemacg.com`, vhosts :80 (redirect) e :443 (app).
  `000-default` desabilitado.
- Permissoes por ACL (projeto fica no home do usuario): `setfacl -m
  u:www-data:--x /home/suporte`, `u:www-data:r` no `.env` e `u:www-data:rwX` +
  default ACL em `storage/`.
- Sob mod_php o .env fica cacheado por processo-filho: depois de mexer nele,
  `sudo systemctl reload apache2`.
- `php -S :8000` (scripts/servidor.sh) virou apenas fallback/dev — nao sobe
  sozinho no boot; o Apache (systemd) e o servico principal.
- **Auto-deploy**: crontab do usuario `suporte` roda
  `/home/suporte/bin/nexogi-deploy.sh` a cada 5 min (copia versionada em
  `scripts/nexogi-deploy.sh`; log em `storage/git-pull.log`). O script faz
  `git pull --ff-only` com 3 tentativas e timeout curto em conexao travada,
  e reinstala `vendor/` quando `composer.lock` e mais novo que o install.
  ATENCAO: qualquer arquivo com alteracao local NAO commitada trava o pull
  ("Your local changes would be overwritten") se o upstream tambem mexer
  nele — hotfix na maquina deve ser commitado em `Misrain/meu-ambiente`
  o quanto antes. Quando isso acontece o script grava
  `storage/deploy-bloqueado.flag`, manda e-mail ao ADMIN_EMAIL (1x/dia)
  e `layout_app.php` mostra banner vermelho para admins
  (`deploy_bloqueado()` em helpers.php).

## Estrutura
- `public/index.php` — controlador unico (switch de rotas); `public/static/css/style.css` (copia do Python)
- `app/bootstrap.php` (env, timezone, includes), `app/db.php` (`conexao()`, `query()`, `execute()`),
  `app/auth.php` (sessao, `exigir_login()`, `exigir_admin()`, `autenticar()`, permissoes
  `telas_usuario()`/`usuario_pode()`/`exigir_tela()`), `app/helpers.php`
  (`e()`, `url()`, `redirecionar()`, `render()`, CSRF, `tela_pronta()`), `app/modules.php` (menu MODULES),
  `app/mail.php` (`enviar_email()`), `app/acesso.php` (tokens de senha e fluxo de primeiro acesso)
- `views/layout_base.php` (publicas), `views/layout_app.php` (menu lateral), `views/<tela>.php`
- `scripts/migrar_senhas_php.php` (coluna SenhaHashPHP + senha provisoria admin),
  `scripts/migrar_acesso_email.php` (tabelas TokensSenha/UsuarioTelas — ja rodado),
  `scripts/verificar_sintaxe.sh` (php -l em tudo), `scripts/backup_para_drive.ps1` (espelho em `H:\Meu Drive\Msoft-PHP`),
  `scripts/promover_admin.php`, `scripts/definir_senha_cli.php`, `scripts/gerar_link_acesso.php`,
  `scripts/ver_usuarios_cli.php`, `scripts/teste_smtp_auth.php` (utilitarios de linha de comando)

## Convencoes
- Tela convertida = case em `public/index.php` + view + `'pronto' => true` em MODULES
- Sempre escapar saida com `e()`; formularios POST com `csrf_campo()` e `csrf_valido()`
- SQL sempre com parametros (`?`); nunca concatenar entrada do usuario
- Senhas: coluna `msoft.Usuarios.SenhaHashPHP` (`password_hash`). A coluna `SenhaHash` (scrypt) e do Python
- Depois de mudar codigo: `bash scripts/verificar_sintaxe.sh` e rodar o backup para o Drive
- **Codigos de erro (2026-12-18)**: toda mensagem de erro retornada ao usuario
  (throw ou `'erro' =>`) leva prefixo unico e greppavel `[XXX-999]`, ex.:
  `[AR-201] Registro inválido.` — o codigo viaja dentro da mensagem, entao
  TODOS os catches/mensagens de tela/app o exibem sem alteracao. Ao criar
  erro novo, atribuir o proximo codigo livre da faixa do modulo (ver tabela
  em "Registro de AR — inclusao"). Prefixos: AR- = modulo Registro de AR,
  AUT- = autenticacao/sessao, SEG- = CSRF/seguranca transversal. Faixas AR:
  1xx validacao de entrada, 2xx fila/registro, 3xx XML/importacao,
  4xx consulta, 5xx gravacao.

## Fluxo Git (atualizado 2026-12-17)
- Repositorio local = `C:\Users\Usuario\Documents\NexoGI` (o git pull/commit/push
  roda aqui; /var/www/msoft NAO e um repo — arquivos editados sao copiados
  para la via staging em `C:\Temp\kb`).
- **O espelho `H:\Meu Drive\Msoft-PHP` foi APOSENTADO em 2026-12-17** — o Google
  Drive corrompia o `.git` (desktop.ini dentro de refs/) e causava divergencias
  de sync. Nao editar/commitar mais por la; se precisar de algo antigo, ele ainda
  existe somente como copia de leitura.
- `desktop.ini` esta no `.gitignore` (residuo do Drive entrava nos commits).
- **NUNCA fazer push direto na `main`** sem pedido explicito do usuario. Commits
  vao para `Misrain/meu-ambiente` (branch de trabalho); o usuario cria branches
  e faz merge/PR manualmente pelo site do GitHub.
- Nao criar branches novas sem autorizacao.
- **2026-12-17**: no clone `C:\Users\Rodrigo\Documents\NexoGI`, usar
  `rodrigo/meu-ambiente` como branch de trabalho padrao; nunca fazer push direto
  na `main` sem pedido explicito.
- **Fluxo obrigatorio ao final de toda feature**: commitar na branch
  `rodrigo/meu-ambiente`, fazer push para o repositorio remoto e abrir um Pull
  Request dessa branch para a `main`. Nao mergear o PR; o usuario revisa e faz
  o merge manualmente pelo GitHub.

## Acesso por e-mail, senha e permissoes (2026-09-30)
- Rota `/acesso` ("Primeiro acesso ou esqueci a senha", link no login): resposta sempre neutra
  (MSG_ACESSO_NEUTRA), nao revela se o e-mail existe.
  - E-mail cadastrado -> token tipo 'redefinir' (2h) e link `/definir-senha?token=` ao usuario
  - E-mail novo **@cgconstrucoes.com** (env DOMINIO_PERMITIDO) -> cria Usuario pendente
    (Nome temporario = prefixo do e-mail, atualizado na definicao da senha), token tipo 'definir'
    (48h) ao usuario + aviso ao ADMIN_EMAIL (misrain@cgconstrucoes.com) com link para /usuarios
  - Outros dominios -> nada acontece (mesma resposta neutra)
- Tokens em `msoft.TokensSenha`: gravados como hash sha256, uso unico, expiracao, IpOrigem;
  todos os tokens do usuario sao invalidados ao definir a senha. Limite: 1 envio a cada 5 min
  por usuario (conta tokens recentes, usados ou nao)
- `/definir-senha`: token via GET; POST grava `SenhaHashPHP` (+Nome no 1o acesso). Token invalido/
  usado/expirado mostra tela propria. `/cadastro` agora redireciona para `/acesso`
  (`solicitar_acesso()` e `views/cadastro.php` ficaram sem uso)
- **Permissao por GRUPO** (ver secao "Permissoes por GRUPO de usuarios"): admin ve tudo;
  demais usuarios so as telas somadas dos grupos. `telas_disponiveis()` = itens do menu sem
  flag admin. Tela Usuarios tem checkboxes de GRUPOS por usuario; a matriz Tela x acao fica
  na tela Grupos de Usuarios (permColuna marca a coluna inteira).
- Menu (layout_app.php e views/menu.php) so mostra itens permitidos via `usuario_pode()`
- **Bloqueio de rota**: mapa `$ROTAS_TELA` no topo de `public/index.php` (ANTES do switch) aplica
  `exigir_tela()` — sem tocar nos cases das telas travadas; quem nao tem permissao recebe 403
  (`views/erro403.php`). Usuarios ja existentes receberam 'pedidos' na migracao (acesso mantido)
- E-mail (`app/mail.php`): EMAIL_MODO=log grava em `storage/emails.log` (teste); EMAIL_MODO=smtp
  envia via PHPMailer (pacote Debian libphp-phpmailer, autoload `/usr/share/php/libphp-phpmailer/autoload.php`),
  Gmail Workspace STARTTLS 587. SMTP_PASSWORD = senha de app Google; remetente = SMTP_USER (ou SMTP_FROM)
- Estado (2026-10-02): EMAIL_MODO=smtp FUNCIONANDO. SMTP_USER=msolutionsltda@gmail.com (Gmail do
  sistema) com **senha de app** de 16 letras em SMTP_PASSWORD — autenticacao e envio real testados
  OK (e-mail de teste entregue a ADMIN_EMAIL). Senha normal da conta NUNCA funciona no SMTP Google;
  misrain e admin (Admin=1) e segue como ADMIN_EMAIL (quem recebe os avisos de novo cadastro)
- Teste de autenticacao SMTP sem enviar e-mail: `php scripts/teste_smtp_auth.php`
- Teste de ponta a ponta: `/tmp/teste_acesso.sh` (26 verificacoes, modo log)

## Status da conversao
- [x] Login, logout, menu principal, layout com menu lateral
- [x] Cadastro (solicitar acesso) — SUBSTITUIDO pelo fluxo de e-mail acima (rota redireciona)
- [x] Usuarios (admin) — liberar/bloquear/reativar, "Gerar senha" (senha provisoria mostrada 1 vez),
  coluna "Senha (PHP)", checkboxes de telas; admin nao pode bloquear a si mesmo;
  avisos via `definir_aviso()`/`consumir_aviso()`
- [x] Primeiro acesso / redefinir senha por e-mail + permissao por tela (secao acima)
- [ ] "Minha senha" (usuario trocar a propria senha) — sugerido, ainda nao pedido
- Testes automatizados (Windows): `H:\Meu Drive\Msoft\msoft-setup\testar_login.ps1` e `testar_usuarios.ps1`
- [x] Telas travadas convertidas (2026-09-30, com 3 confirmacoes) — ver secao abaixo

## Permissoes por GRUPO de usuarios (2026-10-14 — substitui o modelo individual)
- Permissao vem APENAS de grupos; usuario pode estar em VARIOS grupos;
  efetiva = UNIAO (MAX) das P_* dos grupos. Permissoes individuais foram
  DESCARTADAS: `msoft.UsuarioTelas` foi DROPADA por
  `scripts/migrar_grupos_usuarios.php` (rodar no NexoGI ao subir).
- Tabelas (msoft): `UsuarioGrupo` (UsGrupo_Id identity, Nome, Descricao),
  `UsuarioGrupoTelas` (UsGrupo_Id + Tela char(40) + P_Consultar/P_Inserir/
  P_Alterar/P_Excluir, PK composta, FK cascade), `UsuarioGrupoMembro`
  (UsGrupo_Id + UsuarioId FK->msoft.Usuarios cascade, PK composta).
- `app/usuario_grupos.php`: ug_listar/ug_get/ug_validar/ug_inserir/ug_atualizar/
  ug_excluir/ug_telas/ug_salvar_telas/ug_membros/ug_mapa_grupos/ug_definir_grupos.
- `permissoes_usuario()` em `app/auth.php` le os grupos (JOIN membro+telas,
  MAX por tela). `usuario_pode()`/`exigir_tela()` inalterados — admin ve tudo.
- Tela **Configuracoes > Grupos de Usuarios** (`/grupos-usuarios`, admin):
  mesmo layout de fluxo-caixa-grupos — form topo, lista clicavel, botao
  direito Editar/Excluir; painel inferior = matriz Tela x (Acesso/Inclusao/
  Alteracao/Excluir) do grupo + lista de membros.
- Tela **Usuarios** (`/usuarios`, admin, layout novo em 2026-10-14):
  filtro de usuario (input "contem" filtra `.us-row` via data-texto) +
  grid unico (pendentes primeiro; acoes na linha com stopPropagation:
  Liberar/Reativar/Bloquear/Gerar senha) — clique na linha -> `?usuario=<id>`
  abre embaixo filtro de grupo + checkboxes `grupos[]` (acao `grupos`,
  volta para `usuarios?usuario=<id>`). `usuario_get($id)` novo;
  `listar_usuarios()` devolve 'usuarios' unico + 'gruposDisp'/'gruposMapa'.
- ATENCAO pos-migracao: usuarios nao-admin ficam SEM nenhuma tela ate serem
  atribuidos a grupos (permissoes individuais foram descartadas).

## DRE por Ano / DRE Mensal (2026-10-20)
- Rotas `dre-ano` e `dre-mes` em Financeiro > Diretoria; `app/dre.php` +
  `views/dre.php` (um arquivo para os dois modos, `$modo` diferencia).
  Reutiliza estilos `.rel-econ-*` + bloco `.dre-*` no fim do style.css.
- Replica as abas "DRE Ano"/"DRE Mes" do Power BI (DRE_ANO_MES.pbix), que leem
  `CGGestao.dbo.Rel_Posicao_Economica` — alimentada offline pelas spBI*. Aqui
  os dados saem AO VIVO das procedures ORIGINAIS nas bases dbMGA e dbConv:
  `spMovEconomicoDetalhe` (sem @Utilizacao = SELECT * = Posicao_Economica) e
  `spMovFinLancamentosDetalhe` (@Utilizacao='L' = PosicaoFinanceira), ambas com
  @Empresa_Cod='(*)' (1 chamada por base; ~2,5min para 1 ano no total).
- Regras replicadas da view: lado economico so aceita (Empresa+Filial+Centro+
  Nucleo) existente em `Vw_Centro_Ativo`; lado financeiro so aceita
  `Assunto_Titulo='58 Administracao de Obra'` (literal — hoje nao retorna
  linhas; o assunto real e 'USU58...', cujas linhas economicas caem em
  "Nao classificado no DRE").
- Classificacao: `DRE_GR_CL` (par GO_Titulo+SubGO_Titulo -> Cod_Formato, m:n —
  '0007 Juros de Contrato' conta nos Cod 6 e 10, como no BI). `FormatoDRE`
  da ordem/rotulo; SubTotal=1 = acumulado dos niveis anteriores; Lucro Liquido
  = soma de tudo mapeado. Regra completa detalhada abaixo (validada vs BI).
- "% DRE" = percentual sobre a Receita Operacional BRUTA da coluna
  (confirmado pelo print do BI: Bruta=100%, Receita Liquida=96,35%).
- Classificacao DRE (validada vs BI no filtro CGC/01/0107/2026): par
  GO+SubGO em DRE_GR_CL -> senao Cod do GO -> senao DESPESA (RDZ='2D') cai
  no CUSTO (no BI o Custo absorve toda despesa nao classificada; Custo BI =
  total despesas - DespOp ao centavo). Demais -> "Nao classificado no DRE".
  Diferenca residual vs BI = dados ao vivo x snapshot (ex.: '0003 Retencao
  de impostos' -1.550.115,22 so existe ao vivo — lancamento pos-refresh).
- Filtros: empresas/nucleos/centros por checkbox com opcao "Todos" (vazio =
  todos); marcar empresa filtra Nucleo/Obra por data-emps (JS — aplicado
  tambem na abertura da tela) e desmarca itens que saem da lista. DRE por Ano
  aceita intervalo de anos (max 10); DRE Mensal = 1 ano + selecao de meses.
- **DRE Arquivada — REMOVIDA em 2026-11-11** (pedido do usuario, "nao serao
  mais necessarias"): rotas `dre-ano-arquivada`/`dre-mes-arquivada`, itens
  de menu e `dre_dados_arquivada()` excluidos; `$arquivada` ficou fixa em
  false so para as views nao quebrarem. Fonte que ela usava:
  `CGGestao.dbo.Rel_Posicao_Economica` (snapshot das spBI*, ~3s vs ~3min
  do vivo). Detalhes uteis se um dia voltar: Chave_Centro UPPER
  ('DBMGACGC...'); Chave_Nucleo = base+filial ('DBMGA01'); prefixo da
  base sem tamanho fixo ('DBMGA'=5, 'DBCONV'=6) — usar str_starts_with;
  sem RDZ na view, "despesa" = ClasseTipo_Titulo='Despesa operacional'.
- Empresas: 1 entrada por codigo (Vw_Empresa_Ativa), ordem alfabetica pelo
  rotulo. Renomeacao SO VISUAL dos legados: CV1->'CVC (CV1-DbMga)',
  CV2->'CVP (CV2-DbMga)', CV3->'CVJ (CV3-DbMga)' — sao empresas distintas
  das reais CVC/CVP/CVJ (bases diferentes); filtro usa o Empresa_Cod real,
  NAO unificar (pedido explicito do usuario). `dre_emp_rotulo()` = rotulo
  completo; `dre_emp_alias()` = forma curta (rotulos de centro).
  Nucleo/centro da arquivada: prefixo da base NAO tem tamanho fixo
  ('DBMGA'=5, 'DBCONV'=6) — usar str_starts_with, nunca LEFT fixo.
  Empresas sem centro ativo (CV1/CV2/CV3 — dados historicos 2020-24 em
  Posicao_Economica, excluidos pela view porque ela JOINa Vw_Centro_Ativo):
  basta SELECIONA-LAS no filtro Empresa — sem checkbox (pedido: os casos sao
  unicos, selecionar ja implica incluir). Arquivada complementa com SELECT
  direto em
  Posicao_Economica (Chave_Centro = trim(Database1)+Emp+Fil+Centro — a
  coluna nao existe na tabela; Database1 vazio conta como 'DBMGA').
  **2026-10-20: CV1/CV2/CV3 NAO existem mais nas bases vivas** — dbMGA/dbConv
  tem 0 linhas em Empresa, Centro_de_Custo e todas as tabelas de movimento
  (dados purgados; sobraram apenas no snapshot Posicao_Economica do CGGestao).
  spMovEconomicoDetalhe faz INNER JOIN Centro_de_Custo via #TAB_FILTRO_
  Extendido, entao retorna 0 para elas em qualquer periodo (testado). Logo o
  modo AO VIVO tambem cai no historico de Posicao_Economica para elas —
  `dre_posicao_historico()` compartilhado; no vivo aplica-se so as empresas
  sem-ativos selecionadas que a procedure nao cobriu (`$linhasProc`), e se
  TODAS as selecionadas sao sem-ativos as procedures nem rodam (`$rodarProc`
  = false -> resposta em <1s em vez de ~3min). ODBC (NexoGI): colunas
  char(90) de Posicao_Economica/view (GO_Titulo, SubGO_Titulo,
  ClasseTipo_Titulo) estouram o buffer do PDO_ODBC com acentos em UTF-8
  (SQLSTATE 01004) — sempre SELECTar com CONVERT(varchar(4000), col); EXEC
  de procedure nao sofre (testado). Como o Informakon gera RelEco
  de CV1 (RelEco_CV1.pdf: Total Geral 42.375,99) ficou em aberto — a base
  viva dele deve estar em outro servidor/banco inacessivel ao nosso login
  (dbCONV_INT/DbFortes negados).

## Matriz de Prioridades (2026-10-05)
- Suprimentos > Solicitacoes > Matriz de Prioridades (rota `matriz-prioridades`, permissao propria).
- Tabela `msoft.MatrizPrioridades`: `IDMatrizPrioridades` int IDENTITY PK (auto),
  `Centro_CodC` char(9) (= Empresa_Cod+Filial_Cod+Centro_Cod), `DiaSemana` char(2)
  ('01' segunda .. '07' domingo), `MailGestor` char(200), `Horario` char(5) 'HH:MM'
  (default '08:00'), `Ativado` bit default 1.
- `app/matriz_prioridades.php`: `mp_centros()` monta Centro_CodC de dbMGA+dbConv
  (Centro_de_Custo); `mp_validar`/`mp_inserir`/`mp_atualizar`/`mp_excluir`/`mp_listar`/`mp_get`.
- `views/matriz_prioridades.php`: formulario (centro = combobox datalist, dia = select,
  e-mail com hint "para mais de um e-mail, separe com ponto e virgula", input time
  Horario, checkbox Ativado)
  + grade. Primeira tela a usar as permissoes por acao: form so aparece com Inserir,
  botao Editar com Alterar, Excluir com Excluir; POST chama `exigir_tela(slug,acao)`.

## Centros de Custo — inativos (2026-10-06)
- O ERP ja tem a flag nativa: `Centro_de_Custo.Centro_Inativo` ('S' = inativo,
  'N'/NULL = ativo). Distribuicao hoje: dbMGA 227 inativos / 57 ativos,
  dbConv 15 / 46. NAO criar tabela propria de status (tentativa anterior
  `msoft.CentroCustoStatus` e a tela `centros-custo` foram descartadas).
- `mp_centros()` (Matriz de Prioridades) ja filtra `Centro_Inativo <> 'S'`
  no SQL (combo caiu de 331 para 103 ativos).
- PENDENTE (telas travadas): combos de centro em `/pedidos` e
  `/relatorio-economico` ainda listam inativos — exige 3 confirmacoes.

## Financeiro > Relatorios > Relatorio Financeiro (2026-10-06)
- Rota `relatorio-financeiro`, permissao propria; `app/relatorio_financeiro.php` +
  `views/relatorio_financeiro.php` (reutiliza os estilos `.rel-econ-*`).
- Procedure `spMovFinLancamentosDetalhe` (params nomeados) chamada 2x por
  combinacao centro x nucleo: `@Utilizacao='J'` = detalhe dos lancamentos;
  `@Utilizacao='5'` = Resumo por Agente Financeiro (Tipo/Agente/Conta/ValorOrig).
  ATENCAO: chamada posicional com 'S' na posicao errada da "varchar to int" —
  usar sempre parametros nomeados.
- Secoes pelo campo `RDZ` do detalhe: '1R' Receitas, '2D' Despesas, demais
  Outros Grupos (`SALDO='1'` = linhas que entram no SALDO). Detalhe 'J' NAO
  devolve Classe_Tipo — usar RDZ.
- Parametros iguais ao Economico (Base, Empresa obrigatoria, Periodo, Sintese,
  Grupos sem sociedade, Detalhar por Centro, Apenas Periodo, Nucleo e Centro
  com "Incluir inativos") + checkbox "Resumo por Agente Financeiro".
- Validado vs PDF Informakon (centro 0107, 09/2026+): todos os totais identicos
  ao centavo; total do resumo por agente = Total Geral.
- Linhas de movimento: o detalhe 'J' traz MovFin_Data/MovFin_Numero/
  MovFin_Historico/MovFinItem_ValorOrig por lancamento; sao exibidas embaixo de
  cada GO (classe `rel-mov`) somente quando o checkbox "Analitico (movimentos)"
  esta marcado (desmarcado por padrao, igual ao PDF RelFin_20261013.pdf que
  mostra so os totais por GO). `GO_Titulo` ja vem com o codigo embutido
  ("1202 Impostos...") — o prefixo e removido para nao duplicar na linha.
- "Detalhar por Centro" gera um bloco por centro (como as folhas do PDF); sem
  ele, o relatorio consolida todos os centros — ao comparar com o Informakon,
  somar as folhas ou marcar a opcao para bater folha a folha.
- Layout alinhado ao Informakon em 2026-10-13 (PDF RelFin_20261013.pdf,
  CGC/09-2026, todos os valores identicos ao centavo):
  - Cabecalho: `Empresa_Nome + " CNPJ: " + Filial.Filial_CGC` (filial matriz =
    menor Filial_CGC da empresa, formatado XX.XXX.XXX/XXXX-XX), titulo,
    "Impresso em" e linha de filtro `(*).99.9999` = (centros).(nucleos) —
    `(*)`/`99.9999` quando "todos" (notacao INFERIDA do PDF; com filtro
    especifico mostra os codigos).
  - Colunas: Data | No Mvto | Discriminacao | Acum. Anterior | Periodo |
    Acumulado (Data/No Mvto so preenchidas no modo Analitico).
  - SALDO (Receitas+Despesas) logo apos "Total Despesas", antes de
    "Outros Grupos"; total da secao outros = "Total Outros".
  - "Folha No N" do Informakon NAO reproduzido (HTML nao pagina).
- APROVADO pelo usuario em 2026-10-13 ("relatorio ficou perfeito") —
  comparacao visual com RelFin_20261013.pdf OK. Commit 4948ca3 + merge
  no NexoGI. Se precisar alterar, retomar a partir deste estado.

## Financeiro > Caixas e Bancos > Posicao de Contas (2026-10-09)
- Rota `posicao-contas`, permissao propria; `app/posicao_contas.php` +
  `views/posicao_contas.php` (reutiliza estilos `.rel-econ-*`). Subgrupo novo
  "Caixas e Bancos" em MODULES dentro de Financeiro.
- Replica "Posicao Agente Financeiro" do Informakon (trace
  `traces/rel_Posicao_Contas.trc`, PDF `Relatorios/Financeiro-RelatorioPosicaoContas.pdf`).
  NAO usa proc unica: e um conjunto de queries por conta.
- Contas: `AgenteFinanceiroConta` JOIN `AgenteFinanceiro`/`Empresa`, filtros
  Tipo (combo AgenteFinanceiroTipo, default 'BC'), Empresa (obrigatoria),
  Nucleo e Agente opcionais (`X = ? OR ? IS NULL`, valor nos 2 params = filtra),
  `AgeFin_SuspendeImpressao <> 'S'`, `AgeFin_ImpDataSaldoRazao <= data`.
- Por conta: `spGetSaldoDiaAnteriorCon(tipo,ag,conta,data,emp,nuc)` (OUT saldo+data)
  = Saldo Anterior; a mesma proc com `data+1` = Saldo Atual. A proc le
  `Movimento_Financeiro_SaldosCon.MovFin_SaldoConciliado` da ultima
  `MovFin_DataConciliado < data`; sem movs -> `AgeFin_ImpSaldoConciliado` da conta.
- Compatibilidade ODBC (2026-10-14, 3 confirmacoes): `pc_saldo_dia` NAO chama mais
  as procs via EXEC — o batch `DECLARE/EXEC/OUTPUT` nao funciona no PDO_ODBC do
  NexoGI (sem pdo_sqlsrv) e o relatorio vinha vazio. A funcao replica a logica
  exata das procs com SELECTs puros (gate EXISTS por MovFin_Data; TOP 1 na data
  maxima; ELSE -> saldo de implantacao da conta; no modo razao o EXISTS tambem
  filtra empresa/nucleo). Equivalencia validada no dev: 180 comparacoes
  proc-vs-SELECT, 0 divergencias. Relatorio-reportado OK: MGA/todas/BC/14-10-2026
  = 12 empresas, 33 contas.
- Quirks PDO_ODBC descobertos (NexoGI, Driver 18) — valem para TODAS as telas:
  - SQLSTATE 01004 "String data, right truncated" no fetch de colunas `char(n)`
    com acentos: o driver aloca buffer de n bytes mas converte para UTF-8
    (acento=2 bytes) e o padding do char enche ate n — estoura. Solucao nas
    queries: `CONVERT(varchar(4000), col) AS col` nas colunas char de texto.
    Nenhum atributo PDO resolve (testados ATTR_MAX_COLUMN_LEN, STRINGIFY_FETCHES,
    EMULATE_PREPARES, CURSOR_*).
  - SQLSTATE 22018 "Invalid character value for cast specification" com params
    NULL misturados a nao-nulos no padrao `(col = ? OR ? IS NULL)` — todos-null
    funciona, misto falha. Solucao: montar `AND col = ?` condicionalmente em PHP
    (helper `pc_filtro()`), nunca passar param NULL pra filtro.
  - Batch `DECLARE/EXEC ... OUTPUT` nao devolve resultado. Usar SELECTs puros.
  - SQLSTATE 22001/8152 na ESCRITA e mojibake silencioso: o driver entrega
    os bytes UTF-8 do statement/parametro ao servidor como Latin1 — 'Não'
    chega 'NÃ£o' (4 chars: estoura char(3); em colunas maiores grava
    errado). Bytes CP1252 crus tambem nao servem (invalidos em UTF-8,
    quebram o statement). Solucao (2026-10-29, commit 73af433): textos
    acentuados viram expressao `CHAR()/NCHAR()` montada no proprio SQL
    Server — `db_sql_literal()` em app/db.php; query()/execute() ja trocam
    PARAMS nao-ASCII automaticamente (db_odbc_params); para literais no
    TEXTO do SQL, usar db_sql_literal() (ex.: FCS_EXIBIR_NAO) ou ap_sql().
    Antes disso, qualquer gravacao com acento feita no servidor corrompia
    o dado ('Previsão' -> 'PrevisÃ£o').
  - `DB_FORCE_ODBC=1` (env) forca o caminho ODBC no dev para testar essas
    situacoes sem mexer no servidor.
  - Telas ja corrigidas: Posicao de Contas (10af8a9), Relatorio Economico e
    Relatorio Financeiro (CONVERT nos selects de Centro/Nucleo/Empresa/cabecalho;
    os EXEC das procs funcionam normal no ODBC — 2026-10-14, 3 confirmacoes) e
    Indicador Pedidos no Prazo (CONVERT em Centro_Nome/Cre_RazSoc — RTRIM nao
    bastava pois o tamanho declarado segue grande).
    ATENCAO: outras telas com selects de colunas char do ERP (pedidos etc.)
    podem ter o mesmo problema no servidor.
  - Fix definitivo do servidor: instalar pdo_sqlsrv (igual dev — PECL 5.13.3) —
    conexao() ja prefere sqlsrv automaticamente quando a extensao existe.
- Debitos/Creditos = movs `MovFin_DataConciliado = data` (`Cancelado='N'`,
  `Conciliado='C'`). ATENCAO: no trace o param aparece como datetime2 com fracao
  ('2026-10-06 00:00:00.195...'), mas a semantica e a data pura — o literal com
  fracao da erro de conversao se usado direto.
- Valor Aplicado = soma por conta do SaldoAplicado de `Aplicacao_Financeira`
  (subselects `AplMov_Data <= data`, `MovFinTipo_Cod IN (01..07,09,12,13,16)`,
  DC='D' menos DC='C').
- Ultima Conc = `MAX(dbo.MaiorData(MovFin_DataConciliado, MovFin_DataConciliaAte))`
  sem filtro de data (pode ser posterior a data do relatorio).
- Disponivel = Saldo Atual + Limite (`AgeFin_LimitedeCredito`) + Valor Aplicado.
- Colunas: Conta | Agencia | Saldo Anterior D/C | Debitos | Creditos |
  Saldo Atual D/C | Limite Credito | Valor Aplicado | Disponivel D/C | Ultima Conc.
  D/C = 'C' >= 0, 'D' < 0 (valor absoluto). Totais por agente, por empresa
  ("Total: CGC") e "Total Geral". Header: Empresa / Nucleo / titulo
  "Posicao Agente Financeiro - VALORES CONCILIADOS em <data>" / Impresso em.
- Checkbox "Movimentos Conciliados" desmarcado = modo razao (confirmado pelo
  trace `rel_Posicao_Contas_NaoConciliados.trc`): `spGetSaldoDiaAnterior`
  (saldo `MovFin_SaldoRazao` em `Movimento_Financeiro_Saldos`, por
  `MovFin_Data`), CR/DE do dia por `MovFin_Data` SEM filtro de conciliacao;
  "Ultima Conc" continua = ultima conciliacao (a query nao muda).
- Validado 09/10/2026: CGC/BC/06-10-2026 conciliados — 15 contas, todos os
  valores identicos ao PDF ao centavo; CONV/CVP funciona (empresas distintas
  por base). O `update ... set X=X` do trace e no-op, nao reproduzido.
- Multi-empresa (2026-10-13): filtro Empresa virou radio Todas/Selecionadas
  com checkboxes (padrao dos boxes Centro/Nucleo; vazio = todas). Combo
  Agente lista agentes do tipo na base inteira (sem depender da empresa).
  `posicao_contas_dados` recebe `empresas` (array; [] = todas) e devolve
  `blocos` por empresa + `tot` geral; queries por conta usam o Empresa_Cod
  da propria conta. Layout "Relatorio de Multiplas empresas" (PDF
  Posiçãodecontas_todas.pdf): UMA tabela continua, linha
  `Empresa: COD - Nome` (`.rel-emp`, azul mais escuro) como secao antes dos
  grupos de agente, "Total: COD" por empresa e "Total Geral" na ultima
  linha — SEM quebra de pagina por empresa (confirmado pelo usuario).
  Com 1 empresa so, mantem o layout anterior (cabecalho "Empresa: nome",
  sem linha de empresa). Titulo sempre com sufixo: "- VALORES CONCILIADOS"
  ou "- VALORES DO RAZAO". Revalidado: CVC/CONV/BC/09-10-2026 =
  107.884,40 (igual ao PDF Posiçãodecontas.pdf).

## Financeiro > Fluxo de Caixa > Grupos de Centros (2026-10-13)
- Rota `fluxo-caixa-grupos`, permissao propria; `app/fluxo_caixa.php` +
  `views/fluxo_caixa_grupos.php`. Subgrupo novo "Fluxo de Caixa" em MODULES
  dentro de Financeiro. Padrao da Matriz de Prioridades (CRUD + permissoes
  por acao: inserir/alterar/excluir).
- Tabelas `msoft.FluxoCaixa_Grupo` (FCGrupo_Id int IDENTITY PK,
  FCGrupo_Nome char(60) NOT NULL, FCGrupo_Descricao char(100) NULL) e
  `msoft.FluxoCaixa_Centros` (FCGrupo_Id + Centro_CodC char(9), PK
  composta, FK ON DELETE CASCADE). Script: `scripts/migrar_fluxo_caixa.php`
  (ja rodado 2026-10-13).
- Centro_CodC = Empresa+Filial+Centro (9 chars). NESTA tela a lista usa
  `fc_centros()` (2026-10-14): centros ATIVOS e INATIVOS de dbMGA+dbConv
  (331 no total; inativos marcados "(inativo)" no rotulo). `mp_centros()`
  segue so com ativos (usada pela Matriz de Prioridades).
- Fluxo (layout v3, 2026-10-13): topo = form novo/editar grupo; meio =
  lista de grupos (linha `.fc-grupo-row` clicavel, selecionada = `.fc-sel`);
  rodape = painel "Centros do grupo": combobox CUSTOMIZADO (input +
  `.fc-combo-lista`, busca contem via JS em `data-texto`) para ADICIONAR
  centro (acao `incluir_centro`) + tabela dos centros do grupo com botao
  Remover por linha (acao `excluir_centro`) — sem "salvar" em lote.
  Clique na linha -> `?centros=<id>` (so com perm alterar). Botao DIREITO
  na linha abre menu de contexto `.fc-menu` com Editar (-> `?editar=<id>`,
  form do topo vira edicao) e Excluir (form oculto `#fcFormExcluir` +
  confirm). `fc_codc` normaliza "CODC - Nome" e valida contra fc_centros().
- REGRA IMPLEMENTADA (2026-10-14): centro nao se repete ENTRE grupos.
  `fc_centros_em_grupos()` = mapa Centro_CodC => grupo ocupante;
  `fc_incluir_centro` rejeita com InvalidArgumentException ("ja pertence
  ao grupo X" / "ja esta neste grupo"). Na combobox, os ocupados aparecem
  em CINZA (`.fc-ocupado`, cursor not-allowed, nao clicaveis) com tooltip
  `title` indicando o grupo + selo "grupo: NOME" a direita do item.
- Relatorio (2026-10-14): rota `fluxo-caixa-grupos/relatorio` (mesmo slug
  de permissao) + `views/fluxo_caixa_relatorio.php` — listagem
  "Agrupamento de Centros de Custo por Grupo": linha `.rel-secao` por
  grupo (ID - Nome — Descricao (qtde)), centros abaixo, total de
  grupos/centros no fim; botao "Visualizar / Imprimir listagem" ao lado
  de "Grupos cadastrados"; Imprimir = window.print() (.filtros some).
  `fc_relatorio()` monta grupos => ['centros'=>[{codc,rotulo}]].
- Multi-selecao (2026-10-14): itens livres da combobox tem checkbox
  `centros[]`; clicar no item alterna a marca e a lista fica aberta;
  contador "(N selecionados)" no label; botao "Adicionar selecionados"
  envia o lote (+ campo digitado) para `fc_incluir_centros()`, que pula
  ocupados/duplicados e devolve ['ok','erros'] para o aviso.
  Protecao NO BANCO: `CONSTRAINT UQ_FluxoCaixa_Centros_Centro UNIQUE
  (Centro_CodC)` em msoft.FluxoCaixa_Centros (migracao idempotente em
  `scripts/migrar_fluxo_caixa.php`, ja aplicada) — rodar a migracao no
  servidor NexoGI ao subir esta versao.

## Financeiro > Fluxo de Caixa > Fluxo de Caixa (2026-10-14)
- Rota `fluxo-caixa`, permissao propria; `app/fluxo_caixa_saldos.php` +
  `views/fluxo_caixa.php` (NAO confundir com `fluxo_caixa.php` = Grupos de
  Centros, tela travada). Item novo no subgrupo "Fluxo de Caixa" do menu.
- Tabela `msoft.GruposSaldos`: `FCGrupo_Id` int PK/FK->FluxoCaixa_Grupo
  (ON DELETE CASCADE), `UltimaAtualizacao` datetime NULL, `SaldoGrupo`
  numeric(14,2) NULL. Script: `scripts/migrar_grupos_saldos.php`
  (rodar no NexoGI ao subir; renomeia SaldoCentro->SaldoGrupo se a versao
  anterior ja existir).
- Listagem: checkbox por grupo + checkbox "selecionar todos" no titulo
  (JS com indeterminate), nome do grupo com tooltip `.fcs-tip` listando os
  centros (fc_centros + FluxoCaixa_Centros), qtde de centros, Saldo do
  Grupo e Ultima Atualizacao (LEFT JOIN GruposSaldos — NULL mostra "-").
- Botao "Atualizar" (perm `alterar`) + campos De/a (data_ini/data_fim,
  obrigatorios, ini<=fim) sob o rotulo "Periodo". JS: periodo >30 dias ->
  confirm("O Período selecionado é muito grande..."); depois alert()
  "Os cálculos irão iniciar. Não feche esta tela." e UM fetch por grupo (`ajax=1` + `grupo` -> JSON `{ok,erro}`), com barra
  de progresso fixa no rodape (`.fcs-progresso`/`.fcs-fill`, texto
  "Calculando: NOME i/N" dentro da barra + spinner `.fcs-spin` abaixo) e,
  ao fim, alert() listando os grupos atualizados, as falhas e o tempo
  total — depois recarrega a lista. Sem JS cai no POST unico de
  `grupos[]` que recalcula em lote.
- Impressao (2026-10-14): segunda coluna de checkbox `imprimir[]` ao lado
  da de atualizar (header select-all proprio). Ao concluir o calculo, os
  relatorios financeiros dos grupos marcados sao impressos: JS grava a URL
  em sessionStorage, recarrega e abre `/fluxo-caixa/imprimir` num iframe
  oculto que dispara `contentWindow.print()` (evita bloqueio de popup).
  Marcando SO impressao (sem atualizar), imprime direto sem calcular.
  Rota `fluxo-caixa/imprimir` (GET grupos=csv+data_ini+data_fim) renderiza
  `views/fluxo_caixa_impressao.php` (pagina propria, link style.css,
  layout replica o bloco do Relatorio Financeiro — view travada nao
  alterada; auto window.print() apenas em janela top, com botao Imprimir).
  `fcs_relatorio_impressao()` monta um relatorio por (base,empresa) dos
  centros de cada grupo via `relatorio_financeiro_dados()` e inclui a
  lista de centros do grupo sob o titulo;
  `fcs_alvos_grupo()`/`fcs_opcoes_relatorio()` compartilhados com o
  calculo de saldo.
  `fcs_saldo_grupo()` roda `relatorio_financeiro_dados()` por
  (base, empresa) dos centros do grupo (CodC = Empresa3+Filial2+Centro4;
  `fcs_codcs_base()` decide dbMGA/dbConv — CVC/CVJ/CVP existem NAS DUAS e
  somam nos dois lados) com filtros fixos: apenas_periodo, secoes
  receitas+despesas+outros, resumo_agente. SaldoGrupo = soma de `per` das
  secoes receitas+despesas (a linha SALDO do relatorio); UltimaAtualizacao
  = GETDATE() da gravacao. `set_time_limit(600)` — a proc leva ~7s/centro.
- `fcs_listar()`, `fcs_centros_por_grupo()` (tooltip), `fcs_codcs_base()`,
  `fcs_saldo_grupo()`, `fcs_atualizar_saldos()` (UPSERT via SELECT
  EXISTS + UPDATE/INSERT).
- Valor Avulso (2026-10-15, 3 confirmacoes p/ telas travadas): tabela
  `msoft.GrupoCentro_Avulso` (`Avulso_Id` int IDENTITY PK + `FCGrupo_Id`
  FK->FluxoCaixa_Grupo cascade + `Avulso_Descricao` char(60) NOT NULL —
  nome do item, pedido na inclusao; VARIOS por grupo + `Avulso_Valor`
  numeric(14,2) NULL — valor PERSISTIDO, gravado no submit do Atualizar
  por `fcs_salvar_avulsos()`; digitado prevalece, senao usa o gravado;
  avulso sem nenhum dos dois faz `fcs_saldo_grupo()` falhar o grupo).
  Script: `scripts/migrar_grupo_centro_avulso.php` (rodar no NexoGI ao
  subir; idempotente — adiciona as colunas em tabela ja existente).
  `fc_avulso_rotulo()` = nome ou "Valor Avulso #id" (fallback).
  O valor e SOMADO ao SaldoGrupo. Em Grupos de Centros, botao "Incluir
  Valor Avulso" no painel de centros (acao `incluir_avulso`); itens
  aparecem na lista como "Valor Avulso #id" (`fc_avulsos_do_grupo`/
  `fc_incluir_avulso`/`fc_excluir_avulso`, remocao com `avulso_id`).
  Na listagem `/fluxo-caixa`: linha do grupo com avulso sem valor fica
  VERMELHA (`.fcs-pend`) ate todos os valores gravados; inputs vem
  preenchidos com o valor salvo; coluna "Avulso" com botao `Avulso (N)`
  que abre `.fcs-av-row` com input por avulso (`avulso[grupo][avulso_id]`,
  normalizado por `fcs_valor` — aceita "1.234,56" e "1234.56").
  Na impressao, `av=aid:valor,...` na URL prevalece sobre o gravado;
  itens constam na linha de centros e um resumo no fim do bloco do grupo
  mostra Total dos relatorios + cada avulso + Saldo do Grupo.
- Ordenacao (2026-10-15): tabela `msoft.FluxoCaixa_GrupoOrdem`
  (FCGrupo_Id PK/FK cascade, Ordem int, semeada alfabetica em passos de
  10). Script: `scripts/migrar_grupo_ordem.php`. Reordenacao por
  ARRASTAR E SOLTAR (2026-10-15): grip `.fcs-grip` na 1a coluna habilita
  `draggable` na `tr[data-gid]`; no drop o JS move a linha (+ sua
  `.fcs-av-row`) no DOM e POSTa `acao=reordenar` + `ordem[]` com todos
  os ids na nova sequencia — `fcs_reordenar()` renumera em passos de
  10 e grupos ausentes na lista vao para o fim (nunca se perde grupo).
  `fcs_mover()`/`acao=mover` continuam existindo (fallback). Grupo
  novo cai no fim. A ordem vale para listagem, impressao, tela
  Grupos (`fc_listar`, 2026-10-16) e relatorio de agrupamento.
- Saldo via relatorio (2026-10-15): `fcs_saldo_relatorio($dados)` le a
  linha SALDO de um retorno de `relatorio_financeiro_dados()` (mesma
  formula da view travada: Receitas+Despesas, coluna Acum.Anterior+Periodo).
  **Redefinicao 2026-11-10, instruida por Julio e Natalia: SALDO = so
  Receitas+Despesas** — Recursos em Sociedade e Outros Grupos ficam fora
  (antes a funcao somava as 4 secoes) —
  usada pelo calculo do grupo e pela impressao (`$rel['saldo']`,
  sempre impresso como "Saldo do Grupo" no fim do bloco). A divergencia
  reportada em Lavras era de PERIODO/comparacao, nao de formula:
  09/2026 calculado −1.952.870,99 (0107: −1.200.606,71 + 0116:
  −752.264,28), gravado −1.218.975,67 era de outro periodo.

## Engenharia > Previsoes > Medicoes (2026-10-15)
- Rota `medicoes`, permissao propria; `app/medicoes.php` +
  `views/medicoes.php`. Submenu novo "Previsoes" em MODULES dentro de
  Engenharia (1a tela do grupo).
- Tabelas (script `scripts/migrar_previsao_medicoes.php`, idempotente —
  rodar no NexoGI ao subir):
  `msoft.PrevisaoMedicaoCentro` (PMedC_Id identity PK, Centro_CodC
  char(9) UNIQUE, CriadoEm) e `msoft.PrevisaoMedicao` (PMed_Id PK,
  PMedC_Id FK cascade, Med_Descricao varchar(120), Med_Valor
  numeric(14,2), Med_EmissaoNF date NULL — opcional, Med_Previsao date
  NOT NULL, CriadoEm).
- Tela: datalist inclui centro na previsao (centros = `mp_centros()`,
  so ativos; ja incluidos saem do combo); lista de centros com
  QtdeMedicoes + TotalLiquido (SUM) ao lado; clique na linha abre o
  painel de medicoes do centro (`?centro=<PMedC_Id>`) com form
  (descricao, valor, emissao opcional, previsao obrigatoria) e tabela
  com linha de Total. Remover centro exclui as medicoes em cascade.
- `med_valor()` aceita "1.234,56"/"1234.56"/negativo; `med_data()`
  valida YYYY-MM-DD; `med_codc()` extrai os 9 chars iniciais.

## Financeiro > Contas a Pagar > Relatorio de Contas a Pagar (2026-10-15)
- Rota `contas-pagar`, permissao propria; `app/contas_pagar.php` +
  `views/contas_pagar.php`. Subgrupo novo "Contas a Pagar" em MODULES.
- Replica o relatorio do Informakon (trace `traces/Rel_contasapagarEdeEP.trc`,
  PDF `Relatorios/RelContasAPagarEDeEP.pdf`): query direta sobre
  Titulos_a_Pagar + Documento_de_Entrada + Credor + Centro_de_Custo +
  Nucleo_de_Negocio + AgenteFinanceiro na base ERP — conexao DIRETA na base
  via `banco_da_base($base)` ('MGA'|'CONV' -> DB_ERP_*), tabelas SEM prefixo
  (convencao dos demais relatorios).
- Bloco do periodo = OR das datas marcadas (Vencimento=DataVencimentoFluxo,
  Data Agenda=DataAgendaFin, Data autorizacao=Instrucao_Data), cada ramo com
  sua condicao de situacao (A, ou L paga depois de hoje com doc>emissao);
  "Atrasadas" (vencFluxo < ini) e "Pendente" (Pag_Pendente='S') sao ramos
  extras do mesmo OR. Exclui titulos com pagamento ja conciliado
  (NOT EXISTS MovFin_Conciliado='C').
- Valor = Valor + Encargos + Multa + Acrescimos - Descontos - DescAdiantamento
  (coluna "Valor" do PDF = valor liquido; "Principal" = TitaPag_Valor).
- Parcela impressa = Par + ('/'+SPar se houver) + '/' + nParc (nParc =
  count de titulos do mesmo Ent_Numero). PDF corta em ~8 chars ("001/002/").
- Atraso = DATEDIFF(TitaPag_DataVencimentoOrig, hoje); exibido so quando >0.
- Agrupamentos (const CP_AGRUP): agenda/vencimento = so ORDENAM (1 grupo
  sem rotulo — subtotal por dia sai so dos checkboxes Totaliza, baldes
  cp_balde dia<quinzena<mes); demais quebram em grupos com "Total <grupo>".
  credor_val ordena grupos pelo total (TotCredor do trace, calculado em PHP).
- ATENCAO: `foreach ($grupos as &$g)` em cp_agrupar precisa do `unset($g)`
  depois — sem ele o foreach seguinte corrompe o ultimo grupo (bug
  encontrado: linhas duplicadas na soma).
- Combos: credores limitados a quem tem Titulos_a_Pagar (EXISTS) — ainda
  ~20k na MGA; especies de Especie_de_Titulos_Apagar (coluna EspTit_Titulo,
  NAO EspTit_Descricao); Especie_de_Titulo/EntDocTipo NAO existem como tabelas.
- Validado vs PDF: CCJ + centro CCJ010001 + 01/10/2026..31/12/2050 + EP+ED =
  547 linhas, totais identicos nas 7 colunas (liq 11.345.474,30; principal
  11.756.979,97; descontos 411.009,90; D.Adiantam 495,77). Sem filtro de
  centro a CCJ da 12.555.977,17 — o PDF foi gerado com o centro filtrado.
- Filtros testados: EP/ED apenas/inclusao/exclusao, especie, tipo doc,
  credor, classificacao (Ent_Natureza LIKE), autorizadas/nao, atrasadas,
  pendente, nucleo/grupo de nucleo. Opcao "Inclui Corretagens" existe no
  original e esta desabilitada (nao implementada).

## Financeiro > Contas a Pagar > Agenda de Pagamentos (2026-10-16)
- Rota `agenda-pagamentos`, permissao propria; `app/agenda_pagamentos.php` +
  `views/agenda_pagamentos.php` (estilos `.ap-*` no fim do style.css).
- Replica o grid do Informakon (trace `traces/Agenda de Pagamentos.trc`)
  chamando a proc ORIGINAL `dbo.sp_ParcelasAgendaPagto` (36 params nomeados,
  ~3000 linhas) direto na base ERP — NAO foi portada para CGGestao.
- **Read-only garantido**: a proc so escreve em tabelas permanentes
  (`Parametros_Temporarios_Empresa`/`_Classificacao`) quando
  `@ParamTemp_ChaveEmpresa`/`@ParamTemp_ChaveClassificacao` vem preenchidas
  (o Informakon insere a selecao de empresas la). Passamos as duas VAZIAS:
  todo o resto e `#tabela` em tempdb. Execucao prefixada com
  `SET NOCOUNT ON` (senao o primeiro resultset vem vazio e o PDO falha com
  "active result contains no fields"). Nenhum dado/schema de dbMGA/dbConv
  e alterado; nenhuma migration necessaria.
- `@Empresa_Cod` aceita UM codigo (INSERT direto em #TMP_Empresa; '(*)'
  e curinga). Para multipla selecao passamos '' (todas) e filtramos
  `Empresa_Cod` em PHP (strtoupper — existe 'cgc' minusculo). Mesma
  tecnica para Centro (`Centro_CodC` vem pontilhado "CGC.01.0107" —
  compara so alfanumericos) e Especie (`EspTit_Cod`).
- ATENCAO `@NaoAutorizado`: 'S' EXCLUI os titulos autorizados
  (a proc faz `Instrucao_Cod <> 'AP'`) — equivale a "somente nao
  autorizadas". O checkbox do Informakon vem DESMARCADO (='N', mostra
  tudo); na nossa tela tambem desmarcado ("Apenas nao autorizadas").
  Com 'S' somem os ~180 titulos AP e a barra Autorizadas zera.
- Params do filtro mapeados: DataIni/DataFin = periodo da agenda,
  DataRef = hoje (base do DiasemAtraso/vencidas), IncAtrasadas/IncPendentes,
  Inclui_EntTipo_ED/EP/CV, NaoAutorizado, Cre_Cod (datalist credor ->
  codigo antes do " - "), Nucleo_Cod, EntDoc_Numero (a proc faz LIKE —
  envolver com %), Ficha_Numero, ValorMin/ValorMax (so quando "Restringir"
  marcado). ADI_FORN_* = 'S'/'S', ConsultaAssuntoOrcamentario='N',
  demais NULL/'N'.
- Ordem (radio): vencimento/agenda/credor_valor/credor_nota/valor(faixa)/
  centro/usuario/numero — ordenacao em PHP (`ap_ordernar`). "Agrupar por"
  Tipo de Pagamento (TitaPag_PagDocTipo) / Modalidade (pge_Modalidade)
  vira chave de grupo prefixada na ordenacao, com subtotal por grupo.
- Grid = as 42 colunas do Informakon (planilha `agenda de pagamentos.xlsx`):
  Vencimento|Credor|Documento|Par|Valor(liquido)|Agenda|Esp|NE
  (TitaPag_NumeroNegociacoes)|Pagto Tipo Doc|i(CountAutorizacoes)|
  Nº Aut(Instrucao_Cod->badge AP)|Ad|PreDatado|Obs(TitaPag_Obs)|Obs Doc
  (Ent_Observacao)|Ficha|Empresa|Nome Empresa|Cod Centro(Centro_CodC)|
  Centro|Natureza|Atraso|VenctoOrig|#Neg|Filial|#(repete)|EntTipo|
  Aut.Pagto(Usuario_Instrucao)|Data Aut.Pagto|Aut.Pedido|Aut.Doc
  (DocDig_Numero)|Id.Boleto(DadosPg_NumeroIdentificacao)|ContaPrincipal|
  Tipo Doc|Imovel|CartaoCredito|Data_PK|Ent_Numero_PK|Audit_Insert_*/
  Audit_* (4). Linha vencida em vermelho; clique abre detalhe (título,
  valores, instrucao, banco credor). Colunas i/Nº Aut: confirmadas por
  dados reais (linhas AP tem CountAutorizacoes>0).
- **Colunas reordenaveis + barra horizontal no rodape** (2026-10-16):
  `AP_COLS` (chave=>rotulo, 42) em agenda_pagamentos.php e `ap_celula()`
  renderizam por chave — o grid e dirigido por `$cols`. Cabecalhos sao
  draggable; JS move o td correspondente em toda linha com 42 celulas
  (linhas de total tambem emitem 42 tds por isso). Ordem salva por
  usuario via POST ajax `agenda-pagamentos/col-order` em
  `msoft.UsuarioPreferencia` (Chave='agenda-pagamentos.col_order', CSV);
  `ap_col_order()` faz merge com chaves novas no fim. Mesma tabela guarda
  `agenda-pagamentos.ordem` (radio de ordenacao). Rodape fixo
  `.ap-rodape` = `.ap-hscroll` (espelha scroll do grid) + `.ap-status`.
  ATENCAO: `layout_app.php` envelopa TODA `table.tabela` numa div
  `.tabela-responsiva` (overflow-x:auto) em runtime — quem rola e ela,
  NAO o `.ap-grid-wrap`. O JS resolve o scroller via
  `tabela.closest('.tabela-responsiva')` e so inicializa no
  DOMContentLoaded (o envelopamento acontece depois do script da view).
  `.ap-tab` usa `width:max-content` (senao `width:100%` da `.tabela`
  prende a caixa da tabela no container e nao ha overflow real).
  Migracao: `scripts/migrar_usuario_preferencias.php`
  (rodar no NexoGI no deploy).
- Barra de status (rodape fixo): Pendentes/PreDatados/Autorizadas(AP)/
  Total(AP+PD+A)/Vencidas/Total Geral — soma de TitaPag_ValorLiquido.
  No periodo futuro tipico tudo 0, igual ao Informakon (screenshot).
- Totalizadores Dia/Quinzena/Mes = baldes sobre a data da agenda
  (ap_balde), iguais aos do relatorio de contas a pagar.
- Barra tambem totaliza EP/ED/Outros por EntDocTipo_Cod (pedido do usuario).
- Testado: MGA 1693 linhas (14,36 mi; Autorizadas 916.019,96 ~ Informakon
  916.013,98) e CONV 868 (7,7 mi) no periodo 20/10/2026-20/01/2027;
  filtros empresa/centro/especie/nucleo/credor/docnum/faixa/
  atrasadas+pendentes OK; ~1,3s por chamada.

## Financeiro > Prestacao de Servico > Relatorio de Faturamento (2026-10-16)
- Rota `faturamento`, permissao propria; `app/faturamento.php` +
  `views/faturamento.php` (reusa estilos `.rel-econ-*`/`.cp-*` + `.fat-*`).
  Subgrupo novo "Prestação de Serviço" em MODULES dentro de Financeiro.
- Replica o relatorio do Informakon (trace `traces/relatorio de faturamento.trc`,
  PDF `Relatorios/Relatorio de Faturamento.pdf`): query direta em
  `Faturamento` + `Centro_de_Custo` + `Cliente` com pares `= ? OR ? IS NULL`.
  Read-only, sem proc, sem tabela em CGGestao.
- Filtros: empresa, periodo (Fat_Data), centro (datalist CodC -> Filial+Centro),
  cliente (datalist Cli_Cod 4-5 chars, sem padding), nucleo + botoes
  REIDI/TODOS (`Sped_REIDI` 'S'/todos), empreendimento (resolve para o
  Centro_Cod do `Empreendimento` — so existe na dbConv; MGA tem a tabela vazia),
  especie (distinct Fat_Esp menos 'P'), tipo doc (distinct Fat_Tipo),
  Observacoes (linha extra com Fat_Obs), Imprimir (auto window.print),
  ordenar Data/Numero (ORDER BY final Fat_Data vs Fat_Numero).
- Agrupamento do PDF: nivel 1 `Sped_REIDI` ('S'->REIDI, demais->NORMAL),
  nivel 2 Centro_CodC+Cli_Cod (cabecalho "CodC - Centro_Nome | Cliente: ...").
  Totais: "Total <CodC>", "Total <NORMAL|REIDI>", "Total Período" — 12 colunas
  numericas (RF_COLS).
- Colunas (15): Data Fatura|Tipo|Nº Fatura (=Fat_CentroNumero, NAO Fat_Numero!)|
  Valor Fatura|Valor Reajuste|INSS|ISS|IRPJ|PIS|COFINS|CSLL|Retencao(=Fat_Retencao)|
  aClassificar(=Fat_ValorRp)|Desc.Adiant(=Fat_DescAdi)|Vr.Liquido.
- `rf_liquido` = Fatura + Reajuste - INSS-ISS-IRPJ-PIS-COFINS-CSSL-Retencao-Rp-DescAdi.
- Cabecalho: Empresa_Nome + " CNPJ: " + Filial_CGC da matriz (menor Filial_CGC,
  fmt_cnpj) — igual RelFin. "Folha No 1" fixo.
- Validado vs PDF (CGC 01/10-31/12/2026): 5 linhas, totais identicos
  (5.931.204,20; ISS 152.841,08; IRPJ 30.886,21; Vr.Liquido 5.747.476,91).
- Faturamento so tem dados na dbMGA (2.240 linhas); dbConv.Faturamento vazia
  (retorna 0 linhas legitimo).

## TELAS TRAVADAS (NAO ALTERAR)
O usuario travou estas telas. **Nao fazer nenhuma alteracao nelas.** Se o usuario pedir para
alterar alguma, **pedir confirmacao 3 vezes** (em 3 mensagens separadas) antes de mexer.
0. **Indice de Pedidos Autorizados solicitados no prazo** (TRAVADA em 2026-10-02) — rota
   `indicador-pedidos-prazo` e `indicador-pedidos-prazo/pedidos`, `app/indicadores.php`,
   `views/indicador_pedidos_prazo.php`, `views/indicador_pedidos_prazo_lista.php`
   e os estilos do indicador em `style.css`
1. **Autorizacao de Pedidos** (agora "Pedidos") — rotas `pedidos`, `pedidos/detalhe` e `pedidos/imprimir`
   em `public/index.php`, `app/pedidos.php` (`pedidos_query`, `dados_tela_pedidos`, `pedido_detalhe`),
   `views/pedidos.php`, `views/pedido_detalhe.php`, estilos em `style.css`
2. **Relacao de Pedidos** (botao "Imprimir Relação") — `imprimirSelecionados`/`imprimirLista` no `<script>` de `views/pedidos.php`
3. **Resumo / Indicador** (painel + botao "Imprimir resumo") — `atualizarResumo`, `imprimirResumo`,
   `gerarGraficoSVG`, `gerarGraficoComLegenda` no `<script>` de `views/pedidos.php`
4. **Impressao de Pedidos** (botao "Imprimir pedidos", so os marcados) — rota `pedidos/imprimir`,
   `app/pedido_impressao.php`, `views/pedido_impressao.php`, `imprimirTodos` em `views/pedidos.php`
5. **Relatorio Economico** (Financeiro > Relatorios, TRAVADO em 2026-10-05) — rota
   `relatorio-economico` em `public/index.php`, `app/relatorio_economico.php`
   (chamada da `spMovEconomicoDetalhe` + agregacao Classe/Assunto/GO + regra de secoes
   com excecao da classe 44 em Outros Grupos), `views/relatorio_economico.php`
   (tela de parametros + relatorio + tela de carregamento), entrada de menu de 3 niveis
   em `app/modules.php` e renderizacao aninhada em `views/layout_app.php`,
   `views/menu.php` e `app/usuarios.php`, estilos `.rel-econ-*` em `style.css`.
6. **Relatorio Financeiro** (Financeiro > Relatorios, TRAVADO em 2026-10-14) — rota
   `relatorio-financeiro` em `public/index.php`, `app/relatorio_financeiro.php`
   (spMovFinLancamentosDetalhe + secoes RDZ + Resumo por Agente),
   `views/relatorio_financeiro.php`
7. **Posicao de Contas** (Financeiro > Caixas e Bancos, TRAVADO em 2026-10-14) —
   rota `posicao-contas` em `public/index.php`, `app/posicao_contas.php`,
   `views/posicao_contas.php`
8. **Grupos de Centros** (Financeiro > Fluxo de Caixa, TRAVADO em 2026-10-14) —
   rotas `fluxo-caixa-grupos` e `fluxo-caixa-grupos/relatorio` em
   `public/index.php`, `app/fluxo_caixa.php`, `views/fluxo_caixa_grupos.php`,
   `views/fluxo_caixa_relatorio.php`, `scripts/migrar_fluxo_caixa.php`,
   estilos `.fc-*`/`.fc-combo-*` em `style.css`. ATENCAO: a constraint
   UQ_FluxoCaixa_Centros_Centro e a regra "centro nao se repete entre
   grupos" fazem parte do comportamento travado.
9. **Usuarios** (Configuracoes, admin, TRAVADO em 2026-10-14) — rota `usuarios`
   e `usuarios/<id>/(liberar|bloquear|gerar-senha|grupos)` em `public/index.php`,
   `app/usuarios.php`, `views/usuarios.php`, estilo `.us-row` em `style.css`
10. **Grupos de Usuarios** (Configuracoes, admin, TRAVADO em 2026-10-14) — rota
    `grupos-usuarios` em `public/index.php`, `app/usuario_grupos.php`,
    `views/grupos_usuarios.php`, `scripts/migrar_grupos_usuarios.php`,
    modelo de permissao por grupo (UsuarioGrupo/Telas/Membro + uniao em
    `permissoes_usuario()` em `app/auth.php`)

Notas do porte (fidelidade ao Python):
- O `<script>` de `views/pedidos.php` e o `<style>` de `views/pedido_impressao.php` sao copias identicas do Python
- Totais/IPI de cada item calculados em decimal no SQL Server (ROUND meio-para-cima) e somados em centavos
  inteiros (`centavos()`), igual ao Decimal/ROUND_HALF_UP do Python
- `quebrar_texto()` reproduz `textwrap.wrap` do Python 3.12+ (inclusive quebra em hifen)
- `pedidos_da_url()` le os `p=` repetidos da query string ($_GET guardaria so o ultimo)
- Validado em 2026-09-30 com `H:\Meu Drive\Msoft\msoft-setup\comparar_python_php.py` e `comparar_impressao_lote.py`:
  grid (6 filtros), combobox, itens JSON (18 pedidos), impressao de 600 pedidos / 608 folhas — tudo identico

Alteracao autorizada (3 confirmacoes em 2026-09-30): ao abrir `/pedidos` sem parametros na URL,
`data_ini` recebe hoje − 30 dias (grid abre com os ultimos 30 dias). Enviar o formulario com a
data vazia lista todos os pedidos. Implementado no case `pedidos` de `public/index.php`.

Alteracao autorizada (3 confirmacoes em 2026-10-02): tela `/pedidos` passa a se chamar "Pedidos";
Centro e Fornecedor viraram comboboxes digitaveis (`input` + `datalist`) limitados aos valores
presentes no resultado do periodo; novo filtro `situacao` (''=todos, 'aut'=Instrucao_Data NOT NULL,
'naut'=NULL). Comboboxes alimentados em `dados_tela_pedidos` a partir de `$rows` (nao mais da
tabela Centro_de_Custo inteira).

Alteracao autorizada (3 confirmacoes em 2026-10-02): filtro "No Pedido" passa a
buscar por `Pedido_CentroNumero` OU `Pedido_Numero` — antes so `Pedido_Numero`,
que nao e o numero exibido na coluna (a coluna mostra `Pedido_CentroNumero`,
numeracao por centro de custo que se repete entre centros/anos).

Alteracao autorizada (3 confirmacoes em 2026-10-02): clicar no Nº do pedido abre
janela nova `/pedidos/detalhe?base=&pedido=` (Pedido_Numero interno) com a ficha
do pedido estilo Informakon — `pedido_detalhe()` em `app/pedidos.php`,
`views/pedido_detalhe.php`, layout `base`. Mapeamento via trace
`traces/Tel_Pedidos.trc`: Solic exibido = `Solic_CentroNumero`+'/'+`SolicItem_Item`;
Sit = `SolicItem_Situacao`; "Cc" = `Insumo.CarIns_Cod`; Especificacao = SubInsumo +
complemento (se `PedItem_AnulaEspecCptoSolic`='S' usa PedItem_EspecificacaoCpto +
Marca, senao SolicItem_EspecificacaoCpto; fallback Insumo_Especificacao);
Insumo-Sub = Insumo_Cod(6d)+SubInsumo_Cod(3d); CNO = `Cadastro_de_Obras.Obra_Cno`
(join `Pedido.Obra_Numero`); CNPJs = `Filial.Filial_CGC` e `Credor.Cre_CGCCPF`,
"Codigo" = `Municipios.Municipio_CodigoContribuinte` de cada um; UF/Municipio/IBGE
= `UFPrestacao`/`MunicipioPrestacao`/`CodigoLocalPrestacao`; rodape = Audit_*,
Pedido_DescPed, Pedido_FreteTotal, Total = soma itens − desconto + frete.

Alteracao autorizada (3 confirmacoes em 2026-10-02): REMOVIDO o painel lateral
"Itens do pedido" da tela `/pedidos` — `aside.pedidos-detalhe`, funcao
`carregarDetalhes`/`dataBR` em `views/pedidos.php`, rota `pedidos/itens`,
funcao `pedido_itens_json` em `app/pedidos.php` e CSS `.pedidos-detalhe`/`.detalhe-*`.
A linha inteira (e o numero) abre a janela `/pedidos/detalhe`.

Alteracao autorizada (3 confirmacoes em 2026-10-02): novos filtros em `/pedidos` —
"Nucleo" (combobox digitavel, opcoes `Nucleo_Cod + ' ' + Nucleo_Nome` limitadas ao
resultado; join `Centro_de_Custo.Nucleo_Cod` -> `Nucleo_de_Negocio`) e
"Descricao de Insumo" (EXISTS em Pedido_Item -> Solicitacao_de_Compra_Itens ->
Insumo/InsumoSub, LIKE na especificacao e complementos).

Alteracao autorizada (3 confirmacoes em 2026-10-05): grupos de centro recolhiveis
(dropdown) em `/pedidos` — clicar no `.grupo-titulo` alterna a classe
`recolhido` no `.grupo` (tabela some/aparece; seta `.grupo-seta` gira).
O clique no `.grupo-check` nao dispara o recolhimento.

Alteracao autorizada (3 confirmacoes em 2026-10-05): coluna "Valor" na grade de
`/pedidos` — exibe `Total_Pedido` (soma dos itens, ja calculada na query)
formatada `R$ #.###,00`, alinhada a direita (`.col-valor`), ultima coluna.

Alteracao autorizada (3 confirmacoes em 2026-10-05): checkbox `.grupo-check` no
cabecalho `.grupo-titulo` de cada centro em `/pedidos` — marca/desmarca todos os
`.row-check` do grupo; estado sincronizado por `atualizarCheckGrupos()`
(checked/indeterminate) dentro do hook de `atualizarResumo`. Estilo
`.grupo-check` em `style.css`.

Alteracao autorizada (3 confirmacoes em 2026-10-09): no Relatorio Economico,
a linha SALDO (Receitas + Despesas — Despesas ja vêm negativas) passou a ser
impressa logo apos "Total Despesas", antes da secao "Recursos em Sociedade"
(antes ficava depois de "Outros Grupos", junto ao Total Geral). Condicao
inalterada: so aparece quando Receitas E Despesas estao marcadas nos Grupos
do filtro (`$dados['mostrar_saldo']`). Alteracao em `views/relatorio_economico.php`
— soma pre-computada antes do loop de secoes (`$saldoAnt`/`$saldoPer`) e emitida
quando `$sec['id'] === 'despesas'`.

## Indicadores - Suprimentos: Indice de Pedidos AUTORIZADOS solicitados no prazo
- Rota `/indicador-pedidos-prazo` (permissao `indicadores-suprimentos`); cartao de acesso em `views/indicadores_suprimentos.php`.
- So entram pedidos AUTORIZADOS (`Pedido.Instrucao_Data` preenchida); o periodo
  (data_ini/data_fim) filtra essa data de autorizacao, nao a Pedido_Data.
- Logica em `app/indicadores.php`: "data da solicitacao" = data de AUTORIZACAO do item
  (`Solicitacao_de_Compra_Itens.Instrucao_Data`, ligado via `Pedido_Item.Solic_Numero`
  + `SolicItem_Numero`). Pedido com varias solicitacoes usa a mais antiga (MIN).
  Dias = Pedido_Data - SolicItem.Instrucao_Data. >=10d = no prazo; <10d = fora do prazo.
- Colunas: Total de Pedidos, Valor Pedidos (soma PedItem_Quantidade*PedItem_PrecoInsumo),
  Fora do Prazo (<10d) + valor + %, No Prazo (>=10d) + valor + %,
  Corrigidos no Periodo + valor + %.
- "Corrigido" = pedido com 2+ eventos 'A' em `Pedido_Autorizacoes` (log de instrucoes:
  A=autorizacao, R=recusa, vazio=outro). dbConv nao tem reautorizacoes; dbMGA tem ~480.
- Grafico de pizza (SVG, sem lib) ao lado da legenda: fatia verde = % no prazo do
  Resumo Geral, atualiza junto com os checkboxes.
- Resumo Geral = soma dos centros com checkbox marcado (todos marcados por padrao,
  recalcula em JS sem recarregar). Periodo padrao ao abrir: ultimos 30 dias.

## Financeiro > Relatorios > Relatorio Economico
- Menu de 3 niveis: MODULES aceita subgrupo `['nome'=>..., 'itens'=>[...telas]]`
  dentro de `itens` do grupo (Financeiro > Relatorios > Relatorio Economico).
  Renderizacao aninhada em views/layout_app.php (sidebar) e views/menu.php (cards);
  telas_disponiveis() em app/usuarios.php recursiva um nivel.
- Rota /relatorio-economico (permissao propria relatorio-economico).
- Fluxo em DUAS telas (a procedure e pesada): views/relatorio_economico.php mostra
  primeiro a tela de parametros (Empresa obrigatoria, periodo, centro
  Todos/Apenas 1/Selecionados via checkboxes,
  Sintetico em Classe/Assunto/Grupo, secoes Receitas/Despesas/Recursos em Sociedade/
  Outros, Detalhar por Centro, Detalhar Apenas Periodo, Medicoes independentes de AR)
  e so executa com gerar=1.
- Dados: app/relatorio_economico.php chama spMovEconomicoDetalhe (dbMGA/dbConv)
  UMA vez e agrega em PHP: Classe > Assunto > GO. ATENCAO: @Empresa_Cod NULL
  retorna 0 linhas — empresa e obrigatoria (combo da tabela Empresa).
- Secoes por Classe_Tipo: 01/06 Receitas; 02/07/08 Despesas; 09 Recursos em
  Sociedade; demais Outros Grupos. EXCECAO do modelo Informakon: classe 44
  (D/C Indevidos, tipo 02) vai para Outros Grupos, nao Despesas — cuidado:
  chave numerica de array vira int, comparar com (string).
  SALDO = Total Receitas + Total Despesas. Ultima linha:
  "Total Geral (Receita-Despesa + Total outros grupos)" = Receitas + Despesas
  (negativas) + Outros Grupos, SEM Recursos em Sociedade — alterado com 3
  confirmacoes em 2026-10-06 (antes somava todas as secoes, como o Informakon).
- Validado contra PDF oficial (out/2026): folhas identicas ao centavo.
  ATENCAO: o banco e alimentado continuamente — valores podem divergir de
  PDFs antigos por lancamentos posteriores; nao e erro.
- "Detalhar Apenas Periodo" marcado: consulta so o periodo (rapido) e mostra so a
  coluna Periodo; desmarcado: consulta desde 1900 e mostra Acum. Anterior / Periodo /
  Acumulado (linhas anteriores a data_ini = Acum. Anterior) — consulta mais lenta.
- "Detalhar por Centro": passa @Detalha_Centro='S' e gera um bloco de relatorio por centro.
- Filtro Nucleo (3 confirmacoes 2026-10-06): box "Nucleo" Todos/Apenas/Selecionados
  igual ao de centro; param posicional 7 (@Nucleo_Cod) da proc — execucao no
  produto cartesiano centros x nucleos; cabecalho mostra "Nucleo: ...".
- Checkbox "Incluir inativos" no box Centro (3 conf 2026-10-06): desmarcado =
  so `Centro_Inativo <> 'S'`; recarrega a tela de parametros via form.submit()
  (sem 'gerar'). REGRA GERAL: toda tela/relatorio com selecao de centro deve ter
  esse checkbox, desmarcado por padrao.
- Centro de Negocio: a procedure aceita UM @Centro_Cod por execucao; para
  "Selecionados" a funcao executa a procedure uma vez por centro e soma os
  resultados. O cabecalho mostra "Centro: Todos", o centro unico ou
  "N centros selecionados" + linha com a lista completa.
- Botao Imprimir usa window.print() com CSS de impressao (esconde filtros/sidebar).

## Acompanhamento Financeiro (era "Fluxo de Caixa") — 7 secoes (2026-10-21)
- Tela `fluxo-caixa` renomeada para "Acompanhamento Financeiro" (titulo + menu);
  secoes numeradas 1-7 recolhiveis (.fcs-secao-tit[data-tog]); secao 3 = a
  tabela de Grupos (saldo por obra/centro), unica com conteudo ate aqui.
- Botao Atualizar no rodape -> GET `fluxo-caixa/resumo` (views/
  fluxo_caixa_resumo.php): mostra as 7 secoes expandidas; secao 3 lista
  grupos + SaldoGrupo gravado/recalculado (?att=ids destaca). Sem checkbox
  marcado o botao so abre o resumo; "imprimir[]" abre o iframe de impressao
  na carga do resumo (sessionStorage fcs_imprimir).
- **Item 5 CONTAS A PAGAR** (formato redefinido em 2026-11-11):
  Titulos_a_Pagar + Documento_de_Entrada (mesma fonte do Relatorio de
  Contas a Pagar); classificacao por DocEnt.Ent_Tipo (NAO EntDocTipo_Cod —
  confirmado via trace Profiler): Comprometido = Ent_Tipo <> 'EP'
  ("Previsoes (ED)?" do ERP — inclui ED e demais tipos), Previsto =
  Ent_Tipo = 'EP' ("Apenas EP"), Total/Acumulado = sem filtro de tipo;
  mes = TitaPag_DataVencimentoFluxo; Situacao 'A' (+ 'L'
  pre-datado) e sem pagamento conciliado; NADA com vencimento anterior
  a data atual entra (regra de 2026-11-10 — vencidos sao excluidos,
  nao reagrupados no 1o mes).
  Meses = trimestre rolante (mes vigente + 2 seguintes), independente
  do periodo do item 3. Linhas = TODOS os grupos do item 3; colunas
  Comprometido/Previsto/Total/Acumulado + Subtotal por mes + TOTAL
  acumulado (views/fluxo_caixa_pagar.php partial compartilhado;
  fcs_pagar_* em fluxo_caixa_saldos.php). Clique na linha do grupo
  expande os valores por centro de custo (detalhe gravado em
  msoft.FluxoCaixa_PagarCentro no Atualizar; scripts/
  criar_fluxo_pagar_centro.sql). Sem a coluna "Grupo" do modelo
  (Obras Ativas/Demais Centros) — aqui cada linha ja e um grupo.
- **Item 1 POSICAO FINANCEIRA**: snapshot msoft.FluxoCaixa_Posicao (1
  linha consolidada, migrar_fluxo_caixa_posicao.php);
  fcs_posicao_calcular_salvar() roda posicao_contas_dados tipo 'BC'
  (Bancos), todas empresas, dbMGA+dbConv (~30s, so no Atualizar) —
  SaldoBancario=Total Geral "Saldo Atual", Aplicacoes="Valor Aplicado".
  Grid: linhas Saldo/Aplicacoes/Posicao total x colunas hoje + fechamento
  dos 3 meses do trimestre (sem Variacao). Projecao do saldo: mesN =
  saldo anterior - Contas a Pagar(N) + Contas a Receber(N), partindo do
  saldo de hoje; aplicacoes constantes (modelo). ATENCAO: o Atualizar
  roda o item 5 ANTES do item 1 — a projecao le o FluxoCaixa_Pagar
  recem-gravado; contas a receber vem ao vivo (base local).
- **Item 4 CONTAS A RECEBER**: fcs_receber_dados() le msoft.PrevisaoMedicao
  (tela Medicoes) direto — sem snapshot (consulta local instantanea).
  Mes = Med_Previsao na janela do trimestre rolante; dentro do mes as
  linhas sao agrupadas pelo grupo do item 3 (centro em >1 grupo vale no
  1o; sem grupo -> "Sem grupo") com subtotal por grupo + do mes + total.
  Situacao: Med_EmissaoNF <= hoje = "Notas Fiscais Emitidas", senao
  "Previsao De Medicao". Meses sem medicao ocultos.
- Janela dos itens 4/5 = trimestre rolante fcs_pagar_meses() (mes atual
  +2) — NAO segue mais o periodo do item 3 (que virou seg-seg). Rotulos
  de mes por extenso + tag (Mes Vigente / Mes Posterior / Mes Subsequente).

## Controle de Atividades (IMPLEMENTADO 2026-10-27)
- Rotas `atividades` (lista) e `atividade` (detalhe/?nova=1); ROTAS_TELA
  mapeia as duas p/ 'atividades'. Menu: grupo proprio no topo do MODULES
  (icone 'atividades' = prancheta em icone_svg).
- `app/atividades.php`: atv_eu/e_gestor (gestor = admin OU Funcao
  Gestor/Coordenador), atv_badge_cor (icone no layout_app), atv_listar
  (escopo minhas/todas/criadas + visibilidade), atv_criar/mudar_status/
  trabalhar/comentar/transferir/participante_add/remover/editar/excluir
  (soft delete), atv_email_atribuicao (criacao+transferencia, silencioso).
- Tabelas msoft.Atividades/AtividadeParticipantes/AtividadeEventos/
  AtividadeApontamentos + colunas Usuarios.Setor/Funcao —
  `scripts/migrar_atividades.php` (RODAR no NexoGI ao subir).
- Transicoes do colaborador em atv_transicoes_colaborador(); gestor pode
  todas (inclusive reabrir). Sair de 'Em andamento' fecha apontamentos
  abertos; 'A Iniciar'->trabalhar ja move p/ 'Em andamento'.
- Visibilidade: Publica | Setor (Atividades.Setor = Usuarios.Setor, texto
  livre com datalist) | Individual (participantes+gestores+criador).
- Tempo trabalhado = soma AtividadeApontamentos (botao Iniciar/Parar);
  tempo total = 1o 'Em andamento' -> conclusao; fila = criacao->inicio.
- Icone fixo `.atv-ico` (esq. inferior, z 1100): cinza/amarelo/vermelho
  (urgente=flag OU prazo<24h; vencida=prazo passado). So no page load.
- Teste: `php scripts/teste_atividades.php <gestor> <colab>` cobre o fluxo
  todo; `teste_render_atividades.php` renderiza as 2 views em CLI.
- ATENCAO: usuario nao-admin precisa da tela 'Atividades' marcada no grupo
  (Grupos de Usuarios) para ver o item de menu e acessar.

## Controle de Atividades (EM DESIGN — aprovado em conversa 2026-10-26/27, implementacao nao iniciada)
- Rotina de tarefas ligada a usuarios (login/e-mail). Gestor cria: titulo,
  orientacoes, responsavel(is), prazo maximo, urgente. Colaborador executa.
- **Setor e Funcao no cadastro de usuarios**: `msoft.Funcoes` (Nome/Setor/
  Gestor; Setor NULL = global ex. Diretor) + `Usuarios.Setor` +
  `Usuarios.Funcao_Id` FK. Setor efetivo = Funcao.Setor ?? Usuarios.Setor.
  Gestor de setor X ve/gerencia toda atividade que envolve alguem de X
  (atv_envolve_setor / atv_e_gestor_da); Diretor/admin = global.
  Tela admin `/funcoes` (app/funcoes.php fun_*). Migracao:
  `scripts/migrar_atividades_funcoes.php` (rodar no NexoGI).
- **Status**: A Iniciar -> Em andamento <=> Aguardando retorno <=> Suspensa
  -> Concluida / Cancelada. Concluir e Cancelar SOMENTE gestor/coordenador.
  Colaborador muda status operacional, comenta, aponta tempo e transfere
  a atividade a outro colaborador.
- **Visibilidade**: Publica (todos), Setor (mesmo Setor do usuario),
  Individual (participantes + gestores/coordenadores).
- **Dois relogios**: (a) tempo trabalhado por colaborador = soma de
  apontamentos abertos pelo botao Iniciar/Parar ou fechados ao mudar status
  (Aguardando retorno/Suspensa pausa o relogio do colaborador); (b) tempo
  total da atividade = continuo, da 1a vez 'Em andamento' ate a conclusao
  (nao para). Tambem guardar CriadoEm (abertura) — fila = inicio - abertura.
- **Icone de alerta** no canto inferior esquerdo do layout (todas as telas):
  cinza = nada; amarelo = tem atividade em aberto comigo; vermelho = alguma
  vencida ou urgente. Clique -> tela Atividades. Atualiza so no page load.
- **Urgente**: checkbox do gestor na criacao/edicao + automatico quando o
  prazo se aproxima do fim (< 24h).
- **E-mail ao atribuir**: usuario marcou "Sim, sempre" (criacao e
  transferencia) — estava pendente; confirmar na retomada.
- **Tela**: uma so, estilo Follow-up (filtros topo + grid, clicar abre o
  detalhe com linha do tempo/eventos/apontamentos/acoes). Botao "Nova
  atividade" so para gestor/coordenador/admin. Rota em MODULES + ROTAS_TELA.
- **Referencia ao ERP** (opcional): vinculo a solicitacao/pedido/centro.
- **Tabelas** (msoft): Atividades, AtividadeParticipantes, AtividadeEventos
  (linha do tempo: criacao, status de->para, transferencia de->para,
  comentario, apontamento, inclusao/remocao de participante, alteracoes),
  AtividadeApontamentos (Usuario_Id, Inicio, Fim NULL, Minutos, Obs).
  Criar via scripts/migrar_atividades.php (padrao migrar_grupos_usuarios.php).
- Permissao por grupo segue o modelo atual (Consultar = ver as suas;
  Incluir/Alterar = escopo de gestor; Excluir = excluir).

## Pendentes estrategicos
- Escrita direta nas bases ERP (dbMGA/dbConv) — decisao para o futuro,
  NAO fazer agora. Quando chegar: rever integridade (FKs/triggers do
  modelo Python), grants de escrita no .env, transacoes cross-base e
  auditoria no CGGestao.

## Pendentes (28/10)
- Vinculos ERP: incluir tipo "Agenda" (5o tipo no modal de busca)
- Novo projeto: comparacao de precos de insumos — tabela insumo_alias x
  SEINFRA x SINAPI x ultimas compras CG

## Laminas/Composer (2026-10-29) — decisao do usuario
- Telas NOVAS em Laminas (componentes: diactoros, stratigility, router,
  servicemanager — composer.json, autoload PSR-4 Msoft\ -> src/).
- src/Router.php despacha rotas de src/routes.php ANTES do switch legado
  (public/index.php). Suporta rota/{param}. Handler usa helpers existentes
  (query/execute/exigir_tela/render/url/csrf).
- Telas antigas migradas sob demanda; switch legado intocado ate la.
- vendor/ ignorado no git — composer install no deploy (Composer 2.9.5).

## Registro de AR — consulta (2026-11-13)
- Menu Suprimentos > Aviso de Recebimento > AR de Materiais e Serviços;
  rota/slug `registro-ar`, backend `app/registro_ar.php`, view `views/registro_ar.php`.
- Somente GET e SELECT; `rar_banco()` bloqueia a tela fora do modo treino.
  Usa DB_ERP_CONV/DB_ERP_MGA conforme ambiente. Nenhuma rotina de gravacao.
- Busca por numero visivel AR_CentroNumero, centro concatenado, fornecedor e datas;
  lista limitada a 200, ordenada por data. Detalhe via AR_Numero interno + base.
- Layout em blocos: cabecalho, grid Documentos, grid Itens, grid Parcelas e
  rodape. Selecao da nota troca paineis por Ent_Numero no navegador sem nova
  consulta. Primeira nota selecionada por padrao; paineis vazios sem AR.
  CNO/CIB via Cadastro_de_Obras ligado por Obra_Numero. Rodape: 8 acoes
  desabilitadas + Confirmar/Cancelar desabilitados nesta etapa de consulta.
- Documentos por AR_Numero; itens e parcelas vinculados por Ent_Numero.
  Exemplo validado no dbTREINO_CV: interno 4880, AR 723, NF 432591,
  dois itens e uma parcela, totais 928,50 (conforme prints/trace).
- Retencoes exibidas em resumo; interfaces completas de impostos, XML, IBS/CBS,
  medicoes, classificacao e gravacao ficam para etapas posteriores.
- **Rodape (2026-12-15)**: botao Parcelas removido (parcelas ja na tela).
  `Obs. AR` inclui/altera `Aviso_de_Recebimento.AR_Observacao` (POST `ar/obs`,
  audit obj 27). `Qualidade` inclui/altera a avaliacao do fornecedor do
  documento selecionado: `Documento_de_Entrada_Avaliacao` (obj 61) — o
  registro de grupo (EntAval_Pontuacao NULL) carrega a obs ('OBSERVAÇÃO' =
  vazio); itens carregam pontuacao 0-10. `rar_aval_salvar` recalcula
  `Ent_PontuacaoAvaliacao` = media ponderada (pesos do modelo
  `AR_ItensAvaliacao`, join por `m.peso IS NOT NULL` — tiporerecord esta
  sujo no legado). Rotas `ar-aval-get` (GET JSON) e `ar/aval` (POST JSON).
  O rodape exibe a "Qualificação do fornecedor" por documento (abaixo da
  Obs. AR): pontuacao ponderada + grade item/descricao/peso/pontuacao +
  obs da avaliacao; atualizada pelo JS apos salvar, sem reload.

## Isolamento ERP por endereco (2026-11-06)
- Producao somente apos PR/liberacao e deploy pelo usuario. Nao acessar producao durante desenvolvimento/testes.
- `ambiente_producao()` no bootstrap permanece como referencia da condicao de producao (HTTPS real, HTTP_HOST exato `sistemacg.com`, APP_URL correspondente). Nao confiar em X-Forwarded-*.
- **Desde 2026-11-12 (pedido do usuario): modo TREINO reativado — producao
  somente no acesso web oficial `ambiente_producao()` (https + host exato
  `sistemacg.com` + `APP_URL=https://sistemacg.com`). Localhost, IPs, outros
  hosts e CLI caem em `dbTREINO_MGA`/`dbTREINO_CV`** ("nao escrever no
  dbMGA e nem no dbConv" — motivo: a tela nova de Registro de AR grava no
  ERP). `modo_teste()` = `!ambiente_producao`; `env('DB_ERP_*')` resolve
  conforme o modo. (Entre 2026-11-10 e 11-12 o treino ficou desligado —
  tudo ia em producao.)
- CGGestao/DB_NAME nao foi separado por ambiente; dados do aplicativo e snapshots nele continuam compartilhados conforme configuracao existente.
- Titulos dos layouts exibem (MODO TESTE) no treino. `conexao()` bloqueia nomes de bancos ERP de producao no treino (guarda reativada: dbMGA/dbCONV lancam RuntimeException fora do acesso oficial).
- Item 1 do Acompanhamento: `msoft.FluxoCaixa_PosicaoDetalhe` guarda as contas que compoem o snapshot (clique na celula expande a origem). Criar como sa/admin: `scripts/criar_fluxo_posicao_detalhe.sql` (o login do app nao tem DDL; `migrar_fluxo_posicao_detalhe.php` so roda com permissao).
- PDF do resumo: rota `fluxo-caixa/pdf` via dompdf (composer — `composer install` no deploy), view propria `views/fluxo_caixa_pdf.php` com tudo expandido.
- Verificacao sem consultas/conexoes: `php scripts/teste_ambiente.php`; sintaxe: `bash scripts/verificar_sintaxe.sh`.
- Scripts CLI tambem usam treino; nao remover o bloqueio para executar migracoes ERP de producao.
- **PDO_ODBC (NexoGI): parametros NUNCA por bind** — `?` ligado em EXEC/SELECT
  causa 22001/22026/01004 (truncamento UTF-8 vs tamanho declarado). Solucao:
  `db_odbc_params()` inline TODO parametro como literal seguro
  (`db_sql_param_literal()`; nao-ASCII via `db_sql_literal()` CHAR/NCHAR);
  `query()`/`execute()` ja passam por ela; `prepare/execute` manual deve usar
  `db_stmt($pdo, $sql, $params)` (relatorio_financeiro/economico, dre,
  posicao_contas, ultimas_compras). `conexao()` ODBC usa
  `PDO::ODBC_ATTR_ASSUME_UTF8` (buffer x4 p/ char(n) com acentos).
- **Permissao de EXECUTE nas bases ERP**: o login do app precisa de
  `GRANT EXECUTE` em `spMovEconomicoDetalhe`, `spMovFinLancamentosDetalhe`
  e `sp_ParcelasAgendaPagto` — `scripts/grant_exec_erp_producao.sql`
  (rodar como sa/admin em dbMGA e dbConv ao subir).

## Registro de AR — inclusao (2026-11-27, em desenvolvimento)
- Tela `registro-ar-incluir` (view `views/registro_ar_incluir.php`, rota
  `registro-ar-incluir`): layout completo tipo os prints do legado, sem
  gravacao no ERP ainda. Consultas da tela (centro, fornecedor, natureza,
  municipio, pedido) usam SEMPRE bases de treino via `ctx=ar` + `rar_banco()`
  (dbTREINO_CV/dbTREINO_MGA), independente do modo_teste.
- XML da NF-e: botao XML so abre com Header 1 (Centro + Data do AR);
  importa itens/parcelas/campos; busca credor pelo CNPJ do emitente; depois
  pede o Pedido da AR (modal com lupa `consulta_pedido` — lista so
  autorizados e nao virados em AR, pre-filtrada pelo centro).
- Pedido: o "No Pedido" das telas e `Pedido_CentroNumero` (por centro), NAO
  `Pedido_Numero` global — `pedido_detalhe($base,$num,$banco,$centroCodC)`
  filtra por ele quando o centro vem. Rota `ar-pedido-itens` exige centro.
- Comparacao Pedido x NF: modal 2 colunas; coluna ITEM da NF e EDITAVEL
  (renumera -> reordena; repetidos somam; buraco tracejado `.cmp-gap` quando
  item do pedido fica sem NF; NF sem item de pedido vai pro fim marcada).
  Ao fechar: grupo NF qtd>pedido e reescalado proporcionalmente.
- Divergencias: grid fixo `rari-g-div` abaixo dos itens (sem item na NF /
  qtd / valor / NF sem pedido) + botao Imprimir (janela formatada + print()).
- Grid "Itens do Documento" (`renderItens`): so mostra itens da NF com
  pedIx valido quando ha pedido carregado; demais ficam nas Divergencias.
- Insumo_Alias (aprendizado): `msoft.Insumo_Alias_CONV` / `_MGA` no
  CGGestao (uma por base; unico Cre_Cod+cProd; criar como admin:
  `scripts/criar_insumos_alias.sql`). `app/insumo_alias.php` ia_mapa/
  ia_salvar; rota `ar-alias` (GET mapa, POST salvar). Ao abrir a comparacao
  auto-atribui pedIx por alias; ao renumerar manual grava o de-para.

- Procs do ERP na gravacao (2026-12-09): bases treino tem GRANT EXECUTE
  total ao login do app (552/562 procs; script
  `Procedures/grant_exec_todas_procs_treino.sql`). `rarg_proc_ok()`
  chama a proc REAL quando a base conectada esta em RARG_BASES_PROCS
  (CGGestao + dbTREINO_CV + dbTREINO_MGA) E tem a grant; senao usa o
  port PHP. REGRA DO USUARIO: procs liberadas que modificam dados so
  podem ser acessadas pelo nosso sistema e SOMENTE nessas 3 bases —
  nunca em dbMGA/dbCONV/dbCONV_INT. spGera*/spProc* sao WITH ENCRYPTION
  (fonte ilegivel via SQL); fontes recebidas ficam em `Procedures/`.

- Codigos de erro do modulo AR (2026-12-18, ver "Convencoes"):
  AUT-001 sessao expirada (exigir_login_json); SEG-001 CSRF invalido.
  AR-1xx entrada: 101 pedido ausente, 102 centro ausente, 103 pedido x
  centro nao encontrado, 104 alias dados incompletos, 105 foto nao
  enviada, 106 base/centro/pedido ausentes, 107 usuario sem acesso ao
  centro, 108 sem foto/PDF, 109 limpar dados incompletos, 110 xml-post
  dados incompletos, 111 coluna invalida (af_blob).
  AR-2xx fila: 201-206 registro nao encontrado/invalido (temp-reg,
  converter, importar, xml, chave, imp-reg), 207 itens dados invalidos,
  208 excluir registro invalido, 209/210 registro nao encontrado
  (af_foto).
  AR-3xx XML/import: 301 envie XML, 302 arquivo nao e XML, 303 chave
  invalida (mes/modelo/DV), 304 importe XML antes de ajustar itens,
  305 pacote de imagens, 306 nao e XML valido, 307 tag infNFe ausente,
  308 chave nao identificada, 309 XML nao localizado, 310 NF fora do
  prazo de consulta online, 311 XML invalido (parse), 312 falha SEFAZ/
  meudanfe ao baixar o XML (msg dinamica embutida).
  AR-4xx consulta: 401 base nao selecionada, 402 consulta invalida.
  AR-5xx gravacao (rarg_incluir): 501 registro invalido, 502 registro
  da fila nao encontrado, 503 importe XML antes, 504 AR nao fecha,
  505 campo excede tamanho de coluna (em registro_ar_gravar rarg_insert),
  506 centro invalido, 507 pedido nao encontrado, 508 pedido nao
  autorizado, 509 pedido sem itens, 510 falha na gravacao (catch geral).

### Pendentes AR (retomar daqui)
- **Registrar N.F. (ex-AR Digital, renomeada 2026-12-05)**: mobile
  `/ar-digital` (menu
  Scanner, layout base) — Base + Centro (pesquisa local) + No Pedido +
  foto dedicada da CHAVE (ZXing/Barcode Code128 no aparelho; fallback
  OCR close-up `af_chave_da_foto`) + fotos das paginas (compressao
  client-side) -> ZIP em `msoft.AR_Temp.NF_Pdf` (1 reg por pedido;
  upload c/ barra de progresso XHR; pos-save "anexar outros?").
  `app/ar_foto.php` (af_salvar/af_listar/af_get/af_pdf/af_processar/
  af_fotos_zip/af_chave_da_foto/af_limpar). Inclusao: campo No Pedido +
  botao Nota Fiscal (gerencia anexos) + Carregar -> dialog de ETAPAS
  (1 PDF pesquisavel tesseract+pdfunite, 2 chave, 3 meudanfe manual,
  4 importar); sem chave -> aviso + OK (chave editavel na tela);
  XML anexado volta p/ fila (ar-temp-xml); Concluir -> ar-temp-limpar.
  Scripts/pacotes: `scripts/criar_ar_temp.sql` (ja rodado), tesseract,
  poppler-utils, libheif; `public/static/js/zxing.min.js`. PWA:
  manifests + sw.js + icones (instalacao real so em HTTPS).
- **IMPORTACAO IMPLEMENTADA (2026-12-05)** — desenho aprovado em
  2026-11-27 executado; a tela AR-Digital foi renomeada
  **"Registrar N.F."** (menu, titulo e manifest; rota continua
  `ar-digital`):
  1) `/ar-fila` "Importar Dados" agora roda o pipeline completo por
     registro (rota `ar-temp-importar` -> `af_importar()`): pdf->chave
     (af_processar se preciso) -> `sefaz_baixar_pela_chave` (SEFAZ
     44 / Sefin 50, certs A1) -> `af_xml_parse` (cab+itens+parcelas;
     NFS-e: campos minimos) -> `af_divergencias` (pedido_detalhe na
     base de treino + Insumo_Alias p/ pedIx; tolerancias qtd 0,005 /
     valor 0,01) -> grava `msoft.AR_Imp`/`_Item`/`_Parc`/`_Div` e
     marca AR_Temp (ImportadoEm, QtdDiv). Linha da fila fica
     VERMELHA quando QtdDiv>0 ("N divergencia(s)").
  2) `registro-ar-incluir`: botao Carregar REMOVIDO o wizard de 4
     etapas/meudanfe E o re-parse do XML — consome a rota
     `ar-imp-reg` (devolve AR_Imp+filhas ja parseadas):
     `preencherImp()` preenche campos/itens/parcelas, abre a
     comparacao automatica e mostra as divergencias gravadas
     (renderDivergenciasImp). Botao 📄 PDF abre o pdf da nota.
     REGRA no Confirmar: a AR so fecha quando soma(vprod+vipi-vdesc)
     +despesas bate com o Valor Doc do cabecalho (tol 0,01).
  3) Tabelas: `scripts/criar_ar_imp.sql` (rodar como admin no
     CGGestao — o login do app nao tem DDL): AR_Imp (cabecalho NF,
     UNIQUE AR_Temp_Id), AR_Imp_Item (Ped_Item = pedIx), AR_Imp_Parc,
     AR_Imp_Div (linhas de divergencia); AR_Temp ganha ImportadoEm +
     QtdDiv. AR_Imp ganhou Ped_Fornecedor + Ped_Valor (fornecedor/
     total do pedido — exibidos como colunas na fila, vazios ate a
     importacao). Registros da fila NAO sao removidos na importacao
     (so no Concluir da inclusao).
- **SEFAZ A1 IMPLEMENTADO (2026-11-30)** — substitui o meudanfe.
  Certs .pfx em `storage/certs/` (640 www-data; senhas SOMENTE no
  .env: CERT_SENHA padrao, CERT_SENHA_PREMIERE p/ Premiere;
  `backup_para_drive` exclui `certs/`). Provider openssl `legacy`
  ativado em /etc/ssl/openssl.cnf (pfx RC2). php-soap +
  nfephp-org/sped-nfe 5.2 instalados. `app/nfe_sefaz.php`:
  `sefaz_empresas()` lista os **13 certs** (CNPJ/nome/UF/pfx/senha);
  `sefaz_baixar_nfe(chave)` (44 dig) testa cada cert — download
  direto; se so vier resNFe, manifesta CIENCIA (evt 210210) e repete.
  Testado: autenticou; rejeicao correta 632 p/ NF de jan/2026
  (distDFeInt ~90 dias).
- **NFS-E NACIONAL IMPLEMENTADO (2026-11-30)** — `nfse_baixar(chave)`
  (50 dig): REST mTLS c/ o .pfx (pem temporario p/ curl), tenta
  `sefin.nfse.gov.br/SefinNacional/nfse/{chave}` (consulta direta —
  FUNCIONOU: baixou XML da NFS-e 8562 Lavras e NFS-e 3 Fortaleza),
  fallback `adn.nfse.gov.br/nfse/{chave}`; 403 = cert nao e ator,
  tenta proximo. `sefaz_baixar_pela_chave()` roteia 44/50.
  Chave NFS-e (50) = cMun(7)+ambGer(1)+tpInsc(1)+CNPJ emissor(14)+
  nNFSe(13)+anoMes(4)+codNum(9)+DV(1) — o codNum NAO e derivavel;
  OCR da chave impressa pode errar digitos -> achar a nota pela
  **API de distribuicao por NSU**: `GET adn.nfse.gov.br/contribuintes/
  DFe/{nsu}?lote=true&cnpjConsulta=<cnpj>` (OBRIGATORIO cnpjConsulta;
  pagina 1 doc por chamada a partir do nsu; HTTP 404/E2220 = fim;
  LoteDFe[].ArquivoXml = base64+gzip). Testado: percorreu os 1387
  docs do CNPJ raiz CG e achou a chave correta (OCR tinha lido
  22255936 em vez de 22256936 no CNPJ do prestador). `GET
  /SefinNacional/dps/{id}` so funciona p/ DPS emitida pela Sefin
  (ambGer=2); notas de emissor municipal (ambGer=1) nao tem id DPS.
- `scripts/criar_ar_imp.sql` JA RODADO no CGGestao (o login do app
  tem DDL no CGGestao — so nao tem nas bases ERP).
- **Anexos por documento (2026-12-16)**: `msoft.AR_Temp.NF_Bol`
  (varbinary(max), criada via ALTER — login do app tem DDL no
  CGGestao). `af_processar` separa entradas bol*/boleto*.pdf do ZIP
  em NF_Bol (pdfunite proprio); NF_Pdf fica so c/ a NF. `rarg_incluir`
  grava `Ent_XML` (coluna text — bind `?` funciona) + flags
  `importacao_xml`/`imp_xml_sem_certificado` e insere o boleto como
  DocDigItem proprio (Numero=2, Descricao 'BOLETO ...'). Consulta
  `registro-ar`: rota `ar-doc-arquivo` (tipo=xml -> Ent_XML como
  application/xml; tipo=dig&item=N -> DocDigItem_Imagem, mime por
  magic bytes PDF/ZIP/JPEG/PNG) + botoes XML/Nota Fiscal/Boleto por
  documento no footer (data-rar-panel troca c/ a selecao). Docs
  gravados antes desta versao tem Ent_XML NULL (botao some).
- **MeuDanfe contratado (2026-12-14)**: resolve o limite de ~90 dias
  do distDFeInt da SEFAZ. `meudanfe_baixar()` (app/nfe_sefaz.php,
  API v2 api.meudanfe.com.br/v2/fd) e o fallback automatico de
  `sefaz_baixar_pela_chave`: GET get/xml/{chave} (gratis se a nota ja
  esta na conta) -> PUT add/{chave} (dispara busca na Receita, ~R$0,03)
  -> repete ate liberar. Api-Key em MEUDANFE_APIKEY no .env. Log de
  uso em `msoft.AR_Meudanfe_Log` (chave/operacao/resultado/usuario)
  p/ auditar o consumo de creditos. Erros possiveis: apikey_invalida,
  sem_creditos, nao_encontrada, xml_nao_retornado.
- Ciclo completo VALIDADO ponta a ponta em treino (2026-12-14):
  captura -> fila -> importar -> comparar -> Confirmar -> AR + doc +
  titulo + baixa + PDF + Ent_XML + boleto separado + auditoria.
  Bloqueio de pedido nao autorizado e atomicidade tambem testados OK.
- **Gravacao real da AR**: usuario vai passar o trace de INSERT/UPDATE/
  DELETE nas bases de treino. Ate la, so visualizacao + CGGestao.
- `git rm --cached storage/emails.log` recomendado (tokens expirados
  commitados no first commit; arquivo segue rastreado apesar do gitignore).
- `gh` CLI nao autenticado; trabalho nao commitado desde 2f6f71c.

## Grupo "Em Desenvolvimento" — telas beta so do misrain (2026-12-04)
- Grupo em MODULES com `'beta' => true`: fica invisivel para quem nao esta em
  `BETA_EMAILS` (`app/auth.php`: hoje so `misrain@cgconstrucoes.com`) —
  `usuario_beta()` / `exigir_beta()` (403 para os demais). Menu lateral e cards
  da home renderizam o grupo em vermelho via `.nav-grupo.beta` / `.card-beta`
  (fim do style.css). Busca de telas ($walkTelas) respeita a mesma regra.
- Telas (todas somente SELECT, `dev_*` em app/ + views/dev_*):
  ~~`dev-insumos`~~ PROMOVIDA (2026-12-14) — virou Suprimentos > Cadastros >
  Insumos (`/insumos`, permissoes por grupo normais; `dev-insumos` redireciona).
  Criada na mesma leva a **subconsulta padrao `consulta-insumos`** (JSON, base
  CONV/MGA/TODAS) com `ins_buscar()` em `app/consultas.php` — replica
  `traces/Consulta_Insumo.trc`: especificacao por PREFIXO no insumo OU
  sub-insumo, exclui ClaIns '00' e ItemObsoleto 'S' (`inativos=sim` reabre),
  codigo aceita '8994'/'008994'/'008994.000', TOP 500 por especificacao.
  Follow-up das Solicitacoes ganhou lupa em Insumo/Sub (preenche codigo) e
  Especificacao (preenche texto) abrindo essa consulta.
  `dev-plano` (Plano
  de Suprimento: orcado x solicitado por insumo — `Projeto_ItemOrcPlanIns` x
  `Projeto_ItemOrcPlan` vs `Solicitacao_de_Compra_Itens`; drill p/ itens de
  orcamento), `dev-avaliacao` (abas Avaliados/Pendentes/Por fornecedor;
  `Documento_de_Entrada_Avaliacao` + catalogo `AR_ItensAvaliacao`, nota em
  `Ent_PontuacaoAvaliacao`), `dev-comparativo` (matriz insumo x fornecedor da
  coleta, menor preco em verde — `Coleta_de_Preco_Insumos` e VIEW!),
  `dev-tabelas` (17 dominios genericos via `DEV_TABELAS`), `dev-precos`
  (historico de entradas por credor — `Documento_de_Entrada_Item`).
- **PEGADINHA char(6)**: `Cre_Cod` (e outros codigos char, ex. Centro_Cod)
  guarda zeros a esquerda ('019931'). `Cre_Cod = 19931` (int) NAO casa; usar
  sempre o codigo como string com `str_pad($cod, 6, '0', STR_PAD_LEFT)`.
- Para promover uma tela dev a definitiva: tirar `'beta'` do item, remover
  `exigir_beta()` do case e registrar o slug em `$ROTAS_TELA` (permissao por
  grupo normal).
- **Promovidas**: `dev-insumos` → `/insumos` (Suprimentos > Cadastros),
  `dev-avaliacao` → `/avaliacao-fornecedores` (Suprimentos > Relatórios,
  2026-12-15) — rota antiga redireciona, banner beta removido, usuarios
  nao-admin precisam da tela atribuida por grupo.

## Mapa de telas gerado (2026-12-04)
- `php scripts/gerar_mapa_telas.php` gera `docs/MAPA_TELAS.md`: para cada rota
  (case do index.php) mostra linha, gate (exigir_*/beta), view, funcoes app/*
  chamadas e tabelas/procs referenciadas; indice por grupo de menu + secao de
  inconsistencias (case sem menu, menu sem case, ROTAS_TELA orfas, pronto=false).
- NAO editar docs/MAPA_TELAS.md a mao — roda junto do verificar_sintaxe.sh.
  E a fonte canonica para "onde esta a tela X" e "quais tabelas a tela Y toca".
