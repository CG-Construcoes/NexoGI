<?php
declare(strict_types=1);

/**
 * Telas do grupo "Em Desenvolvimento" — helpers compartilhados.
 * Todas as telas dev-* sao somente leitura (SELECT) nas bases ERP.
 */

/** Base ativa (?base=MGA|CONV) validada contra uc_bases(). */
function dev_base(string $padrao = 'MGA'): string
{
    $base = strtoupper((string) ($_GET['base'] ?? $padrao));
    return array_key_exists($base, uc_bases()) ? $base : $padrao;
}

/** Nome fisico do banco ERP da base ('' se invalida). */
function dev_db(string $base): string
{
    return uc_bases()[$base] ?? '';
}

/** Normaliza data ISO do input (YYYY-MM-DD); '' se invalida/vazia. */
function dev_data(string $d): string
{
    $d = trim($d);
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : '';
}

/** Badge HTML S/N para flags char do ERP. */
function dev_flag(mixed $v): string
{
    $s = trim((string) $v) === 'S';
    return '<span class="dev-flag ' . ($s ? 's' : 'n') . '">' . ($s ? 'S' : 'N') . '</span>';
}
