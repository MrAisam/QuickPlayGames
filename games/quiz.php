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

// Handle difficulty selection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['difficulty'])) {
    $difficulty = $_POST['difficulty'];
    
    // Fetch questions based on difficulty
    $sql = "SELECT * FROM questions WHERE difficulty='$difficulty' ORDER BY RAND() LIMIT 5";
    $result = $conn->query($sql);
    
    if ($result->num_rows < 5) {
        $_SESSION['error_message'] = "Not enough $difficulty questions available. Please select another difficulty.";
        header("Location: quiz.php");
        exit();
    }
    
    $_SESSION['quiz_questions'] = [];
    while ($row = $result->fetch_assoc()) {
        $_SESSION['quiz_questions'][] = $row;
    }
    $_SESSION['quiz_current'] = 0;
    $_SESSION['quiz_answers'] = [];
    $_SESSION['quiz_score'] = 0;
    $_SESSION['quiz_saved'] = false;
    $_SESSION['quiz_difficulty'] = $difficulty;
    
    // START SESSION TRACKING
    $_SESSION['quiz_session_id'] = startGameSession($conn, $_SESSION['user'], 'quiz');
    
    header("Location: quiz.php");
    exit();
}

// Handle answer submission BEFORE any output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $current = $_SESSION['quiz_current'];
    $question = $_SESSION['quiz_questions'][$current];
    $userAnswer = $_POST['answer'];
    
    $isCorrect = ($userAnswer === $question['correct_answer']);
    if ($isCorrect) $_SESSION['quiz_score']++;
    
    $_SESSION['quiz_answers'][] = [
        'question' => $question['question'],
        'user_answer' => $userAnswer,
        'correct_answer' => $question['correct_answer'],
        'is_correct' => $isCorrect
    ];
    
    $_SESSION['quiz_current']++;

    // Save score when last question answered
    if ($_SESSION['quiz_current'] >= count($_SESSION['quiz_questions']) && !$_SESSION['quiz_saved']) {
        saveScore($conn, $_SESSION['user'], 'quiz', $_SESSION['quiz_score']);
        $_SESSION['quiz_saved'] = true;
        
        // END SESSION TRACKING
        endGameSession($conn, $_SESSION['quiz_session_id'], true);
    }
    
    header("Location: quiz.php");
    exit;
}

// Handle reset
if (isset($_GET['reset'])) {
    // END SESSION TRACKING
    if (isset($_SESSION['quiz_session_id'])) {
        $isComplete = ($_SESSION['quiz_current'] >= count($_SESSION['quiz_questions']));
        endGameSession($conn, $_SESSION['quiz_session_id'], $isComplete);
    }
    
    unset($_SESSION['quiz_questions'], $_SESSION['quiz_current'], $_SESSION['quiz_answers'], $_SESSION['quiz_score'], $_SESSION['quiz_saved'], $_SESSION['quiz_session_id'], $_SESSION['quiz_difficulty']);
    header("Location: quiz.php");
    exit();
}

$difficulty = $_SESSION['quiz_difficulty'] ?? null;
$hasStarted = isset($_SESSION['quiz_questions']);
$current = $_SESSION['quiz_current'] ?? 0;
$total = isset($_SESSION['quiz_questions']) ? count($_SESSION['quiz_questions']) : 0;
$isGameOver = $hasStarted && ($current >= $total);

