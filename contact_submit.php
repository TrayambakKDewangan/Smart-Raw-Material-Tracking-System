<?php
// Database credentials
$host = "localhost";       // Usually localhost
$user = "your_db_user";    // Change to your DB username
$pass = "your_db_password";// Change to your DB password
$db   = "your_db_name";    // Change to your DB name

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize input
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name && $email && $message) {
        // Connect to DB
        $mysqli = new mysqli($host, $user, $pass, $db);
        if ($mysqli->connect_error) {
            http_response_code(500);
            echo "Database connection failed!";
            exit;
        }
        // Prepare and execute
        $stmt = $mysqli->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "success";
        } else {
            http_response_code(500);
            echo "Database insert failed!";
        }
        $stmt->close();
        $mysqli->close();
    } else {
        http_response_code(400);
        echo "Invalid input";
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo "Only POST allowed";
}
?>
