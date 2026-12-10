<?php
/**
 * Pantalla de bienvenida.
 * (HECHO – no modificar)
 */
class InicioController extends Controlador
{
    public function mostrar(): void
    {
        $this->render('inicio', [
            'salas' => Config::salasActivas(),
        ]);
    }

    public function comprobar(): void
    {
        $this->mostrar();
    }
}
