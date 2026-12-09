<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f2942">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="<?= e($titulo ?: 'Nouvellesobra') ?>">
    <link rel="manifest" href="<?= url($manifest ?? 'manifest.json') ?>">
    <link rel="apple-touch-icon" href="<?= url('icons/apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= url('icons/favicon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= url('icons/favicon-32.png') ?>">
    <title><?= e($titulo ?: 'Nouvellesobra') ?> · Nouvellesobra</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('static/css/style.css') . '?v=' . filemtime(ROOT . '/public/static/css/style.css') ?>">
</head>
<body>
<?php if (modo_teste()): ?>
<div role="status" style="text-align:center;padding:6px;font-weight:700"><?= e($titulo) ?> (MODO TESTE)</div>
<?php endif; ?>
<?= $conteudo ?>
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('<?= url('sw.js') ?>').catch(function () {});
}
</script>
<script>
(function () {
    document.querySelectorAll('table.tabela').forEach(function (tbl) {
        if (tbl.parentElement && tbl.parentElement.classList.contains('tabela-responsiva')) return;
        var wrap = document.createElement('div');
        wrap.className = 'tabela-responsiva';
        tbl.parentNode.insertBefore(wrap, tbl);
        wrap.appendChild(tbl);
    });
})();
</script>
</body>
</html>
