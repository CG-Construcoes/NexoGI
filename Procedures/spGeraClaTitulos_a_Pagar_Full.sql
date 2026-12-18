USE [dbTREINO_MGA]
GO

/****** Objeto:  StoredProcedure [dbo].[spGeraClaTitulos_a_Pagar_Full]    Data do Script: 09/12/2026 17:37:17 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

/*INF-12186 */

 CREATE PROCEDURE [dbo].[spGeraClaTitulos_a_Pagar_Full]

     @Ent_Numero INT,

     @TitaPag_Numero INT = NULL,

     @ConsideraParLiq CHAR(1) = 'N'

 AS

 BEGIN

 DECLARE @Total_APagar NUMERIC(13,2);

 DECLARE @titapag_valor NUMERIC(13,2),

         @titapag_encargosfin NUMERIC(13,2),

         @titapag_multa NUMERIC(13,2),

         @titapag_acrescimos NUMERIC(13,2),

         @titapag_descontos NUMERIC(13,2),

         @titapag_descontoadiantamento NUMERIC(13,2),

         @titapag_valorliquido NUMERIC(13,2);

 DECLARE @ValorBase NUMERIC(13,2);

 DECLARE @MovFinNatureza_Cod CHAR(2);

 DECLARE @Assunto_Origem_JurosdeMora CHAR(3),

         @Assunto_Cod_JurosdeMora CHAR(2),

         @GO_Cod_JurosdeMora CHAR(4),

         @SubGO_Cod_JurosdeMora CHAR(6);

 DECLARE @Assunto_Origem_JurosdeContrato CHAR(3),

         @Assunto_Cod_JurosdeContrato CHAR(2),

         @GO_Cod_JurosdeContrato CHAR(4),

         @SubGO_Cod_JurosdeContrato CHAR(6);

 DECLARE @Assunto_Origem_DescontosObtidos CHAR(3),

         @Assunto_Cod_DescontosObtidos CHAR(2),

         @GO_Cod_DescontosObtidos CHAR(4),

         @SubGO_Cod_DescontosObtidos CHAR(6);

 DECLARE @Assunto_Origem_DC CHAR(3),

         @Assunto_Cod_DC CHAR(2),

         @GO_Cod_DC CHAR(4),

         @SubGO_Cod_DC CHAR(6);

 DECLARE @Assunto_Origem_AD VARCHAR(3),

         @Assunto_Cod_AD VARCHAR(2),

         @GO_Cod_AD VARCHAR(4),

         @SubGO_Cod_AD VARCHAR(6);

 SELECT

     @Assunto_Origem_JurosdeMora = SUBSTRING(ParamGlo_Valor,2,3),

     @Assunto_Cod_JurosdeMora = SUBSTRING(ParamGlo_Valor,6,2),

     @GO_Cod_JurosdeMora = SUBSTRING(ParamGlo_Valor,9,4),

     @SubGO_Cod_JurosdeMora = SUBSTRING(ParamGlo_Valor,14,6)

 FROM ParametrosGlobais

 WHERE ParamGlo_Nome = 'Classificacao_JurosdeMora';

 IF NOT EXISTS (SELECT * FROM ParametrosGlobais WHERE ParamGlo_Nome = 'Classificacao_JurosdeContrato')

 BEGIN

     SET @Assunto_Origem_JurosdeContrato = @Assunto_Origem_JurosdeMora;

     SET @Assunto_Cod_JurosdeContrato = @Assunto_Cod_JurosdeMora;

     SET @GO_Cod_JurosdeContrato = @GO_Cod_JurosdeMora;

     SET @SubGO_Cod_JurosdeContrato = @SubGO_Cod_JurosdeMora;

 END

 ELSE

 BEGIN

     SELECT

         @Assunto_Origem_JurosdeContrato = SUBSTRING(ParamGlo_Valor,2,3),

         @Assunto_Cod_JurosdeContrato = SUBSTRING(ParamGlo_Valor,6,2),

         @GO_Cod_JurosdeContrato = SUBSTRING(ParamGlo_Valor,9,4),

         @SubGO_Cod_JurosdeContrato = SUBSTRING(ParamGlo_Valor,14,6)

     FROM ParametrosGlobais

     WHERE ParamGlo_Nome = 'Classificacao_JurosdeContrato';

 END;

 SELECT

     @Assunto_Origem_DescontosObtidos = SUBSTRING(ParamGlo_Valor,2,3),

     @Assunto_Cod_DescontosObtidos = SUBSTRING(ParamGlo_Valor,6,2),

     @GO_Cod_DescontosObtidos = SUBSTRING(ParamGlo_Valor,9,4),

     @SubGO_Cod_DescontosObtidos = SUBSTRING(ParamGlo_Valor,14,6)

 FROM ParametrosGlobais

 WHERE ParamGlo_Nome = 'Classificacao_DescontosObtidos';

 SELECT

     @Assunto_Origem_DC = SUBSTRING(ParamGlo_Valor,2,3),

     @Assunto_Cod_DC = SUBSTRING(ParamGlo_Valor,6,2),

     @GO_Cod_DC = SUBSTRING(ParamGlo_Valor,9,4),

     @SubGO_Cod_DC = SUBSTRING(ParamGlo_Valor,14,6)

 FROM ParametrosGlobais

 WHERE ParamGlo_Nome = 'Classificacao_DescontoComercial';

 SELECT

     @Assunto_Origem_AD = TRIM(SUBSTRING(ParamGlo_Valor,2,3)),

     @Assunto_Cod_AD = TRIM(SUBSTRING(ParamGlo_Valor,6,2)),

     @GO_Cod_AD = TRIM(SUBSTRING(ParamGlo_Valor,9,4)),

     @SubGO_Cod_AD = TRIM(SUBSTRING(ParamGlo_Valor,14,6))

 FROM ParametrosGlobais

 WHERE ParamGlo_Nome = 'Classificacao_DescontoAdiantamento';

 IF @titapag_numero IS NULL

 BEGIN

     DELETE titulos_a_pagar_classificacao_full

     FROM titulos_a_pagar_classificacao_full

     INNER JOIN titulos_a_pagar ON titulos_a_pagar_classificacao_full.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero

     WHERE titulos_a_pagar.ent_numero = @ent_numero

       AND ((COALESCE(titulos_a_pagar.titapag_situacao,'') <> 'L' OR @ConsideraParLiq = 'S')

       OR (COALESCE(titulos_a_pagar.Dev_Numero,0) <> 0));

 END

 ELSE

 BEGIN

     DELETE titulos_a_pagar_classificacao_full

     FROM titulos_a_pagar_classificacao_full

     INNER JOIN titulos_a_pagar ON titulos_a_pagar_classificacao_full.TitaPag_Numero = titulos_a_pagar.TitaPag_Numero

     WHERE titulos_a_pagar.ent_numero = @ent_numero

       AND ((COALESCE(titulos_a_pagar.titapag_situacao,'') <> 'L' OR @ConsideraParLiq = 'S')

       OR (COALESCE(titulos_a_pagar.Dev_Numero,0) <> 0))

       AND titulos_a_pagar.TitaPag_Numero = @titapag_numero;

 END;

 CREATE TABLE #rateio_orccen_1 (

     assunto_origem CHAR(3),

     assunto_cod CHAR(2),

     go_cod CHAR(4),

     subgo_cod CHAR(6),

     empresa_cod CHAR(3),

     filial_cod CHAR(2),

     centro_cod CHAR(4),

     orccen_dc CHAR(1),

     orccen_total NUMERIC(20,2),

     orccen_perc NUMERIC(20,4) NULL

 );

 INSERT INTO dbo.#rateio_orccen_1

 (assunto_origem,assunto_cod,go_cod,subgo_cod,empresa_cod,filial_cod,centro_cod,orccen_total,orccen_dc)

 SELECT

     DocIte.assunto_origem,

     DocIte.assunto_cod,

     DocIte.go_cod,

     DocIte.subgo_cod,

     DocIteApl.empresa_cod,

     DocIteApl.filial_cod,

     DocIteApl.centro_cod,

     SUM(DocIteApl.EntItemApl_Valor),

     'D'

 FROM Documento_de_Entrada_Item DocIte

 INNER JOIN Documento_de_Entrada_Item_Apl DocIteApl

     ON DocIteApl.Ent_Numero = DocIte.Ent_Numero

    AND DocIteApl.EntItem_Numero = DocIte.EntItem_Numero

 WHERE DocIte.Ent_Numero = @Ent_Numero

   AND DocIte.EntItem_TotalItemcomIPI <> 0

 GROUP BY

     DocIte.assunto_origem,

     DocIte.assunto_cod,

     DocIte.go_cod,

     DocIte.subgo_cod,

     DocIteApl.empresa_cod,

     DocIteApl.filial_cod,

     DocIteApl.centro_cod;

 SELECT @Total_APagar = SUM(ISNULL(EntItem_TotalItemcomIPI,0))

 FROM documento_de_entrada_item DocEntIte

 WHERE Ent_Numero = @Ent_Numero;

 UPDATE #rateio_orccen_1

 SET orccen_perc = CASE

     WHEN @Total_APagar <> 0 THEN orccen_total / @Total_APagar

     ELSE 0

 END;

 CREATE TABLE #rateio_parorccen_1 (

     titapag_numero INT,

     parorccen_gid CHAR(1),

     assunto_origem CHAR(3),

     assunto_cod CHAR(2),

     go_cod CHAR(4),

     subgo_cod CHAR(6),

     empresa_cod CHAR(3),

     filial_cod CHAR(2),

     centro_cod CHAR(4),

     parorccen_dc CHAR(1),

     parorccen_total NUMERIC(13,2),

     parorccen_perc NUMERIC(8,4) NULL

 );

    	IF @titapag_numero IS NULL

    	BEGIN

    		DECLARE navDocPar_1 CURSOR LOCAL STATIC

    		FOR

    		SELECT titapag_numero

    			,CASE WHEN (p.Dev_Numero <> 0 AND (SELECT COALESCE(DocDev.Dev_Adi, '')

                                                 FROM dbo.Documento_de_Devolucao DocDev

                                                  WHERE DocDev.Dev_Numero = p.Dev_Numero) = 'S') THEN 'AD'

 				  WHEN (p.Dev_Numero <> 0 AND (SELECT COALESCE(DocDev.Dev_Adi, '')

                                                 FROM dbo.Documento_de_Devolucao DocDev

                                                  WHERE DocDev.Dev_Numero = p.Dev_Numero) = 'N') THEN 'DC'

  			 ELSE d.MovFinNatureza_Cod END

    			,COALESCE(titapag_valor, 0)

    			,COALESCE(titapag_encargosfin, 0)

    			,COALESCE(titapag_multa, 0)

    			,COALESCE(titapag_acrescimos, 0)

    			,COALESCE(titapag_descontos, 0)

    			,COALESCE(titapag_descontoadiantamento, 0)

    			,titapag_valorliquido = COALESCE(titapag_valor, 0) + COALESCE(titapag_encargosfin, 0) + COALESCE(titapag_multa, 0) + COALESCE(titapag_acrescimos, 0) - COALESCE(titapag_descontos, 0) - COALESCE(titapag_descontoadiantamento, 0)

    		FROM titulos_a_pagar p

    			,Documento_de_Entrada d

    		WHERE p.ent_numero = @ent_numero

    			AND p.Ent_Numero = d.Ent_Numero

    			AND TitaPag_NatPag = 'c';

    	END;

    	ELSE

    	BEGIN

    		DECLARE navDocPar_1 CURSOR LOCAL STATIC

    		FOR

    		SELECT titapag_numero

    			,CASE WHEN (p.Dev_Numero <> 0 AND (SELECT COALESCE(DocDev.Dev_Adi, '')

                                                 FROM dbo.Documento_de_Devolucao DocDev

                                                  WHERE DocDev.Dev_Numero = p.Dev_Numero) = 'S') THEN 'AD'

 				  WHEN (p.Dev_Numero <> 0 AND (SELECT COALESCE(DocDev.Dev_Adi, '')

                                                 FROM dbo.Documento_de_Devolucao DocDev

                                                  WHERE DocDev.Dev_Numero = p.Dev_Numero) = 'N') THEN 'DC'

 			 ELSE d.MovFinNatureza_Cod END

    			,COALESCE(titapag_valor, 0)

    			,COALESCE(titapag_encargosfin, 0)

    			,COALESCE(titapag_multa, 0)

    			,COALESCE(titapag_acrescimos, 0)

    			,COALESCE(titapag_descontos, 0)

    			,COALESCE(titapag_descontoadiantamento, 0)

    			,titapag_valorliquido = COALESCE(titapag_valor, 0) + COALESCE(titapag_encargosfin, 0) + COALESCE(titapag_multa, 0) + COALESCE(titapag_acrescimos, 0) - COALESCE(titapag_descontos, 0) - COALESCE(titapag_descontoadiantamento, 0)

    		FROM titulos_a_pagar p

    			,Documento_de_Entrada d

    		WHERE p.ent_numero = @ent_numero

    			AND titapag_numero = @titapag_numero

    			AND p.Ent_Numero = d.Ent_Numero

    			AND TitaPag_NatPag = 'c';

    	END;

    	OPEN navDocPar_1;

    	FETCH NEXT

    	FROM navDocPar_1

    	INTO @titapag_numero

    		,@MovFinNatureza_Cod

    		,@titapag_valor

    		,@titapag_encargosfin

    		,@titapag_multa

    		,@titapag_acrescimos

    		,@titapag_descontos

    		,@titapag_descontoadiantamento

    		,@titapag_valorliquido;

    	WHILE @@fetch_status = 0

    	BEGIN

    		INSERT INTO #rateio_parorccen_1 (

    			titapag_numero

    			,parorccen_gid

    			,assunto_origem

    			,assunto_cod

    			,go_cod

    			,subgo_cod

    			,empresa_cod

    			,filial_cod

    			,centro_cod

    			,parorccen_total

    			,parorccen_dc

    			)

    		SELECT @titapag_numero

    			,'O'

    			,assunto_origem

    			,assunto_cod

    			,go_cod

    			,subgo_cod

    			,empresa_cod

    			,filial_cod

    			,centro_cod

    			,titapagcla_valor

    			,titapagcla_dc

    		FROM Titulos_a_Pagar_Classificacao

    		WHERE TitaPag_Numero = @TitaPag_Numero;

    		IF (@titapag_acrescimos + @titapag_multa + @titapag_encargosfin) <> 0

    		BEGIN

    			IF (@MovFinNatureza_Cod = 'EB')

    				OR (@MovFinNatureza_Cod = 'EA')

    				OR (@MovFinNatureza_Cod = 'EE')

    				OR (@MovFinNatureza_Cod = 'EI')

    				OR (@MovFinNatureza_Cod = 'PF')

    				OR (@MovFinNatureza_Cod = 'PJ')

    			BEGIN

    				INSERT INTO #rateio_parorccen_1 (

    					titapag_numero

    					,parorccen_gid

    					,assunto_origem

    					,assunto_cod

    					,go_cod

    					,subgo_cod

    					,empresa_cod

    					,filial_cod

    					,centro_cod

    					,parorccen_total

    					,parorccen_dc

    					)

    				SELECT @titapag_numero

    					,'A'

    					,@assunto_origem_JurosdeContrato

    					,@assunto_cod_JurosdeContrato

    					,@go_cod_JurosdeContrato

    					,@subgo_cod_JurosdeContrato

    					,empresa_cod

    					,filial_cod

    					,centro_cod

    					,SUM((@titapag_acrescimos + @titapag_multa + @titapag_encargosfin) * orccen_perc)

    					,'D'

    				FROM #rateio_orccen_1

    				GROUP BY empresa_cod

    					,filial_cod

    					,centro_cod;

    			END;

    			ELSE

    			BEGIN

    				IF @MovFinNatureza_Cod = 'AD'

    				BEGIN

                     IF (@Assunto_Origem_AD IS NOT NULL) AND (@Assunto_Origem_AD <> '')

                     BEGIN

    					    INSERT INTO #rateio_parorccen_1 (

    						    titapag_numero

    						    ,parorccen_gid

    						    ,assunto_origem

    						    ,assunto_cod

    						    ,go_cod

    						    ,subgo_cod

    						    ,empresa_cod

    						    ,filial_cod

    						    ,centro_cod

    						    ,parorccen_total

    						    ,parorccen_dc

    						    )

    					    SELECT @titapag_numero

    						    ,'A'

    						    ,@Assunto_Origem_AD

    						    ,@Assunto_Cod_AD

    						    ,@GO_Cod_AD

    						    ,@SubGO_Cod_AD

    						    ,empresa_cod

    						    ,filial_cod

    						    ,centro_cod

    						    ,SUM((@titapag_acrescimos + @titapag_multa + @titapag_encargosfin) * orccen_perc)

    						    ,'D'

    					    FROM #rateio_orccen_1

    					    GROUP BY empresa_cod

    						    ,filial_cod

    						    ,centro_cod;

                     END

                     ELSE

                     BEGIN

                         INSERT INTO #rateio_parorccen_1 (

    						    titapag_numero

    						    ,parorccen_gid

    						    ,assunto_origem

    						    ,assunto_cod

    						    ,go_cod

    						    ,subgo_cod

    						    ,empresa_cod

    						    ,filial_cod

    						    ,centro_cod

    						    ,parorccen_total

    						    ,parorccen_dc

    						    )

    					    SELECT @titapag_numero

    						    ,'A'

    						    ,Assunto_Origem

    						    ,Assunto_Cod

    						    ,GO_Cod

    						    ,SubGO_Cod

    						    ,empresa_cod

    						    ,filial_cod

    						    ,centro_cod

    						    ,SUM((@titapag_acrescimos + @titapag_multa + @titapag_encargosfin) * orccen_perc)

    						    ,'D'

    					    FROM #rateio_orccen_1

    					    GROUP BY empresa_cod

    						    ,filial_cod

    						    ,centro_cod

                             ,Assunto_Origem

                             ,Assunto_Cod

                             ,GO_Cod

                             ,SubGO_Cod;

                     END

    				END;

    				ELSE

    				BEGIN

    					INSERT INTO #rateio_parorccen_1 (

    						titapag_numero

    						,parorccen_gid

    						,assunto_origem

    						,assunto_cod

    						,go_cod

    						,subgo_cod

    						,empresa_cod

    						,filial_cod

    						,centro_cod

    						,parorccen_total

    						,parorccen_dc

    						)

    					SELECT @titapag_numero

    						,'A'

    						,@assunto_origem_JurosdeMora

    						,@assunto_cod_JurosdeMora

    						,@go_cod_JurosdeMora

    						,@subgo_cod_JurosdeMora

    						,empresa_cod

    						,filial_cod

    						,centro_cod

    						,SUM((@titapag_acrescimos + @titapag_multa + @titapag_encargosfin) * orccen_perc)

    						,'D'

    					FROM #rateio_orccen_1

    					GROUP BY empresa_cod

    						,filial_cod

    						,centro_cod;

    				END;

    			END;

    			SET @ValorBase = @titapag_acrescimos + @titapag_multa + @titapag_encargosfin;

    			EXECUTE spTOOLS_GeraDocClaFullAjuste @ValorBase, @titapag_numero, 'A';

    		END;

    		IF (@titapag_descontos) <> 0

    		BEGIN

    			IF @MovFinNatureza_Cod = 'AD'

    			BEGIN

                 IF (@Assunto_Origem_AD IS NOT NULL AND @Assunto_Origem_AD <> '')

                 BEGIN

    				    INSERT INTO #rateio_parorccen_1 (

    					    titapag_numero

    					    ,parorccen_gid

    					    ,assunto_origem

    					    ,assunto_cod

    					    ,go_cod

    					    ,subgo_cod

    					    ,empresa_cod

    					    ,filial_cod

    					    ,centro_cod

    					    ,parorccen_total

    					    ,parorccen_dc

    					    )

    				    SELECT @titapag_numero

    					    ,'D'

    					    ,@Assunto_Origem_AD

    					    ,@Assunto_Cod_AD

    					    ,@GO_Cod_AD

    					    ,@SubGO_Cod_AD

    					    ,empresa_cod

    					    ,filial_cod

    					    ,centro_cod

    					    ,SUM((@titapag_descontos) * orccen_perc)

    					    ,'C'

    				    FROM #rateio_orccen_1

    				    GROUP BY empresa_cod

    					    ,filial_cod

    					    ,centro_cod;

                 END

                 ELSE

                 BEGIN

                     INSERT INTO #rateio_parorccen_1 (

    					    titapag_numero

    					    ,parorccen_gid

    					    ,assunto_origem

    					    ,assunto_cod

    					    ,go_cod

    					    ,subgo_cod

    					    ,empresa_cod

    					    ,filial_cod

    					    ,centro_cod

    					    ,parorccen_total

    					    ,parorccen_dc

    					    )

    				    SELECT @titapag_numero

    					    ,'D'

    					    ,Assunto_Origem

    					    ,Assunto_Cod

    					    ,GO_Cod

    					    ,SubGO_Cod

    					    ,empresa_cod

    					    ,filial_cod

    					    ,centro_cod

    					    ,SUM((@titapag_descontos) * orccen_perc)

    					    ,'C'

    				    FROM #rateio_orccen_1

    				    GROUP BY empresa_cod

    					    ,filial_cod

    					    ,centro_cod

                         ,Assunto_Origem

    					    ,Assunto_Cod

    					    ,GO_Cod

    					    ,SubGO_Cod;

                 END

    			END;

 			IF @MovFinNatureza_Cod = 'DC'

    			BEGIN

    				INSERT INTO #rateio_parorccen_1 (

    					titapag_numero

    					,parorccen_gid

    					,assunto_origem

    					,assunto_cod

    					,go_cod

    					,subgo_cod

    					,empresa_cod

    					,filial_cod

    					,centro_cod

    					,parorccen_total

    					,parorccen_dc

    					)

    				SELECT @titapag_numero

    					,'D'

    					,@Assunto_Origem_DC

    					,@Assunto_Cod_DC

    					,@GO_Cod_DC

    					,@SubGO_Cod_DC

    					,empresa_cod

    					,filial_cod

    					,centro_cod

    					,SUM((@titapag_descontos) * orccen_perc)

    					,'C'

    				FROM #rateio_orccen_1

    				GROUP BY empresa_cod

    					,filial_cod

    					,centro_cod;

    			END;

    			ELSE

    			BEGIN

    				INSERT INTO #rateio_parorccen_1 (

    					titapag_numero

    					,parorccen_gid

    					,assunto_origem

    					,assunto_cod

    					,go_cod

    					,subgo_cod

    					,empresa_cod

    					,filial_cod

    					,centro_cod

    					,parorccen_total

    					,parorccen_dc

    					)

    				SELECT @titapag_numero

    					,'D'

    					,@Assunto_Origem_DescontosObtidos

  					,@Assunto_Cod_DescontosObtidos

  					,@GO_Cod_DescontosObtidos

  					,@SubGO_Cod_DescontosObtidos

    					,empresa_cod

    					,filial_cod

    					,centro_cod

    					,SUM((@titapag_descontos) * orccen_perc)

    					,'C'

    				FROM #rateio_orccen_1

    				GROUP BY empresa_cod

    					,filial_cod

    					,centro_cod;

    			END;

    			SET @ValorBase = @titapag_descontos;

    			EXECUTE spTOOLS_GeraDocClaFullAjuste @ValorBase, @titapag_numero, 'D';

    		END;

    		IF EXISTS (

    				SELECT *

    				FROM dbo.Titulos_a_Pagar TitaPag

    				WHERE TitaPag.titapag_numero = @titapag_numero

    					AND TitaPag.TitaPag_DescontoAdiantamento <> 0

    					AND TitaPag_NatPag = 'c'

    				)

    		BEGIN

          

 			IF (@Assunto_Origem_AD IS NOT NULL) AND (@Assunto_Origem_AD <> '')

 			BEGIN

 				INSERT INTO #rateio_parorccen_1 (

    					titapag_numero

    					,parorccen_gid

    					,assunto_origem

   					,assunto_cod

    					,go_cod

    					,subgo_cod

    					,empresa_cod

    					,filial_cod

   					,centro_cod

    					,parorccen_total

    					,parorccen_dc

    					)

    				SELECT @titapag_numero

    					,'I'

    					,@Assunto_Origem_AD

    					,@Assunto_Cod_AD

    					,@GO_Cod_AD

    					,@SubGO_Cod_AD

    					,Empresa_Cod

    					,Filial_Cod

    					,Centro_Cod

    					,SUM((@titapag_descontoadiantamento) * orccen_perc)

    					,'C'

    				FROM #rateio_orccen_1

    				GROUP BY empresa_cod

    					,filial_cod

    					,centro_cod;

 			END

 			ELSE

 			BEGIN

                INSERT INTO #rateio_parorccen_1 (

    					titapag_numero

    					,parorccen_gid

    					,assunto_origem

   					,assunto_cod

    					,go_cod

    					,subgo_cod

    					,empresa_cod

    					,filial_cod

   					,centro_cod

    					,parorccen_total

    					,parorccen_dc

    					)

 				SELECT @titapag_numero

    					,'I'

    					,Assunto_Origem

    					,Assunto_Cod

    					,GO_Cod

    					,SubGO_Cod

    					,Empresa_Cod

    					,Filial_Cod

    					,Centro_Cod

    					,SUM((@titapag_descontoadiantamento) * orccen_perc)

    					,'C'

    				FROM #rateio_orccen_1

    				GROUP BY empresa_cod

    					,filial_cod

    					,centro_cod

                     ,Assunto_Origem

    					,Assunto_Cod

    					,GO_Cod

    					,SubGO_Cod;

 			END

    			SET @ValorBase = @titapag_descontoadiantamento;

    			EXECUTE spTOOLS_GeraDocClaFullAjuste @ValorBase, @titapag_numero, 'I';

    		END;

    		FETCH NEXT

    		FROM navDocPar_1

    		INTO @titapag_numero

    			,@MovFinNatureza_Cod

    			,@titapag_valor

    			,@titapag_encargosfin

    			,@titapag_multa

    			,@titapag_acrescimos

    			,@titapag_descontos

    			,@titapag_descontoadiantamento

    			,@titapag_valorliquido;

    	END;

    	CLOSE navDocPar_1;

    	DEALLOCATE navDocPar_1;

    	INSERT INTO titulos_a_pagar_classificacao_full (

    		titapag_numero

    		,assunto_origem

    		,assunto_cod

    		,go_cod

    		,subgo_cod

    		,empresa_cod

    		,filial_cod

    		,centro_cod

    		,titapagcla_dc

    		,titapagcla_valor

    		)

    	SELECT ratcen.titapag_numero

    		,ratcen.assunto_origem

    		,ratcen.assunto_cod

    		,ratcen.go_cod

    		,ratcen.subgo_cod

    		,ratcen.empresa_cod

    		,ratcen.filial_cod

    		,ratcen.centro_cod

         ,parorccen_dc = CASE WHEN SUM(ratcen.parorccen_total * CASE WHEN ratcen.parorccen_dc = 'D' THEN -1 ELSE 1 END) > 0 THEN 'C' ELSE 'D' END

         ,ABS(SUM(ratcen.parorccen_total * CASE WHEN ratcen.parorccen_dc = 'D' THEN -1 ELSE 1 END))

    	FROM #rateio_parorccen_1 ratcen

    		,titulos_a_pagar titapag

    	WHERE ratcen.titapag_numero = titapag.titapag_numero

    		AND ((ISNULL(titapag.titapag_situacao, '') <> 'L' OR @ConsideraParLiq = 'S') OR (COALESCE(titapag.Dev_Numero,0) <> 0))

    	GROUP BY ratcen.titapag_numero

    		,ratcen.assunto_origem

    		,ratcen.assunto_cod

    		,ratcen.go_cod

    		,ratcen.subgo_cod

    		,ratcen.empresa_cod

    		,ratcen.filial_cod

   		,ratcen.centro_cod

 END
GO

