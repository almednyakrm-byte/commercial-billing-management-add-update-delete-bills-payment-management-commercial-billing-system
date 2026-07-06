<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get' => 'get',
    '/post' => 'post',
    '/put/:id' => 'put',
    '/delete/:id' => 'delete'
);

// Get route and method
$route = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Check if route exists
if (!isset($routes[$route])) {
    http_response_code(404);
    echo json_encode(array('error' => 'Route not found'));
    exit;
}

// Call corresponding function
$func = $routes[$route];
call_user_func($func);

// Functions
function get() {
    global $db, $userID, $userRole;
    
    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // SQL query
    $stmt = $db->prepare("SELECT * FROM دفعات");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
}

function post() {
    global $db, $userID, $userRole;
    
    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input data
    $name = htmlspecialchars($inputData['name']);
    $description = htmlspecialchars($inputData['description']);
    
    // SQL query
    $stmt = $db->prepare("INSERT INTO دفعات (name, description, created_by) VALUES (:name, :description, :created_by)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();
    
    // Output
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Created successfully'));
}

function put($id) {
    global $db, $userID, $userRole;
    
    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input data
    $name = htmlspecialchars($inputData['name']);
    $description = htmlspecialchars($inputData['description']);
    
    // SQL query
    $stmt = $db->prepare("UPDATE دفعات SET name = :name, description = :description, updated_by = :updated_by WHERE id = :id");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':updated_by', $userID);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
}

function delete($id) {
    global $db, $userID, $userRole;
    
    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // SQL query
    $stmt = $db->prepare("DELETE FROM دفعات WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Output
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
}
?>