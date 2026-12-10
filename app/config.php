<?php
/**
 * Configuración del escape room ROOT ACCESS.
 *
 * - 'activa'   => false desactiva una sala (su palabra aparece ya revelada en el reto final).
 * - 'posicion' => posición (1..10) de la palabra que entrega la sala dentro de la frase final.
 * - 'puntos'   => puntos base de la sala (la penalización por fallos se aplica sobre ellos).
 * - 'fichero'  => fichero de datos de la sala, dentro de /data.
 *
 * NO MODIFICAR durante el reto (solo el profe).
 */
return [
    'titulo' => 'ROOT ACCESS',
    'subtitulo' => 'Escapa del servidor caído',

    'salas' => [
        'reto01' => ['titulo' => 'El portero HTTP',            'posicion' => 1,  'puntos' => 100, 'fichero' => 'http_codigos.csv',      'activa' => false],
        'reto02' => ['titulo' => 'La sala de máquinas Nginx',  'posicion' => 2,  'puntos' => 100, 'fichero' => 'nginx_quiz.json',       'activa' => true],
        'reto03' => ['titulo' => 'El PHP roto',                'posicion' => 3,  'puntos' => 120, 'fichero' => 'php_huecos.txt',        'activa' => false],
        'reto04' => ['titulo' => 'El despliegue desordenado',  'posicion' => 4,  'puntos' => 120, 'fichero' => 'secuencias.json',       'activa' => false],
        'reto05' => ['titulo' => 'La guerra de selectores',    'posicion' => 5,  'puntos' => 120, 'fichero' => 'css_especificidad.ini', 'activa' => false],
        'reto06' => ['titulo' => 'La consola maldita',         'posicion' => 6,  'puntos' => 120, 'fichero' => 'js_salida.json',        'activa' => false],
        'reto07' => ['titulo' => 'El detective SQL',           'posicion' => 7,  'puntos' => 130, 'fichero' => 'sql_detective.json',    'activa' => false, 'tabla' => 'empleados.csv'],
        'reto08' => ['titulo' => 'El mensaje cifrado',         'posicion' => 8,  'puntos' => 130, 'fichero' => 'palabras_secretas.txt', 'activa' => false],
        'reto09' => ['titulo' => 'El ahorcado del glosario',   'posicion' => 9,  'puntos' => 150, 'fichero' => 'glosario.csv',          'activa' => true],
        'reto10' => ['titulo' => 'La terminal contrarreloj',   'posicion' => 10, 'puntos' => 150, 'fichero' => 'comandos.xml',          'activa' => false],
    ],

    // Penalización: -10 % de los puntos base por intento fallido, mínimo el 50 %.
    'penalizacion_por_intento' => 0.10,
    'puntos_minimos' => 0.50,

    // Cada fallo en el reto final resta estos puntos del total.
    'penalizacion_final' => 20,

    // Fichero con las frases de recuperación (10 palabras cada una).
    'frases' => 'frases_finales.json',
];
