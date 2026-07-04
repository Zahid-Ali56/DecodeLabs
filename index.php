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

// Determine the type of HTTP request incoming (GET, POST, etc.)
$request_method = $_SERVER["REQUEST_METHOD"];

// Handle GET request: Fetch and return all users
if ($request_method === 'GET') {
    http_response_code(200); // OK
    echo json_encode([
        "success" => true,
        "message" => "Users successfully retrieved from DecodeLab server!",
        "data" => $users
    ]);
    exit();
}

?>