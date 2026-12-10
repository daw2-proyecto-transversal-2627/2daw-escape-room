<?php
/**
 * Cabecera común. Uso en cualquier vista:
 *   <?php $tituloPagina = 'El portero HTTP'; require __DIR__ . '/../layout/cabecera.php'; ?>
 * (HECHO – no modificar)
 */
$tituloPagina = $tituloPagina ?? Config::get('subtitulo');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina) ?> · <?= htmlspecialchars(Config::get('titulo')) ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="cabecera">
    <a class="logo" href="index.php">
        <span class="logo-prompt">root@devnorte:~#</span>
        <span class="logo-titulo"><?= htmlspecialchars(Config::get('titulo')) ?></span>
    </a>
    <span class="logo-sub"><?= htmlspecialchars(Config::get('subtitulo')) ?></span>
</header>
<div class="layout">
