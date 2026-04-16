<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Check user in DB
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user found
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // ✅ Login successful
            $_SESSION["user_id"] = $user['id'];
            $_SESSION["user_name"] = $user['name'];
            echo "<script>alert('✅ Login successful!'); window.location.href='dashboard.php';</script>";
            exit();
        } else {
            echo "<script>alert('❌ Incorrect password!'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('❌ No user found with that email.'); window.location.href='signup.html';</script>";
    }
}
?>
