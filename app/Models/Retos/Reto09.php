<?php
/**
 * SOLUCIÓN – Sala 09, El ahorcado del glosario
 * Estado de juego: ['palabra' => id, 'letras' => [...], 'fallos' => 0]
 */
class Reto09 extends Reto
{
    public const MAX_FALLOS = 6;

    public function __construct()
    {
        parent::__construct(
            'reto09',
            Config::sala('reto09')['titulo'],
            'Adivinad el término técnico letra a letra. Con 6 fallos, el término cambia.',
            Config::sala('reto09')['puntos']
        );
    }

    public function cargar(string $rutaFichero): void
    {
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

    public function nuevoEstado(): array
    {
        return ['palabra' => $this->seleccionarAleatorias(1)[0], 'letras' => [], 'fallos' => 0];
    }

    public function probarLetra(array $estado, string $letra): array
    {
        $letra = Pregunta::normalizar($letra);
        if (!preg_match('/^[a-zñ]$/u', $letra) || in_array($letra, $estado['letras'], true)) {
            return $estado;                              // no es una letra o ya se probó
        }
        $estado['letras'][] = $letra;
        if (!str_contains($estado['palabra'], $letra)) {
            $estado['fallos']++;
        }
        return $estado;
    }

    public function estaResuelta(array $estado): bool
    {
        foreach (str_split($estado['palabra']) as $c) {
            if (!in_array($c, $estado['letras'], true)) {
                return false;
            }
        }
        return true;
    }

    public function estaPerdida(array $estado): bool
    {
        return $estado['fallos'] >= self::MAX_FALLOS;
    }

    /** Palabra con huecos: "_ _ d _ _ _" */
    public function mascara(array $estado): string
    {
        $partes = [];
        foreach (str_split($estado['palabra']) as $c) {
            $partes[] = in_array($c, $estado['letras'], true) ? strtoupper($c) : '_';
        }
        return implode(' ', $partes);
    }

    public function comprobar(array $ids, array $respuestas): bool
    {
        // En esta sala la comprobación se hace sobre el estado; $respuestas trae el estado.
        return $this->estaResuelta($respuestas);
    }
}
