USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraNaturezaDocumentodeEntrada]    Data do Script: 09/12/2026 17:30:14 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO


--@UPDATE=228
CREATE PROCEDURE [dbo].[spGeraNaturezaDocumentodeEntrada] @Ent_Numero INT
AS
     CREATE TABLE #GO_Natureza
     (Sequencial     INT, 
      Assunto_Origem CHAR(3), 
      Assunto_Cod    CHAR(2), 
      GO_Cod         CHAR(4), 
      GO_Titulo      CHAR(35), 
      GO_Natureza    TEXT
     );

     -- Necessario para contornar a impossibilidade de declarar uma variavel local como "text"
     CREATE TABLE #Ent_Natureza
     (Ent_Natureza TEXT
     );
     DECLARE navDocEntItem CURSOR LOCAL STATIC
     FOR SELECT EI.Assunto_Origem, 
                EI.Assunto_Cod, 
                EI.GO_Cod, 
                GoGlo.GO_Titulo, 
                COALESCE(EI.EntItem_Especificacao, SubGoGlo.SubGO_Titulo)
         FROM((dbo.Documento_de_Entrada_Item EI
               LEFT OUTER JOIN dbo.SubGrupo_Orcamentario_Global_Base SubGoGlo ON(EI.Assunto_Cod = SubGoGlo.Assunto_Cod)
                                                                                AND (EI.SubGO_Cod = SubGoGlo.SubGO_Cod)
                                                                                AND (EI.Assunto_Origem = SubGoGlo.Assunto_Origem)
                                                                                AND (EI.GO_Cod = SubGoGlo.GO_Cod))
               LEFT OUTER JOIN dbo.Grupo_Orcamentario_Global_Base GoGlo ON(EI.Assunto_Cod = GoGlo.Assunto_Cod)
                                                                          AND (EI.Assunto_Origem = GoGlo.Assunto_Origem)
                                                                          AND (EI.GO_Cod = GoGlo.GO_Cod))
               LEFT OUTER JOIN dbo.Insumo Ins ON(EI.Insumo_Cod = Ins.Insumo_Cod)
         WHERE EI.Ent_Numero = @Ent_Numero;
     DECLARE @ptrval BINARY(16);
     DECLARE @ptrvalOrigem BINARY(16);
     DECLARE @Sequencial INT, @Assunto_Origem CHAR(3), @Assunto_Cod CHAR(2), @GO_Cod CHAR(4), @GO_Titulo CHAR(35), @Item_Titulo CHAR(35), @Item_TituloGrava VARCHAR(37);
     SELECT @Sequencial = 0;
     DECLARE @PosTxt INT;
     OPEN navDocEntItem;
     FETCH NEXT FROM navDocEntItem INTO @Assunto_Origem, @Assunto_Cod, @GO_Cod, @GO_Titulo, @Item_Titulo;
     WHILE @@FETCH_STATUS = 0
         BEGIN
             IF NOT EXISTS
             (
                 SELECT *
                 FROM #GO_Natureza
                 WHERE Assunto_Origem = @Assunto_Origem
                       AND Assunto_Cod = @Assunto_Cod
                       AND GO_Cod = @GO_Cod
             )
                 BEGIN
                     SELECT @Sequencial = @Sequencial + 1;
                     INSERT INTO #GO_Natureza
                     (Sequencial, 
                      Assunto_Origem, 
                      Assunto_Cod, 
                      GO_Cod, 
                      GO_Titulo, 
                      GO_Natureza
                     )
                     VALUES
                     (@Sequencial, 
                      @Assunto_Origem, 
                      @Assunto_Cod, 
                      @GO_Cod, 
                      @GO_Titulo, 
                      RTRIM(@Item_Titulo)
                     );
             END;
                 ELSE
                 BEGIN
                     SELECT @ptrval = TEXTPTR(GO_Natureza)
                     FROM #GO_Natureza
                     WHERE Assunto_Origem = @Assunto_Origem
                           AND Assunto_Cod = @Assunto_Cod
                           AND GO_Cod = @GO_Cod;
                     SELECT @Item_TituloGrava = ('; ' + RTRIM(@Item_Titulo));
                     SELECT @PosTxt = PATINDEX(RTRIM(@Item_Titulo), GO_Natureza)
                     FROM #GO_Natureza
                     WHERE Assunto_Origem = @Assunto_Origem
                           AND Assunto_Cod = @Assunto_Cod
                           AND GO_Cod = @GO_Cod;
                     IF @PosTxt = 0
                        OR @PosTxt IS NULL
                         UPDATETEXT #GO_Natureza.GO_Natureza @ptrval NULL 0 @Item_TituloGrava;
                     --UPDATE #GO_Natureza SET GO_Natureza = GO_Natureza + '; ' + RTrim(@Item_Titulo) 
                     --  WHERE Assunto_Origem=@Assunto_Origem and Assunto_Cod=@Assunto_Cod and GO_Cod=@GO_Cod
             END;
             FETCH NEXT FROM navDocEntItem INTO @Assunto_Origem, @Assunto_Cod, @GO_Cod, @GO_Titulo, @Item_Titulo;
         END;
     CLOSE navDocEntItem;
     DEALLOCATE navDocEntItem;
     INSERT INTO #Ent_Natureza
     VALUES('');
     DECLARE @MaxGOItens INTEGER;
     DECLARE @GO_NaturezaSeparadorGrava VARCHAR(37);
     SELECT @MaxGOItens = @Sequencial;
     SELECT @Sequencial = 0;
     WHILE @Sequencial < @MaxGOItens
         BEGIN
             SELECT @Sequencial = @Sequencial + 1;
             SELECT @ptrvalOrigem = TEXTPTR(GO_Natureza), 
                    @GO_NaturezaSeparadorGrava = RTRIM(GO_Titulo) + ': '
             FROM #GO_Natureza
             WHERE Sequencial = @Sequencial;
             SELECT @ptrval = TEXTPTR(Ent_Natureza)
             FROM #Ent_Natureza;
             UPDATETEXT #Ent_Natureza.Ent_Natureza @ptrval NULL 0 @GO_NaturezaSeparadorGrava;
             UPDATETEXT #Ent_Natureza.Ent_Natureza @ptrval NULL 0 #GO_Natureza.GO_Natureza @ptrvalOrigem;
             --UPDATE #Ent_Natureza 
             --  SET Ent_Natureza = #Ent_Natureza.Ent_Natureza + RTrim(#GO_Natureza.GO_Titulo) + ': ' + #GO_Natureza.GO_Natureza +  
             --                                 case when @Sequencial < @MaxGOItens then CHAR(13) else '' end
             -- FROM #Ent_Natureza, #GO_Natureza 
             -- WHERE Sequencial = @Sequencial
         END;
     UPDATE Documento_de_Entrada
       SET 
           Ent_Natureza = substring(#Ent_Natureza.Ent_Natureza, 1, 100)
     FROM #Ent_Natureza
     WHERE Documento_de_Entrada.Ent_Numero = @Ent_Numero;
GO

