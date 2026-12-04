<?php

return [
    // Nombre de la aplicación (se muestra en el layout y en el título de las páginas)
    'appNombre' => 'Proyecto Ciclistas', // provisional: cambiar cuando el equipo decida el nombre

    // Administrador: no hay tabla de usuarios, así que se guarda aquí.
    // La contraseña NUNCA va en texto plano: solo su hash, generado con
    //   php -r "echo password_hash('NuevaClave', PASSWORD_DEFAULT);"
    // Contraseña actual: Hopper2026 (cambiadla antes de entregar)
    'adminUsuario' => 'admin',
    'adminHash' => '$2y$10$MDdWBr/KkD4kSwp0N09mLOfQE0JF.dNjmmRzGOPEYNE0hXvCYMSJO',

    // Equipos que no se ofrecen en el selector ni cuentan en estadísticas
    'equiposExcluidos' => ['PDM'],
    // Ciclistas de prueba que no cuentan en ninguna estadística
    'dorsalesExcluidos' => [1000],
];