if ($hasStarted && !$isGameOver) {
    $question = $_SESSION['quiz_questions'][$current];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz Master - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <?php if (!$hasStarted): ?>
        <!-- Difficulty Selection Screen -->
        <main style="max-width: 1200px; margin: 50px auto; padding: 20px;">
            <h2 style="text-align: center; color: #007BFF; font-size: 2rem; margin-bottom: 10px;">🧠 Quiz Master</h2>
            
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="quiz-error">
                    <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                </div>
            <?php endif; ?>

            <div class="difficulty-selection">
                <h3>Select Your Difficulty</h3>
                <p>Choose a challenge level to begin</p>
                
                <div class="difficulty-cards">
                    <form method="POST" action="" style="display: contents;">
                        <button type="submit" name="difficulty" value="easy" class="difficulty-card easy">
                            <div class="difficulty-icon">😊</div>
                            <h4>Easy</h4>
                            <p>Perfect for beginners</p>
                            <span class="difficulty-badge">5 Questions</span>
                        </button>
                    </form>

                    <form method="POST" action="" style="display: contents;">
                        <button type="submit" name="difficulty" value="medium" class="difficulty-card medium">
                            <div class="difficulty-icon">🤔</div>
                            <h4>Medium</h4>
                            <p>A balanced challenge</p>
                            <span class="difficulty-badge">5 Questions</span>
                        </button>
                    </form>

                    <form method="POST" action="" style="display: contents;">
                        <button type="submit" name="difficulty" value="hard" class="difficulty-card hard">
                            <div class="difficulty-icon">😰</div>
                            <h4>Hard</h4>
                            <p>For quiz masters</p>
                            <span class="difficulty-badge">5 Questions</span>
                        </button>
                    </form>
                </div>
            </div>
        </main>

    <?php elseif ($isGameOver): ?>
        <!-- Game Over Screen -->
        <main class="quiz-container">
            <h2>🧠 Quiz Master</h2>
            <div class="quiz-result <?php echo $difficulty; ?>">
                <h3>Quiz Complete!</h3>
                <p class="quiz-score">Your Score: <?php echo $_SESSION['quiz_score']; ?> / <?php echo $total; ?></p>
                <p class="difficulty-display">Difficulty: <span class="difficulty-badge <?php echo $difficulty; ?>"><?php echo ucfirst($difficulty); ?></span></p>
                
                <div class="quiz-review">
                    <h4>Review Your Answers:</h4>
                    <?php foreach ($_SESSION['quiz_answers'] as $i => $ans): ?>
                        <div class="review-item <?php echo $ans['is_correct'] ? 'correct' : 'incorrect'; ?>">
                            <p><strong>Q<?php echo ($i+1); ?>:</strong> <?php echo htmlspecialchars($ans['question']); ?></p>
                            <p><strong>Your Answer:</strong> <?php echo htmlspecialchars($ans['user_answer']); ?></p>
                            <?php if (!$ans['is_correct']): ?>
                                <p><strong>Correct Answer:</strong> <?php echo htmlspecialchars($ans['correct_answer']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="game-actions">
                    <a href="quiz.php?reset=1" class="btn btn-primary">🔄 Play Again</a>
                    <a href="games.php" class="btn btn-secondary">← Back to Games</a>
                </div>
            </div>
        </main>

    <?php else: ?>
        <!-- Quiz Playing Screen -->
        <main class="quiz-container">
            <h2>🧠 Quiz Master</h2>
            
            <div class="quiz-difficulty-indicator <?php echo $difficulty; ?>">
                Playing: <strong><?php echo ucfirst($difficulty); ?></strong> Mode
            </div>

            <div class="quiz-progress">
                <p>Question <?php echo ($current + 1); ?> of <?php echo $total; ?></p>
                <div class="progress-bar <?php echo $difficulty; ?>">
                    <div class="progress-fill" style="width: <?php echo (($current / $total) * 100); ?>%"></div>
                </div>
            </div>

            <div class="quiz-question-card <?php echo $difficulty; ?>">
                <h3><?php echo htmlspecialchars($question['question']); ?></h3>
                <form method="POST" action="">
                    <div class="quiz-options">
                        <?php foreach (['option1', 'option2', 'option3', 'option4'] as $opt): ?>
                            <?php if (!empty($question[$opt])): ?>
                                <label class="quiz-option">
                                    <input type="radio" name="answer" value="<?php echo htmlspecialchars($question[$opt]); ?>" required>
                                    <span><?php echo htmlspecialchars($question[$opt]); ?></span>
                                </label>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="quiz-submit <?php echo $difficulty; ?>">Submit Answer</button>
                </form>
            </div>

            <div class="game-actions" style="margin-top: 20px;">
                <a href="exit-game.php?game=quiz&session=<?php echo $_SESSION['quiz_session_id'] ?? 0; ?>" 
                   onclick="return confirm('Are you sure you want to exit? Your progress will be lost.');" 
                   class="btn btn-secondary">🚪 Exit Game</a>
            </div>
        </main>
    <?php endif; ?>

    <?php include '../includes/footer.php'; ?>
    <script>
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    window.scrollTo(0, document.body.scrollHeight * 0.15);
    </script>
</body>
</html>