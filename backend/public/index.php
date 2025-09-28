<?php

// Simple API router for demonstration purposes
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Remove query parameters and get the path
$path = parse_url($request_uri, PHP_URL_PATH);

// Remove /api prefix if present
$path = preg_replace('#^/api#', '', $path);

// Simple routing
switch ($path) {
    case '/auth/login':
        if ($request_method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Simple authentication simulation
            if (isset($input['email']) && isset($input['password'])) {
                if ($input['email'] === 'admin@test.com' && $input['password'] === 'password') {
                    echo json_encode([
                        'token' => 'fake-jwt-token-' . time(),
                        'user' => [
                            'id' => 1,
                            'name' => 'Admin User',
                            'email' => 'admin@test.com'
                        ]
                    ]);
                } else {
                    http_response_code(401);
                    echo json_encode(['message' => 'Invalid credentials']);
                }
            } else {
                http_response_code(422);
                echo json_encode(['message' => 'Email and password required']);
            }
        }
        break;
        
    case '/auth/register':
        if ($request_method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Simple registration simulation
            if (isset($input['name'], $input['email'], $input['password'])) {
                echo json_encode([
                    'token' => 'fake-jwt-token-' . time(),
                    'user' => [
                        'id' => 2,
                        'name' => $input['name'],
                        'email' => $input['email']
                    ]
                ]);
            } else {
                http_response_code(422);
                echo json_encode(['message' => 'Name, email and password required']);
            }
        }
        break;
        
    case '/auth/user':
        if ($request_method === 'GET') {
            $headers = getallheaders();
            if (isset($headers['Authorization']) && strpos($headers['Authorization'], 'Bearer fake-jwt-token') === 0) {
                echo json_encode([
                    'id' => 1,
                    'name' => 'Admin User',
                    'email' => 'admin@test.com'
                ]);
            } else {
                http_response_code(401);
                echo json_encode(['message' => 'Unauthorized']);
            }
        }
        break;
        
    case '/invoices':
        if ($request_method === 'GET') {
            echo json_encode([
                'data' => [
                    [
                        'id' => 1,
                        'invoice_number' => 'INV-001',
                        'client_name' => 'John Doe',
                        'total_amount' => 1500.00,
                        'status' => 'paid',
                        'issue_date' => '2024-01-15',
                        'due_date' => '2024-02-15'
                    ],
                    [
                        'id' => 2,
                        'invoice_number' => 'INV-002',
                        'client_name' => 'Jane Smith',
                        'total_amount' => 2340.00,
                        'status' => 'pending',
                        'issue_date' => '2024-01-20',
                        'due_date' => '2024-02-20'
                    ]
                ],
                'meta' => [
                    'total' => 2,
                    'per_page' => 10,
                    'current_page' => 1
                ]
            ]);
        }
        break;
        
    case '/clients':
        if ($request_method === 'GET') {
            echo json_encode([
                'data' => [
                    [
                        'id' => 1,
                        'full_name' => 'John Doe',
                        'document_type' => 'CC',
                        'document_number' => '12345678',
                        'email' => 'john@example.com',
                        'phone' => '+1234567890'
                    ],
                    [
                        'id' => 2,
                        'full_name' => 'Jane Smith',
                        'document_type' => 'NIT',
                        'document_number' => '87654321',
                        'email' => 'jane@example.com',
                        'phone' => '+0987654321'
                    ]
                ]
            ]);
        }
        break;
        
    case '/users':
        if ($request_method === 'GET') {
            echo json_encode([
                'data' => [
                    [
                        'id' => 1,
                        'name' => 'Admin User',
                        'email' => 'admin@test.com',
                        'created_at' => '2024-01-01T00:00:00Z'
                    ]
                ]
            ]);
        }
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['message' => 'Not Found']);
        break;
}
?>