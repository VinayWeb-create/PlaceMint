<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Technical Zone | Placement Prep</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-950 to-gray-900 text-white min-h-screen flex flex-col items-center justify-center p-6">

<!-- BACK BUTTON (top-left on laptop, top center on mobile) -->
<div class="absolute top-6 left-6 md:left-10">
  <a href="technical.html"
     class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg
            bg-gradient-to-r from-teal-500 to-cyan-500
            text-gray-900 font-semibold
            hover:from-teal-400 hover:to-cyan-400
            transition-all duration-300 shadow-md">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
         viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 19l-7-7 7-7"/>
    </svg>
    Back
  </a>
</div>

<!-- MAIN CARD -->
<div class="bg-gray-900/80 backdrop-blur-sm border border-gray-800 rounded-2xl 
            shadow-2xl p-8 md:p-10 w-full max-w-md text-center mt-12 md:mt-0 space-y-6">

  <!-- Header -->
  <div>
    <h1 class="text-4xl font-extrabold text-teal-400 mb-2">💻 Technical Zone</h1>
    <p class="text-gray-400 text-sm">Sharpen your technical skills & get ready for placements</p>
  </div>

  <!-- Start Quiz Button -->
  <a href="technical_setup.php"
     class="block bg-gradient-to-r from-yellow-500 to-orange-500 text-gray-900 font-bold 
            py-3 rounded-lg hover:from-yellow-400 hover:to-orange-400 
            transition-all duration-300 transform hover:scale-[1.03] shadow-lg">
     🚀 Start Quiz
  </a>

  <!-- View History Button -->
  <a href="technical_history.php"
     class="block text-teal-400 hover:text-teal-300 font-semibold mt-4 transition">
     📜 View Quiz History
  </a>
</div>

<!-- FOOTER -->
<p class="text-gray-500 text-xs text-center mt-10">
  © <?= date('Y') ?> Placement Prep | Keep practicing ✨
</p>

</body>
</html>
