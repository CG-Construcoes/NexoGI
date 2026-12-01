<?php
declare(strict_types=1);

/** Insumo_Alias (CGGestao.msoft): de-para aprendido (fornecedor + cProd da NF)
 *  -> insumo-sub do pedido. Serve para auto-associar itens do XML aos itens
 *  do pedido na inclusao de AR. Uma tabela por base ERP:
 *  msoft.Insumo_Alias_CONV / msoft.Insumo_Alias_MGA — criadas por
 *  scripts/criar_insumos_alias.sql. */

/** Nome da tabela da base (whitelist — nunca concatenar entrada do usuario). */
function ia_tabela(string $base): string
{
    return match (strtoupper($base)) {
        'CONV' => 'msoft.Insumo_Alias_CONV',
        'MGA'  => 'msoft.Insumo_Alias_MGA',
        default => throw new InvalidArgumentException('Base invalida.'),
    };
}

/** Mapa cProd -> ['insumo'=>Insumo_CodC, 'xprod'=>xProd] para uma lista de
 *  codigos de produto do mesmo fornecedor/base. */
function ia_mapa(string $base, string $cre, array $cprods): array
{
    $tab = ia_tabela($base);
    $cre = trim($cre);
    $cprods = array_values(array_unique(array_filter(
        array_map(static fn($c) => trim((string) $c), $cprods),
        static fn($c) => $c !== '')));
    if ($cre === '' || !$cprods) {
        return [];
    }
    $ph = implode(',', array_fill(0, count($cprods), '?'));
    $rows = query("SELECT cProd, Insumo_CodC, CONVERT(varchar(250), xProd) xProd
        FROM $tab WHERE Cre_Cod = ? AND cProd IN ($ph)",
        array_merge([$cre], $cprods));
    $m = [];
    foreach ($rows as $r) {
        $m[trim($r['cProd'])] = ['insumo' => trim($r['Insumo_CodC']),
            'xprod' => $r['xProd']];
    }
    return $m;
}

/** Grava/atualiza a associacao aprendida (upsert por Cre+cProd). */
function ia_salvar(string $base, string $cre, string $cprod, string $xprod,
    string $insumoCodC, string $espec): void
{
    $tab = ia_tabela($base);
    $u = mb_substr((string) ($_SESSION['nome'] ?? $_SESSION['usuario'] ?? ''), 0, 60);
    $afetadas = execute("UPDATE $tab
        SET Insumo_CodC = ?, xProd = ?, Ped_ItemEspec = ?, Usuario = ?,
            AlteradoEm = SYSDATETIME()
        WHERE Cre_Cod = ? AND cProd = ?",
        [$insumoCodC, mb_substr($xprod, 0, 250), mb_substr($espec, 0, 250),
         $u, $cre, $cprod]);
    if ($afetadas === 0) {
        execute("INSERT INTO $tab
            (Cre_Cod, cProd, xProd, Insumo_CodC, Ped_ItemEspec, Usuario)
            VALUES (?, ?, ?, ?, ?, ?)",
            [$cre, $cprod, mb_substr($xprod, 0, 250), $insumoCodC,
             mb_substr($espec, 0, 250), $u]);
    }
}
