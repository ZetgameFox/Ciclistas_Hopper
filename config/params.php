<?php

return [
    // Nombre de la aplicación (se muestra en el layout y en el título de las páginas)
    'appNombre' => 'spokr',

    // Administradores: no hay tabla de usuarios (el enunciado no deja crearla),
    // así que se guardan aquí. Uno por integrante del equipo.
    // 'hash' es password_hash() de la contraseña, NUNCA la contraseña en claro.
    // Contraseña inicial de todos: Hopper2026 (cada uno debe cambiar la suya).
    'administradores' => [
        'Marcelo'  => ['id' => 1, 'hash' => '$2y$10$q8KCF.dqSger9t/fOIkmx.TAFPUpd4V.QIAhj2XrF1qGTHSAh7/6a'],
        'Pablo' => ['id' => 2, 'hash' => '$2y$10$q8KCF.dqSger9t/fOIkmx.TAFPUpd4V.QIAhj2XrF1qGTHSAh7/6a'],
        'Pedro' => ['id' => 3, 'hash' => '$2y$10$q8KCF.dqSger9t/fOIkmx.TAFPUpd4V.QIAhj2XrF1qGTHSAh7/6a'],
        'Marcos' => ['id' => 4, 'hash' => '$2y$10$q8KCF.dqSger9t/fOIkmx.TAFPUpd4V.QIAhj2XrF1qGTHSAh7/6a'],
        'Esteban' => ['id' => 5, 'hash' => '$2y$10$q8KCF.dqSger9t/fOIkmx.TAFPUpd4V.QIAhj2XrF1qGTHSAh7/6a'],
    ],

    // Directores de equipo: entran con su nombre tal cual está en la tabla equipo
    // (campo director). La tabla no tiene campo de contraseña y el enunciado no deja
    // añadirlo, así que comparten esta. Contraseña: Director2026
    'directores' => [
        'hash' => '$2y$10$I.kBRkrCYv8giKa8JUSHUurlt1Rynr4FK9DD2FW3zX7IKs9bnpk2O',
    ],

    // Equipos que no se ofrecen en el selector ni cuentan en estadísticas
    'equiposExcluidos' => ['PDM'],
    // Ciclistas de prueba que no cuentan en ninguna estadística
    'dorsalesExcluidos' => [1000],
];
