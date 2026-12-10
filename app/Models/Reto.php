<?php
/**
 * Clase base de todas las salas del escape room.
 * Cada pareja crea app/Models/Retos/RetoXX.php extendiendo esta clase.
 * (HECHO – no modificar)
 */
abstract class Reto
{
    /** @var Pregunta[] indexado por id de pregunta */
    protected array $preguntas = [];

    public function __construct(
        protected string $id,          // 'reto04'
        protected string $titulo,
        protected string $enunciado,
        protected int $puntos          // puntos base de la sala
    ) {
    }

    /**
     * Lee el fichero de datos y rellena $this->preguntas con objetos Pregunta.
     * Debe lanzar una excepción (RuntimeException) si el fichero no existe o no se puede leer.
     */
    abstract public function cargar(string $rutaFichero): void;

    /**
     * Recibe los ids seleccionados (los guardados en sesión) y las respuestas ($_POST).
     * Devuelve true si la sala queda superada.
     */
    abstract public function comprobar(array $ids, array $respuestas): bool;

    /** Añade una pregunta usando su id como clave. */
    protected function agregarPregunta(Pregunta $p): void
    {
        $this->preguntas[$p->getId()] = $p;
    }

    /** Devuelve $n ids de pregunta elegidos al azar y desordenados. */
    public function seleccionarAleatorias(int $n): array
    {
        $ids = array_keys($this->preguntas);
        shuffle($ids);
        return array_slice($ids, 0, min($n, count($ids)));
    }

    /** Devuelve los objetos Pregunta de esos ids, en ese mismo orden (ignora ids inexistentes). */
    public function obtenerPreguntas(array $ids): array
    {
        $resultado = [];
        foreach ($ids as $id) {
            if (isset($this->preguntas[$id])) {
                $resultado[] = $this->preguntas[$id];
            }
        }
        return $resultado;
    }

    public function obtenerPregunta(string $id): ?Pregunta
    {
        return $this->preguntas[$id] ?? null;
    }

    public function totalPreguntas(): int
    {
        return count($this->preguntas);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getEnunciado(): string
    {
        return $this->enunciado;
    }

    public function getPuntos(): int
    {
        return $this->puntos;
    }
}
