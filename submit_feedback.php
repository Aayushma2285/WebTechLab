<?php
// Set response to JSON format
header('Content-Type: application/json');

// Database connection details
$servername = "localhost";
$username = "root";
$password = "Bunbun2023@#";
$dbname = "feedback_system";

// Response array to send back to frontend
$response = [];

// Simple error log function
function logError($message) {
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, 'feedback_errors.log');
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['success'] = false;
    $response['message'] = "Invalid request method.";
    echo json_encode($response);
    exit;
}

try {
    // Connect to the database
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }

    // Get and sanitize form input
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);

    // Validate inputs
    $errors = [];

    if (strlen($name) < 2) $errors[] = "Name must be at least 2 characters.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
    if (strlen($subject) < 5) $errors[] = "Subject must be at least 5 characters.";
    if (strlen($message) < 10) $errors[] = "Message must be at least 10 characters.";
    if ($rating < 1 || $rating > 5) $errors[] = "Please select a valid rating between 1 and 5.";

    // If there are validation errors, return them
    if (!empty($errors)) {
        $response['success'] = false;
        $response['message'] = implode(", ", $errors);
    } else {
        // Prepare and execute SQL statement
        $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message, rating) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $email, $subject, $message, $rating);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Feedback submitted successfully.";
        } else {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $stmt->close();
    }

    $conn->close();
} catch (Exception $e) {
    logError($e->getMessage());
    $response['success'] = false;
    $response['message'] = "An error occurred while processing your feedback. Please try again later.";
}

// Send response back as JSON
echo json_encode($response);
