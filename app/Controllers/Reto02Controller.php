<?php
/**
 * SOLUCIÓN – Controlador de la sala 02
 */
class Reto02Controller extends Controlador
{
    private const ID = 'reto02';
    private const NUM_PREGUNTAS = 5;

    public function mostrar(): void
    {
        if (Partida::estaSuperado(self::ID)) {
            $this->mostrarSuperado(self::ID);
            return;
        }
        $reto = $this->cargarReto();
        $ids = Partida::obtenerSeleccion(self::ID);
        if ($ids === null) {
            $ids = $reto->seleccionarAleatorias(self::NUM_PREGUNTAS);
            Partida::guardarSeleccion(self::ID, $ids);
        }
        $this->pintar($reto, $ids, null);
    }

    public function comprobar(): void
    {
        if (Partida::estaSuperado(self::ID)) {
            $this->mostrarSuperado(self::ID);
            return;
        }
        $reto = $this->cargarReto();
        $ids = Partida::obtenerSeleccion(self::ID);
        if ($ids === null) {              // POST sin haber pasado por el GET
            $this->redirigir(self::ID);
        }

        if ($reto->comprobar($ids, $_POST)) {
            $recompensa = Partida::crearRecompensa(self::ID, $reto->getPuntos());
            Partida::marcarSuperado(self::ID, $recompensa);
            $this->redirigir(self::ID);
        }

        Partida::sumarIntento(self::ID);
        $this->pintar($reto, $ids, 'Acceso denegado: lleváis ' . $reto->getAciertos() . ' de 5. Hacen falta 4.');
    }

    private function cargarReto(): Reto02
    {
        $reto = new Reto02();
        $reto->cargar(__DIR__ . '/../../data/nginx_quiz.json');
        return $reto;
    }

    private function pintar(Reto02 $reto, array $ids, ?string $error): void
    {
        $this->render('retos/reto02', [
            'reto' => $reto,
            'preguntas' => $reto->obtenerPreguntas($ids),
            'error' => $error,
            'verPista' => Partida::intentos(self::ID) >= 2,
            'elegidas' => $error ? $_POST : [],
        ]);
    }
}
