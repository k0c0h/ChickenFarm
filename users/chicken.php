<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['id_chicken'] ?? '';

    if (!$nombre) {
        die("Name of farmer.");
    }

    $db = getMongoDB();
    $collection = $db->chickens;

    $result = $collection->insertOne([
        'id_name' => $nombre,
        'fecha_registro' => new MongoDB\BSON\UTCDateTime()
    ]);

    echo "Chicken save with ID: " . $result->getInsertedId();
}
?>