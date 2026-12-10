<?php
/**
 * Lo que se gana al superar una sala.
 * (HECHO – no modificar)
 */
class Recompensa
{
    public function __construct(
        private int $puntos,
        private string $fragmento,   // palabra de la frase final
        private int $posicion        // 1..10, posición de la palabra en la frase
    ) {
    }

    public function getPuntos(): int
    {
        return $this->puntos;
    }

    public function getFragmento(): string
    {
        return $this->fragmento;
    }

    public function getPosicion(): int
    {
        return $this->posicion;
    }

    /** Para guardar en sesión: en $_SESSION se guardan arrays, no objetos. */
    public function toArray(): array
    {
        return [
            'puntos' => $this->puntos,
            'fragmento' => $this->fragmento,
            'posicion' => $this->posicion,
        ];
    }

    public static function fromArray(array $datos): self
    {
        return new self((int) $datos['puntos'], (string) $datos['fragmento'], (int) $datos['posicion']);
    }
}
