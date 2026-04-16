<?php
session_start();
require_once 'config.php';

/* ===============================
   START QUIZ (FROM SETUP PAGE)
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['quiz'])) {
  $category = $_POST['category'];
  $limit    = (int)$_POST['limit'];
  $timeMin  = (int)$_POST['time']; // minutes

  $questions = [];

  if ($category === 'Combined') {
    $sql = "SELECT * FROM technical_questions ORDER BY RAND() LIMIT $limit";
    $res = $conn->query($sql);
  } else {
    $sql = "
      SELECT q.* FROM technical_questions q
      JOIN technical_topics t ON q.topic_id = t.topic_id
      WHERE t.topic_name = ?
      ORDER BY RAND() LIMIT $limit
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $res = $stmt->get_result();
  }

  while ($row = $res->fetch_assoc()) {
    $questions[] = $row;
  }

  if (count($questions) === 0) die("No questions found for this topic.");

  $_SESSION['quiz'] = [
    'category'  => $category,
    'questions' => $questions,
    'current'   => 0,
    'score'     => 0,
    'total'     => $limit,
    'start'     => time(),
    'duration'  => $timeMin * 60
  ];
}

/* ===============================
   LOAD QUIZ
================================ */
if (!isset($_SESSION['quiz'])) {
  header("Location: technical_setup.php");
  exit;
}

$qz  = &$_SESSION['quiz'];
$idx = $qz['current'];

/* ===============================
   TIMEOUT CHECK
================================ */
if (time() - $qz['start'] >= $qz['duration']) {
  header("Location: technical_finish.php");
  exit;
}

/* ===============================
   ANSWER SUBMIT
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ans'])) {
  if ($_POST['ans'] == $qz['questions'][$idx]['correct_option']) {
    $qz['score']++;
  }
  $qz['current']++;
}

/* ===============================
   FINISH IF DONE
================================ */
if ($qz['current'] >= count($qz['questions'])) {
  header("Location: technical_finish.php");
  exit;
}

$question = $qz['questions'][$qz['current']];
$remain   = $qz['duration'] - (time() - $qz['start']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Technical Quiz | Placement Prep</title>
<script src="https://cdn.tailwindcss.com"></script>

<script>
let t = <?= $remain ?>;
setInterval(() => {
  if (--t <= 0) location.href = 'technical_finish.php';
  document.getElementById('timer').innerText =
    Math.floor(t/60) + ':' + (t%60).toString().padStart(2,'0');
}, 1000);
</script>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-950 to-gray-900 text-white min-h-screen flex items-center justify-center p-6">

<!-- MAIN QUIZ CARD -->
<div class="w-full max-w-2xl bg-gray-900/80 backdrop-blur-sm border border-gray-800 rounded-2xl shadow-2xl p-6 sm:p-8 space-y-6">

  <!-- TOP BAR -->
  <div class="flex justify-between items-center text-sm text-gray-300">
    <div class="flex items-center gap-2">
      ⏱ <span id="timer" class="text-yellow-400 font-semibold"></span>
    </div>
    <div class="text-teal-400 font-semibold">
      Score: <?= $qz['score'] ?>/<?= $qz['total'] ?>
    </div>
  </div>

  <!-- QUESTION -->
  <div class="border-b border-gray-700 pb-3">
    <h2 class="text-xl font-bold text-yellow-400 mb-2">
      Question <?= $qz['current'] + 1 ?> of <?= $qz['total'] ?>
    </h2>
    <p class="text-gray-100 text-lg leading-relaxed">
      <?= htmlspecialchars($question['question']) ?>
    </p>
  </div>

  <!-- OPTIONS -->
  <form method="POST" class="space-y-3">
    <?php for ($i = 1; $i <= 4; $i++): ?>
      <label class="flex items-center gap-3 bg-gray-800/80 border border-gray-700 
                   hover:border-teal-500 hover:bg-gray-800 transition-all p-3 rounded-lg cursor-pointer">
        <input type="radio" name="ans" value="<?= $i ?>" required class="accent-teal-500 scale-125">
        <span class="text-gray-200"><?= htmlspecialchars($question['option' . $i]) ?></span>
      </label>
    <?php endfor; ?>

    <!-- NEXT BUTTON -->
    <button type="submit"
            class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 text-gray-900 font-bold 
                   py-3 rounded-lg mt-4 shadow-lg hover:from-yellow-400 hover:to-orange-400 
                   transform hover:scale-[1.02] transition-all duration-300">
      <?= ($qz['current'] + 1 == $qz['total']) ? '🏁 Finish Quiz' : 'Next ➡️' ?>
    </button>
  </form>
</div>

<!-- FOOTER -->
<p class="text-gray-500 text-xs text-center mt-10">
  © <?= date('Y') ?> Placement Prep | Keep learning 💡
</p>

</body>
</html>
