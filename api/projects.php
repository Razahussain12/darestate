<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
require_once '../partials/db.php';
require_once '../partials/upload_helper.php';
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// --- AUTHENTICATION (admin only for POST/PUT/DELETE) ---
$jwt_secret = 'your_jwt_secret_key';
if ($_SERVER['REQUEST_METHOD'] !== 'GET' && !(isset($_GET['action']) && ($_GET['action'] === 'list' || $_GET['action'] === 'get'))) {
    if (!isset($_COOKIE['dar_jwt'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    try {
        $payload = JWT::decode($_COOKIE['dar_jwt'], new Key($jwt_secret, 'HS256'));
        if (!isset($payload->role) || $payload->role !== 'admin') {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

// --- HELPERS ---
function send($success, $data = [], $error = '') {
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $success ? $data : '', 'error' => $error]);
    exit;
}

// --- LIST PROJECTS ---
if ($_SERVER['REQUEST_METHOD'] === 'GET' || (isset($_GET['action']) && $_GET['action'] === 'list')) {
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    $query = 'SELECT p.*, COUNT(pi.id) as image_count FROM projects p LEFT JOIN project_images pi ON p.id = pi.project_id';
    $params = [];
    if ($status && in_array($status, ['on_project', 'off_project'])) {
        $query .= ' WHERE p.status = ?';
        $params[] = $status;
    }
    $query .= ' GROUP BY p.id ORDER BY p.created_at DESC';
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $projects = $stmt->fetchAll();
    // Attach images and video if available
    foreach ($projects as &$proj) {
        $imgStmt = $pdo->prepare('SELECT image_path FROM project_images WHERE project_id = ?');
        $imgStmt->execute([$proj['id']]);
        $proj['images'] = $imgStmt->fetchAll(PDO::FETCH_COLUMN);
        // Video is already in $proj['video']
    }
    echo json_encode([
        'success' => true,
        'data' => $projects
    ]);
    exit;
}

// --- GET SINGLE PROJECT ---
if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    
    if ($project) {
        // Get project images
        $stmt = $pdo->prepare('SELECT * FROM project_images WHERE project_id = ? ORDER BY id');
        $stmt->execute([$id]);
        $project['images'] = $stmt->fetchAll();
        send(true, $project);
    } else {
        send(false, [], 'Project not found.');
    }
}

// --- HANDLE POST (add, edit, delete) ---
$input = json_decode(file_get_contents('php://input'), true);
$action = $_POST['action'] ?? ($input['action'] ?? '');

if ($action === 'add') {
    // Validation
    $title = trim($_POST['title'] ?? $input['title'] ?? '');
    $description = trim($_POST['description'] ?? $input['description'] ?? '');
    $price = floatval($_POST['price'] ?? $input['price'] ?? 0);
    $status = $_POST['status'] ?? $input['status'] ?? 'on_project';
    
    if (!$title || !$description || $price <= 0) {
        send(false, [], 'All fields are required and price must be greater than 0.');
    }
    
    try {
        $pdo->beginTransaction();
        
        // Insert project
        $stmt = $pdo->prepare('INSERT INTO projects (title, description, price, status, added_by, added_role) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$title, $description, $price, $status, 1, 'admin']); // Assuming admin ID is 1
        $project_id = $pdo->lastInsertId();
        
        // Handle video upload if provided
        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $videoPath = UploadHelper::uploadVideo($_FILES['video']);
            if (is_array($videoPath) && $videoPath[0] === false) {
                error_log('Project video upload failed: ' . $videoPath[1]);
                send(false, [], 'Project video upload failed: ' . $videoPath[1]);
            }
            if ($videoPath && !is_array($videoPath)) {
                $stmt = $pdo->prepare('UPDATE projects SET video = ? WHERE id = ?');
                $stmt->execute([$videoPath, $project_id]);
            }
        }
        
        // Handle multiple image uploads if provided
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $uploadedImages = UploadHelper::uploadMultipleImages($_FILES['images'], 'projects');
            
            foreach ($uploadedImages as $imagePath) {
                if (is_array($imagePath) && $imagePath[0] === false) {
                    error_log('Project image upload failed: ' . $imagePath[1]);
                    send(false, [], 'Project image upload failed: ' . $imagePath[1]);
                }
                $stmt = $pdo->prepare('INSERT INTO project_images (project_id, image_path) VALUES (?, ?)');
                $stmt->execute([$project_id, $imagePath]);
            }
        }
        
        $pdo->commit();
        send(true, 'Project added successfully.');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        send(false, [], 'Error adding project: ' . $e->getMessage());
    }
}

if ($action === 'edit') {
    $id = intval($_POST['id'] ?? $input['id'] ?? 0);
    $title = trim($_POST['title'] ?? $input['title'] ?? '');
    $description = trim($_POST['description'] ?? $input['description'] ?? '');
    $price = floatval($_POST['price'] ?? $input['price'] ?? 0);
    $status = $_POST['status'] ?? $input['status'] ?? 'on_project';
    
    if (!$id || !$title || !$description || $price <= 0) {
        send(false, [], 'All fields are required and price must be greater than 0.');
    }
    
    try {
        $pdo->beginTransaction();
        
        // Update project
        $stmt = $pdo->prepare('UPDATE projects SET title = ?, description = ?, price = ?, status = ? WHERE id = ?');
        $stmt->execute([$title, $description, $price, $status, $id]);
        
        // Handle video upload if provided
        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $videoPath = UploadHelper::uploadVideo($_FILES['video']);
            if (is_array($videoPath) && $videoPath[0] === false) {
                error_log('Project video upload failed: ' . $videoPath[1]);
                send(false, [], 'Project video upload failed: ' . $videoPath[1]);
            }
            if ($videoPath && !is_array($videoPath)) {
                $stmt = $pdo->prepare('UPDATE projects SET video = ? WHERE id = ?');
                $stmt->execute([$videoPath, $id]);
            }
        }
        
        // Handle additional image uploads if provided
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $uploadedImages = UploadHelper::uploadMultipleImages($_FILES['images'], 'projects');
            
            foreach ($uploadedImages as $imagePath) {
                if (is_array($imagePath) && $imagePath[0] === false) {
                    error_log('Project image upload failed: ' . $imagePath[1]);
                    send(false, [], 'Project image upload failed: ' . $imagePath[1]);
                }
                $stmt = $pdo->prepare('INSERT INTO project_images (project_id, image_path) VALUES (?, ?)');
                $stmt->execute([$id, $imagePath]);
            }
        }
        
        $pdo->commit();
        send(true, 'Project updated successfully.');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        send(false, [], 'Error updating project: ' . $e->getMessage());
    }
}

