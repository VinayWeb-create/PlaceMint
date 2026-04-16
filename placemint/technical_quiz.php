<?php
session_start();
require_once 'config.php';

// Helper: get topic_id by topic_name
function get_topic_id($conn, $topic_name) {
    $stmt = $conn->prepare("SELECT topic_id FROM technical_topics WHERE topic_name=?");
    if (!$stmt) return null;
    $stmt->bind_param("s", $topic_name);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    return $row ? (int)$row['topic_id'] : null;
}

// Get category from URL (default to C)
$category = isset($_GET['category']) ? urldecode($_GET['category']) : 'C';

// Reset quiz if first visit or restart requested
$reset = !isset($_SESSION['techquiz']) || isset($_GET['restart']);
if ($reset) {
    $questions = [];

    if ($category === 'Combined') {
        $sql = "SELECT q.*, t.topic_name 
                FROM technical_questions q
                JOIN technical_topics t ON q.topic_id = t.topic_id";
        $res = $conn->query($sql);
        if ($res) while ($row = $res->fetch_assoc()) $questions[] = $row;
        shuffle($questions);
    } else {
        $topic_id = get_topic_id($conn, $category);
        if ($topic_id !== null) {
            $stmt = $conn->prepare("SELECT q.*, t.topic_name 
                                    FROM technical_questions q
                                    JOIN technical_topics t ON q.topic_id = t.topic_id
                                    WHERE q.topic_id=?");
            $stmt->bind_param("i", $topic_id);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) $questions[] = $row;
        }
    }

    $_SESSION['techquiz'] = [
        'category' => $category,
        'questions' => $questions,
        'current' => 0,
        'score' => 0
    ];
}

// Load quiz state
$state = &$_SESSION['techquiz'];
$questions = $state['questions'];
$total = count($questions);
$currentIndex = $state['current'];

// Handle submitted answer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer']) && $currentIndex < $total) {
    $currentQuestion = $questions[$currentIndex];
    $selected = $_POST['answer'];
    $correct = $currentQuestion['correct_option'];

    if ($selected == $correct) $state['score']++;
    $state['current']++;
    $currentIndex = $state['current'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= ($category === 'Combined') ? 'Combined Technical Quiz' : htmlspecialchars($category).' Quiz'; ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.quiz-card { transition: all .15s ease; }
.opt { display:flex; gap:.6rem; align-items:center; padding:.6rem .9rem; border-radius:.5rem; background:#111827; }
.opt + .opt { margin-top:.5rem; }
</style>
</head>
<body class="bg-gradient-to-br from-black to-gray-900 text-white min-h-screen p-6 flex items-center justify-center">
<div class="w-full max-w-3xl">
    <div class="mb-4 flex justify-between items-center">
        <a href="technical_quiz.html" class="text-sm text-gray-300 underline">← Categories</a>
        <div class="text-sm text-gray-300">Score: <?= $state['score']; ?> / <?= $total; ?></div>
    </div>

<?php if ($total === 0): ?>
    <div class="bg-red-800 p-6 rounded-lg text-center">
        <h2 class="text-xl font-bold mb-2">No questions found for "<?= htmlspecialchars($category); ?>"</h2>
        <a href="technical_quiz.html" class="inline-block mt-3 bg-yellow-600 px-4 py-2 rounded">Choose another category</a>
    </div>
<?php elseif ($currentIndex < $total): 
    $q = $questions[$currentIndex];
?>
    <div class="bg-gray-800 p-6 rounded-lg quiz-card">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold">Q<?= $currentIndex+1 ?> of <?= $total ?></h2>
            <span class="text-xs px-2 py-1 bg-gray-700 rounded"><?= htmlspecialchars($q['topic_name']); ?></span>
        </div>
        <p class="mb-4"><?= htmlspecialchars($q['question']); ?></p>

        <form method="POST" action="technical_quiz.php?category=<?= urlencode($category); ?>">
            <?php for ($i=1; $i<=4; $i++): $optKey='option'.$i; ?>
            <label class="opt">
                <input type="radio" name="answer" value="<?= $i ?>" required>
                <span><?= htmlspecialchars($q[$optKey]); ?></span>
            </label>
            <?php endfor; ?>
            <div class="mt-5 flex gap-3">
                <button type="submit" class="px-5 py-2 bg-yellow-600 rounded hover:bg-yellow-700">Next</button>
                <a href="technical_quiz.php?category=<?= urlencode($category); ?>&restart=1" class="px-4 py-2 bg-gray-700 rounded">Restart</a>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="bg-green-900 p-6 rounded-lg text-center">
        <h2 class="text-2xl font-bold mb-3">Quiz Completed ✅</h2>
        <p class="text-xl mb-4">Your Score: <?= $state['score'] ?> / <?= $total ?></p>
        <div class="flex gap-3 justify-center">
            <a href="technical_quiz.php?category=<?= urlencode($category); ?>&restart=1" class="px-5 py-2 bg-yellow-600 rounded">Restart</a>
            <a href="technical_quiz.html" class="px-5 py-2 bg-gray-700 rounded">Categories</a>
        </div>
    </div>
    <?php unset($_SESSION['techquiz']); ?>
<?php endif; ?>
</div>
</body>
</html>
