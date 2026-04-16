<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) die("Not logged in");

$userId=$_SESSION['user_id'];

if (!isset($_POST['category'],$_POST['score'],$_POST['total'],$_POST['time_taken'])) {
  die("Missing data");
}

$stmt=$conn->prepare("
INSERT INTO technical_quiz_history
(user_id,category,score,total_questions,time_taken)
VALUES (?,?,?,?,?)
");

$stmt->bind_param(
 "isiii",
 $userId,
 $_POST['category'],
 $_POST['score'],
 $_POST['total'],
 $_POST['time_taken']
);

$stmt->execute();

header("Location: technical_history.php");
