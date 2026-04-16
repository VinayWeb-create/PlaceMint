<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Placement Prep | Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
  </style>
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col md:flex-row">

  <!-- Mobile Navbar with Hamburger -->
  <header class="w-full bg-gray-800 p-4 flex items-center justify-between md:hidden shadow-md z-50">
    <h2 class="text-xl font-bold text-teal-400">📋 Dashboard</h2>
    <button id="menu-toggle" class="text-white focus:outline-none">
      <i data-lucide="menu" class="w-6 h-6"></i>
    </button>
  </header>

  <!-- Sidebar -->
  <aside id="sidebar" class="w-64 bg-gray-800 p-6 space-y-6 h-screen sticky top-0 z-40 md:block hidden shadow-lg">
    <h2 class="text-2xl font-bold text-teal-400 mb-4">📋 Dashboard</h2>
    <nav class="flex flex-col space-y-4">
      <a href="dashboard.php" class="flex items-center gap-3 text-teal-300 font-semibold"><i data-lucide="layout-dashboard"></i> Home</a>
      <a href="crt.html" class="flex items-center gap-3 hover:text-teal-300"><i data-lucide="brain-circuit"></i> CRT Practice</a>
      <a href="technical.html" class="flex items-center gap-3 hover:text-teal-300"><i data-lucide="code"></i> Technical Zone</a>
      <a href="interview.html" class="flex items-center gap-3 hover:text-teal-300"><i data-lucide="mic"></i> Interview Prep</a>
      <a href="chatgpt.html" class="flex items-center gap-3 hover:text-teal-300"><i data-lucide="bot"></i> AI Assistant</a>
    </nav>
    <div class="mt-auto pt-6 border-t border-gray-700">
      <a href="logout.php" class="text-red-400 hover:underline text-sm">🚪 Logout</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-grow p-6 md:ml-64">
    <h1 class="text-3xl font-bold text-green-400 mb-2">👋 Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
    <p class="text-gray-300 mb-6 text-lg">Boost your placement prep with tools tailored just for you.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6">
    
  </main>

  <!-- Scripts -->
  <script>
    lucide.createIcons();
    const toggleBtn = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    toggleBtn?.addEventListener('click', () => {
      sidebar.classList.toggle('hidden');
    });
  </script>

</body>
</html>
