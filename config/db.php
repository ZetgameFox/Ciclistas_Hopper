<?php

// Por defecto usa el MySQL local de WampServer. Docker Compose define estas
// variables para conectar con su servicio MariaDB sin editar este archivo.
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: 'ciclistas';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD');

return [
    'class' => \yii\db\Connection::class,
    'dsn' => "mysql:host={$host};port={$port};dbname={$name}",
    'username' => $user,
    'password' => $password === false ? '' : $password,
    'charset' => 'utf8',
];
