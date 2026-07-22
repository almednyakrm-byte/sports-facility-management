<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Prepare the SQL query to select the user
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Check if the user exists
        if ($row = mysqli_fetch_assoc($result)) {
            // Verify the password using password_verify()
            if (password_verify($password, $row['password'])) {
                // If the password is correct, log the user in
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $response = array(
                    'status' => 'logged_in',
                    'user_id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username']
                );
                echo json_encode($response);
                exit;
            } else {
                // If the password is incorrect, return an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid password'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the user does not exist, return an error message
            $response = array(
                'status' => 'error',
                'message' => 'Invalid username or password'
            );
            echo json_encode($response);
            exit;
        }
    } else {
        // If the username or password is missing, return an error message
        $response = array(
            'status' => 'error',
            'message' => 'Missing username or password'
        );
        echo json_encode($response);
        exit;
    }
}

// Handle the register request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Check if the username and email are valid
        if (preg_match('/^[a-zA-Z0-9]+$/', $username) && preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
            // Prepare the SQL query to insert the user
            $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $query);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed_password);
            mysqli_stmt_execute($stmt);

            // Check if the user was inserted successfully
            if (mysqli_stmt_affected_rows($stmt) == 1) {
                // If the user was inserted, log them in
                $user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $response = array(
                    'status' => 'logged_in',
                    'user_id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username']
                );
                echo json_encode($response);
                exit;
            } else {
                // If the user was not inserted, return an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Failed to register user'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the username or email is invalid, return an error message
            $response = array(
                'status' => 'error',
                'message' => 'Invalid username or email'
            );
            echo json_encode($response);
            exit;
        }
    } else {
        // If the username, email, or password is missing, return an error message
        $response = array(
            'status' => 'error',
            'message' => 'Missing username, email, or password'
        );
        echo json_encode($response);
        exit;
    }
}

// Handle the logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
    exit;
}
?>