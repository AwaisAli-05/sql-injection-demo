<?php
/*
 * ============================================================
 *  SQL INJECTION DEMONSTRATION — SECURE VERSION
 *  Author: Muhammad Awais | Cybersecurity Student
 *  Purpose: Shows how prepared statements prevent SQL injection
 * ============================================================
 */

$conn = new mysqli("localhost", "root", "", "sql_demo");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // ✅ SECURE: Prepared statement — input is treated as data, never as SQL
    // Even if attacker types ' OR '1'='1, it's searched literally as a username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows > 0) {
        $stmt2 = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt2->bind_param("ss", $username, $password);
        $stmt2->execute();
        $passResult = $stmt2->get_result();

        if ($passResult->num_rows > 0) {
            header("Location: welcome.php?user=" . urlencode($username));
            exit();
        } else {
            header("Location: index.html?error=password");
            exit();
        }
    } else {
        header("Location: index.html?error=username");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
