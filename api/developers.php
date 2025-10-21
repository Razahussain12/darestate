<?php
require_once '../partials/db.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Enable error reporting for debugging (optional)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get all developers
    try {
        $stmt = $pdo->query("SELECT * FROM developers ORDER BY id DESC");
        $developers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode([
            'success' => true,
            'developers' => $developers
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching developers: ' . $e->getMessage()
        ]);
    }
} elseif ($method === 'POST') {
    // Only load JWT auth for modifying requests
    if (file_exists('../vendor/autoload.php')) {
        require_once '../vendor/autoload.php';
        // Check JWT token for authentication
        function checkAuth() {
            $headers = getallheaders();
            $token = null;
            if (isset($headers['Authorization'])) {
                $token = str_replace('Bearer ', '', $headers['Authorization']);
            } elseif (isset($_COOKIE['dar_jwt'])) {
                $token = $_COOKIE['dar_jwt'];
            }
            if (!$token) {
                return false;
            }
            try {
                $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key('your_jwt_secret_key', 'HS256'));
                return $decoded;
            } catch (Exception $e) {
                return false;
            }
        }
    } else {
        // If vendor is missing, disallow modifying operations
        echo json_encode(['success' => false, 'message' => 'Server auth modules not installed']);
        exit();
    }
    // Check authentication
    $user = checkAuth();
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    // Get input data - check both $_POST and JSON
    $input = $_POST;
    if (empty($input)) {
        $input = json_decode(file_get_contents('php://input'), true);
    }
    if (!$input) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }
    $action = $input['action'] ?? '';
    if ($action === 'add') {
        // Add new developer
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $projects_id = $input['projects_id'] ?? [];
        // Validation
        if (empty($name) || strlen($name) < 2) {
            echo json_encode(['success' => false, 'message' => 'Name is required (min 2 chars)']);
            exit();
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Valid email is required']);
            exit();
        }
        if (empty($phone)) {
            echo json_encode(['success' => false, 'message' => 'Phone is required']);
            exit();
        }
        // Convert projects array to comma-separated string
        $projects_string = is_array($projects_id) ? implode(',', $projects_id) : $projects_id;
        try {
            $stmt = $pdo->prepare("INSERT INTO developers (name, email, phone, projects_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $projects_string]);
            echo json_encode([
                'success' => true,
                'message' => 'Developer added successfully',
                'id' => $pdo->lastInsertId()
            ]);
        } catch (PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error adding developer: ' . $e->getMessage()
            ]);
        }
    } elseif ($action === 'update') {
        // Update developer
        $id = $input['id'] ?? '';
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $projects_id = $input['projects_id'] ?? [];
        // Validation
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Developer ID is required']);
            exit();
        }
        if (empty($name) || strlen($name) < 2) {
            echo json_encode(['success' => false, 'message' => 'Name is required (min 2 chars)']);
            exit();
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Valid email is required']);
            exit();
        }
        if (empty($phone)) {
            echo json_encode(['success' => false, 'message' => 'Phone is required']);
            exit();
        }
        // Convert projects array to comma-separated string
        $projects_string = is_array($projects_id) ? implode(',', $projects_id) : $projects_id;
        try {
            $stmt = $pdo->prepare("UPDATE developers SET name = ?, email = ?, phone = ?, projects_id = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $projects_string, $id]);
            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Developer updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Developer not found or no changes made'
                ]);
            }
        } catch (PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error updating developer: ' . $e->getMessage()
            ]);
        }
    } elseif ($action === 'delete') {
        // Delete developer
        $id = $input['id'] ?? '';
        if (empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Developer ID is required']);
            exit();
        }
        try {
            $stmt = $pdo->prepare("DELETE FROM developers WHERE id = ?");
            $stmt->execute([$id]);
            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Developer deleted successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Developer not found'
                ]);
            }
        } catch (PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting developer: ' . $e->getMessage()
            ]);
        }
    } else {
        // Handle form submission without explicit action (for add/update)
        $id = $input['id'] ?? '';
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $phone = trim($input['phone'] ?? '');
        $projects_id = $input['projects_id'] ?? [];
        // Validation
        if (empty($name) || strlen($name) < 2) {
            echo json_encode(['success' => false, 'message' => 'Name is required (min 2 chars)']);
            exit();
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Valid email is required']);
            exit();
        }
        if (empty($phone)) {
            echo json_encode(['success' => false, 'message' => 'Phone is required']);
            exit();
        }
        // Convert projects array to comma-separated string
        $projects_string = is_array($projects_id) ? implode(',', $projects_id) : $projects_id;
        if (empty($id)) {
            // Add new developer
            try {
                $stmt = $pdo->prepare("INSERT INTO developers (name, email, phone, projects_id) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $projects_string]);
                echo json_encode([
                    'success' => true,
                    'message' => 'Developer added successfully',
                    'id' => $pdo->lastInsertId()
                ]);
            } catch (PDOException $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Error adding developer: ' . $e->getMessage()
                ]);
            }
        } else {
            // Update existing developer
            try {
                $stmt = $pdo->prepare("UPDATE developers SET name = ?, email = ?, phone = ?, projects_id = ? WHERE id = ?");
                $stmt->execute([$name, $email, $phone, $projects_string, $id]);
                if ($stmt->rowCount() > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Developer updated successfully'
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Developer not found or no changes made'
                    ]);
                }
            } catch (PDOException $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Error updating developer: ' . $e->getMessage()
                ]);
            }
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
} 




