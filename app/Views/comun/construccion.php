<?php
/**
 * Vista provisional de una sala que aún no está programada.
 * Variables: $retoId (string), $titulo (string)
 * (HECHO – no modificar)
 */
$tituloPagina = $titulo;
$salaActual = $retoId;
require __DIR__ . '/../layout/cabecera.php';
require __DIR__ . '/../layout/menu.php';
?>
<section class="tarjeta">
    <p class="etiqueta">Sala <?= htmlspecialchars(substr($retoId, -2)) ?></p>
    <h1><?= htmlspecialchars($titulo) ?></h1>
    <p class="aviso">🚧 Sala en construcción. La pareja responsable está programándola.</p>
</section>
<?php require __DIR__ . '/../layout/pie.php'; ?>
