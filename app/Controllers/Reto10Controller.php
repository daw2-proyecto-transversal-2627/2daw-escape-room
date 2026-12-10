<?php
/**
 * Controlador de la sala 10 – La terminal contrarreloj
 *
 * PAREJA: sustituid el contenido de mostrar() y comprobar() siguiendo el flujo obligatorio:
 *
 *  1. Si Partida::estaSuperado(self::ID) -> $this->mostrarSuperado(self::ID); return;   (en GET y en POST)
 *  2. GET  (mostrar):   $reto = new Reto10(); $reto->cargar(__DIR__ . '/../../data/<fichero>');
 *                       reutilizar Partida::obtenerSeleccion(self::ID) o, si no hay,
 *                       $reto->seleccionarAleatorias(self::NUM_PREGUNTAS) + Partida::guardarSeleccion(...);
 *                       $this->render('retos/reto10', [...]);
 *  3. POST (comprobar): cargar, recuperar la selección y $reto->comprobar($ids, $_POST);
 *       acierto -> $r = Partida::crearRecompensa(self::ID, $reto->getPuntos());
 *                  Partida::marcarSuperado(self::ID, $r); $this->redirigir(self::ID);
 *       fallo   -> Partida::sumarIntento(self::ID); volver a renderizar las mismas preguntas
 *                  con un mensaje de error (y la pista a partir del 2º fallo).
 *
 * Nada de echo ni HTML aquí: todo lo que se ve va en app/Views/retos/reto10.php
 */
class Reto10Controller extends Controlador
{
    private const ID = 'reto10';
    private const NUM_PREGUNTAS = 6;

    public function mostrar(): void
    {
        // Provisional: borrad esta línea cuando empecéis
        $this->render('comun/construccion', ['retoId' => self::ID, 'titulo' => Config::sala(self::ID)['titulo']]);
    }

    public function comprobar(): void
    {
        // Provisional
        $this->mostrar();
    }
}
