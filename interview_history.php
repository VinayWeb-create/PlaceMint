<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit;
}

$userId = (int)$_SESSION['user_id'];

/*
Assumed table: interview_history
Columns:
- id
- user_id
- interview_type
- score
- feedback
- created_at
*/

$result = $conn->query("
  SELECT interview_type, score, feedback, created_at
  FROM interview_history
  WHERE user_id = $userId
  ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Interview History | Placement Prep</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>

<style>
.nav{
  display:flex;
  gap:.6rem;
  padding:.75rem 1rem;
  border-radius:.75rem;
  color:#d1d5db;
}
.nav:hover{
  background:#374151;
  color:#5eead4;
}
</style>
</head>

<body class="bg-gray-950 text-white min-h-screen overflow-x-hidden">

<!-- MOBILE OVERLAY -->
<div id="overlay"
  onclick="closeSidebar()"
  class="fixed inset-0 bg-black/60 hidden z-40 lg:hidden"></div>

<!-- SIDEBAR -->
<aside id="sidebar"
  class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-gray-950 via-gray-900 to-gray-950
         border-r border-gray-800 px-6 py-8 z-50
         transform -translate-x-full transition-transform duration-300
         lg:translate-x-0 lg:flex flex-col">

  <h2 class="text-2xl font-extrabold text-teal-400 mb-10">
    Placement Prep
  </h2>

  <nav class="space-y-2 flex-1">
    <a href="dashboard.php" class="nav">🏠 Dashboard</a>
    <a href="crt.html" class="nav">🧠 CRT Practice</a>
    <a href="technical.html" class="nav">💻 Technical</a>
    <a href="interview.html" class="nav">🎤 Interview</a>
    <a href="interview_history.php" class="nav bg-teal-500/10 text-teal-300 font-semibold">
      📄 Interview History
    </a>
  </nav>

  <a href="logout.php"
     class="mt-6 text-red-400 hover:bg-red-500/10 px-4 py-2 rounded-lg">
     🚪 Logout
  </a>
</aside>

<!-- TOP BAR (MOBILE) -->
<header class="lg:hidden flex items-center justify-between p-4 border-b border-gray-800">
  <button onclick="openSidebar()"
    class="text-2xl bg-gray-800 px-3 py-2 rounded-lg">
    ☰
  </button>

  <h1 class="text-teal-400 font-semibold text-lg">
    Interview History
  </h1>
</header>

<!-- MAIN -->
<main class="lg:ml-64 p-4 sm:p-6 pb-24 min-h-screen">

  <!-- HEADER -->
  <section class="bg-gradient-to-r from-teal-500 to-cyan-500 p-6 rounded-2xl text-gray-900 mb-6">
    <h1 class="text-2xl md:text-3xl font-extrabold">🎤 Interview History</h1>
    <p class="text-black/80 mt-1">Your past mock interview performances</p>
  </section>

  <!-- CONTENT -->
  <?php if (!$result || $result->num_rows === 0): ?>
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-10 text-center text-gray-400">
      No interviews completed yet.
    </div>
  <?php else: ?>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 hover:border-teal-400 transition">

          <div class="flex justify-between items-center mb-4">
            <span class="text-sm px-3 py-1 rounded-full
              <?php
                echo match($row['interview_type']) {
                  'technical' => 'bg-blue-500/10 text-blue-400',
                  'managerial' => 'bg-purple-500/10 text-purple-400',
                  default => 'bg-yellow-500/10 text-yellow-400'
                };
              ?>">
              <?= ucfirst($row['interview_type']) ?> Interview
            </span>

            <span class="text-gray-400 text-xs">
              <?= date("d M Y", strtotime($row['created_at'])) ?>
            </span>
          </div>

          <div class="text-center my-6">
            <p class="text-4xl font-extrabold text-teal-400">
              <?= (int)$row['score'] ?>%
            </p>
            <p class="text-sm text-gray-400 mt-1">Overall Score</p>
          </div>

          <div class="bg-gray-800 rounded-lg p-4 text-sm text-gray-300">
            💡 <strong>Feedback:</strong><br>
            <?= htmlspecialchars($row['feedback']) ?>
          </div>

        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>

</main>

<!-- SIDEBAR SCRIPT -->
<script>
function openSidebar(){
  document.getElementById("sidebar").classList.remove("-translate-x-full");
  document.getElementById("overlay").classList.remove("hidden");
}
function closeSidebar(){
  document.getElementById("sidebar").classList.add("-translate-x-full");
  document.getElementById("overlay").classList.add("hidden");
}
</script>

</body>
</html>
