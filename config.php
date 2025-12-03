<?php
// AJ's Todo List - Database Configuration (XAMPP Compatible)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// XAMPP Default Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ajtodolist');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    // Try to create database if it doesn't exist
    $temp_conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($temp_conn->connect_error) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed. Ensure XAMPP MySQL is running.']);
        exit;
    }
    
    // Create database if needed
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    $temp_conn->query($sql);
    $temp_conn->select_db(DB_NAME);
    
    // Create table
    createTasksTable($temp_conn);
    $conn = $temp_conn;
}

// Set charset to utf8
$conn->set_charset("utf8");

function createTasksTable($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS tasks (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        status ENUM('todo', 'inprogress', 'completed', 'overdue') DEFAULT 'todo',
        date DATE,
        time TIME,
        tags JSON,
        assignee VARCHAR(50),
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_status (status),
        INDEX idx_date (date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci";
    
    if (!$conn->query($sql)) {
        http_response_code(500);
        echo json_encode(['error' => 'Table creation failed: ' . $conn->error]);
        exit;
    }
}

?>
