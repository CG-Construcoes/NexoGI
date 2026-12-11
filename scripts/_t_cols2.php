<?php
require "/var/www/msoft/app/bootstrap.php";
$bb='dbTREINO_CV';
$cols = ['Nop_Cod','Audit_Insert_UserName','Audit_UserName','Ent_DocNumero','Ent_DocSerie','EntItem_Item','EntItem_Especificacao','Ent_Natureza','Ent_DocNumero_COMPL','TitaPag_DocNumero','Ficha_Numero','Ent_Item','EntItemApl_Item','TitaPag_ParNumero','TitaPag_SParNumero','Cre_Cod','EntDocTipo_Cod','Usuario_Instrucao','Instrucao_Cod','CHV_NFE_CV','Ent_CartaoCredito','EntAval_ItemCod','EntAval_ItemValue','EntAval_ItemObs'];
foreach (['Documento_de_Entrada','Documento_de_Entrada_Item','Documento_de_Entrada_Item_Apl','Titulos_a_Pagar','Documento_de_Entrada_Avaliacao','Aviso_de_Recebimento','Sequenciais','SequenciaisRange','Documentos_Digitalizados','Documentos_Digitalizados_Item','Auditoria_LogEventos','Titulos_a_Pagar_Classificacao','Titulos_a_Pagar_Cla_FatDir','Documento_de_Entrada_Item_Cla_FatDir'] as $t) {
    $r = query("SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH L FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME=? AND COLUMN_NAME IN ('".implode("','",$cols)."')", [$t], $bb);
    foreach ($r as $c) echo "$t.{$c['COLUMN_NAME']} {$c['DATA_TYPE']}({$c['L']})\n";
}
