<?php
session_start();
require_once 'config.php';

header("Content-Type: application/json");
ini_set('display_errors', 1);
error_reporting(E_ALL);

/* 1️⃣ AUTH CHECK */
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "error" => "User not logged in"
    ]);
    exit;
}

/* 2️⃣ READ JSON */
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Invalid JSON"
    ]);
    exit;
}

/* 3️⃣ VALIDATE DATA */
$userId = (int) $_SESSION['user_id'];
$type   = trim($data['type'] ?? '');
$score  = (int) ($data['score'] ?? -1);
$feedback = trim($data['feedback'] ?? '');

if ($type === '' || $score < 0) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => "Missing or invalid values"
    ]);
    exit;
}

/* 4️⃣ INSERT INTO DB */
$stmt = $conn->prepare("
  INSERT INTO interview_history 
  (user_id, interview_type, score, feedback)
  VALUES (?, ?, ?, ?)
");

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "error" => $conn->error
    ]);
    exit;
}

$stmt->bind_param("isis", $userId, $type, $score, $feedback);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => $stmt->error
    ]);
}
