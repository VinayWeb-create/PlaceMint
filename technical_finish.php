<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'], $_SESSION['quiz'])) {
  header("Location: technical_quiz_setup.php");
  exit;
}

$userId = (int)$_SESSION['user_id'];
$q = $_SESSION['quiz'];

$category = $q['category'];
$score = (int)$q['score'];
$total = (int)$q['total'];
$timeTaken = time() - $q['start'];

$stmt = $conn->prepare("
  INSERT INTO technical_quiz_history
  (user_id, category, score, total_questions, time_taken)
  VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("isiii", $userId, $category, $score, $total, $timeTaken);
$stmt->execute();
$stmt->close();

unset($_SESSION['quiz']); // prevent duplicates
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz Completed | Placement Prep</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-950 to-gray-900 text-white min-h-screen flex items-center justify-center p-6">

<!-- FLEX CONTAINER: Box + Footer side by side on desktop -->
<div class="flex flex-col md:flex-row items-center justify-center gap-6 w-full max-w-5xl">

  <!-- MAIN RESULT CARD -->
  <div class="bg-gray-900/80 border border-gray-800 backdrop-blur-sm rounded-2xl shadow-2xl p-8 md:p-10 max-w-md w-full text-center">

    <!-- HEADER -->
    <div class="space-y-2 mb-6">
      <h1 class="text-3xl md:text-4xl font-extrabold text-teal-400">🎉 Quiz Completed!</h1>
      <p class="text-gray-400 text-sm">
        Category: <span class="font-semibold text-cyan-300"><?= htmlspecialchars($category) ?></span>
      </p>
    </div>

    <!-- SCORE CARD -->
    <div class="bg-gray-800/80 border border-gray-700 rounded-xl p-6 mb-6">
      <p class="text-2xl font-bold text-yellow-400 mb-1">
        Score: <?= $score ?>/<?= $total ?>
      </p>
      <?php 
        $accuracy = ($total > 0) ? round(($score / $total) * 100, 2) : 0;
        $minutes = floor($timeTaken / 60);
        $seconds = $timeTaken % 60;
      ?>
      <p class="text-lg text-teal-300">Accuracy: <?= $accuracy ?>%</p>
      <p class="text-gray-400 text-sm mt-1">Time Taken: <?= $minutes ?>m <?= $seconds ?>s</p>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="space-y-3">
      <a href="technical_setup.php"
         class="block w-full bg-gradient-to-r from-yellow-500 to-orange-500 text-gray-900 font-bold py-3 rounded-lg
                hover:from-yellow-400 hover:to-orange-400 transform hover:scale-[1.02] transition duration-300 shadow-md">
        🔁 Start New Quiz
      </a>
      <a href="technical_history.php"
         class="block w-full bg-gradient-to-r from-teal-500 to-cyan-500 text-gray-900 font-bold py-3 rounded-lg
                hover:from-teal-400 hover:to-cyan-400 transform hover:scale-[1.02] transition duration-300 shadow-md">
        📜 View Quiz History
      </a>
      <a href="technical_home.php"
         class="block w-full bg-gray-800 border border-gray-700 hover:bg-gray-700 text-gray-200 font-semibold py-3 rounded-lg
                transition duration-300">
        ← Back to Technical Zone
      </a>
    </div>
  </div>

  <!-- FOOTER ON THE SIDE (aligns beside card on desktop) -->
  <p class="text-gray-500 text-xs md:text-sm text-center md:text-left max-w-xs leading-relaxed">
    © <?= date('Y') ?> <span class="text-teal-400 font-semibold">Placement Prep</span><br>
    Keep learning and improving 💡
  </p>

</div>

</body>
</html>
