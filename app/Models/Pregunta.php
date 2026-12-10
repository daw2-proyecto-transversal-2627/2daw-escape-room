<?php
/**
 * Una pregunta, hueco, duelo, paso... cualquier cosa que haya que responder en una sala.
 * (HECHO – no modificar)
 */
class Pregunta
{
    public function __construct(
        private string $id,
        private string $enunciado,
        private string|array $solucion,   // array cuando importa el orden
        private array $opciones = [],     // vacío si la respuesta es abierta
        private string $pista = '',
        private array $extra = []         // datos propios de la sala (código, tabla, método...)
    ) {
    }

    /**
     * Compara la respuesta con la solución normalizando ambas:
     * sin espacios al principio/final, minúsculas, sin tildes y sin espacios dobles.
     * Si la solución es un array, la respuesta debe ser un array con los mismos elementos en el mismo orden.
     */
    public function esCorrecta(string|array $respuesta): bool
    {
        if (is_array($this->solucion)) {
            if (!is_array($respuesta) || count($respuesta) !== count($this->solucion)) {
                return false;
            }
            $sol = array_values($this->solucion);
            $res = array_values($respuesta);
            foreach ($sol as $i => $valor) {
                if (self::normalizar((string) $valor) !== self::normalizar((string) $res[$i])) {
                    return false;
                }
            }
            return true;
        }

        if (is_array($respuesta)) {
            return false;
        }
        return self::normalizar($respuesta) === self::normalizar($this->solucion);
    }

    /**
     * Normaliza un texto para comparar respuestas. Disponible para cualquier sala.
     * No usa funciones mb_*: funciona aunque la extensión mbstring no esté activada.
     */
    public static function normalizar(string $texto): string
    {
        $texto = trim($texto);
        // Primero las letras con tilde (mayúsculas y minúsculas) a su letra simple...
        $texto = strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'a', 'È' => 'e', 'Ì' => 'i', 'Ò' => 'o', 'Ù' => 'u',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
            'Ä' => 'a', 'Ë' => 'e', 'Ï' => 'i', 'Ö' => 'o', 'Ü' => 'u',
            'Ñ' => 'ñ',
        ]);
        // ...y después strtolower, que ya solo tiene que tratar letras sin tilde
        $texto = strtolower($texto);
        return preg_replace('/\s+/u', ' ', $texto);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getEnunciado(): string
    {
        return $this->enunciado;
    }

    public function getSolucion(): string|array
    {
        return $this->solucion;
    }

    public function getOpciones(): array
    {
        return $this->opciones;
    }

    /** Las opciones en orden aleatorio (no modifica el original). */
    public function getOpcionesBarajadas(): array
    {
        $copia = $this->opciones;
        shuffle($copia);
        return $copia;
    }

    public function getPista(): string
    {
        return $this->pista;
    }

    /** Sin clave: todo el array extra. Con clave: ese valor o null. */
    public function getExtra(?string $clave = null): mixed
    {
        if ($clave === null) {
            return $this->extra;
        }
        return $this->extra[$clave] ?? null;
    }
}
