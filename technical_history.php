<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}

$uid = (int)$_SESSION['user_id'];

$res = $conn->query("
  SELECT category, score, total_questions, time_taken, attempted_at
  FROM technical_quiz_history
  WHERE user_id = $uid
  ORDER BY attempted_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz History | Placement Prep</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-950 to-gray-900 text-white min-h-screen flex flex-col items-center p-6">

<!-- HEADER -->
<div class="w-full max-w-5xl flex justify-between items-center mb-8 mt-4">
  <h1 class="text-3xl md:text-4xl font-extrabold text-teal-400 tracking-tight">
    📜 Quiz History
  </h1>

  <a href="technical_home.php"
     class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gradient-to-r from-teal-500 to-cyan-500 
            text-gray-900 font-semibold hover:from-teal-400 hover:to-cyan-400 transition-all duration-300 shadow-md">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 19l-7-7 7-7"/>
    </svg>
    Back
  </a>
</div>

<!-- TABLE CONTAINER -->
<div class="w-full max-w-5xl bg-gray-900/80 border border-gray-800 rounded-2xl shadow-2xl overflow-hidden">

  <!-- TABLE WRAPPER -->
  <div class="overflow-x-auto">
    <table class="w-full text-sm sm:text-base">
      <thead class="bg-gray-800/90 text-gray-300 uppercase text-xs tracking-wider">
        <tr>
          <th class="px-4 py-3 text-left">Category</th>
          <th class="px-4 py-3 text-center">Score</th>
          <th class="px-4 py-3 text-center">Accuracy</th>
          <th class="px-4 py-3 text-center">Time</th>
          <th class="px-4 py-3 text-center">Date</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-800">
        <?php while($r = $res->fetch_assoc()):
          $acc = ($r['total_questions'] > 0)
                 ? round(($r['score'] / $r['total_questions']) * 100, 2)
                 : 0;
        ?>
        <tr class="hover:bg-gray-800/60 transition-all duration-200">
          <td class="px-4 py-3 font-medium text-gray-200"><?= htmlspecialchars($r['category']) ?></td>
          <td class="px-4 py-3 text-center">
            <span class="text-yellow-400 font-semibold"><?= $r['score'] ?></span>
            <span class="text-gray-400">/<?= $r['total_questions'] ?></span>
          </td>
          <td class="px-4 py-3 text-center text-teal-400 font-semibold"><?= $acc ?>%</td>
          <td class="px-4 py-3 text-center text-yellow-300"><?= $r['time_taken'] ?>s</td>
          <td class="px-4 py-3 text-center text-gray-400"><?= date("M d, Y h:i A", strtotime($r['attempted_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- FOOTER -->
<p class="text-gray-500 text-xs text-center mt-8">
  © <?= date('Y') ?> Placement Prep | Track your improvement 📈
</p>

</body>
</html>
