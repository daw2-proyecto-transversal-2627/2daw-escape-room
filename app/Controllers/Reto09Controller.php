<?php
/**
 * SOLUCIÓN – Controlador de la sala 09
 */
class Reto09Controller extends Controlador
{
    private const ID = 'reto09';

    public function mostrar(): void
    {
        if (Partida::estaSuperado(self::ID)) {
            $this->mostrarSuperado(self::ID);
            return;
        }
        $reto = $this->cargarReto();
        $this->pintar($reto, $this->estado($reto), null);
    }

    public function comprobar(): void
    {
        if (Partida::estaSuperado(self::ID)) {
            $this->mostrarSuperado(self::ID);
            return;
        }
        $reto = $this->cargarReto();
        $estado = $reto->probarLetra($this->estado($reto), (string) ($_POST['letra'] ?? ''));

        if ($reto->comprobar([], $estado)) {
            Partida::marcarSuperado(self::ID, Partida::crearRecompensa(self::ID, $reto->getPuntos()));
            $this->redirigir(self::ID);
        }

        $mensaje = null;
        if ($reto->estaPerdida($estado)) {
            Partida::sumarIntento(self::ID);
            $mensaje = 'Ahorcados. El término era «' . strtoupper($estado['palabra']) . '». Va otro.';
            $estado = $reto->nuevoEstado();
        }
        Partida::guardarEstado(self::ID, $estado);
        $this->pintar($reto, $estado, $mensaje);
    }

    private function cargarReto(): Reto09
    {
        $reto = new Reto09();
        $reto->cargar(__DIR__ . '/../../data/glosario.csv');
        return $reto;
    }

    private function estado(Reto09 $reto): array
    {
        $estado = Partida::obtenerEstado(self::ID);
        if ($estado === null || $reto->obtenerPregunta($estado['palabra']) === null) {
            $estado = $reto->nuevoEstado();
            Partida::guardarEstado(self::ID, $estado);
        }
        return $estado;
    }

    private function pintar(Reto09 $reto, array $estado, ?string $error): void
    {
        $this->render('retos/reto09', [
            'reto' => $reto,
            'mascara' => $reto->mascara($estado),
            'definicion' => $reto->obtenerPregunta($estado['palabra'])->getPista(),
            'letras' => $estado['letras'],
            'restantes' => Reto09::MAX_FALLOS - $estado['fallos'],
            'error' => $error,
        ]);
    }
}
