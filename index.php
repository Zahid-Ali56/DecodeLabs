<?php
// Set headers to allow JSON data transfer and handle CORS (cross-origin requests)
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

// Mock database to simulate user records
$users = [
    ["id" => 1, "name" => "Martina Plantijn", "email" => "martina@decodelabs.com"],
    ["id" => 2, "name" => "Zahid Ali", "email" => "zahidjamali455@gmail.com"]
];

?>