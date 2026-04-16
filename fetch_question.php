<?php
require_once 'config.php';

header("Content-Type: application/json; charset=UTF-8");
ini_set('display_errors', 1);
error_reporting(E_ALL);

$response = [
    "success" => false,
    "data" => [],
    "error" => null
];

$topic_id = isset($_GET['topic_id']) ? (int)$_GET['topic_id'] : 0;

if ($topic_id <= 0) {
    echo json_encode($response);
    exit;
}

$stmt = $conn->prepare("
    SELECT id, question, option_a, option_b, option_c, option_d, correct_option
    FROM questions
    WHERE topic_id = ?
");

if (!$stmt) {
    $response["error"] = $conn->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param("i", $topic_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {

    // 🔥 UTF-8 CLEANUP (THIS IS THE FIX)
    foreach ($row as $key => $value) {
        if (is_string($value)) {
            $row[$key] = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }
    }

    $response["data"][] = $row;
}

$response["success"] = true;

// 🔥 JSON_THROW_ON_ERROR exposes problems instead of failing silently
echo json_encode(
    $response,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);
exit;
