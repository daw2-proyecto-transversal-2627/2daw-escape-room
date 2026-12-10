<?php
/**
 * SOLUCIÓN – Vista de la sala 09
 * Variables: $reto, $mascara, $definicion, $letras, $restantes, $error
 */
$tituloPagina = $reto->getTitulo();
$salaActual = 'reto09';
require __DIR__ . '/../layout/cabecera.php';
require __DIR__ . '/../layout/menu.php';
?>
<section class="tarjeta">
    <p class="etiqueta">Sala 09</p>
    <h1><?= htmlspecialchars($reto->getTitulo()) ?></h1>
    <p><?= htmlspecialchars($reto->getEnunciado()) ?></p>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p class="pista">Definición: <?= htmlspecialchars($definicion) ?></p>
    <p class="fragmento"><?= htmlspecialchars($mascara) ?></p>
    <p>Fallos restantes: <strong><?= $restantes ?></strong></p>
    <p>Letras probadas: <span class="mono"><?= htmlspecialchars(implode(' ', $letras)) ?: '—' ?></span></p>

    <form method="post" action="index.php?sala=reto09">
        <div class="fichas">
            <?php foreach (range('a', 'z') as $l): ?>
                <button type="submit" name="letra" value="<?= $l ?>" <?= in_array($l, $letras, true) ? 'disabled' : '' ?>>
                    <?= strtoupper($l) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../layout/pie.php'; ?>
