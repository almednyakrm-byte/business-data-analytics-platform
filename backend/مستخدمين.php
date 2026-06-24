<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    $stmt = $pdo->prepare('SELECT * FROM مستخدمين');
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($users);
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    $id = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM مستخدمين WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($user);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not Found'));
    }
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    // Validate input
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['password'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    $password = htmlspecialchars($input['password']);
    
    // Insert data
    $stmt = $pdo->prepare('INSERT INTO مستخدمين (name, email, password) VALUES (:name, :email, :password)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();
    
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'User created successfully'));
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    // Validate input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['email']) || !isset($input['password'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    
    // Sanitize input
    $id = htmlspecialchars($input['id']);
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    $password = htmlspecialchars($input['password']);
    
    // Update data
    $stmt = $pdo->prepare('UPDATE مستخدمين SET name = :name, email = :email, password = :password WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'User updated successfully'));
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    
    // Sanitize input
    $id = htmlspecialchars($input['id']);
    
    // Delete data
    $stmt = $pdo->prepare('DELETE FROM مستخدمين WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'User deleted successfully'));
}
?>