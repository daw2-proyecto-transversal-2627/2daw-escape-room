<?php
/**
 * Acceso de solo lectura a app/config.php.
 * (HECHO – no modificar)
 */
class Config
{
    private static ?array $datos = null;

    public static function todo(): array
    {
        if (self::$datos === null) {
            self::$datos = require __DIR__ . '/../config.php';
        }
        return self::$datos;
    }

    public static function get(string $clave): mixed
    {
        return self::todo()[$clave] ?? null;
    }

    /** Todas las salas (activas o no), indexadas por id: 'reto01' => [...] */
    public static function salas(): array
    {
        return self::todo()['salas'];
    }

    /** Solo las salas activas. */
    public static function salasActivas(): array
    {
        return array_filter(self::salas(), fn(array $s) => $s['activa']);
    }

    /** Configuración de una sala o null si no existe. */
    public static function sala(string $id): ?array
    {
        return self::salas()[$id] ?? null;
    }

    /** Ruta absoluta a un fichero de /data. */
    public static function rutaDatos(string $fichero): string
    {
        return __DIR__ . '/../../data/' . $fichero;
    }
}
