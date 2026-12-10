<?php
/**
 * SOLUCIÓN – Vista de la sala 02
 * Variables: $reto (Reto02), $preguntas (Pregunta[]), $error (?string), $verPista (bool), $elegidas (array)
 */
$tituloPagina = $reto->getTitulo();
$salaActual = 'reto02';
require __DIR__ . '/../layout/cabecera.php';
require __DIR__ . '/../layout/menu.php';
?>
<section class="tarjeta">
    <p class="etiqueta">Sala 02</p>
    <h1><?= htmlspecialchars($reto->getTitulo()) ?></h1>
    <p><?= htmlspecialchars($reto->getEnunciado()) ?></p>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?sala=reto02">
        <?php foreach ($preguntas as $i => $p): ?>
            <div class="pregunta">
                <p><strong><?= $i + 1 ?>.</strong> <?= htmlspecialchars($p->getEnunciado()) ?></p>
                <?php foreach ($p->getOpcionesBarajadas() as $opcion): ?>
                    <label class="opcion">
                        <input type="radio" name="r_<?= htmlspecialchars($p->getId()) ?>"
                               value="<?= htmlspecialchars($opcion) ?>"
                            <?= ($elegidas['r_' . $p->getId()] ?? null) === $opcion ? 'checked' : '' ?>>
                        <?= htmlspecialchars($opcion) ?>
                    </label>
                <?php endforeach; ?>
                <?php if ($verPista && $p->getPista() !== ''): ?>
                    <p class="pista">Pista: <?= htmlspecialchars($p->getPista()) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button type="submit">Comprobar</button>
    </form>
</section>
<?php require __DIR__ . '/../layout/pie.php'; ?>
