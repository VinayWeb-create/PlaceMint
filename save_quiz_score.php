<?php
session_start();
require_once 'config.php';

header("Content-Type: application/json");
ini_set('display_errors', 1);
file_put_contents("debug_score.txt", "HIT\n", FILE_APPEND);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["success" => false, "error" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "No JSON received"]);
    exit;
}

$userId   = (int)$_SESSION['user_id'];
$topicId  = (int)($data['topic_id'] ?? 0);
$totalQ   = (int)($data['total_questions'] ?? 0);
$correctQ = (int)($data['correct_answers'] ?? 0);
$accuracy = (float)($data['accuracy_percent'] ?? 0);
$timeSec  = (int)($data['total_time_seconds'] ?? 0);

if ($topicId <= 0 || $totalQ <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid values"]);
    exit;
}

$stmt = $conn->prepare("
  INSERT INTO quiz_scores
  (user_id, topic_id, total_questions, correct_answers, accuracy_percent, total_time_seconds)
  VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "iiiidi",
    $userId,
    $topicId,
    $totalQ,
    $correctQ,
    $accuracy,
    $timeSec
);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}
