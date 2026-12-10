<?php

/**
 * Vista de la sala 01 – El portero HTTP
 *
 * Variables que recibe desde Reto01Controller (documentadlas aquí):
 *   - ...
 *
 * Recordad: htmlspecialchars() en todo lo que se imprime y el formulario por POST a index.php?sala=reto01
 */
$tituloPagina = 'El portero HTTP';
$salaActual = 'reto01';
require __DIR__ . '/../layout/cabecera.php';
require __DIR__ . '/../layout/menu.php';
?>
<section class="tarjeta">
    <p class="etiqueta">Sala 01</p>
    <h1>El portero HTTP</h1>

    <!-- TODO: misión, mensaje de error, pista y formulario -->
    <table>
        <thead>
            <tr>
                <th>Situación</th>
                <th>Codigo HTTP</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <h3>Se envía un formulario a una ruta que solo acepta GET</h3>
                    <h4>Pista: Method Not Allowed</h4>
                    <!-- <select name="r_h3" id=""></select> -->
                </td>
            </tr>
            <tr>
                <td>
                    <h3>Una API REST crea correctamente un recurso nuevo con POST</h3>
                    <h4>Pista: Created</h4>
                </td>
            </tr>
            <tr>
                <td>
                    <h3>El navegador ya tiene el recurso en caché y no ha cambiado</h3>
                    <h4>Pista: Not Modified</h4>
                </td>
            </tr>
            <tr>
                <td>
                    <h3>Todo ha ido bien y se devuelve la página pedida</h3>
                    <h4>Pista: El código más feliz de todos</h4>
                </td>
            </tr>
            <tr>
                <td>
                    <h3>La web antigua se ha trasladado para siempre a un dominio nuevo</h3>
                    <h4>Pista: Redirección permanente, la que le gusta a los buscadores</h4>
                </td>
            </tr>


        </tbody>
    </table>
    <button type="submit">Pedir paso al portero</button>

</section>
<?php require __DIR__ . '/../layout/pie.php'; ?>