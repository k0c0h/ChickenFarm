<?php
require 'vendor/autoload.php'; 

function getMongoDB() {
    $uri = "mongodb://localhost:27017";
    $client = new MongoDB\Client($uri);
    $db = $client->granjasDB; 
    return $db;
}
?>
