<?php
/**
 * Controlador de la sala 04 – El despliegue desordenado
 *
 * PAREJA: sustituid el contenido de mostrar() y comprobar() siguiendo el flujo obligatorio:
 *
 *  1. Si Partida::estaSuperado(self::ID) -> $this->mostrarSuperado(self::ID); return;   (en GET y en POST)
 *  2. GET  (mostrar):   $reto = new Reto04(); $reto->cargar(__DIR__ . '/../../data/<fichero>');
 *                       reutilizar Partida::obtenerSeleccion(self::ID) o, si no hay,
 *                       $reto->seleccionarAleatorias(self::NUM_PREGUNTAS) + Partida::guardarSeleccion(...);
 *                       $this->render('retos/reto04', [...]);
 *  3. POST (comprobar): cargar, recuperar la selección y $reto->comprobar($ids, $_POST);
 *       acierto -> $r = Partida::crearRecompensa(self::ID, $reto->getPuntos());
 *                  Partida::marcarSuperado(self::ID, $r); $this->redirigir(self::ID);
 *       fallo   -> Partida::sumarIntento(self::ID); volver a renderizar las mismas preguntas
 *                  con un mensaje de error (y la pista a partir del 2º fallo).
 *
 * Nada de echo ni HTML aquí: todo lo que se ve va en app/Views/retos/reto04.php
 */
class Reto04Controller extends Controlador
{
    private const ID = 'reto04';
    private const NUM_PREGUNTAS = 1;

    public function mostrar(): void
    {
        if (Partida::estaSuperado(self::ID)) {
            $this->mostrarSuperado(self::ID);
            return;
        }
        $reto = new Reto04();
        $reto->cargar(__DIR__ . '/../../data/secuencias.json'); 

        $ids = Partida::obtenerSeleccion(self::ID);
         if ($ids === null){
            $ids = $reto->seleccionarAleatorias(self::NUM_PREGUNTAS);
            Partida::guardarSeleccion(self::ID, $ids);
        }

        $this->render('Retos/Reto04', [
            'retoId'    => self::ID,
            'titulo'    => Config::sala(self::ID)['titulo'],
            'preguntas' => $reto->obtenerPreguntas($ids), 
        ]);

        
    }


    public function comprobar(): void
    {
          if (Partida::estaSuperado(self::ID)) {
            $this->mostrarSuperado(self::ID);
            return;
    }
     $reto = new Reto04();
        $reto->cargar(__DIR__ . '/../../data/secuencias.json');
        $ids = Partida::obtenerSeleccion(self::ID);

         if ($ids === null){
            $this->redirigir(self::ID);
            return;
        }
        

        if ($reto->comprobar($ids, $_POST)) {
            $r = Partida::crearRecompensa(self::ID, $reto->getPuntos());
            Partida::marcarSuperado(self::ID, $r);
            $this->redirigir(self::ID);
            return;
        }

        Partida::sumarIntento(self::ID);
        $intentos = Partida::obtenerSeleccion(self::ID);

        $this->render('Retos/reto04', [
            'retoId'    => self::ID,
            'titulo'    => Config::sala(self::ID)['titulo'],
            'preguntas' => $reto->obtenerPreguntas($ids), 
            'error'     => 'El orden no es correcto. Revisa los pasos e inténtalo de nuevo.',
            'verPista' => Partida::intentos(self::ID) >= 2,
        ]);
    }
}