<?php
/**
 * Reto final: ordenar las 10 palabras para formar la frase de recuperación.
 * (HECHO – no modificar)
 *
 * Estado en sesión (Partida::obtenerEstado('final')):
 *   ['fichas' => ['k0' => 'PALABRA', ...], 'penalizacion' => 0, 'fallos' => 0,
 *    'completado' => false, 'segundos' => null]
 */
class FinalController extends Controlador
{
    private const ID = 'final';

    public function mostrar(): void
    {
        if ($this->bloqueado()) {
            return;
        }
        $estado = $this->estado();
        if ($estado['completado']) {
            $this->render('final', ['vista' => 'completado', 'estado' => $estado]);
            return;
        }
        $this->renderTablero($estado, null, []);
    }

    public function comprobar(): void
    {
        if ($this->bloqueado()) {
            return;
        }
        $estado = $this->estado();
        if ($estado['completado']) {
            $this->redirigir(self::ID);
        }

        $elegidas = is_array($_POST['pos'] ?? null) ? $_POST['pos'] : [];
        $total = count(Partida::frase());
        $huecos = array_fill(1, $total, null);

        // Palabras de salas desactivadas: ya colocadas
        foreach ($this->reveladas() as $posicion => $palabra) {
            $huecos[$posicion] = $palabra;
        }

        $valido = true;
        foreach ($estado['fichas'] as $clave => $palabra) {
            $pos = (int) ($elegidas[$clave] ?? 0);
            if ($pos < 1 || $pos > $total || $huecos[$pos] !== null) {
                $valido = false;   // posición vacía, inventada o repetida
                break;
            }
            $huecos[$pos] = $palabra;
        }

        if ($valido && implode(' ', $huecos) === implode(' ', Partida::frase())) {
            $estado['completado'] = true;
            $estado['segundos'] = Partida::segundosJugados();
            Partida::guardarEstado(self::ID, $estado);
            $this->redirigir(self::ID);
        }

        $estado['fallos']++;
        $estado['penalizacion'] += Config::get('penalizacion_final');
        Partida::guardarEstado(self::ID, $estado);

        $this->renderTablero(
            $estado,
            'El servidor rechaza la frase. -' . Config::get('penalizacion_final') . ' puntos.',
            $elegidas
        );
    }

    // ------------------------------------------------------------------

    private function bloqueado(): bool
    {
        $pendientes = [];
        foreach (Config::salasActivas() as $id => $sala) {
            if (!Partida::estaSuperado($id)) {
                $pendientes[$id] = $sala['titulo'];
            }
        }
        if ($pendientes !== []) {
            $this->render('final', ['vista' => 'bloqueado', 'pendientes' => $pendientes]);
            return true;
        }
        return false;
    }

    /** Estado del reto final; lo crea (con las fichas barajadas) la primera vez. */
    private function estado(): array
    {
        $estado = Partida::obtenerEstado(self::ID);
        if ($estado !== null && isset($estado['fichas'])) {
            return $estado;
        }
        $palabras = [];
        foreach (array_keys(Config::salasActivas()) as $id) {
            $palabras[] = Partida::obtenerRecompensa($id)->getFragmento();
        }
        shuffle($palabras);
        $fichas = [];
        foreach ($palabras as $i => $palabra) {
            $fichas['k' . $i] = $palabra;
        }
        $estado = [
            'fichas' => $fichas,
            'penalizacion' => $estado['penalizacion'] ?? 0,
            'fallos' => $estado['fallos'] ?? 0,
            'completado' => false,
            'segundos' => null,
        ];
        Partida::guardarEstado(self::ID, $estado);
        return $estado;
    }

    /** Palabras de las salas desactivadas: posicion => palabra. */
    private function reveladas(): array
    {
        $reveladas = [];
        foreach (Config::salas() as $sala) {
            if (!$sala['activa']) {
                $reveladas[$sala['posicion']] = Partida::palabra($sala['posicion']);
            }
        }
        ksort($reveladas);
        return $reveladas;
    }

    private function renderTablero(array $estado, ?string $error, array $elegidas): void
    {
        $reveladas = $this->reveladas();
        $total = count(Partida::frase());
        $libres = array_values(array_diff(range(1, $total), array_keys($reveladas)));

        $this->render('final', [
            'vista' => 'tablero',
            'estado' => $estado,
            'reveladas' => $reveladas,
            'libres' => $libres,
            'error' => $error,
            'elegidas' => $elegidas,
        ]);
    }
}
