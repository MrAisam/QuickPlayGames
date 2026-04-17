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

$wordList = ["APPLE", "BEACH", "CRANE", "DELTA", "EAGLE", "FROST", "GLOBE", "HOUSE", "INBOX", "JOKER", "KNIFE", "LEMON", "MUSIC", "NORTH", "OCEAN", "PIANO", "QUEEN", "ROBOT", "STONE", "TRACK"];

// Handle guess submission BEFORE any output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['word'])) {
    $guess = strtoupper(trim($_POST['word']));
    $secret = $_SESSION['wordle_secret'];
    
    if (strlen($guess) == 5) {
        $secretArray = str_split($secret);
        $guessArray  = str_split($guess);
        $result = array_fill(0, 5, 'absent');

        for ($i = 0; $i < 5; $i++) {
            if ($guessArray[$i] === $secretArray[$i]) {
                $result[$i] = 'correct';
                $secretArray[$i] = null;
                $guessArray[$i]  = null;
            }
        }

        for ($i = 0; $i < 5; $i++) {
            if ($guessArray[$i] !== null) {
                $index = array_search($guessArray[$i], $secretArray);
                if ($index !== false) {
                    $result[$i] = 'present';
                    $secretArray[$index] = null;
                }
            }
        }

        $_SESSION['wordle_attempts'][] = ["word" => $guess, "result" => $result];
        $_SESSION['wordle_step']++;
    }
    
    header("Location: word-guesser.php");
    exit;
}

// Initialize Game
if (!isset($_SESSION['wordle_secret'])) {
    $_SESSION['wordle_secret']  = strtoupper($wordList[array_rand($wordList)]);
    $_SESSION['wordle_attempts'] = [];
    $_SESSION['wordle_step']    = 0;
    $_SESSION['wordle_saved']   = false;
    
    // START SESSION TRACKING
    $_SESSION['wordle_session_id'] = startGameSession($conn, $_SESSION['user'], 'wordle');
}

// Handle Reset
if (isset($_GET['reset'])) {
    // END SESSION TRACKING
    if (isset($_SESSION['wordle_session_id'])) {
        $isComplete = ($_SESSION['wordle_saved'] == true);
        endGameSession($conn, $_SESSION['wordle_session_id'], $isComplete);
    }
    
    unset($_SESSION['wordle_secret'], $_SESSION['wordle_attempts'], $_SESSION['wordle_step'], $_SESSION['wordle_saved'], $_SESSION['wordle_session_id']);
    header("Location: word-guesser.php");
    exit();
}

$attempts = $_SESSION['wordle_attempts'];
$step     = $_SESSION['wordle_step'];
$secret   = $_SESSION['wordle_secret'];

$won = false;
if ($step > 0) {
    $last = end($attempts);
    if (!in_array('absent', $last['result']) && !in_array('present', $last['result'])) {
        $won = true;
    }
}
$lost = (!$won && $step >= 6);

// Save score on win or loss
if (($won || $lost) && !$_SESSION['wordle_saved']) {
    $wordleScore = $won ? (7 - $step) : 0;
    saveScore($conn, $_SESSION['user'], 'wordle', $wordleScore);
    $_SESSION['wordle_saved'] = true;
    
    // END SESSION TRACKING
    endGameSession($conn, $_SESSION['wordle_session_id'], true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Guesser - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="quiz-container">
        <h2>🔤 Word Guesser</h2>
        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:18px;">Guess the 5-letter word in 6 attempts</p>

        <?php if($won): ?>
            <div class="wordle-status win">
                🎉 Brilliant! You got it in <?php echo $step; ?> attempt<?php echo $step==1?'':'s'; ?><br>
                <span style="font-size:0.9rem;font-weight:600;opacity:0.9;">Score: <?php echo (7 - $step); ?> / 6</span>
            </div>
        <?php elseif($lost): ?>
            <div class="wordle-status loss">
                😔 Out of attempts — The word was <strong><?php echo $secret; ?></strong><br>
                <span style="font-size:0.9rem;opacity:0.9;">Score: 0 / 6</span>
            </div>
        <?php else: ?>
            <div style="display:flex;align-items:center;justify-content:center;gap:6px;margin-bottom:14px;">
                <?php for($a=0;$a<6;$a++): ?>
                    <div style="width:9px;height:9px;border-radius:50%;background:<?php
                        if($a < $step) echo 'var(--clr-primary)';
                        elseif($a === $step) echo 'var(--clr-gold)';
                        else echo 'var(--border-color)';
                    ?>;"></div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

        <div class="wordle-board">
            <?php for($i=0; $i<6; $i++):
                $guess  = $attempts[$i]['word'] ?? "";
                $result = $attempts[$i]['result'] ?? [];
            ?>
                <div class="wordle-row">
                    <?php for($j=0; $j<5; $j++):
                        $letter = $guess[$j] ?? "";
                        $class  = $result[$j] ?? "empty";
                    ?>
                        <div class="wordle-cell <?php echo $class; ?>"><?php echo $letter; ?></div>
                    <?php endfor; ?>
                </div>
            <?php endfor; ?>
        </div>

        <!-- Colour legend -->
        <div style="display:flex;gap:12px;justify-content:center;margin:14px 0 6px;flex-wrap:wrap;">
            <span style="font-size:0.8rem;color:var(--text-muted);"><span style="display:inline-block;width:12px;height:12px;background:#2d6a4f;border-radius:3px;vertical-align:middle;margin-right:4px;"></span>Correct</span>
            <span style="font-size:0.8rem;color:var(--text-muted);"><span style="display:inline-block;width:12px;height:12px;background:#c9b458;border-radius:3px;vertical-align:middle;margin-right:4px;"></span>Wrong position</span>
            <span style="font-size:0.8rem;color:var(--text-muted);"><span style="display:inline-block;width:12px;height:12px;background:#787c7e;border-radius:3px;vertical-align:middle;margin-right:4px;"></span>Absent</span>
        </div>

        <?php if(!$won && !$lost): ?>
            <form method="POST" action="" class="wordle-form">
                <input type="text" name="word" maxlength="5" minlength="5" required
                       placeholder="A P P L E" autofocus>
                <button type="submit">Submit Guess</button>
            </form>
            <div class="game-actions" style="margin-top:16px;">
                <a href="exit-game.php?game=wordle&session=<?php echo $_SESSION['wordle_session_id'] ?? 0; ?>"
                   onclick="return confirm('Exit? Progress will be lost.');"
                   class="btn btn-secondary">🚪 Exit Game</a>
            </div>
        <?php else: ?>
            <div class="game-actions" style="margin-top:20px;">
                <a href="word-guesser.php?reset=1" class="btn btn-primary">🔄 Play Again</a>
                <a href="games.php" class="btn btn-secondary">← Back to Games</a>
            </div>
        <?php endif; ?>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>