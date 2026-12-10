<?php
/**
 * Menú lateral de navegación entre salas.
 * Uso: <?php require __DIR__ . '/../layout/menu.php'; ?>
 * Marca la sala actual si existe la variable $salaActual (por ejemplo 'reto04').
 * (HECHO – no modificar)
 */
$salaActual = $salaActual ?? ($_GET['sala'] ?? 'inicio');
$activas = Config::salasActivas();
$superadas = Partida::retosSuperados();
$minutos = intdiv(Partida::segundosJugados(), 60);
?>
<nav class="menu">
    <div class="marcador">
        <div><span class="marcador-num"><?= Partida::puntosTotales() ?></span> puntos</div>
        <div><span class="marcador-num"><?= $superadas ?>/<?= count($activas) ?></span> salas</div>
        <div class="marcador-tiempo"><?= $minutos ?> min jugando</div>
    </div>
    <ul>
        <li><a href="index.php" class="<?= $salaActual === 'inicio' ? 'actual' : '' ?>">⌂ Inicio</a></li>
        <?php foreach ($activas as $id => $sala): ?>
            <?php $hecha = Partida::estaSuperado($id); ?>
            <li>
                <a href="index.php?sala=<?= urlencode($id) ?>"
                   class="<?= $id === $salaActual ? 'actual' : '' ?> <?= $hecha ? 'hecha' : '' ?>">
                    <span class="menu-estado"><?= $hecha ? '✔' : '·' ?></span>
                    <?= substr($id, -2) ?> · <?= htmlspecialchars($sala['titulo']) ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li>
            <a href="index.php?sala=final"
               class="final <?= $salaActual === 'final' ? 'actual' : '' ?> <?= $superadas < count($activas) ? 'bloqueada' : '' ?>">
                <?= $superadas < count($activas) ? '🔒' : '🔓' ?> Reto final
            </a>
        </li>
    </ul>
    <a class="reiniciar" href="index.php?reiniciar=1"
       onclick="return confirm('¿Seguro? Se pierde todo el progreso.')">Reiniciar partida</a>
</nav>
<main class="contenido">
