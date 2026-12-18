<?php
/** Cadastro de Projetos — tres modos:
 *  'legado': ficha somente leitura do ERP (frEngProjetos), inalterada.
 *  'novo'/'editar': cadastro editavel gravado em CGGestao (msoft.Projeto*). */
$modo = $modo ?? 'novo';
$fmtD = static fn(?string $d): string =>
    $d ? date('d/m/Y H:i', strtotime((string) $d)) : '';
$fmtDate = static fn($d): string =>
    $d ? substr((string) $d, 0, 10) : '';

if ($modo === 'legado') {
    $f = $ficha ?? null;
    $ro = ' readonly tabindex="-1"';
} else {
    $n = $novo ?? [];
    $podeGravar = ($modo === 'editar') ? ($podeAlterar ?? false) : ($podeInserir ?? false);
}
?>
<style>
.proj-ficha { background: #e9edf3; border: 1px solid var(--border-strong); border-radius: 6px; padding: 10px 12px 8px; }
.proj-linha { display: flex; gap: 8px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 6px; }
.proj-campo label { display: block; font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; color: var(--text-muted); margin-bottom: 2px; }
.proj-campo input, .proj-campo select, .proj-campo textarea { font-size: 12px; padding: 3px 6px; height: 24px; border: 1px solid var(--border-strong); border-radius: 4px; background: #fff; color: var(--text-main); width: 100%; box-sizing: border-box; }
.proj-campo input[readonly], .proj-campo textarea[readonly] { background: #f4f6fa; }
.proj-campo textarea { height: auto; resize: none; }
.proj-cod { display: flex; gap: 3px; align-items: flex-end; }
.proj-cod .proj-campo { width: 90px; }
.proj-lupa { height: 24px; width: 26px; border: 1px solid var(--border-strong); border-radius: 4px; background: #fff; cursor: pointer; padding: 0; font-size: 13px; line-height: 1; }
.proj-nome { flex: 1; min-width: 260px; }
.proj-ef { width: 110px; }
.proj-cli { width: 260px; }
.proj-tipo { width: 130px; }
.proj-edital { width: 110px; }
.proj-cidade { width: 170px; }
.proj-pais { width: 110px; }
.proj-uf { width: 70px; }
.proj-origem { width: 220px; }
.proj-obj { flex: 1; min-width: 300px; }
.proj-abas { margin-top: 8px; }
.proj-abas-nav { display: flex; gap: 2px; }
.proj-abas-nav button { border: 1px solid var(--border-strong); border-bottom: 0; border-radius: 6px 6px 0 0; background: #d8dfe9; padding: 5px 18px; font-size: 12px; cursor: pointer; color: var(--text-main); }
.proj-abas-nav button.ativa { background: #fff; font-weight: 600; }
.proj-aba { border: 1px solid var(--border-strong); border-radius: 0 6px 6px 6px; background: #fff; padding: 10px; }
.proj-aba[hidden] { display: none; }
.proj-grids { display: flex; gap: 14px; flex-wrap: wrap; }
.proj-grids[hidden] { display: none; }
.proj-grid { flex: 1; min-width: 0; }
.proj-grid-tit { background: #397c80; color: #fff; font-size: 12px; font-weight: 600; text-align: center; padding: 4px; border-radius: 4px 4px 0 0; }
.proj-grid .tabela-responsiva { max-height: 240px; overflow: auto; border: 1px solid var(--border-color); border-top: 0; }
.proj-grid table { width: 100%; }
.proj-grid input[type=text], .proj-grid input[type=number], .proj-grid input[type=date], .proj-grid select { font-size: 11.5px; height: 22px; padding: 1px 4px; border: 1px solid var(--border-color); border-radius: 3px; box-sizing: border-box; width: 100%; }
.proj-cfg { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 8px 16px; }
.proj-cfg .proj-chk { display: flex; align-items: center; gap: 5px; font-size: 11.5px; height: 24px; }
.proj-aud { display: flex; gap: 14px; margin-top: 10px; align-items: flex-end; flex-wrap: wrap; }
.proj-aud .proj-campo { flex: 1; min-width: 220px; }
.proj-ativo { display: flex; align-items: center; gap: 5px; font-size: 11.5px; padding-bottom: 4px; }
.proj-botoes { display: flex; gap: 8px; justify-content: center; margin-top: 12px; }
.proj-botoes a, .proj-botoes span, .proj-botoes button { height: 28px; padding: 0 18px; border: 1px solid var(--border-strong); border-radius: 5px; background: #fff; color: var(--text-main); font-size: 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; cursor: pointer; }
.proj-botoes .proj-off { opacity: .45; cursor: default; }
.proj-botoes .proj-ok { background: #397c80; border-color: #397c80; color: #fff; font-weight: 600; }
.proj-base { display: flex; gap: 6px; align-items: center; margin-bottom: 8px; font-size: 12px; }
.proj-base a { padding: 3px 12px; border: 1px solid var(--border-strong); border-radius: 5px; text-decoration: none; color: var(--text-main); background: #fff; }
.proj-base a.ativo { background: #294e73; color: #fff; border-color: #294e73; }
.proj-lock { font-size: 11px; color: #8a1f1f; margin-top: 6px; }
.proj-grid-bar { display: flex; gap: 6px; align-items: center; padding: 4px 0; }
.proj-grid-bar button { height: 22px; padding: 0 10px; border: 1px solid var(--border-strong); border-radius: 4px; background: #fff; font-size: 11px; cursor: pointer; }
.proj-row-del { border: 0; background: none; color: #a33; cursor: pointer; font-size: 13px; padding: 0 2px; }
.proj-novo-tag { font-size: 11px; font-weight: 700; color: #294e73; margin-left: 6px; }
/* modais */
dialog.proj-cons { width: min(980px, 96vw); max-height: 90vh; margin: auto; padding: 0; border: 1px solid var(--border-color); border-radius: 9px; background: var(--bg-panel, #fff); color: var(--text-main); box-shadow: 0 24px 80px #071a3366; }
dialog.proj-cons::backdrop { background: rgba(8, 24, 44, .48); }
.proj-cons h2 { margin: 0; padding: 10px 16px; background: #294e73; color: #fff; font-size: 15px; }
.proj-cons-f { padding: 10px 16px 4px; display: flex; gap: 8px; align-items: flex-end; flex-wrap: wrap; }
.proj-cons-f label { display: flex; flex-direction: column; font-size: 9.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; color: var(--text-muted); gap: 2px; }
.proj-cons-f input[type=text], .proj-cons-f select { font-size: 12px; padding: 3px 6px; height: 24px; border: 1px solid var(--border-strong); border-radius: 4px; background: var(--bg-input, #fff); color: var(--text-main); box-sizing: border-box; }
.proj-cons-f select { min-width: 150px; }
.proj-cons-f input[name=nome] { width: 280px; }
.proj-cons-f input[name=codigo] { width: 90px; }
.proj-cons-f button.proj-pesq { height: 26px; padding: 0 18px; border: 1px solid #397c80; border-radius: 5px; background: #397c80; color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; }
.proj-cons-status { padding: 2px 16px; font-size: 11px; color: var(--text-muted); min-height: 15px; }
.proj-cons-grid { margin: 0 16px 10px; height: 42vh; overflow: auto; border: 1px solid var(--border-color); border-radius: 5px; }
.proj-cons-grid table { width: 100%; border-collapse: collapse; font-size: 11.5px; }
.proj-cons-grid th { position: sticky; top: 0; background: var(--bg-subtle, #eef2f7); text-align: left; padding: 5px 7px; font-size: 9.5px; text-transform: uppercase; letter-spacing: .3px; white-space: nowrap; }
.proj-cons-grid td { padding: 4px 7px; border-top: 1px solid var(--border-color); white-space: nowrap; }
.proj-cons-grid tbody tr { cursor: pointer; }
.proj-cons-grid tbody tr:hover { background: #dceeff; }
.proj-cons-rod { display: flex; gap: 8px; align-items: center; padding: 0 16px 12px; }
.proj-cons-rod .proj-count { margin-left: auto; font-size: 12px; font-weight: 600; }
.proj-cons-rod button { height: 27px; padding: 0 16px; border: 1px solid var(--border-strong); border-radius: 5px; background: #fff; color: var(--text-main); font-size: 12px; cursor: pointer; }
.proj-orig-nx { color: #294e73; font-weight: 700; }
</style>

<div class="pedidos-coluna">

<?php if ($modo === 'legado'): ?>
<div class="proj-base">
    <span style="font-weight:600">Base:</span>
    <?php foreach (['CONV', 'MGA'] as $b): ?>
        <a href="<?= url('projetos?base=' . $b . '&projeto=' . (int) $proj) ?>" class="<?= $base === $b ? 'ativo' : '' ?>"><?= $b ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($modo === 'legado'): ?>
<?php $f = $ficha ?? null; $ro = ' readonly tabindex="-1"'; ?>
<div class="proj-ficha">
<div class="proj-linha">
    <form method="get" class="proj-cod">
        <input type="hidden" name="base" value="<?= e($base) ?>">
        <div class="proj-campo"><label>Projeto ID</label>
            <input type="text" name="projeto" value="<?= $f ? e((string) $f['Proj_Cod']) : '' ?>"
                   autofocus></div>
        <button type="button" class="proj-lupa" id="proj-lupa" title="Consulta Projetos">&#x1F52D;</button>
    </form>
    <div class="proj-campo proj-nome"><label>Nome do Projeto</label>
        <input type="text" value="<?= e($f['Proj_Nome'] ?? '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-ef"><label>Empresa/Filial</label>
        <input type="text" value="<?= e($f ? trim($f['Empresa_Cod'] . ' ' . $f['Filial_Cod']) : '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-cli"><label>Cliente</label>
        <input type="text" value="<?= e($f ? trim($f['Cli_Cod'] . ' ' . $f['Cli_Nome']) : '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-nome"><label>Responsável Cliente</label>
        <input type="text" value="<?= e($f['Proj_ClienteResponsavel'] ?? '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-tipo"><label>Tipo de Projeto</label>
        <input type="text" value="<?= e($f ? proj_tipo($f['Proj_Tipo']) : '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-edital"><label>Edital</label>
        <input type="text" value="<?= e($f['Proj_Edital'] ?? '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-cidade"><label>Cidade</label>
        <input type="text" value="<?= e($f['Proj_Cidade'] ?? '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-pais"><label>País</label>
        <input type="text" value="<?= e($f ? trim($f['Pais_Cod'] . ' ' . $f['Pais_Nome']) : '') ?>" <?= $ro ?>></div>
    <div class="proj-campo proj-uf"><label>UF</label>
        <input type="text" value="<?= e($f['UF_Sigla'] ?? '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-obj"><label>Objeto do Edital</label>
        <textarea rows="2" <?= $ro ?>><?= e($f['Proj_Objeto'] ?? '') ?></textarea></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-origem"><label>Origem das Composições</label>
        <input type="text" value="<?= e($f['Origem_Titulo'] ?? '') ?>" <?= $ro ?>></div>
</div>

<div class="proj-abas">
    <div class="proj-abas-nav">
        <button type="button" id="proj-aba-el-b" class="ativa">Elementos</button>
        <button type="button" id="proj-aba-cf-b">Configurações</button>
    </div>
    <div class="proj-aba" id="proj-aba-el">
        <div class="proj-grids">
            <div class="proj-grid">
                <div class="proj-grid-tit">Elementos do Projeto</div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:50px">Item</th><th>Título</th><th style="width:110px">Nº de Unidades</th></tr></thead>
                    <tbody>
                    <?php if (!$f || !$f['elementos']): ?>
                        <tr><td colspan="3" class="tabela-vazio">—</td></tr>
                    <?php endif; ?>
                    <?php foreach (($f['elementos'] ?? []) as $el): ?>
                        <tr>
                            <td><?= (int) $el['PE_Item'] ?></td>
                            <td><?= e($el['PE_Titulo']) ?></td>
                            <td style="text-align:right"><?= (int) $el['PE_NumerodeUnidades'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
            <div class="proj-grid">
                <div class="proj-grid-tit">Centros de Negócios</div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:90px">Código</th><th>Centro de Negócio</th><th style="width:60px">Principal</th></tr></thead>
                    <tbody>
                    <?php if (!$f || !$f['centros']): ?>
                        <tr><td colspan="3" class="tabela-vazio">—</td></tr>
                    <?php endif; ?>
                    <?php foreach (($f['centros'] ?? []) as $cn): ?>
                        <tr>
                            <td><?= e($cn['Centro_CodC']) ?></td>
                            <td><?= e($cn['Centro_Nome']) ?></td>
                            <td style="text-align:center"><input type="checkbox" disabled <?= $cn['ProjCentro_Principal'] === 'S' ? 'checked' : '' ?>></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    <div class="proj-aba" id="proj-aba-cf" hidden>
        <div class="proj-cfg">
            <div class="proj-campo"><label>Valor Base Line</label>
                <input type="text" value="<?= e($f && $f['Proj_ValorBL'] !== null ? number_format((float) $f['Proj_ValorBL'], 2, ',', '.') : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Moeda BL</label>
                <input type="text" value="<?= e($f ? trim(($f['Moe_Cod_BL'] ?? '') . ' ' . $f['Moe_Nome_BL']) : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Data Base BL</label>
                <input type="text" value="<?= e($f && $f['DataBase_BL'] ? date('d/m/Y', strtotime((string) $f['DataBase_BL'])) : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Número do Contrato BL</label>
                <input type="text" value="<?= e($f['NumerodoContrato_BL'] ?? '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Deslocamento BL (dias)</label>
                <input type="text" value="<?= e($f && $f['Moe_Deslocamento_BL'] !== null ? (string) (int) $f['Moe_Deslocamento_BL'] : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Tipo Plano de Suprimento</label>
                <input type="text" value="<?= e($f['Proj_TipoPlanoSup'] ?? '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Decimais Composição</label>
                <input type="text" value="<?= e($f && $f['Proj_DecimaisComposicao'] !== null ? (string) (int) $f['Proj_DecimaisComposicao'] : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Decimais Preço Unit.</label>
                <input type="text" value="<?= e($f && $f['Proj_DecimaisPrUnit'] !== null ? (string) (int) $f['Proj_DecimaisPrUnit'] : '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Conta Contábil Custo</label>
                <input type="text" value="<?= e($f['Proj_ContaCtb_Cod_Custo'] ?? '') ?>" <?= $ro ?>></div>
            <div class="proj-campo"><label>Conta Contábil Despesa</label>
                <input type="text" value="<?= e($f['Proj_ContaCtb_Cod_Despesa'] ?? '') ?>" <?= $ro ?>></div>
        </div>
        <div class="proj-grids" style="margin-top:10px">
            <div class="proj-grid">
                <div class="proj-grid-tit">Base Lines</div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:60px">Número</th><th style="width:130px">Valor</th><th style="width:110px">Data Base</th><th style="width:70px">Moeda</th><th>Deslocamento</th></tr></thead>
                    <tbody>
                    <?php if (!$f || !$f['baselines']): ?>
                        <tr><td colspan="5" class="tabela-vazio">—</td></tr>
                    <?php endif; ?>
                    <?php foreach (($f['baselines'] ?? []) as $bl): ?>
                        <tr>
                            <td><?= (int) $bl['ProjBaseLine_Numero'] ?></td>
                            <td style="text-align:right"><?= $bl['ProjBaseLine_Valor'] !== null ? number_format((float) $bl['ProjBaseLine_Valor'], 2, ',', '.') : '' ?></td>
                            <td><?= $bl['ProjBaseLine_DataBase'] ? date('d/m/Y', strtotime((string) $bl['ProjBaseLine_DataBase'])) : '' ?></td>
                            <td><?= e($bl['Moe_Cod']) ?></td>
                            <td><?= $bl['ProjBaseLine_Deslocamento'] !== null ? (int) $bl['ProjBaseLine_Deslocamento'] : '' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="proj-aud">
    <div class="proj-campo"><label>Criado por</label>
        <input type="text" value="<?= e(trim(($f['CriadoPor'] ?? '') . ' ' . $fmtD($f['Audit_Insert_Date'] ?? null))) ?>" <?= $ro ?>></div>
    <div class="proj-campo"><label>Última alteração por</label>
        <input type="text" value="<?= e(trim(($f['AlteradoPor'] ?? '') . ' ' . $fmtD($f['Audit_LastChange'] ?? null))) ?>" <?= $ro ?>></div>
    <label class="proj-ativo"><input type="checkbox" disabled <?= $f && $f['Proj_Ativo'] === 'S' ? 'checked' : '' ?>> Projeto Ativo ?</label>
</div>

<?php if ($f && ($f['obj_locked'] ?? 'N') === 'S'): ?>
    <div class="proj-lock">Registro bloqueado por <?= e($f['lock_username']) ?>
        <?= $f['lock_datelocked'] ? ' em ' . e($fmtD($f['lock_datelocked'])) : '' ?>.</div>
<?php endif; ?>

<div class="proj-botoes">
    <span class="proj-off" title="Projeto legado do ERP — somente leitura">Ok</span>
    <span class="proj-off" title="Projeto legado do ERP — somente leitura">Cancela</span>
    <a href="<?= url('') ?>">Sair</a>
</div>
</div>

<?php else: /* ==================== MODO EDITAVEL (novo/editar) ==================== */ ?>
<?php
$ops = $opcoes ?? [];
$ini = [
    'tipo' => $n['Proj_Tipo'] ?? 'C',
    'centros' => ['U' => [], 'I' => [], 'O' => []],
    'elementos' => [],
    'baselines' => [],
];
foreach (($n['centros'] ?? []) as $c) {
    $ini['centros'][$c['Grupo']][] = [
        'codc' => $c['codc'], 'codcFmt' => $c['codcFmt'], 'nome' => $c['nome'],
        'sel' => $c['sel'], 'met' => $c['met'],
    ];
}
foreach (($n['elementos'] ?? []) as $el) {
    $ini['elementos'][] = ['titulo' => $el['PE_Titulo'], 'unid' => (int) $el['PE_NumerodeUnidades']];
}
foreach (($n['baselines'] ?? []) as $bl) {
    $ini['baselines'][] = [
        'numero' => (int) $bl['ProjBaseLine_Numero'],
        'valor' => $bl['ProjBaseLine_Valor'] !== null ? (float) $bl['ProjBaseLine_Valor'] : null,
        'data' => $fmtDate($bl['ProjBaseLine_DataBase']),
        'moeda' => $bl['Moe_Cod'], 'desl' => $bl['ProjBaseLine_Deslocamento'] !== null ? (int) $bl['ProjBaseLine_Deslocamento'] : null,
    ];
}
$v = static fn(string $k) => e((string) ($n[$k] ?? ''));
?>
<form method="post" action="<?= url('projetos') ?>" id="proj-form">
<?= csrf_campo() ?>
<input type="hidden" name="id" value="<?= (int) ($n['Proj_Id'] ?? 0) ?>">
<input type="hidden" name="centros_json" id="centros_json">
<input type="hidden" name="elementos_json" id="elementos_json">
<input type="hidden" name="baselines_json" id="baselines_json">

<div class="proj-ficha">
<div class="proj-linha">
    <div class="proj-cod">
        <div class="proj-campo"><label>Projeto ID</label>
            <input type="text" value="<?= $modo === 'editar' ? (int) $n['Proj_Id'] : '' ?>" readonly tabindex="-1"
                   placeholder="novo"></div>
        <button type="button" class="proj-lupa" id="proj-lupa" title="Consulta Projetos">&#x1F52D;</button>
        <?php if ($modo === 'novo'): ?><span class="proj-novo-tag">NOVO</span><?php endif; ?>
    </div>
    <div class="proj-campo proj-nome"><label>Nome do Projeto *</label>
        <input type="text" name="Proj_Nome" id="proj-nome-inp" maxlength="60" required
               value="<?= $v('Proj_Nome') ?>" autofocus></div>
    <div class="proj-campo proj-tipo"><label>Tipo de Projeto</label>
        <select name="Proj_Tipo" id="proj-tipo-sel">
            <option value="C" <?= ($n['Proj_Tipo'] ?? 'C') === 'C' ? 'selected' : '' ?>>Contratado</option>
            <option value="P" <?= ($n['Proj_Tipo'] ?? '') === 'P' ? 'selected' : '' ?>>Próprio</option>
        </select></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-cli"><label>Cliente</label>
        <div style="display:flex;gap:3px">
            <input type="hidden" name="Cli_Cod" id="cli-cod" value="<?= $v('Cli_Cod') ?>">
            <input type="text" name="Cli_Nome" id="cli-nome" maxlength="50" value="<?= $v('Cli_Nome') ?>">
            <button type="button" class="proj-lupa" id="cli-lupa" title="Consulta Clientes">&#x1F52D;</button>
        </div></div>
    <div class="proj-campo proj-nome"><label>Responsável Cliente</label>
        <input type="text" name="Proj_ClienteResponsavel" maxlength="50" value="<?= $v('Proj_ClienteResponsavel') ?>"></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-edital"><label>Edital</label>
        <input type="text" name="Proj_Edital" maxlength="40" value="<?= $v('Proj_Edital') ?>"></div>
    <div class="proj-campo proj-cidade"><label>Cidade</label>
        <input type="text" name="Proj_Cidade" maxlength="30" value="<?= $v('Proj_Cidade') ?>"></div>
    <div class="proj-campo proj-pais"><label>País</label>
        <select name="Pais_Cod">
            <option value=""></option>
            <?php foreach (($ops['paises'] ?? []) as $p): ?>
                <option value="<?= e($p['cod']) ?>" <?= ($n['Pais_Cod'] ?? '') === $p['cod'] ? 'selected' : '' ?>><?= e($p['cod'] . ' ' . $p['nome']) ?></option>
            <?php endforeach; ?>
        </select></div>
    <div class="proj-campo proj-uf"><label>UF</label>
        <select name="UF_Sigla">
            <option value=""></option>
            <?php foreach (($ops['estados'] ?? []) as $uf): ?>
                <option value="<?= e($uf['cod']) ?>" <?= ($n['UF_Sigla'] ?? '') === $uf['cod'] ? 'selected' : '' ?>><?= e($uf['cod']) ?></option>
            <?php endforeach; ?>
        </select></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-obj"><label>Objeto do Edital</label>
        <textarea rows="2" name="Proj_Objeto" maxlength="240"><?= $v('Proj_Objeto') ?></textarea></div>
</div>

<div class="proj-linha">
    <div class="proj-campo proj-origem"><label>Origem das Composições</label>
        <select name="CompOrig_Cod">
            <option value=""></option>
            <?php foreach (($ops['origens'] ?? []) as $o): ?>
                <option value="<?= (int) $o['cod'] ?>" <?= (int) ($n['CompOrig_Cod'] ?? 0) === (int) $o['cod'] ? 'selected' : '' ?>><?= e($o['nome']) ?></option>
            <?php endforeach; ?>
        </select></div>
</div>

<div class="proj-abas">
    <div class="proj-abas-nav">
        <button type="button" id="proj-aba-el-b" class="ativa">Elementos</button>
        <button type="button" id="proj-aba-cf-b">Configurações</button>
    </div>
    <div class="proj-aba" id="proj-aba-el">
        <div class="proj-grids">
            <div class="proj-grid">
                <div class="proj-grid-tit">Elementos do Projeto</div>
                <div class="proj-grid-bar">
                    <button type="button" id="el-novo">+ Novo elemento</button>
                </div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:50px">Item</th><th>Título</th><th style="width:110px">Nº de Unidades</th><th style="width:30px"></th></tr></thead>
                    <tbody id="el-linhas"></tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="proj-grids" style="margin-top:10px" id="bloco-cen-U">
            <div class="proj-grid">
                <div class="proj-grid-tit" id="cen-tit-U">Centros de Negócios</div>
                <div class="proj-grid-bar">
                    <button type="button" class="cen-incluir" data-grupo="U">+ Incluir centros</button>
                </div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:100px">Código</th><th>Centro de Negócio</th><th style="width:80px">Selecionado</th><th style="width:170px">Metodologia de Controle</th><th style="width:30px"></th></tr></thead>
                    <tbody id="cen-linhas-U"></tbody>
                </table>
                </div>
            </div>
        </div>
        <div class="proj-grids" style="margin-top:10px" id="bloco-cen-IO" hidden>
            <div class="proj-grid">
                <div class="proj-grid-tit" id="cen-tit-I">- Incorporação</div>
                <div class="proj-grid-bar">
                    <button type="button" class="cen-incluir" data-grupo="I">+ Incluir centros</button>
                </div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:100px">Código</th><th>Centro de Negócio</th><th style="width:80px">Selecionado</th><th style="width:170px">Metodologia de Controle</th><th style="width:30px"></th></tr></thead>
                    <tbody id="cen-linhas-I"></tbody>
                </table>
                </div>
            </div>
            <div class="proj-grid">
                <div class="proj-grid-tit" id="cen-tit-O">- Obra</div>
                <div class="proj-grid-bar">
                    <button type="button" class="cen-incluir" data-grupo="O">+ Incluir centros</button>
                </div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:100px">Código</th><th>Centro de Negócio</th><th style="width:80px">Selecionado</th><th style="width:170px">Metodologia de Controle</th><th style="width:30px"></th></tr></thead>
                    <tbody id="cen-linhas-O"></tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
    <div class="proj-aba" id="proj-aba-cf" hidden>
        <div class="proj-cfg">
            <div class="proj-campo"><label>Valor Base Line</label>
                <input type="text" name="Proj_ValorBL" inputmode="decimal" value="<?= $v('Proj_ValorBL') ?>"></div>
            <div class="proj-campo"><label>Moeda BL</label>
                <select name="Moe_Cod_BL">
                    <option value=""></option>
                    <?php foreach (($ops['moedas'] ?? []) as $mo): ?>
                        <option value="<?= e($mo['cod']) ?>" <?= ($n['Moe_Cod_BL'] ?? '') === $mo['cod'] ? 'selected' : '' ?>><?= e($mo['cod'] . ' ' . $mo['nome']) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="proj-campo"><label>Data Base BL</label>
                <input type="date" name="DataBase_BL" value="<?= e($fmtDate($n['DataBase_BL'] ?? '')) ?>"></div>
            <div class="proj-campo"><label>Número do Contrato BL</label>
                <input type="text" name="NumerodoContrato_BL" maxlength="32" value="<?= $v('NumerodoContrato_BL') ?>"></div>
            <div class="proj-campo"><label>Deslocamento BL (dias)</label>
                <input type="number" name="Moe_Deslocamento_BL" step="1" value="<?= $v('Moe_Deslocamento_BL') ?>"></div>
            <div class="proj-campo"><label>Tipo Plano de Suprimento</label>
                <input type="text" name="Proj_TipoPlanoSup" maxlength="20" value="<?= $v('Proj_TipoPlanoSup') ?>"></div>
            <div class="proj-campo"><label>Decimais Composição</label>
                <input type="number" name="Proj_DecimaisComposicao" step="1" min="0" max="9" value="<?= $v('Proj_DecimaisComposicao') ?>"></div>
            <div class="proj-campo"><label>Decimais Preço Unit.</label>
                <input type="number" name="Proj_DecimaisPrUnit" step="1" min="0" max="9" value="<?= $v('Proj_DecimaisPrUnit') ?>"></div>
            <div class="proj-campo"><label>Conta Contábil Custo</label>
                <input type="text" name="Proj_ContaCtb_Cod_Custo" maxlength="40" value="<?= $v('Proj_ContaCtb_Cod_Custo') ?>"></div>
            <div class="proj-campo"><label>Conta Contábil Despesa</label>
                <input type="text" name="Proj_ContaCtb_Cod_Despesa" maxlength="40" value="<?= $v('Proj_ContaCtb_Cod_Despesa') ?>"></div>
            <div class="proj-campo"><label>PCP Funcionário Mês/Ano</label>
                <input type="text" name="PCPFuncionario_MesAno" maxlength="7" value="<?= $v('PCPFuncionario_MesAno') ?>"></div>
            <div class="proj-campo"><label>% Ajuste Preço Unit.</label>
                <input type="text" name="PercAjuste_PrUnit" inputmode="decimal" value="<?= $v('PercAjuste_PrUnit') ?>"></div>
            <div class="proj-campo"><label>Visão Conta Contábil</label>
                <input type="text" name="Proj_VisaoContaCtb" maxlength="6" value="<?= $v('Proj_VisaoContaCtb') ?>"></div>
            <label class="proj-chk"><input type="checkbox" name="LNK_Estoque" value="S" <?= ($n['LNK_Estoque'] ?? '') === 'S' ? 'checked' : '' ?>> LNK Estoque</label>
            <label class="proj-chk"><input type="checkbox" name="LNK_EstoqueUCLP" value="S" <?= ($n['LNK_EstoqueUCLP'] ?? '') === 'S' ? 'checked' : '' ?>> LNK Estoque UCLP</label>
            <label class="proj-chk"><input type="checkbox" name="Proj_ControleAlteracao" value="S" <?= ($n['Proj_ControleAlteracao'] ?? '') === 'S' ? 'checked' : '' ?>> Controle de Alteração</label>
            <label class="proj-chk"><input type="checkbox" name="Proj_DistribuiPlanoAltCrono" value="S" <?= ($n['Proj_DistribuiPlanoAltCrono'] ?? '') === 'S' ? 'checked' : '' ?>> Distribui Plano Alt. Crono</label>
            <label class="proj-chk"><input type="checkbox" name="Proj_DistribuiPlanoGerArvore" value="S" <?= ($n['Proj_DistribuiPlanoGerArvore'] ?? '') === 'S' ? 'checked' : '' ?>> Distribui Plano Gera Árvore</label>
            <label class="proj-chk"><input type="checkbox" name="Proj_CronoAtuQtd" value="S" <?= ($n['Proj_CronoAtuQtd'] ?? '') === 'S' ? 'checked' : '' ?>> Crono Atualiza Qtd</label>
            <label class="proj-chk"><input type="checkbox" name="Proj_CronoAtuQtdEPerc" value="S" <?= ($n['Proj_CronoAtuQtdEPerc'] ?? '') === 'S' ? 'checked' : '' ?>> Crono Atu. Qtd e Perc.</label>
            <label class="proj-chk"><input type="checkbox" name="Proj_DuplicadoNaPrimConta" value="S" <?= ($n['Proj_DuplicadoNaPrimConta'] ?? '') === 'S' ? 'checked' : '' ?>> Duplicado na Prim. Conta</label>
        </div>
        <div class="proj-grids" style="margin-top:10px">
            <div class="proj-grid">
                <div class="proj-grid-tit">Base Lines</div>
                <div class="proj-grid-bar">
                    <button type="button" id="bl-novo">+ Nova base line</button>
                </div>
                <div class="tabela-responsiva">
                <table class="tabela">
                    <thead><tr><th style="width:60px">Número</th><th style="width:130px">Valor</th><th style="width:120px">Data Base</th><th style="width:90px">Moeda</th><th style="width:90px">Deslocamento</th><th style="width:30px"></th></tr></thead>
                    <tbody id="bl-linhas"></tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="proj-aud">
    <div class="proj-campo"><label>Criado por</label>
        <input type="text" value="<?= e(trim(($n['CriadoPor'] ?? '') . ' ' . $fmtD($n['CriadoEm'] ?? null))) ?>" readonly tabindex="-1"></div>
    <div class="proj-campo"><label>Última alteração por</label>
        <input type="text" value="<?= e(trim(($n['AlteradoPor'] ?? '') . ' ' . $fmtD($n['AlteradoEm'] ?? null))) ?>" readonly tabindex="-1"></div>
    <label class="proj-ativo"><input type="checkbox" name="Proj_Ativo" value="S" <?= ($n['Proj_Ativo'] ?? 'S') === 'S' ? 'checked' : '' ?>> Projeto Ativo ?</label>
</div>

<?php if ($naoAchou && $modo !== 'novo'): ?>
    <div class="dev-aviso" style="margin-top:10px">Projeto não encontrado.</div>
<?php endif; ?>

<div class="proj-botoes">
    <?php if ($podeGravar): ?>
        <button type="submit" class="proj-ok">Ok</button>
    <?php else: ?>
        <span class="proj-off" title="Sem permissão de <?= $modo === 'editar' ? 'alteração' : 'inclusão' ?> nesta tela">Ok</span>
    <?php endif; ?>
    <a href="<?= url('projetos' . ($modo === 'editar' ? '?id=' . (int) $n['Proj_Id'] : '')) ?>">Cancela</a>
    <a href="<?= url('') ?>">Sair</a>
</div>
</div>
</form>

<?php /* modal consulta de centros (multi-selecao) */ ?>
<dialog id="cen-cons" class="proj-cons">
<h2>Consulta Centro de Negócio</h2>
<form id="cen-cons-form" class="proj-cons-f" method="dialog">
    <label>Pesquisa<input type="text" name="termo" style="width:320px" placeholder="código ou nome"></label>
    <button type="submit" class="proj-pesq">&#x26A1; Executar</button>
</form>
<div class="proj-cons-status" id="cen-cons-status">Marque os centros e clique em Incluir.</div>
<div class="proj-cons-grid"><table><thead><tr>
    <th style="width:34px"></th><th style="width:100px">Código</th><th>Centro de Negócio</th><th style="width:60px">Base</th>
</tr></thead><tbody id="cen-cons-linhas"></tbody></table></div>
<div class="proj-cons-rod">
    <button type="button" id="cen-cons-incluir" disabled>Incluir selecionados</button>
    <button type="button" id="cen-cons-fechar">Cancela</button>
    <span class="proj-count" id="cen-cons-count"></span>
</div>
</dialog>

<?php /* modal consulta de clientes */ ?>
<dialog id="cli-cons" class="proj-cons">
<h2>Consulta Clientes</h2>
<form id="cli-cons-form" class="proj-cons-f" method="dialog">
    <label>Pesquisa<input type="text" name="termo" style="width:320px" placeholder="código ou nome"></label>
    <button type="submit" class="proj-pesq">&#x26A1; Executar</button>
</form>
<div class="proj-cons-status" id="cli-cons-status">Duplo clique seleciona.</div>
<div class="proj-cons-grid"><table><thead><tr>
    <th style="width:80px">Código</th><th>Cliente</th><th style="width:60px">Base</th>
</tr></thead><tbody id="cli-cons-linhas"></tbody></table></div>
<div class="proj-cons-rod">
    <button type="button" id="cli-cons-fechar">Cancela</button>
    <span class="proj-count" id="cli-cons-count"></span>
</div>
</dialog>

<script>
(function () {
    var ini = <?= json_encode($ini, JSON_INVALID_UTF8_SUBSTITUTE) ?>;
    var metodologias = <?= json_encode($metodologias ?? [], JSON_INVALID_UTF8_SUBSTITUTE) ?>;
    var estado = {
        centros: { U: [], I: [], O: [] },
        elementos: [],
        baselines: []
    };
    ['U', 'I', 'O'].forEach(function (g) {
        (ini.centros[g] || []).forEach(function (c) { estado.centros[g].push(c); });
    });
    (ini.elementos || []).forEach(function (el) { estado.elementos.push(el); });
    (ini.baselines || []).forEach(function (bl) { estado.baselines.push(bl); });

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    /* ---------- tipo proprio/contratado + titulos dinamicos ---------- */
    var tipoSel = document.getElementById('proj-tipo-sel');
    var nomeInp = document.getElementById('proj-nome-inp');
    function atualizaTipo() {
        var prop = tipoSel.value === 'P';
        document.getElementById('bloco-cen-U').hidden = prop;
        document.getElementById('bloco-cen-IO').hidden = !prop;
    }
    function atualizaTitulos() {
        var nm = nomeInp.value.trim();
        document.getElementById('cen-tit-I').textContent = (nm ? nm + ' ' : '') + '- Incorporação';
        document.getElementById('cen-tit-O').textContent = (nm ? nm + ' ' : '') + '- Obra';
    }
    tipoSel.addEventListener('change', atualizaTipo);
    nomeInp.addEventListener('input', atualizaTitulos);

    /* ---------- grid de centros ---------- */
    function renderCentros(g) {
        var tb = document.getElementById('cen-linhas-' + g);
        tb.innerHTML = '';
        estado.centros[g].forEach(function (c, ix) {
            var tr = document.createElement('tr');
            var ops = '<option value=""></option>';
            Object.keys(metodologias).forEach(function (k) {
                ops += '<option value="' + k + '"' + (c.met === k ? ' selected' : '') + '>' + esc(metodologias[k]) + '</option>';
            });
            tr.innerHTML = '<td>' + esc(c.codcFmt) + '</td><td>' + esc(c.nome)
                + '</td><td style="text-align:center"><input type="checkbox" data-ix="' + ix + '" class="cen-sel"' + (c.sel === 'S' ? ' checked' : '') + '></td>'
                + '<td><select data-ix="' + ix + '" class="cen-met">' + ops + '</select></td>'
                + '<td><button type="button" class="proj-row-del cen-del" data-ix="' + ix + '" title="Excluir">&#x2715;</button></td>';
            tb.appendChild(tr);
        });
        tb.querySelectorAll('.cen-sel').forEach(function (chk) {
            chk.addEventListener('change', function () {
                estado.centros[g][+chk.dataset.ix].sel = chk.checked ? 'S' : 'N';
            });
        });
        tb.querySelectorAll('.cen-met').forEach(function (sel) {
            sel.addEventListener('change', function () {
                estado.centros[g][+sel.dataset.ix].met = sel.value;
            });
        });
        tb.querySelectorAll('.cen-del').forEach(function (bt) {
            bt.addEventListener('click', function () {
                estado.centros[g].splice(+bt.dataset.ix, 1);
                renderCentros(g);
            });
        });
    }

    /* ---------- modal consulta de centros ---------- */
    var cenDlg = document.getElementById('cen-cons');
    var cenForm = document.getElementById('cen-cons-form');
    var cenLinhas = document.getElementById('cen-cons-linhas');
    var cenStatus = document.getElementById('cen-cons-status');
    var cenCount = document.getElementById('cen-cons-count');
    var cenGrupo = 'U';
    document.querySelectorAll('.cen-incluir').forEach(function (bt) {
        bt.addEventListener('click', function () {
            cenGrupo = bt.dataset.grupo;
            cenLinhas.innerHTML = '';
            cenCount.textContent = '';
            cenStatus.textContent = 'Marque os centros e clique em Incluir.';
            document.getElementById('cen-cons-incluir').disabled = true;
            cenForm.elements.termo.value = '';
            cenDlg.showModal();
            cenForm.elements.termo.focus();
        });
    });
    document.getElementById('cen-cons-fechar').addEventListener('click', function () { cenDlg.close(); });
    cenForm.addEventListener('submit', function (ev) {
        ev.preventDefault();
        cenStatus.textContent = 'Pesquisando…';
        fetch('consulta-centros-proj?termo=' + encodeURIComponent(cenForm.elements.termo.value.trim()))
            .then(function (r) { return r.json(); })
            .then(function (d) {
                cenLinhas.innerHTML = '';
                (d.linhas || []).forEach(function (l) {
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td><input type="checkbox" class="cen-marcar"></td><td>' + esc(l.codcFmt)
                        + '</td><td>' + esc(l.nome) + '</td><td>' + esc(l.base) + '</td>';
                    tr._cen = l;
                    tr.addEventListener('click', function (ev2) {
                        if (ev2.target.type !== 'checkbox') {
                            var chk = tr.querySelector('.cen-marcar');
                            chk.checked = !chk.checked;
                        }
                        atualizaBotaoIncluir();
                    });
                    cenLinhas.appendChild(tr);
                });
                cenCount.textContent = (d.linhas || []).length;
                cenStatus.textContent = (d.linhas || []).length ? 'Marque os centros e clique em Incluir.' : 'Nenhum centro encontrado.';
            })
            .catch(function () { cenStatus.textContent = 'Falha na pesquisa.'; });
    });
    function atualizaBotaoIncluir() {
        var algum = cenLinhas.querySelector('.cen-marcar:checked');
        document.getElementById('cen-cons-incluir').disabled = !algum;
    }
    document.getElementById('cen-cons-incluir').addEventListener('click', function () {
        var incluidos = 0;
        cenLinhas.querySelectorAll('tr').forEach(function (tr) {
            var chk = tr.querySelector('.cen-marcar');
            if (!chk || !chk.checked || !tr._cen) { return; }
            var l = tr._cen;
            var dup = estado.centros[cenGrupo].some(function (c) { return c.codc === l.codc; });
            if (!dup) {
                estado.centros[cenGrupo].push({
                    codc: l.codc, codcFmt: l.codcFmt, nome: l.nome, sel: 'N', met: ''
                });
                incluidos++;
            }
        });
        renderCentros(cenGrupo);
        cenDlg.close();
    });

    /* ---------- modal consulta de clientes ---------- */
    var cliDlg = document.getElementById('cli-cons');
    var cliForm = document.getElementById('cli-cons-form');
    var cliLinhas = document.getElementById('cli-cons-linhas');
    var cliStatus = document.getElementById('cli-cons-status');
    var cliCount = document.getElementById('cli-cons-count');
    document.getElementById('cli-lupa').addEventListener('click', function () {
        cliLinhas.innerHTML = '';
        cliCount.textContent = '';
        cliForm.elements.termo.value = '';
        cliDlg.showModal();
        cliForm.elements.termo.focus();
    });
    document.getElementById('cli-cons-fechar').addEventListener('click', function () { cliDlg.close(); });
    cliForm.addEventListener('submit', function (ev) {
        ev.preventDefault();
        cliStatus.textContent = 'Pesquisando…';
        fetch('consulta-clientes-proj?termo=' + encodeURIComponent(cliForm.elements.termo.value.trim()))
            .then(function (r) { return r.json(); })
            .then(function (d) {
                cliLinhas.innerHTML = '';
                (d.linhas || []).forEach(function (l) {
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td>' + esc(l.cod) + '</td><td>' + esc(l.nome) + '</td><td>' + esc(l.base) + '</td>';
                    tr.addEventListener('dblclick', function () {
                        document.getElementById('cli-cod').value = l.cod;
                        document.getElementById('cli-nome').value = l.nome;
                        cliDlg.close();
                    });
                    cliLinhas.appendChild(tr);
                });
                cliCount.textContent = (d.linhas || []).length;
                cliStatus.textContent = 'Duplo clique seleciona.';
            })
            .catch(function () { cliStatus.textContent = 'Falha na pesquisa.'; });
    });

    /* ---------- grid de elementos ---------- */
    function renderElementos() {
        var tb = document.getElementById('el-linhas');
        tb.innerHTML = '';
        estado.elementos.forEach(function (el, ix) {
            var tr = document.createElement('tr');
            tr.innerHTML = '<td style="text-align:right">' + (ix + 1) + '</td>'
                + '<td><input type="text" maxlength="40" class="el-tit" data-ix="' + ix + '" value="' + esc(el.titulo) + '"></td>'
                + '<td><input type="number" min="0" step="1" class="el-unid" data-ix="' + ix + '" value="' + (el.unid || 0) + '" style="text-align:right"></td>'
                + '<td><button type="button" class="proj-row-del el-del" data-ix="' + ix + '" title="Excluir">&#x2715;</button></td>';
            tb.appendChild(tr);
        });
        tb.querySelectorAll('.el-tit').forEach(function (inp) {
            inp.addEventListener('input', function () {
                estado.elementos[+inp.dataset.ix].titulo = inp.value;
            });
        });
        tb.querySelectorAll('.el-unid').forEach(function (inp) {
            inp.addEventListener('input', function () {
                estado.elementos[+inp.dataset.ix].unid = Math.max(0, parseInt(inp.value || '0', 10) || 0);
            });
        });
        tb.querySelectorAll('.el-del').forEach(function (bt) {
            bt.addEventListener('click', function () {
                estado.elementos.splice(+bt.dataset.ix, 1);
                renderElementos();
            });
        });
    }
    document.getElementById('el-novo').addEventListener('click', function () {
        estado.elementos.push({ titulo: '', unid: 0 });
        renderElementos();
        var inputs = document.querySelectorAll('#el-linhas .el-tit');
        if (inputs.length) { inputs[inputs.length - 1].focus(); }
    });

    /* ---------- grid de baselines ---------- */
    function renderBaselines() {
        var tb = document.getElementById('bl-linhas');
        tb.innerHTML = '';
        estado.baselines.forEach(function (bl, ix) {
            var tr = document.createElement('tr');
            tr.innerHTML = '<td><input type="number" min="1" step="1" class="bl-num" data-ix="' + ix + '" value="' + (bl.numero || ix + 1) + '" style="text-align:right"></td>'
                + '<td><input type="text" inputmode="decimal" class="bl-val" data-ix="' + ix + '" value="' + (bl.valor != null ? bl.valor : '') + '" style="text-align:right"></td>'
                + '<td><input type="date" class="bl-dat" data-ix="' + ix + '" value="' + esc(bl.data || '') + '"></td>'
                + '<td><input type="text" maxlength="4" class="bl-moe" data-ix="' + ix + '" value="' + esc(bl.moeda || '') + '"></td>'
                + '<td><input type="number" step="1" class="bl-des" data-ix="' + ix + '" value="' + (bl.desl != null ? bl.desl : '') + '" style="text-align:right"></td>'
                + '<td><button type="button" class="proj-row-del bl-del" data-ix="' + ix + '" title="Excluir">&#x2715;</button></td>';
            tb.appendChild(tr);
        });
        tb.querySelectorAll('input').forEach(function (inp) {
            inp.addEventListener('input', function () {
                var bl = estado.baselines[+inp.dataset.ix];
                if (inp.classList.contains('bl-num')) { bl.numero = parseInt(inp.value || '0', 10) || 0; }
                if (inp.classList.contains('bl-val')) { bl.valor = inp.value; }
                if (inp.classList.contains('bl-dat')) { bl.data = inp.value; }
                if (inp.classList.contains('bl-moe')) { bl.moeda = inp.value; }
                if (inp.classList.contains('bl-des')) { bl.desl = inp.value; }
            });
        });
        tb.querySelectorAll('.bl-del').forEach(function (bt) {
            bt.addEventListener('click', function () {
                estado.baselines.splice(+bt.dataset.ix, 1);
                renderBaselines();
            });
        });
    }
    document.getElementById('bl-novo').addEventListener('click', function () {
        estado.baselines.push({ numero: estado.baselines.length + 1, valor: null, data: '', moeda: '', desl: null });
        renderBaselines();
    });

    /* ---------- submit: serializa as grades ---------- */
    document.getElementById('proj-form').addEventListener('submit', function () {
        var todos = [];
        ['U', 'I', 'O'].forEach(function (g) {
            estado.centros[g].forEach(function (c) {
                todos.push({ grupo: g, codc: c.codc, nome: c.nome, sel: c.sel, met: c.met });
            });
        });
        document.getElementById('centros_json').value = JSON.stringify(todos);
        document.getElementById('elementos_json').value = JSON.stringify(estado.elementos);
        document.getElementById('baselines_json').value = JSON.stringify(estado.baselines);
    });

    /* ---------- abas ---------- */
    var bEl = document.getElementById('proj-aba-el-b'),
        bCf = document.getElementById('proj-aba-cf-b'),
        aEl = document.getElementById('proj-aba-el'),
        aCf = document.getElementById('proj-aba-cf');
    bEl.addEventListener('click', function () {
        bEl.classList.add('ativa'); bCf.classList.remove('ativa');
        aEl.hidden = false; aCf.hidden = true;
    });
    bCf.addEventListener('click', function () {
        bCf.classList.add('ativa'); bEl.classList.remove('ativa');
        aCf.hidden = false; aEl.hidden = true;
    });

    /* init */
    atualizaTipo();
    atualizaTitulos();
    ['U', 'I', 'O'].forEach(renderCentros);
    renderElementos();
    renderBaselines();
})();
</script>
<?php endif; ?>

<?php if (!($naoAchou ?? false) || $modo === 'legado'): ?>
<?php endif; ?>
<?php if (($naoAchou ?? false) && $modo === 'legado'): ?>
    <div class="dev-aviso" style="margin:10px 0">Projeto <?= (int) $proj ?> não encontrado na base <?= e($base) ?>.</div>
<?php endif; ?>

<?php /* ============ modal Consulta Projetos (unificada, todos os modos) ============ */ ?>
<dialog id="proj-cons" class="proj-cons" aria-labelledby="proj-cons-titulo">
<h2 id="proj-cons-titulo">Consulta Projetos</h2>
<form id="proj-cons-form" class="proj-cons-f" method="dialog">
    <label>Empresa<select name="empresa"><option value=""></option></select></label>
    <label>Nome do Projeto<input type="text" name="nome"></label>
    <label>Projeto ID<input type="text" name="codigo"></label>
    <button type="submit" class="proj-pesq">&#x26A1; Executar</button>
</form>
<div class="proj-cons-status" id="proj-cons-status"></div>
<div class="proj-cons-grid"><table><thead><tr>
    <th>Origem</th><th>Projeto</th><th>Nome do Projeto</th><th>Empresa/Filial</th><th>Tipo</th>
    <th>Edital</th><th>Cliente</th><th>Nome</th><th>Centro</th>
</tr></thead><tbody id="proj-cons-linhas"></tbody></table></div>
<div class="proj-cons-rod">
    <button type="button" id="proj-cons-ok" disabled>Ok</button>
    <button type="button" id="proj-cons-fechar">Cancela</button>
    <span class="proj-count" id="proj-cons-count"></span>
    <button type="button" id="proj-cons-sair">Sair</button>
</div>
</dialog>
</div>

<script>
(function () {
    var dlg = document.getElementById('proj-cons');
    var form = document.getElementById('proj-cons-form');
    var linhas = document.getElementById('proj-cons-linhas');
    var status = document.getElementById('proj-cons-status');
    var count = document.getElementById('proj-cons-count');
    var sel = null;
    var opsOk = false;

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function carregaOpcoes() {
        if (opsOk) { return; }
        fetch('consulta-projetos?opcoes=1')
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { return; }
                var el = form.elements.empresa;
                (d.empresas || []).forEach(function (o) {
                    var op = document.createElement('option');
                    op.value = o.cod;
                    op.textContent = o.cod + ' ' + o.nome;
                    el.appendChild(op);
                });
                opsOk = true;
            });
    }
    document.getElementById('proj-lupa').addEventListener('click', function () {
        status.textContent = '';
        linhas.innerHTML = '';
        count.textContent = '';
        sel = null;
        document.getElementById('proj-cons-ok').disabled = true;
        dlg.showModal();
        carregaOpcoes();
        form.elements.nome.focus();
    });
    ['proj-cons-fechar', 'proj-cons-sair'].forEach(function (id) {
        document.getElementById(id).addEventListener('click', function () { dlg.close(); });
    });
    function destino(l) {
        return l.origem === 'NexoGI'
            ? 'projetos?id=' + l.id
            : 'projetos?base=' + l.base + '&projeto=' + l.projeto;
    }
    document.getElementById('proj-cons-ok').addEventListener('click', function () {
        if (sel) { window.location = destino(sel); }
    });

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var e = form.elements;
        var params = new URLSearchParams({
            empresa: e.empresa.value,
            nome: e.nome.value.trim(), codigo: e.codigo.value.trim()
        });
        status.textContent = 'Pesquisando…';
        linhas.innerHTML = '';
        fetch('consulta-projetos?' + params)
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d.ok) { throw new Error(d.erro || 'Falha na consulta.'); }
                d.linhas.forEach(function (l) {
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td class="' + (l.origem === 'NexoGI' ? 'proj-orig-nx' : '') + '">' + esc(l.origem)
                        + '</td><td>' + esc(l.Proj_Cod) + '</td><td>' + esc(l.Proj_Nome)
                        + '</td><td>' + esc(l.EmpresaFilial) + '</td><td>' + esc(l.Proj_Tipo)
                        + '</td><td>' + esc(l.Proj_Edital) + '</td><td>' + esc(l.Cli_Cod)
                        + '</td><td>' + esc(l.Cli_Nome) + '</td><td>' + esc(l.Centro) + '</td>';
                    tr.addEventListener('click', function () {
                        linhas.querySelectorAll('tr').forEach(function (r) {
                            r.style.background = '';
                        });
                        tr.style.background = '#bcd9ff';
                        sel = l;
                        document.getElementById('proj-cons-ok').disabled = false;
                    });
                    tr.addEventListener('dblclick', function () {
                        window.location = destino(l);
                    });
                    linhas.appendChild(tr);
                });
                count.textContent = d.linhas.length;
                status.textContent = 'Duplo clique abre a ficha. Linhas NexoGI são editáveis; CONV/MGA somente leitura.';
            })
            .catch(function (e2) { status.textContent = e2.message; });
    });
})();
</script>
<?php if ($modo === 'legado'): ?>
<script>
/* abas da ficha legada (readonly) */
(function () {
    var bEl = document.getElementById('proj-aba-el-b'),
        bCf = document.getElementById('proj-aba-cf-b'),
        aEl = document.getElementById('proj-aba-el'),
        aCf = document.getElementById('proj-aba-cf');
    if (!bEl) { return; }
    bEl.addEventListener('click', function () {
        bEl.classList.add('ativa'); bCf.classList.remove('ativa');
        aEl.hidden = false; aCf.hidden = true;
    });
    bCf.addEventListener('click', function () {
        bCf.classList.add('ativa'); bEl.classList.remove('ativa');
        aCf.hidden = false; aEl.hidden = true;
    });
})();
</script>
<?php endif; ?>
