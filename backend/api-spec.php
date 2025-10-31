<?php
// Simple OpenAPI spec server with CORS support
header('Content-Type: application/yaml');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Read the OpenAPI spec file
$spec = file_get_contents('openapi.yaml');

if ($spec === false) {
    http_response_code(404);
    echo "OpenAPI spec not found";
    exit;
}

// Update the server URL to match your local development
$spec = str_replace('http://localhost:8000/api/v1', 'http://localhost:8000/api/v1', $spec);

echo $spec;
