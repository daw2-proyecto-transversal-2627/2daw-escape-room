<?php
/**
 * Bienvenida. Variables: $salas (array de salas activas)
 * (HECHO – no modificar)
 */
$tituloPagina = 'Bienvenida';
$salaActual = 'inicio';
require __DIR__ . '/layout/cabecera.php';
require __DIR__ . '/layout/menu.php';
?>
<section class="tarjeta intro">
    <p class="etiqueta">Incidente #404 · Prioridad crítica</p>
    <h1>El servidor de producción ha caído</h1>

    <div class="terminal">
        <p><span class="prompt">$</span> date</p>
        <p>vie 17:55:03 CET</p>
        <p><span class="prompt">$</span> git log -1 --oneline</p>
        <p>a1b2c3d "cambio pequeñito, lo subo ya que es viernes"</p>
        <p><span class="prompt">$</span> systemctl status produccion</p>
        <p class="rojo">● produccion.service – LOCKED · recovery phrase required (10 words)</p>
    </div>

    <p>
        Alguien de DevNorte ha subido código a producción un viernes por la tarde. El servidor se ha bloqueado
        y solo se desbloquea con una <strong>frase de recuperación de 10 palabras</strong>.
    </p>
    <p>
        Antes de irse de vacaciones, la sysadmin repartió esas palabras entre las salas del sistema.
        Cada sala está protegida por una prueba sobre lo que debe saber un buen desarrollador web.
        Superadlas, recuperad las palabras y ordenadlas en el reto final.
    </p>
    <ul class="reglas">
        <li>Cada fallo resta puntos en la sala (hasta la mitad de su valor).</li>
        <li>A partir del segundo fallo aparece una pista.</li>
        <li>Las preguntas cambian en cada partida: no sirve copiar las respuestas del grupo de al lado.</li>
        <li>El lunes a las 8:00 llega la auditoría. El reloj corre.</li>
    </ul>

    <?php $primera = array_key_first($salas); ?>
    <?php if ($primera !== null): ?>
        <p><a class="boton" href="index.php?sala=<?= urlencode($primera) ?>">Entrar en la primera sala</a></p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/layout/pie.php'; ?>
