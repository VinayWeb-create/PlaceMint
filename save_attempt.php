<?php
session_start();
require_once 'config.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  exit("Unauthorized");
}

$data = json_decode(file_get_contents("php://input"), true);

if (
  !$data ||
  empty($data['topic_id']) ||
  empty($data['question_id']) ||
  empty($data['selected_option'])
) {
  http_response_code(400);
  exit("Invalid attempt data");
}

$userId     = $_SESSION['user_id'];
$topicId    = $data['topic_id'];
$questionId = $data['question_id'];
$selected   = $data['selected_option'];
$isCorrect  = $data['is_correct'];
$timeTaken  = $data['time_taken'];

$stmt = $conn->prepare("
  INSERT INTO user_attempts
  (user_id, topic_id, question_id, selected_option, is_correct, time_taken_seconds)
  VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
  "iiisii",
  $userId,
  $topicId,
  $questionId,
  $selected,
  $isCorrect,
  $timeTaken
);

if (!$stmt->execute()) {
  echo $stmt->error;
}
