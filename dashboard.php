<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}

$userId   = (int)$_SESSION['user_id'];
$userName = htmlspecialchars($_SESSION['user_name'] ?? 'Student');

/* =================== CRT OVERALL =================== */
$crt = $conn->query("
  SELECT 
    ROUND(AVG(accuracy_percent),2) AS accuracy,
    COUNT(*) AS quizzes
  FROM quiz_scores
  WHERE user_id = $userId
")->fetch_assoc();

$crtAccuracy = $crt['accuracy'] ?? 0;

/* CRT TOPIC WISE */
$crtTopics = [];
$crtQ = $conn->query("
  SELECT 
    t.name AS topic,
    ROUND(AVG(ua.time_taken_seconds),2) AS avg_time,
    ROUND(SUM(ua.is_correct)/COUNT(*)*100,2) AS accuracy
  FROM user_attempts ua
  JOIN topics t ON t.id = ua.topic_id
  WHERE ua.user_id = $userId
  GROUP BY ua.topic_id
");
while ($r = $crtQ->fetch_assoc()) $crtTopics[] = $r;

/* =================== TECH OVERALL =================== */
$tech = $conn->query("
  SELECT 
    SUM(score) AS correct,
    SUM(total_questions) AS total,
    ROUND(AVG(time_taken),2) AS avg_time,
    COUNT(*) AS quizzes
  FROM technical_quiz_history
  WHERE user_id = $userId
")->fetch_assoc();

$techAccuracy = ($tech['total'] > 0)
  ? round(($tech['correct'] / $tech['total']) * 100, 2)
  : 0;

/* TECH TOPIC WISE */
$techTopics = [];
$techQ = $conn->query("
  SELECT 
    category AS topic,
    ROUND(SUM(score)/SUM(total_questions)*100,2) AS accuracy,
    ROUND(AVG(time_taken),2) AS avg_time
  FROM technical_quiz_history
  WHERE total_questions > 0
  GROUP BY category
");
while ($r = $techQ->fetch_assoc()) $techTopics[] = $r;

/* =================== MINI LEADERBOARD =================== */
$leaderboard = $conn->query("
  SELECT 
    u.name,
    ROUND(
      (
        IFNULL(AVG(q.accuracy_percent),0) +
        IFNULL((SUM(t.score)/NULLIF(SUM(t.total_questions),0))*100,0)
      ) / 2
    ,2) AS final_score
  FROM users u
  LEFT JOIN quiz_scores q ON q.user_id = u.id
  LEFT JOIN technical_quiz_history t ON t.user_id = u.id
  GROUP BY u.id
  ORDER BY final_score DESC
  LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Placement Prep</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#14b8a6">


<style>
/* 🔑 CRITICAL RESPONSIVE FIX */
.chart-box {
  position: relative;
  height: 320px;
}
@media (min-width: 1024px) {
  .chart-box {
    height: 360px;
  }
}
</style>
</head>

<body class="bg-gray-950 text-gray-100 flex min-h-screen">

<!-- ================= SIDEBAR ================= -->
<aside class="w-64 bg-gray-900 border-r border-gray-800 hidden md:flex flex-col p-6 fixed h-full">
  <h2 class="text-2xl font-bold text-teal-400 mb-8 tracking-wide">🚀 Placement Prep</h2>

  <nav class="space-y-3 flex-1">
    <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-gradient-to-r from-teal-500/30 to-cyan-500/30 text-teal-300 font-semibold">🏠 Dashboard</a>
    <a href="crt.html" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800/70">🧠 CRT Practice</a>
    <a href="technical.html" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800/70">💻 Technical Quiz</a>
    <a href="interview.html" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800/70">🎤 Interview Prep</a>
  </nav>

  <a href="logout.php" class="mt-4 text-red-400">🚪 Logout</a>
</aside>

<!-- ================= MAIN ================= -->
<main class="flex-1 md:ml-64 p-6 space-y-10 pb-24">

  <!-- TOP CARD -->
  <section class="bg-gradient-to-r from-teal-500 via-cyan-500 to-blue-500 p-6 rounded-xl shadow-lg text-gray-900">
    <h1 class="text-3xl font-extrabold">👋 Welcome, <?= $userName ?></h1>
    <p class="text-sm mt-1">Track your placement readiness and progress</p>
  </section>

  <!-- PERFORMANCE CARDS -->
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-gray-900 border border-gray-800 p-5 rounded-xl">
      <p class="text-sm text-gray-400">CRT Accuracy</p>
      <p class="text-2xl text-green-400 font-bold"><?= $crtAccuracy ?>%</p>
    </div>
    <div class="bg-gray-900 border border-gray-800 p-5 rounded-xl">
      <p class="text-sm text-gray-400">CRT Quizzes</p>
      <p class="text-2xl font-bold text-teal-400"><?= $crt['quizzes'] ?></p>
    </div>
    <div class="bg-gray-900 border border-gray-800 p-5 rounded-xl">
      <p class="text-sm text-gray-400">Tech Accuracy</p>
      <p class="text-2xl font-bold text-purple-400"><?= $techAccuracy ?>%</p>
    </div>
    <div class="bg-gray-900 border border-gray-800 p-5 rounded-xl">
      <p class="text-sm text-gray-400">Tech Quizzes</p>
      <p class="text-2xl font-bold text-indigo-400"><?= $tech['quizzes'] ?></p>
    </div>
  </div>

  <!-- CHARTS -->
  <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl">
      <h3 class="text-lg font-semibold text-teal-400 mb-4">CRT Topic Accuracy</h3>
      <div class="chart-box">
        <canvas id="crtChart"></canvas>
      </div>
    </div>

    <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl">
      <h3 class="text-lg font-semibold text-purple-400 mb-4">Technical Topic Accuracy</h3>
      <div class="chart-box">
        <canvas id="techChart"></canvas>
      </div>
    </div>

  </section>

  <!-- LEADERBOARD -->
  <section class="bg-gray-900 border border-gray-800 p-6 rounded-xl">
    <h2 class="text-xl font-bold text-orange-400 mb-4">🏆 Top 5 Leaderboard</h2>
    <ol class="space-y-3">
      <?php $rank=1; while($l=$leaderboard->fetch_assoc()): ?>
      <li class="flex justify-between bg-gray-800/60 px-4 py-2 rounded-lg">
        <span>#<?= $rank++ ?> <?= htmlspecialchars($l['name']) ?></span>
        <span class="text-green-400 font-bold"><?= $l['final_score'] ?>%</span>
      </li>
      <?php endwhile; ?>
    </ol>
  </section>

</main>

<!-- MOBILE NAV -->
<nav class="fixed bottom-0 left-0 right-0 bg-gray-900 border-t border-gray-800 flex justify-around py-2 md:hidden text-sm">
  <a href="dashboard.php" class="text-teal-400 font-bold">🏠</a>
  <a href="crt.html">🧠</a>
  <a href="technical.html">💻</a>
  <a href="interview.html">🎤</a>
</nav>
<button
  id="installBtn"
  class="hidden fixed bottom-5 right-5 bg-teal-500 text-black px-5 py-3 rounded-xl font-bold shadow-lg z-50">
  📲 Install App
</button>
<script>
let deferredPrompt;

window.addEventListener("beforeinstallprompt", (e) => {
  e.preventDefault();
  deferredPrompt = e;
  document.getElementById("installBtn").classList.remove("hidden");
});

document.getElementById("installBtn").addEventListener("click", () => {
  if (deferredPrompt) {
    deferredPrompt.prompt();
    deferredPrompt = null;
  }
});
</script>

<script>
new Chart(document.getElementById('crtChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($crtTopics,'topic')) ?>,
    datasets: [{
      data: <?= json_encode(array_column($crtTopics,'accuracy')) ?>,
      backgroundColor: '#22d3ee'
    }]
  },
  options: {
    responsive:true,
    maintainAspectRatio:false,
    scales:{ y:{ beginAtZero:true, max:100 } },
    plugins:{ legend:{ display:false } }
  }
});

new Chart(document.getElementById('techChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($techTopics,'topic')) ?>,
    datasets: [{
      data: <?= json_encode(array_column($techTopics,'accuracy')) ?>,
      backgroundColor: '#a855f7'
    }]
  },
  options: {
    responsive:true,
    maintainAspectRatio:false,
    scales:{ y:{ beginAtZero:true, max:100 } },
    plugins:{ legend:{ display:false } }
  }
});
</script>
<script>
if ("serviceWorker" in navigator) {
  window.addEventListener("load", () => {
    navigator.serviceWorker.register("/service-worker.js")
      .then(() => console.log("Service Worker Registered"))
      .catch(err => console.log("SW error", err));
  });
}
</script>

</body>
</html>
