# ROOT ACCESS – Escapa del servidor caído

Escape room web en PHP (MVC + sesiones + lectura de ficheros) que programa entre todo el grupo de 2º DAW.
Cada pareja construye **una sala** en 1 h 30 min; al final se integran todas y se juega.

## Arrancar

```bash
php -S localhost:8000 -t public
```

Abre <http://localhost:8000>. Para empezar una partida nueva: <http://localhost:8000/index.php?reiniciar=1>.
Requiere PHP 8.1 o superior. El código común no usa funciones `mb_*`, así que funciona aunque la extensión
`mbstring` no esté activada. Si vuestra sala necesita `mb_strtolower()`, `mb_str_split()`..., activadla en `php.ini`
quitando el `;` de la línea `;extension=mbstring` y reiniciad el servidor. Comprobad qué extensiones tenéis con `php -m`.

## Qué tenéis que hacer

Solo **tres ficheros**, los de vuestra sala (XX = vuestro número):

| Fichero | Qué contiene |
| --- | --- |
| `app/Models/Retos/RetoXX.php` | Clase que extiende `Reto`: `cargar()` lee el fichero de datos y `comprobar()` valida las respuestas |
| `app/Controllers/RetoXXController.php` | `mostrar()` (GET) y `comprobar()` (POST) siguiendo el flujo obligatorio |
| `app/Views/retos/retoXX.php` | HTML de la sala con su formulario |

Los tres ya existen como esqueleto con comentarios `TODO`. Mientras no los toquéis, la sala muestra "en construcción".

**No se toca nada más.** Si creéis que el código común tiene un error, abrid un *issue*.

## Estructura

```text
public/index.php        Front controller: autoload + router (?sala=reto04)
public/css/estilos.css  Estilos comunes
app/config.php          Salas activas, puntos, posición de cada palabra
app/Controllers/        Controlador (base), Inicio, Final y RetoXXController
app/Models/             Config, Reto (abstracta), Pregunta, Recompensa, Partida
app/Models/Retos/       RetoXX (una clase por sala)
app/Views/layout/       cabecera, menú y pie
app/Views/comun/        superado (recompensa) y construcción
app/Views/retos/        una vista por sala
data/                   un fichero de datos por sala + frases_finales.json
```

## Reglas del contrato

- **`Partida` es la única clase que toca `$_SESSION`.** Usad sus métodos: `estaSuperado()`, `guardarSeleccion()`,
  `obtenerSeleccion()`, `sumarIntento()`, `intentos()`, `guardarEstado()`, `obtenerEstado()`,
  `crearRecompensa()`, `marcarSuperado()`.
- En sesión se guardan arrays, nunca objetos.
- Rutas a ficheros siempre con `__DIR__`: `__DIR__ . '/../../data/nginx_quiz.json'`.
- El controlador no hace `echo` ni escribe HTML: llama a `$this->render('retos/retoXX', [...])`.
- La vista escapa todo con `htmlspecialchars()` e incluye cabecera, menú y pie (ya está en el esqueleto).
- Una sala ya superada muestra su recompensa: `$this->mostrarSuperado(self::ID)`.
- Al acertar, redirigid con `$this->redirigir(self::ID)` (patrón PRG).

### Flujo obligatorio del controlador

1. Si `Partida::estaSuperado(self::ID)` → `$this->mostrarSuperado(self::ID)` y terminar (GET y POST).
2. **GET**: crear el modelo, `cargar()`, reutilizar la selección guardada o elegir preguntas al azar y guardarla, `render()`.
3. **POST**: crear el modelo, `cargar()`, recuperar la selección, `comprobar($ids, $_POST)`.
   - Acierto: `crearRecompensa()` → `marcarSuperado()` → `redirigir()`.
   - Fallo: `sumarIntento()` y volver a mostrar las mismas preguntas con un error; desde el 2.º fallo, la pista.

## Git

```bash
git switch -c reto-XX
# ... trabajo, commits pequeños con mensajes claros (mínimo 3) ...
git push -u origin reto-XX
```

Al terminar: Pull Request de `reto-XX` a `main` con el título `Reto XX – <nombre de la sala>`.

## Vuestra sala está terminada cuando

- [ ] En partidas distintas salen preguntas distintas.
- [ ] F5 no cambia las preguntas.
- [ ] Un fallo resta puntos, cuenta intento y la pista sale al segundo fallo.
- [ ] Un acierto muestra la recompensa y volver a entrar la sigue mostrando.
- [ ] El menú marca la sala con ✔.
- [ ] No hay `$_SESSION` fuera de `Partida` ni `echo` en el controlador.
