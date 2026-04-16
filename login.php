<?php
session_start();
require_once 'config.php';

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  echo json_encode(["success" => false, "message" => "Invalid request"]);
  exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (!$email || !$password) {
  echo json_encode(["success" => false, "message" => "Missing fields"]);
  exit;
}

$stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
  echo json_encode(["success" => false, "message" => "User not found"]);
  exit;
}

$user = $res->fetch_assoc();

if (!password_verify($password, $user['password'])) {
  echo json_encode(["success" => false, "message" => "Incorrect password"]);
  exit;
}

/* ✅ LOGIN SUCCESS */
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];

echo json_encode([
  "success" => true,
  "user_id" => $user['id'],
  "username" => $user['name'],
  "redirect" => "dashboard.php"
]);
