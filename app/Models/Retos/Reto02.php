<?php
/**
 * SOLUCIÓN – Sala 02, La sala de máquinas Nginx
 */
class Reto02 extends Reto
{
    private int $aciertos = 0;

    public function __construct()
    {
        parent::__construct(
            'reto02',
            Config::sala('reto02')['titulo'],
            'La sala de máquinas solo se abre a quien domina el servidor. Acertad al menos 4 de 5 preguntas.',
            Config::sala('reto02')['puntos']
        );
    }

    public function cargar(string $rutaFichero): void
    {
        if (!is_readable($rutaFichero)) {
            throw new RuntimeException("No se puede leer $rutaFichero");
        }
        $datos = json_decode(file_get_contents($rutaFichero), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('JSON no válido: ' . json_last_error_msg());
        }
        foreach ($datos as $q) {
            $this->agregarPregunta(new Pregunta(
                $q['id'],
                $q['pregunta'],
                $q['opciones'][$q['correcta']],   // la solución es el TEXTO de la opción
                $q['opciones'],
                $q['pista'] ?? ''
            ));
        }
    }

    public function comprobar(array $ids, array $respuestas): bool
    {
        $this->aciertos = 0;
        foreach ($this->obtenerPreguntas($ids) as $p) {
            $respuesta = $respuestas['r_' . $p->getId()] ?? '';
            if (is_string($respuesta) && $p->esCorrecta($respuesta)) {
                $this->aciertos++;
            }
        }
        return $this->aciertos >= 4;
    }

    public function getAciertos(): int
    {
        return $this->aciertos;
    }
}
