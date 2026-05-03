<?php
// Database setup script
header('Content-Type: text/html; charset=utf-8');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "Bunbun2023@#";  // Change this if your MySQL has a password
$dbname = "feedback_system";

echo "<h2>Database Setup</h2>";

try {
    // Connect to MySQL server (without selecting database)
    $conn = new mysqli($servername, $username, $password);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "<p>✅ Connected to MySQL server successfully</p>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Database '$dbname' created successfully (or already exists)</p>";
    } else {
        throw new Exception("Error creating database: " . $conn->error);
    }
    
    // Select the database
    $conn->select_db($dbname);
    
    // Create table
    $sql = "CREATE TABLE IF NOT EXISTS feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        rating INT CHECK (rating >= 1 AND rating <= 5),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Table 'feedback' created successfully (or already exists)</p>";
    } else {
        throw new Exception("Error creating table: " . $conn->error);
    }
    
    // Test insert
    $test_sql = "INSERT INTO feedback (name, email, subject, message, rating) 
                 VALUES ('Test User', 'test@example.com', 'Test Subject', 'This is a test message', 5)";
    
    if ($conn->query($test_sql) === TRUE) {
        echo "<p>✅ Test record inserted successfully</p>";
        
        // Get the test record
        $result = $conn->query("SELECT * FROM feedback ORDER BY id DESC LIMIT 1");
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<p>📝 Latest record: " . htmlspecialchars($row['name']) . " - " . htmlspecialchars($row['subject']) . "</p>";
        }
        
        // Clean up test record
        $conn->query("DELETE FROM feedback WHERE email = 'test@example.com'");
        echo "<p>🧹 Test record cleaned up</p>";
    } else {
        echo "<p>⚠️ Warning: Could not insert test record: " . $conn->error . "</p>";
    }
    
    echo "<h3>✅ Database setup completed successfully!</h3>";
    echo "<p>You can now use the feedback form.</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    
    // Provide troubleshooting tips
    echo "<h3>Troubleshooting Tips:</h3>";
    echo "<ul>";
    echo "<li>Make sure MySQL/MariaDB is running</li>";
    echo "<li>Check if the username and password are correct</li>";
    echo "<li>For XAMPP: username='root', password='' (empty)</li>";
    echo "<li>For WAMP: username='root', password='root' or '' (empty)</li>";
    echo "<li>Make sure PHP mysqli extension is enabled</li>";
    echo "</ul>";
}

if (isset($conn)) {
    $conn->close();
}
?>