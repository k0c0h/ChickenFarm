<?php
function getMySQLConnection() {
    $host = 'localhost';
    $user = 'tu_usuario_mysql';
    $pass = 'tu_contraseña_mysql';
    $db   = 'granjasDB';

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    return $conn;
}
?>
