<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
  echo json_encode(["success"=>false,"msg"=>"Not logged in"]);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("
  INSERT INTO questions
  (topic_id, question, option_a, option_b, option_c, option_d, correct_option)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
  "issssss",
  $data['topic_id'],
  $data['question'],
  $data['option_a'],
  $data['option_b'],
  $data['option_c'],
  $data['option_d'],
  $data['correct_option']
);

echo json_encode(["success"=>$stmt->execute()]);
