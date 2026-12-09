<?php

// Conexión a la base de datos "ciclistas" del MySQL de WampServer.
// Si vuestro MySQL tiene contraseña, ponedla en 'password'.
// Si usáis MariaDB (puerto 3307), cambiad el dsn a: mysql:host=localhost;port=3307;dbname=ciclistas
return [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=localhost;dbname=ciclistas',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
];
