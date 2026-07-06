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

// Check for AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    // Handle login and register requests
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'login':
                // Handle login request
                login();
                break;
            case 'register':
                // Handle register request
                register();
                break;
        }
    }
}

// Function to handle user registration
function register() {
    // Check if all required fields are present
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        $response = array(
            'status' => 'error',
            'message' => 'Please fill in all fields.'
        );
        echo json_encode($response);
        exit;
    }

    // Sanitize input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and email are unique
    $query = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $response = array(
            'status' => 'error',
            'message' => 'Username or email already exists.'
        );
        echo json_encode($response);
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the user into the database
    $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bind_param("sss", $username, $email, $hashed_password);
    $stmt->execute();

    // Return a JSON response with the user's details
    $user_id = $db->insert_id;
    $response = array(
        'status' => 'registered',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Function to handle user login
function login() {
    // Check if all required fields are present
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        $response = array(
            'status' => 'error',
            'message' => 'Please fill in all fields.'
        );
        echo json_encode($response);
        exit;
    }

    // Sanitize input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and password are correct
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Login successful, store the user's details in the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $response = array(
                'status' => 'logged_in',
                'user_id' => $user['id'],
                'username' => $user['username']
            );
            echo json_encode($response);
            exit;
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Incorrect password.'
            );
            echo json_encode($response);
            exit;
        }
    } else {
        $response = array(
            'status' => 'error',
            'message' => 'Incorrect username or password.'
        );
        echo json_encode($response);
        exit;
    }
}

// Function to handle user logout
function logout() {
    // Destroy the session
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
    exit;
}

// Check if the logout request is made
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    logout();
}