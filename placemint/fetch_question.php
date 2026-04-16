<?php
include 'config.php';

$topic_id = isset($_GET['topic_id']) ? intval($_GET['topic_id']) : 0;

$sql = "SELECT * FROM questions WHERE topic_id = ? ORDER BY RAND() LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $topic_id);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

header('Content-Type: application/json');
echo json_encode($questions);
?>
