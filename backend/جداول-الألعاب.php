<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Check if user is admin
$is_admin = ($user_role == 'admin');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method == 'GET') {
    // Validate and sanitize input
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;

    // Check if id is provided
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Prepare SQL query to select data from جداول الألعاب table
    $sql = "SELECT * FROM جداول_الألعاب WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch and return data
    $data = $stmt->fetch();
    if ($data) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($data);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif ($method == 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input
    $name = isset($input['name']) ? trim($input['name']) : null;
    $description = isset($input['description']) ? trim($input['description']) : null;

    // Check if required fields are provided
    if (!$name || !$description) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Prepare SQL query to insert data into جداول الألعاب table
    $sql = "INSERT INTO جداول_الألعاب (name, description) VALUES (:name, :description)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return inserted id
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $pdo->lastInsertId()));
} elseif ($method == 'PUT') {
    // Validate and sanitize input
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $name = isset($_POST['name']) ? trim($_POST['name']) : null;
    $description = isset($_POST['description']) ? trim($_POST['description']) : null;

    // Check if id is provided
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Check if user is admin
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query to update data in جداول الألعاب table
    $sql = "UPDATE جداول_الألعاب SET name = :name, description = :description WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return updated data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $id, 'name' => $name, 'description' => $description));
} elseif ($method == 'DELETE') {
    // Validate and sanitize input
    $id = isset($_GET['id']) ? intval($_GET['id']) : null;

    // Check if id is provided
    if (!$id) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Check if user is admin
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare SQL query to delete data from جداول الألعاب table
    $sql = "DELETE FROM جداول_الألعاب WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return deleted id
    http_response_code(204);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $id));
} else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method not allowed'));
}