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

// Handle POST request: Add a new user to the mock database
if ($request_method === 'POST') {
    // Get the raw POST data and decode it from JSON
    $input_data = json_decode(file_get_contents("php://input"), true);
    $name = isset($input_data['name']) ? trim($input_data['name']) : null;
    $email = isset($input_data['email']) ? trim($input_data['email']) : null;

    // Validate input data
    if (empty($name) || empty($email)) {
        http_response_code(400); // Bad Request
        echo json_encode([
            "success" => false,
            "message" => "Invalid input. 'name' and 'email' are required."
        ]);
        exit();
    }

    // Create a new user record
    $new_user = [
        "id" => count($users) + 1, // Simple ID generation
        "name" => $name,
        "email" => $email
    ];

    // Add the new user to the mock database
    $users[] = $new_user;

    // Respond with success message and the new user data
    http_response_code(201); // Created
    echo json_encode([
        "success" => true,
        "message" => "User successfully added to DecodeLab server!",
        "data" => $new_user
    ]);
    exit();
}   
// Fallback for unsupported HTTP methods
http_response_code(405); // Method Not Allowed
echo json_encode([
    "success" => false,
    "message" => "Error: Only GET and POST methods are allowed!"
]);

?>