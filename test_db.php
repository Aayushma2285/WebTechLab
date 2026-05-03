<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration - UPDATE THESE VALUES
$servername = "localhost";
$username = "root";        // Default for XAMPP/WAMP
$password = "Bunbun2023@#";            // Default for XAMPP (empty), WAMP might be "root"
$dbname = "feedback_system";

$response = array();

try {
    // First, test connection without database
    $conn = new mysqli($servername, $username, $password);
    
    if ($conn->connect_error) {
        throw new Exception("MySQL Connection failed: " . $conn->connect_error);
    }
    
    $response['mysql_connection'] = 'Success';
    $response['mysql_version'] = $conn->server_info;
    
    // Check if database exists
    $db_check = $conn->query("SHOW DATABASES LIKE '$dbname'");
    $db_exists = $db_check->num_rows > 0;
    
    $response['database_exists'] = $db_exists;
    
    if (!$db_exists) {
        // Try to create database
        if ($conn->query("CREATE DATABASE $dbname")) {
            $response['database_created'] = true;
        } else {
            $response['database_create_error'] = $conn->error;
        }
    }
    
    // Now connect to the specific database
    $conn->select_db($dbname);
    
    // Check if table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'feedback'");
    $table_exists = $table_check->num_rows > 0;
    
    $response['table_exists'] = $table_exists;
    
    if (!$table_exists) {
        // Try to create table
        $create_table_sql = "
            CREATE TABLE feedback (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL,
                subject VARCHAR(200) NOT NULL,
                message TEXT NOT NULL,
                rating INT CHECK (rating >= 1 AND rating <= 5),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ";
        
        if ($conn->query($create_table_sql)) {
            $response['table_created'] = true;
        } else {
            $response['table_create_error'] = $conn->error;
        }
    }
    
    $response['success'] = true;
    $response['message'] = 'Database setup completed successfully';
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['error'] = $e->getMessage();
    $response['error_code'] = isset($conn) ? $conn->connect_errno : 'N/A';
}

// Additional system info
$response['php_version'] = PHP_VERSION;
$response['extensions'] = [
    'mysqli' => extension_loaded('mysqli'),
    'mysql' => extension_loaded('mysql'),
    'pdo_mysql' => extension_loaded('pdo_mysql')
];

if (isset($conn)) {
    $conn->close();
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>