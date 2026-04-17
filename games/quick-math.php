<?php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = "⚠️ Please login first to play games.";
    header("Location: ../auth/login.php");
    exit();
}

include '../config/db.php';
include '../utilities/save-score.php';
include '../utilities/session-tracker.php';

// Initialize game if not started
if (!isset($_SESSION['math_game'])) {
    $_SESSION['math_game'] = [
        'current_question' => 0,
        'score' => 0,
        'total_questions' => 5,
        'questions' => []
    ];
    
    // Generate 5 random math questions
    for ($i = 0; $i < 5; $i++) {
        $operations = ['+', '-', '*'];
        $operation = $operations[array_rand($operations)];
        
        switch ($operation) {
            case '+':
                $num1 = rand(1, 50);
                $num2 = rand(1, 50);
                $answer = $num1 + $num2;
                $question = "$num1 + $num2 = ?";
                break;
            case '-':
                $num1 = rand(10, 50);
                $num2 = rand(1, $num1);
                $answer = $num1 - $num2;
                $question = "$num1 - $num2 = ?";
                break;
            case '*':
                $num1 = rand(1, 12);
                $num2 = rand(1, 12);
                $answer = $num1 * $num2;
                $question = "$num1 × $num2 = ?";
                break;
        }
        
        $_SESSION['math_game']['questions'][] = [
            'question' => $question,
            'answer' => $answer
        ];
    }
    
    // START SESSION TRACKING
    $_SESSION['math_session_id'] = startGameSession($conn, $_SESSION['user'], 'quick_math');
}

// Handle answer submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $current = $_SESSION['math_game']['current_question'];
    $correctAnswer = $_SESSION['math_game']['questions'][$current]['answer'];
    
    if (intval($_POST['answer']) === $correctAnswer) {
        $_SESSION['math_game']['score']++;
        $isCorrect = true;
    } else {
        $isCorrect = false;
    }
    
    $_SESSION['math_game']['current_question']++;

    // Save score on last question
    if ($_SESSION['math_game']['current_question'] >= $_SESSION['math_game']['total_questions'] && !isset($_SESSION['math_game']['saved'])) {
        saveScore($conn, $_SESSION['user'], 'quick_math', $_SESSION['math_game']['score']);
        $_SESSION['math_game']['saved'] = true;
        
        // END SESSION TRACKING
        endGameSession($conn, $_SESSION['math_session_id'], true);
    }
}

// Reset game if requested
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    // END SESSION TRACKING
    if (isset($_SESSION['math_session_id'])) {
        $isComplete = ($_SESSION['math_game']['current_question'] >= $_SESSION['math_game']['total_questions']);
        endGameSession($conn, $_SESSION['math_session_id'], $isComplete);
    }
    
    unset($_SESSION['math_game'], $_SESSION['math_session_id']);
    header('Location: quick-math.php');
    exit();
}

$gameOver = ($_SESSION['math_game']['current_question'] >= $_SESSION['math_game']['total_questions']);

if ($gameOver) {
    $finalScore = $_SESSION['math_game']['score'];
    $totalQuestions = $_SESSION['math_game']['total_questions'];
} else {
    $currentQuestion = $_SESSION['math_game']['questions'][$_SESSION['math_game']['current_question']];
    $questionNumber = $_SESSION['math_game']['current_question'] + 1;
    $totalQuestions = $_SESSION['math_game']['total_questions'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Math - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="quiz-container">
        <h2>🔢 Quick Math</h2>

        <?php if ($gameOver): ?>
            <div class="game-over">
                <h3>Game Over!</h3>
                <p>Your Score: <?php echo $finalScore; ?> / <?php echo $totalQuestions; ?></p>
                <form method="POST" action="">
                    <input type="hidden" name="reset" value="1">
                    <button type="submit">🔄 Play Again</button>
                </form>
                <a href="games.php" class="btn btn-secondary" style="margin-top:10px;">← Back to Games</a>
            </div>
        <?php else: ?>
            <div class="math-game">

                <!-- Progress dots -->
                <div class="math-progress">
                    <?php for ($d = 0; $d < $totalQuestions; $d++): ?>
                        <div class="math-progress-dot <?php
                            if ($d < $_SESSION['math_game']['current_question']) echo 'done';
                            elseif ($d === $_SESSION['math_game']['current_question']) echo 'active';
                        ?>"></div>
                    <?php endfor; ?>
                </div>

                <?php if (isset($isCorrect)): ?>
                    <div class="feedback <?php echo $isCorrect ? 'correct' : 'incorrect'; ?>">
                        <?php echo $isCorrect ? '✓ Correct!' : '✗ Wrong answer'; ?>
                    </div>
                <?php endif; ?>

                <div class="question-box">
                    <h3><?php echo htmlspecialchars($currentQuestion['question']); ?></h3>
                </div>

                <form method="POST" action="">
                    <input type="number" name="answer" required autofocus
                           placeholder="Your answer…"
                           style="font-size:1.3rem; text-align:center;">
                    <button type="submit">Submit →</button>
                </form>

                <div class="game-actions" style="margin-top:24px;">
                    <a href="exit-game.php?game=math&session=<?php echo $_SESSION['math_session_id'] ?? 0; ?>"
                       onclick="return confirm('Exit? Progress will be lost.');"
                       class="btn btn-secondary">🚪 Exit Game</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>