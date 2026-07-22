DecodeLab Users REST API (PHP)
A lightweight, native PHP REST API that handles basic GET (fetch users) and POST (create user) requests using JSON payloads.

🛠️ Requirements & Setup
1. Local Server Environment
You need an Apache/PHP server to run this file:

Install XAMPP, WAMP, or MAMP.

Place this project inside the server folder (e.g., C:/xampp/htdocs/).

2. Mandatory VS Code Extensions
Install these from the VS Code Extensions Marketplace:

PHP Intelephense (For code completion and formatting)

Thunder Client or Postman (To test the API requests inside VS Code)

PHP Server (To launch a local server with a single click)

📡 API Endpoints
1. Get All Users
Method: GET
URL: http://localhost/your-project-folder/index.php
Response (200 OK): Returns a list of users in JSON format.

2. Create a User
Method: POST
Headers: Content-Type: application/json

Body (JSON):
JSON
{
  "name": "Alex",
  "email": "alex@example.com"
}
Response (201 Created): Returns the newly created user with a random ID.

❌ Error Codes
400 Bad Request: Occurs if name or email fields are empty.
405 Method Not Allowed: Occurs if you try methods other than GET or POST (like PUT or DELETE).
