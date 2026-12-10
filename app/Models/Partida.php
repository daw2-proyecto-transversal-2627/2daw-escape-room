<?php
/**
 * Estado de la partida. Es la ÚNICA clase que lee o escribe $_SESSION.
 * Todo es estático: Partida::estaSuperado('reto04'), Partida::sumarIntento('reto04')...
 * (HECHO – no modificar)
 *
 * Estructura en sesión:
 * $_SESSION['escape'] = [
 *     'inicio'    => 1764841500,
 *     'frase'     => ['NUNCA', 'SUBAS', ...],                 // 10 palabras
 *     'retos'     => ['reto04' => ['superado' => true, 'intentos' => 1, 'recompensa' => [...]]],
 *     'seleccion' => ['reto02' => ['n7', 'n3', ...]],
 *     'estado'    => ['reto09' => [...], 'final' => [...]],
 * ];
 */
class Partida
{
    private const CLAVE = 'escape';

    /** La llama el router en cada petición: arranca la sesión y crea la partida si no existe. */
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION[self::CLAVE])) {
            $_SESSION[self::CLAVE] = [
                'inicio' => time(),
                'frase' => self::elegirFrase(),
                'retos' => [],
                'seleccion' => [],
                'estado' => [],
            ];
        }
    }

    /** Borra la partida y empieza otra (otra frase, otras preguntas). */
    public static function reiniciar(): void
    {
        self::iniciar();
        unset($_SESSION[self::CLAVE]);
        self::iniciar();
    }

    // ---------------------------------------------------------------- salas

    public static function estaSuperado(string $retoId): bool
    {
        return $_SESSION[self::CLAVE]['retos'][$retoId]['superado'] ?? false;
    }

    public static function obtenerRecompensa(string $retoId): ?Recompensa
    {
        $datos = $_SESSION[self::CLAVE]['retos'][$retoId]['recompensa'] ?? null;
        return $datos === null ? null : Recompensa::fromArray($datos);
    }

    public static function marcarSuperado(string $retoId, Recompensa $r): void
    {
        $_SESSION[self::CLAVE]['retos'][$retoId]['superado'] = true;
        $_SESSION[self::CLAVE]['retos'][$retoId]['recompensa'] = $r->toArray();
        // Ya no hacen falta la selección ni el estado de juego de esa sala
        unset($_SESSION[self::CLAVE]['seleccion'][$retoId], $_SESSION[self::CLAVE]['estado'][$retoId]);
    }

    /** Suma un intento fallido y devuelve el total de fallos de la sala. */
    public static function sumarIntento(string $retoId): int
    {
        $actual = self::intentos($retoId) + 1;
        $_SESSION[self::CLAVE]['retos'][$retoId]['intentos'] = $actual;
        return $actual;
    }

    /** Número de intentos fallidos en la sala. */
    public static function intentos(string $retoId): int
    {
        return $_SESSION[self::CLAVE]['retos'][$retoId]['intentos'] ?? 0;
    }

    // ------------------------------------------------- selección aleatoria

    public static function guardarSeleccion(string $retoId, array $ids): void
    {
        $_SESSION[self::CLAVE]['seleccion'][$retoId] = array_values($ids);
    }

    /** Ids guardados para esa sala o null si todavía no hay selección. */
    public static function obtenerSeleccion(string $retoId): ?array
    {
        return $_SESSION[self::CLAVE]['seleccion'][$retoId] ?? null;
    }

    public static function borrarSeleccion(string $retoId): void
    {
        unset($_SESSION[self::CLAVE]['seleccion'][$retoId]);
    }

    // ------------------------------------- estado de juegos de varias peticiones

    public static function guardarEstado(string $retoId, array $estado): void
    {
        $_SESSION[self::CLAVE]['estado'][$retoId] = $estado;
    }

    public static function obtenerEstado(string $retoId): ?array
    {
        return $_SESSION[self::CLAVE]['estado'][$retoId] ?? null;
    }

    public static function borrarEstado(string $retoId): void
    {
        unset($_SESSION[self::CLAVE]['estado'][$retoId]);
    }

    // ---------------------------------------------------------- recompensas

    /**
     * Crea la recompensa de una sala aplicando la penalización por intentos fallidos
     * y asignando la palabra de la frase final que le corresponde según config.php.
     */
    public static function crearRecompensa(string $retoId, int $puntosBase): Recompensa
    {
        $sala = Config::sala($retoId);
        if ($sala === null) {
            throw new InvalidArgumentException("La sala '$retoId' no existe en config.php");
        }
        $factor = max(
            Config::get('puntos_minimos'),
            1 - Config::get('penalizacion_por_intento') * self::intentos($retoId)
        );
        $puntos = (int) round($puntosBase * $factor);
        $posicion = $sala['posicion'];

        return new Recompensa($puntos, self::palabra($posicion), $posicion);
    }

    /** Palabra de la frase final en una posición (1..10). */
    public static function palabra(int $posicion): string
    {
        return $_SESSION[self::CLAVE]['frase'][$posicion - 1] ?? '???';
    }

    /** La frase completa como array de palabras. */
    public static function frase(): array
    {
        return $_SESSION[self::CLAVE]['frase'];
    }

    // ------------------------------------------------------------- marcador

    public static function puntosTotales(): int
    {
        $total = 0;
        foreach ($_SESSION[self::CLAVE]['retos'] as $datos) {
            $total += $datos['recompensa']['puntos'] ?? 0;
        }
        $total -= $_SESSION[self::CLAVE]['estado']['final']['penalizacion'] ?? 0;
        return max(0, $total);
    }

    /** Número de salas ACTIVAS superadas. */
    public static function retosSuperados(): int
    {
        $n = 0;
        foreach (array_keys(Config::salasActivas()) as $id) {
            if (self::estaSuperado($id)) {
                $n++;
            }
        }
        return $n;
    }

    /** Segundos transcurridos desde que empezó la partida. */
    public static function segundosJugados(): int
    {
        return time() - $_SESSION[self::CLAVE]['inicio'];
    }

    // ------------------------------------------------------------- internos

    private static function elegirFrase(): array
    {
        $ruta = Config::rutaDatos(Config::get('frases'));
        $frases = json_decode((string) @file_get_contents($ruta), true);
        if (!is_array($frases) || $frases === []) {
            throw new RuntimeException("No se pueden leer las frases finales de $ruta");
        }
        $frase = $frases[array_rand($frases)];
        return explode(' ', trim($frase));
    }
}
