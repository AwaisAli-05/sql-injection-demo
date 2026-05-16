<?php
/*
 * ============================================================
 *  SQL INJECTION DEMONSTRATION — VULNERABLE VERSION
 *  Created by: Muhammad Awais
 *  Purpose: Educational demo showing unsanitized input danger
 *  WARNING: DO NOT use this code in any real/production system
 *           This file is intentionally insecure for learning
 * ============================================================
 */

$conn = new mysqli("localhost", "root", "", "sql_demo");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ❌ VULNERABLE: Raw user input directly injected into query
    // No sanitization, no prepared statements, no escaping
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ❌ This query is wide open to SQL injection
    // Example attack input:  ' OR '1'='1
    // Resulting query becomes: SELECT * FROM users WHERE username = '' OR '1'='1' AND password = ''
    // This bypasses authentication completely
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

    // ❌ Running raw query with no protection
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        // Attacker is now logged in without valid credentials
        $user = $result->fetch_assoc();
        header("Location: welcome.php?user=" . urlencode($user['username']));
        exit();
    } else {
        header("Location: index.html?error=invalid");
        exit();
    }
}

$conn->close();
?>
