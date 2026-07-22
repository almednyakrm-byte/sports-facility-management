<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (empty($input_data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Define database table
$table_name = 'خدمات';

// GET all records
if (isset($input_data['action']) && $input_data['action'] == 'get_all') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare("SELECT * FROM $table_name");
        $stmt->execute();
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Output records
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($records);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
    
} elseif (isset($input_data['action']) && $input_data['action'] == 'get_one') {
    // Validate ID
    if (!isset($input_data['id']) || !is_numeric($input_data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid ID']);
        exit;
    }
    
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare("SELECT * FROM $table_name WHERE id = :id");
        $stmt->bindParam(':id', $input_data['id']);
        $stmt->execute();
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Output record
        if ($record) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($record);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Record not found']);
        }
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
    
} elseif (isset($input_data['action']) && $input_data['action'] == 'create') {
    // Validate data
    if (!isset($input_data['name']) || empty($input_data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid name']);
        exit;
    }
    
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare("INSERT INTO $table_name (name) VALUES (:name)");
        $stmt->bindParam(':name', $input_data['name']);
        $stmt->execute();
        
        // Output ID of newly created record
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['id' => $pdo->lastInsertId()]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
    
} elseif (isset($input_data['action']) && $input_data['action'] == 'update') {
    // Validate ID
    if (!isset($input_data['id']) || !is_numeric($input_data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid ID']);
        exit;
    }
    
    // Validate data
    if (!isset($input_data['name']) || empty($input_data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid name']);
        exit;
    }
    
    // Check if user is admin
    if ($user_role != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare("UPDATE $table_name SET name = :name WHERE id = :id");
        $stmt->bindParam(':name', $input_data['name']);
        $stmt->bindParam(':id', $input_data['id']);
        $stmt->execute();
        
        // Output success message
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record updated successfully']);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
    
} elseif (isset($input_data['action']) && $input_data['action'] == 'delete') {
    // Validate ID
    if (!isset($input_data['id']) || !is_numeric($input_data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid ID']);
        exit;
    }
    
    // Check if user is admin
    if ($user_role != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare("DELETE FROM $table_name WHERE id = :id");
        $stmt->bindParam(':id', $input_data['id']);
        $stmt->execute();
        
        // Output success message
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record deleted successfully']);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}
?>