if ($action === 'delete') {
    $id = intval($input['id'] ?? 0);
    if (!$id) send(false, [], 'Invalid project ID.');
    
    try {
        $pdo->beginTransaction();
        
        // Delete project images from server
        $stmt = $pdo->prepare('SELECT image_path FROM project_images WHERE project_id = ?');
        $stmt->execute([$id]);
        $images = $stmt->fetchAll();
        
        foreach ($images as $image) {
            UploadHelper::deleteFile($image['image_path']);
        }
        
        // Delete project (cascade will handle project_images)
        $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
        $stmt->execute([$id]);
        
        $pdo->commit();
        send(true, 'Project deleted successfully.');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        send(false, [], 'Error deleting project: ' . $e->getMessage());
    }
}

if ($action === 'delete_image') {
    $image_id = intval($input['image_id'] ?? 0);
    $image_path = $input['image_path'] ?? '';
    
    if (!$image_id || !$image_path) {
        send(false, [], 'Invalid image ID or path.');
    }
    
    try {
        $stmt = $pdo->prepare('DELETE FROM project_images WHERE id = ?');
        $stmt->execute([$image_id]);
        
        // Delete file from server
        UploadHelper::deleteFile($image_path);
        
        send(true, 'Image deleted successfully.');
        
    } catch (Exception $e) {
        send(false, [], 'Error deleting image: ' . $e->getMessage());
    }
}

// New API endpoint for filtering projects by status
if (isset($_GET['action']) && $_GET['action'] === 'filter_by_status') {
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    try {
        $query = 'SELECT * FROM projects';
        $params = [];
        if ($status && in_array($status, ['on_project', 'off_project'])) {
            $query .= ' WHERE status = ?';
            $params[] = $status;
        }
        $query .= ' ORDER BY id DESC';
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $projects = $stmt->fetchAll();
        // Attach image if available
        foreach ($projects as &$proj) {
            $imgStmt = $pdo->prepare('SELECT image_path FROM project_images WHERE project_id = ? LIMIT 1');
            $imgStmt->execute([$proj['id']]);
            $img = $imgStmt->fetchColumn();
            $proj['image'] = $img ? $img : null;
        }
        echo json_encode(['success' => true, 'data' => $projects]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

send(false, [], 'Invalid request.');
?> 




