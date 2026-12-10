<?php
/**
 * Sala 08 – El mensaje cifrado
 * Fichero de datos: data/palabras_secretas.txt
 *
 * PAREJA: completad cargar() y comprobar() siguiendo vuestra ficha.
 * Podéis añadir los métodos auxiliares que necesitéis.
 * Prohibido usar $_SESSION en esta clase.
 */
class Reto08 extends Reto
{
    public function __construct()
    {
        parent::__construct(
            'reto08',
            Config::sala('reto08')['titulo'],
            'TODO: texto con la misión que verá el jugador.',
            Config::sala('reto08')['puntos']
        );
    }

    public function cargar(string $rutaFichero): void
    {
        // TODO: comprobar que el fichero existe (si no, throw new RuntimeException(...)),
        //       leerlo y crear un objeto Pregunta por cada elemento:
        //       $this->agregarPregunta(new Pregunta($id, $enunciado, $solucion, $opciones, $pista, $extra));
    }

    public function comprobar(array $ids, array $respuestas): bool
    {
        // TODO: recorrer $this->obtenerPreguntas($ids) y comprobar cada respuesta de $respuestas ($_POST).
        return false;
    }
}
