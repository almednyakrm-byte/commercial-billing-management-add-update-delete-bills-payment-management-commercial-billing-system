<?php

// Import database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON body
$inputData = json_decode(file_get_contents('php://input'), true);

// Define CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Get all invoices
        getInvoices();
        break;
    case 'POST':
        // Create new invoice
        createInvoice();
        break;
    case 'PUT':
        // Update existing invoice
        updateInvoice();
        break;
    case 'DELETE':
        // Delete invoice
        deleteInvoice();
        break;
    default:
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
        exit;
}

// Function to get all invoices
function getInvoices() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM فواتير');
    $stmt->execute();
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($invoices);
}

// Function to create new invoice
function createInvoice() {
    global $pdo;
    // Validate input data
    if (!isset($inputData['client_name']) || !isset($inputData['invoice_date']) || !isset($inputData['total_amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $client_name = htmlspecialchars($inputData['client_name']);
    $invoice_date = htmlspecialchars($inputData['invoice_date']);
    $total_amount = htmlspecialchars($inputData['total_amount']);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Insert new invoice
    $stmt = $pdo->prepare('INSERT INTO فواتير (client_name, invoice_date, total_amount) VALUES (:client_name, :invoice_date, :total_amount)');
    $stmt->bindParam(':client_name', $client_name);
    $stmt->bindParam(':invoice_date', $invoice_date);
    $stmt->bindParam(':total_amount', $total_amount);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Invoice created successfully'));
}

// Function to update existing invoice
function updateInvoice() {
    global $pdo;
    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['client_name']) || !isset($inputData['invoice_date']) || !isset($inputData['total_amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($inputData['id']);
    $client_name = htmlspecialchars($inputData['client_name']);
    $invoice_date = htmlspecialchars($inputData['invoice_date']);
    $total_amount = htmlspecialchars($inputData['total_amount']);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Update existing invoice
    $stmt = $pdo->prepare('UPDATE فواتير SET client_name = :client_name, invoice_date = :invoice_date, total_amount = :total_amount WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':client_name', $client_name);
    $stmt->bindParam(':invoice_date', $invoice_date);
    $stmt->bindParam(':total_amount', $total_amount);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Invoice updated successfully'));
}

// Function to delete invoice
function deleteInvoice() {
    global $pdo;
    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input data'));
        exit;
    }

    // Sanitize input data
    $id = htmlspecialchars($inputData['id']);

    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Delete invoice
    $stmt = $pdo->prepare('DELETE FROM فواتير WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Invoice deleted successfully'));
}