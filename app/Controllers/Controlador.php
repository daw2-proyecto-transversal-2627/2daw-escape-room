<?php
/**
 * Clase base de todos los controladores.
 * (HECHO – no modificar)
 */
abstract class Controlador
{
    /** GET */
    abstract public function mostrar(): void;

    /** POST */
    abstract public function comprobar(): void;

    /**
     * Carga una vista de app/Views pasándole variables.
     *   $this->render('retos/reto04', ['preguntas' => $preguntas, 'error' => null]);
     * En la vista existirán $preguntas y $error.
     * La vista es la que incluye cabecera, menú y pie.
     */
    protected function render(string $vista, array $datos = []): void
    {
        $fichero = __DIR__ . '/../Views/' . $vista . '.php';
        if (!is_file($fichero)) {
            throw new RuntimeException("No existe la vista app/Views/$vista.php");
        }
        extract($datos);
        require $fichero;
    }

    /** Redirige a una sala (patrón PRG) y termina la ejecución. */
    protected function redirigir(string $sala): never
    {
        header('Location: index.php?sala=' . urlencode($sala));
        exit;
    }

    /**
     * Atajo para el paso 1 del flujo obligatorio:
     * muestra la recompensa de una sala ya superada.
     */
    protected function mostrarSuperado(string $retoId): void
    {
        $this->render('comun/superado', [
            'retoId' => $retoId,
            'titulo' => Config::sala($retoId)['titulo'] ?? $retoId,
            'recompensa' => Partida::obtenerRecompensa($retoId),
        ]);
    }
}
