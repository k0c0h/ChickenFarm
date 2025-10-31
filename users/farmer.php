<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['name_farmer'] ?? '';

    if (!$nombre) {
        die("Name of farmer.");
    }

    $db = getMongoDB();
    $collection = $db->farmers;

    $result = $collection->insertOne([
        'nombre' => $nombre,
        'fecha_registro' => new MongoDB\BSON\UTCDateTime()
    ]);

    echo "Farmer save with ID: " . $result->getInsertedId();
}
?>
