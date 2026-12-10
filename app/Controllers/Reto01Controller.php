<?php

/**
 * Controlador de la sala 01 – El portero HTTP
 *
 * PAREJA: sustituid el contenido de mostrar() y comprobar() siguiendo el flujo obligatorio:
 *
 *  1. Si Partida::estaSuperado(self::ID) -> $this->mostrarSuperado(self::ID); return;   (en GET y en POST)
 *  2. GET  (mostrar):   $reto = new Reto01(); $reto->cargar(__DIR__ . '/../../data/<fichero>');
 *                       reutilizar Partida::obtenerSeleccion(self::ID) o, si no hay,
 *                       $reto->seleccionarAleatorias(self::NUM_PREGUNTAS) + Partida::guardarSeleccion(...);
 *                       $this->render('retos/reto01', [...]);
 *  3. POST (comprobar): cargar, recuperar la selección y $reto->comprobar($ids, $_POST);
 *       acierto -> $r = Partida::crearRecompensa(self::ID, $reto->getPuntos());
 *                  Partida::marcarSuperado(self::ID, $r); $this->redirigir(self::ID);
 *       fallo   -> Partida::sumarIntento(self::ID); volver a renderizar las mismas preguntas
 *                  con un mensaje de error (y la pista a partir del 2º fallo).
 *
 * Nada de echo ni HTML aquí: todo lo que se ve va en app/Views/retos/reto01.php
 */
class Reto01Controller extends Controlador
{
    private const ID = 'reto01';
    private const NUM_PREGUNTAS = 5;

    public function mostrar(): void
    {
        if (Partida::estaSuperado(self::ID)) {
            $this->mostrarSuperado(self::ID);
            return;
        }
        $reto = new Reto01();
        $reto->cargar(__DIR__ . '/../../data/http_codigos.csv');
        $ids = Partida::obtenerSeleccion(self::ID);
        if ($ids === null) {
            $ids = $reto->seleccionarAleatorias(self::NUM_PREGUNTAS);
            Partida::guardarSeleccion(self::ID, $ids);
        }
        $this->render('retos/reto01', []);

        // Provisional: borrad esta línea cuando empecéis
        //$this->render('comun/construccion', ['retoId' => self::ID, 'titulo' => Config::sala(self::ID)['titulo']]);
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

        // Provisional
        $this->mostrar();
    }

    private function cargarReto(): Reto01
    {
        $reto = new Reto01();
        $reto->cargar(__DIR__ . '/../../data/http_codigos.csv');
        return $reto;
    }
}
