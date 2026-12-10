<?php
/**
 * Reto final. Variables según $vista:
 *   'bloqueado'  -> $pendientes (id => título)
 *   'tablero'    -> $estado, $reveladas (posición => palabra), $libres (posiciones), $error, $elegidas
 *   'completado' -> $estado
 * (HECHO – no modificar)
 */
$tituloPagina = 'Reto final';
$salaActual = 'final';
require __DIR__ . '/layout/cabecera.php';
require __DIR__ . '/layout/menu.php';
?>
<section class="tarjeta">
    <p class="etiqueta">Reto final</p>
    <h1>La frase de recuperación</h1>

    <?php if ($vista === 'bloqueado'): ?>
        <p class="aviso">🔒 El terminal de recuperación sigue bloqueado. Faltan estas salas:</p>
        <ul>
            <?php foreach ($pendientes as $id => $titulo): ?>
                <li><a href="index.php?sala=<?= urlencode($id) ?>"><?= htmlspecialchars($titulo) ?></a></li>
            <?php endforeach; ?>
        </ul>

    <?php elseif ($vista === 'tablero'): ?>
        <p>Tenéis todas las palabras. Indicad la posición de cada una para formar la frase de 10 palabras.
            Cada intento fallido resta <?= Config::get('penalizacion_final') ?> puntos.</p>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($reveladas): ?>
            <p class="etiqueta">Ya colocadas (salas desactivadas)</p>
            <ul class="fichas">
                <?php foreach ($reveladas as $pos => $palabra): ?>
                    <li class="ficha fija"><span><?= $pos ?></span> <?= htmlspecialchars($palabra) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="index.php?sala=final">
            <ul class="fichas">
                <?php foreach ($estado['fichas'] as $clave => $palabra): ?>
                    <li class="ficha">
                        <strong><?= htmlspecialchars($palabra) ?></strong>
                        <select name="pos[<?= htmlspecialchars($clave) ?>]" required>
                            <option value="">—</option>
                            <?php foreach ($libres as $pos): ?>
                                <option value="<?= $pos ?>" <?= (string) ($elegidas[$clave] ?? '') === (string) $pos ? 'selected' : '' ?>>
                                    <?= $pos ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </li>
                <?php endforeach; ?>
            </ul>
            <button class="boton" type="submit">Enviar frase al servidor</button>
        </form>

    <?php else: ?>
        <div class="terminal">
            <p><span class="prompt">$</span> recovery --phrase "<?= htmlspecialchars(implode(' ', Partida::frase())) ?>"</p>
            <p class="verde">✔ Frase aceptada. Reiniciando servicios...</p>
            <p class="verde">● produccion.service – active (running)</p>
        </div>
        <h2>Servidor restaurado</h2>
        <div class="recompensa">
            <div>
                <p class="etiqueta">Puntuación final</p>
                <p class="puntos"><?= Partida::puntosTotales() ?></p>
            </div>
            <div>
                <p class="etiqueta">Tiempo</p>
                <p class="puntos"><?= intdiv((int) $estado['segundos'], 60) ?> min <?= (int) $estado['segundos'] % 60 ?> s</p>
            </div>
        </div>
        <p>Fallos en el reto final: <?= (int) $estado['fallos'] ?>. Ya podéis iros el fin de semana.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/layout/pie.php'; ?>
