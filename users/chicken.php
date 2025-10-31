<?php
require 'db_connection.php'; // Este archivo debe conectar a MySQL

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['id_chicken'] ?? '';

    if (!$nombre) {
        die("Name of chicken is required.");
    }

    // Conexión a MySQL
    $conn = getMySQLConnection(); // Asegúrate de que esta función esté definida en db_connection.php

    // Preparar la consulta
    $stmt = $conn->prepare("INSERT INTO chickens (id_name, fecha_registro) VALUES (?, NOW())");
    $stmt->bind_param("s", $nombre);

    if ($stmt->execute()) {
        echo "Chicken saved with ID: " . $stmt->insert_id;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
