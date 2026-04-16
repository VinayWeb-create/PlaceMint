<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz Setup | Placement Prep</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-950 to-gray-900 text-white min-h-screen flex flex-col items-center justify-center p-6">

<!-- BACK BUTTON (top-left on laptop, top center on mobile) -->
<div class="absolute top-6 left-6 md:left-10">
  <a href="technical_home.php"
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

<!-- QUIZ SETUP FORM CARD -->
<form action="technical_quiz.php" method="POST"
      class="bg-gray-900/80 backdrop-blur-sm p-8 md:p-10 rounded-2xl 
             border border-gray-800 shadow-2xl w-full max-w-md mt-12 md:mt-0 space-y-6">

  <!-- Header -->
  <div class="text-center space-y-2">
    <h2 class="text-3xl font-extrabold text-yellow-400">⚙️ Quiz Setup</h2>
    <p class="text-gray-400 text-sm">Customize your technical quiz preferences</p>
  </div>

  <!-- Category -->
  <div>
    <label for="category" class="block text-sm text-gray-400 mb-2">Select Category</label>
    <select id="category" name="category" required
            class="w-full bg-gray-800 text-white p-3 rounded-lg border border-gray-700 focus:border-teal-400 focus:ring-2 focus:ring-teal-500 outline-none transition">
      <option disabled selected value="">-- Choose Topic --</option>
      <option>C</option>
      <option>Java</option>
      <option>Python</option>
      <option>DBMS</option>
      <option>HTML/CSS/JS</option>
      <option>Combined</option>
    </select>
  </div>

  <!-- Number of Questions -->
  <div>
    <label for="limit" class="block text-sm text-gray-400 mb-2">Number of Questions</label>
    <select id="limit" name="limit"
            class="w-full bg-gray-800 text-white p-3 rounded-lg border border-gray-700 focus:border-teal-400 focus:ring-2 focus:ring-teal-500 outline-none transition">
      <option value="5">5 Questions</option>
      <option value="10">10 Questions</option>
    </select>
  </div>

  <!-- Time Limit -->
  <div>
    <label for="time" class="block text-sm text-gray-400 mb-2">Time Limit</label>
    <select id="time" name="time"
            class="w-full bg-gray-800 text-white p-3 rounded-lg border border-gray-700 focus:border-teal-400 focus:ring-2 focus:ring-teal-500 outline-none transition">
      <option value="5">5 Minutes</option>
      <option value="10">10 Minutes</option>
    </select>
  </div>

  <!-- Submit Button -->
  <button type="submit"
          class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 text-gray-900 font-bold p-3 rounded-lg
                 hover:from-yellow-400 hover:to-orange-400 transition-all duration-300 transform hover:scale-[1.02] shadow-lg">
    🚀 Start Quiz
  </button>
</form>

<!-- FOOTER TEXT -->
<p class="text-gray-500 text-xs text-center mt-10">
  © <?= date('Y') ?> Placement Prep | Sharpen your skills ✨
</p>

</body>
</html>
