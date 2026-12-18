<?php
declare(strict_types=1);
/**
 * Cria as tabelas do Cadastro de Projetos NexoGI (Engenharia > Projeto)
 * (rodar 1x, linha de comando):
 *   php scripts/migrar_projetos.php
 *
 * Os projetos NOVOS vivem em CGGestao (schema msoft) — as bases ERP
 * (dbConv/dbMGA) continuam somente leitura. Chaves do ERP replicadas por
 * valor (Centro_CodC = Empresa+Filial+Centro, mesmo formato de mp_centros).
 *
 * msoft.Projeto:         cabecalho + campos da aba Configuracoes da ficha legada
 * msoft.ProjetoCentro:   centros de negocio vinculados, por bloco
 *                        (Grupo: U=unico/contratado, I=incorporacao, O=obra);
 *                        Metodologia E/F/A em branco ate o usuario escolher;
 *                        Selecionado gravado para uso futuro (sem consolidacao)
 * msoft.ProjetoElemento: elementos (item sequencial, titulo, nº de unidades)
 * msoft.ProjetoBaseLine: base lines da aba Configuracoes
 */
if (PHP_SAPI !== 'cli') {
    exit("Somente linha de comando.\n");
}
require dirname(__DIR__) . '/app/bootstrap.php';

execute("
IF OBJECT_ID('msoft.Projeto') IS NULL
    CREATE TABLE msoft.Projeto (
        Proj_Id                    INT IDENTITY(1,1) PRIMARY KEY,
        Proj_Nome                  VARCHAR(60)  NOT NULL,
        Proj_Tipo                  CHAR(1)      NOT NULL DEFAULT 'C',  -- P=Proprio, C=Contratado
        Proj_Edital                VARCHAR(40)  NULL,
        Cli_Cod                    VARCHAR(10)  NULL,
        Cli_Nome                   VARCHAR(50)  NULL,
        Proj_ClienteResponsavel    VARCHAR(50)  NULL,
        Proj_Objeto                VARCHAR(240) NULL,
        Proj_Cidade                VARCHAR(30)  NULL,
        Pais_Cod                   VARCHAR(6)   NULL,
        UF_Sigla                   VARCHAR(2)   NULL,
        Proj_Ativo                 CHAR(1)      NOT NULL DEFAULT 'S',
        CompOrig_Cod               INT          NULL,
        Proj_ValorBL               NUMERIC(18,2) NULL,
        Moe_Cod_BL                 VARCHAR(4)   NULL,
        Moe_Deslocamento_BL        INT          NULL,
        DataBase_BL                DATE         NULL,
        NumerodoContrato_BL        VARCHAR(32)  NULL,
        Proj_TipoPlanoSup          VARCHAR(20)  NULL,
        Proj_DecimaisComposicao    INT          NULL,
        Proj_DecimaisPrUnit        INT          NULL,
        Proj_ContaCtb_Cod_Custo    VARCHAR(40)  NULL,
        Proj_ContaCtb_Cod_Despesa  VARCHAR(40)  NULL,
        LNK_Estoque                CHAR(1)      NULL,
        LNK_EstoqueUCLP            CHAR(1)      NULL,
        PCPFuncionario_MesAno      VARCHAR(7)   NULL,
        PercAjuste_PrUnit          NUMERIC(9,4) NULL,
        Proj_ControleAlteracao     CHAR(1)      NULL,
        Proj_DistribuiPlanoAltCrono  CHAR(1)    NULL,
        Proj_DistribuiPlanoGerArvore CHAR(1)    NULL,
        Proj_CronoAtuQtd           CHAR(1)      NULL,
        Proj_CronoAtuQtdEPerc      CHAR(1)      NULL,
        Proj_VisaoContaCtb         VARCHAR(6)   NULL,
        Proj_DuplicadoNaPrimConta  CHAR(1)      NULL,
        CriadoPor                  VARCHAR(60)  NULL,
        CriadoEm                   DATETIME     NULL,
        AlteradoPor                VARCHAR(60)  NULL,
        AlteradoEm                 DATETIME     NULL
    );
");

execute("
IF OBJECT_ID('msoft.ProjetoCentro') IS NULL
    CREATE TABLE msoft.ProjetoCentro (
        ProjCentro_Id          INT IDENTITY(1,1) PRIMARY KEY,
        Proj_Id                INT NOT NULL
            REFERENCES msoft.Projeto(Proj_Id) ON DELETE CASCADE,
        ProjCentro_Grupo       CHAR(1) NOT NULL DEFAULT 'U',  -- U/I/O
        Centro_CodC            CHAR(9) NOT NULL,
        Centro_Nome            VARCHAR(100) NOT NULL,
        ProjCentro_Selecionado CHAR(1) NOT NULL DEFAULT 'N',
        ProjCentro_Metodologia CHAR(1) NOT NULL DEFAULT '',   -- E/F/A ou '' em branco
        ProjCentro_Ordem       INT NOT NULL DEFAULT 0
    );
");

execute("
IF OBJECT_ID('msoft.ProjetoCentro') IS NOT NULL
   AND NOT EXISTS (SELECT 1 FROM sys.indexes
                   WHERE name = 'UX_ProjetoCentro' AND object_id = OBJECT_ID('msoft.ProjetoCentro'))
    CREATE UNIQUE INDEX UX_ProjetoCentro
        ON msoft.ProjetoCentro (Proj_Id, ProjCentro_Grupo, Centro_CodC);
");

execute("
IF OBJECT_ID('msoft.ProjetoElemento') IS NULL
    CREATE TABLE msoft.ProjetoElemento (
        PE_Id                INT IDENTITY(1,1) PRIMARY KEY,
        Proj_Id              INT NOT NULL
            REFERENCES msoft.Projeto(Proj_Id) ON DELETE CASCADE,
        PE_Item              INT NOT NULL,
        PE_Titulo            VARCHAR(40) NOT NULL,
        PE_NumerodeUnidades  INT NOT NULL DEFAULT 0
    );
");

execute("
IF OBJECT_ID('msoft.ProjetoElemento') IS NOT NULL
   AND NOT EXISTS (SELECT 1 FROM sys.indexes
                   WHERE name = 'UX_ProjetoElemento' AND object_id = OBJECT_ID('msoft.ProjetoElemento'))
    CREATE UNIQUE INDEX UX_ProjetoElemento
        ON msoft.ProjetoElemento (Proj_Id, PE_Item);
");

execute("
IF OBJECT_ID('msoft.ProjetoBaseLine') IS NULL
    CREATE TABLE msoft.ProjetoBaseLine (
        ProjBaseLine_Id           INT IDENTITY(1,1) PRIMARY KEY,
        Proj_Id                   INT NOT NULL
            REFERENCES msoft.Projeto(Proj_Id) ON DELETE CASCADE,
        ProjBaseLine_Numero       INT NOT NULL,
        ProjBaseLine_Valor        NUMERIC(18,2) NULL,
        ProjBaseLine_DataBase     DATE NULL,
        Moe_Cod                   VARCHAR(4) NULL,
        ProjBaseLine_Deslocamento INT NULL
    );
");

echo "Tabelas msoft.Projeto* verificadas/criadas.\n";
