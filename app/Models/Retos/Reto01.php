<?php

/**
 * Sala 01 – El portero HTTP
 * Fichero de datos: data/http_codigos.csv
 *
 * PAREJA: completad cargar() y comprobar() siguiendo vuestra ficha.
 * Podéis añadir los métodos auxiliares que necesitéis.
 * Prohibido usar $_SESSION en esta clase.
 */
class Reto01 extends Reto
{
    public function __construct()
    {
        parent::__construct(
            'reto01',
            Config::sala('reto01')['titulo'],
            'TODO: texto con la misión que verá el jugador.',
            Config::sala('reto01')['puntos']
        );
    }

    public function cargar(string $rutaFichero): void
    {

        // TODO: comprobar que el fichero existe (si no, throw new RuntimeException(...)),
        //       leerlo y crear un objeto Pregunta por cada elemento:
        //       $this->agregarPregunta(new Pregunta($id, $enunciado, $solucion, $opciones, $pista, $extra));

        $f = @fopen($rutaFichero, 'r');
        if ($f === false) {
            throw new RuntimeException("No se puede abrir $rutaFichero");
        }
        fgetcsv($f, null, ';', '"', '');                // cabecera
        while (($fila = fgetcsv($f, null, ';', '"', '')) !== false) {
            if (count($fila) < 2) {
                continue;
            }
            [$termino, $definicion] = $fila;
            $termino = Pregunta::normalizar($termino);   // el glosario solo usa letras a-z
            $this->agregarPregunta(new Pregunta($termino, $definicion, $termino, [], $definicion));
        }
        fclose($f);
    }

    public function comprobar(array $ids, array $respuestas): bool
    {
        // TODO: recorrer $this->obtenerPreguntas($ids) y comprobar cada respuesta de $respuestas ($_POST).
        return false;
    }
}
