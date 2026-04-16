<?php
require_once 'config.php';
header("Content-Type: application/json; charset=UTF-8");

$type  = $_GET['type'] ?? '';
$limit = (int)($_GET['limit'] ?? 5);

if (!$type || $limit <= 0) {
  echo json_encode([]);
  exit;
}

$stmt = $conn->prepare("
  SELECT question, keywords
  FROM interview_questions
  WHERE type = ?
  ORDER BY RAND()
  LIMIT ?
");

$stmt->bind_param("si", $type, $limit);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
  $row['keywords'] = array_map('trim', explode(',', $row['keywords']));
  $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
