<?php
/**
 * Vista que se muestra al entrar en una sala ya superada.
 * Variables: $retoId (string), $titulo (string), $recompensa (Recompensa)
 * Se usa desde los controladores con $this->mostrarSuperado('retoXX')
 * o con $this->render('comun/superado', [...]).
 * (HECHO – no modificar)
 */
$tituloPagina = $titulo;
$salaActual = $retoId;
require __DIR__ . '/../layout/cabecera.php';
require __DIR__ . '/../layout/menu.php';
?>
<section class="tarjeta superado">
    <p class="etiqueta">Sala superada</p>
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <div class="recompensa">
        <div>
            <p class="etiqueta">Fragmento recuperado</p>
            <p class="fragmento"><?= htmlspecialchars($recompensa->getFragmento()) ?></p>
        </div>
        <div>
            <p class="etiqueta">Puntos</p>
            <p class="puntos">+<?= $recompensa->getPuntos() ?></p>
        </div>
    </div>

    <p>Apunta la palabra: la necesitarás en el reto final. Su posición en la frase no te la vamos a decir.</p>
    <p><a class="boton" href="index.php">Elegir otra sala</a></p>
</section>
<?php require __DIR__ . '/../layout/pie.php'; ?>
