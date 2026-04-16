<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}

$userId = (int)$_SESSION['user_id'];

$history = $conn->query("
  SELECT 
    qs.total_questions,
    qs.correct_answers,
    qs.accuracy_percent,
    qs.total_time_seconds,
    qs.quiz_date,
    t.name AS topic
  FROM quiz_scores qs
  LEFT JOIN topics t ON t.id = qs.topic_id
  WHERE qs.user_id = $userId
  ORDER BY qs.quiz_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CRT History | Placement Prep</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>

<style>
.nav{
  display:flex;
  align-items:center;
  gap:.7rem;
  padding:.75rem 1rem;
  border-radius:.75rem;
  color:#d1d5db;
}
.nav:hover{ background:#374151; color:#5eead4 }
.nav.active{ background:rgba(20,184,166,.15); color:#5eead4 }

.stat-badge{
  padding:.25rem .6rem;
  border-radius:.5rem;
  font-size:.75rem;
  font-weight:600;
}
</style>
</head>

<body class="bg-gray-950 text-white min-h-screen flex">

<!-- ================= SIDEBAR ================= -->
<aside class="hidden md:flex w-64 bg-gray-900 border-r border-gray-800 p-6 fixed h-full">
  <div class="flex flex-col h-full">
    <h2 class="text-2xl font-extrabold text-teal-400 mb-10">
      Placement Prep
    </h2>

    <nav class="space-y-2 flex-1">
      <a href="dashboard.php" class="nav">🏠 Dashboard</a>
      <a href="crt.html" class="nav">🧠 CRT Practice</a>
      <a href="crt_history.php" class="nav active">📄 CRT History</a>
    </nav>

    <a href="logout.php" class="text-red-400 mt-6">🚪 Logout</a>
  </div>
</aside>

<!-- ================= MAIN ================= -->
<main class="flex-1 md:ml-64 p-4 sm:p-6 pb-24">
<div class="max-w-6xl mx-auto space-y-8">

<!-- HEADER -->
<section class="bg-gradient-to-r from-teal-500 to-cyan-500 p-6 rounded-2xl text-gray-900">
  <h1 class="text-2xl font-bold">📄 CRT Test History</h1>
  <p class="text-black/80">Track your performance & progress</p>
</section>

<!-- HISTORY CONTENT -->
<?php if (!$history || $history->num_rows === 0): ?>
  <div class="bg-gray-900 border border-gray-800 rounded-xl p-10 text-center text-gray-400">
    You haven’t taken any CRT tests yet.
  </div>
<?php else: ?>

<!-- DESKTOP / TABLET -->
<div class="hidden sm:grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<?php while($r = $history->fetch_assoc()): 
  $accuracy = (float)$r['accuracy_percent'];
  $accColor =
    $accuracy >= 75 ? 'bg-green-500/20 text-green-400' :
    ($accuracy >= 50 ? 'bg-yellow-500/20 text-yellow-400' :
                       'bg-red-500/20 text-red-400');
?>
  <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 space-y-4 hover:border-teal-500/40 transition">

    <div class="flex justify-between items-start">
      <h3 class="font-semibold text-lg">
        <?= htmlspecialchars($r['topic'] ?? 'Unknown') ?>
      </h3>
      <span class="text-xs text-gray-400">
        <?= date("d M Y", strtotime($r['quiz_date'])) ?>
      </span>
    </div>

    <div class="flex gap-3 flex-wrap">
      <span class="stat-badge bg-blue-500/20 text-blue-400">
        Score: <?= (int)$r['correct_answers'] ?>/<?= (int)$r['total_questions'] ?>
      </span>

      <span class="stat-badge <?= $accColor ?>">
        <?= $accuracy ?>%
      </span>

      <span class="stat-badge bg-purple-500/20 text-purple-400">
        <?= round(((int)$r['total_time_seconds']) / 60, 1) ?> min
      </span>
    </div>

  </div>
<?php endwhile; ?>
</div>

<?php endif; ?>

</div>
</main>

<!-- ================= MOBILE BOTTOM NAV ================= -->
<nav class="fixed bottom-0 left-0 right-0 bg-gray-900 border-t border-gray-800 
            flex justify-around py-2 md:hidden text-xs">
  <a href="dashboard.php">🏠</a>
  <a href="crt.html">🧠</a>
  <a href="crt_history.php" class="text-teal-400">📄</a>
</nav>

</body>
</html>
