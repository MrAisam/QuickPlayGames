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

// Handle card click BEFORE any output
if (isset($_GET['card'])) {
    $index = (int)$_GET['card'];

    if (!in_array($index, $_SESSION['memory_matched'] ?? []) && $index !== ($_SESSION['memory_first'] ?? null)) {
        
        if (isset($_SESSION['memory_close'])) {
            $_SESSION['memory_first']  = null;
            $_SESSION['memory_second'] = null;
            unset($_SESSION['memory_close']);
        }

        if (!isset($_SESSION['memory_first']) || $_SESSION['memory_first'] === null) {
            $_SESSION['memory_first'] = $index;
        } 
        elseif (!isset($_SESSION['memory_second']) || $_SESSION['memory_second'] === null) {
            $_SESSION['memory_second'] = $index;
            $_SESSION['memory_moves']++;

            $firstWord  = $_SESSION['memory_cards'][$_SESSION['memory_first']];
            $secondWord = $_SESSION['memory_cards'][$index];

            if ($firstWord === $secondWord) {
                $_SESSION['memory_matched'][] = $_SESSION['memory_first'];
                $_SESSION['memory_matched'][] = $index;
                $_SESSION['memory_first']  = null;
                $_SESSION['memory_second'] = null;
            } else {
                $_SESSION['memory_close'] = true;
            }
        }

        // Save score when board is cleared
        if (count($_SESSION['memory_matched']) === count($_SESSION['memory_cards']) && !isset($_SESSION['memory_saved'])) {
            $finalScore = max(0, 20 - $_SESSION['memory_moves']);
            saveScore($conn, $_SESSION['user'], 'memory', $finalScore);
            $_SESSION['memory_saved'] = true;
            
            // END SESSION TRACKING
            endGameSession($conn, $_SESSION['memory_session_id'], true);
        }
    }
    
    header("Location: memory.php");
    exit;
}

// Initialize Game State
if (!isset($_SESSION['memory_cards'])) {
    $words = ["Apple", "Apple", "Ball", "Ball", "Cat", "Cat", "Dog", "Dog", "Egg", "Egg", "Fish", "Fish"];
    shuffle($words);

    $_SESSION['memory_cards']   = $words;
    $_SESSION['memory_matched'] = [];
    $_SESSION['memory_first']   = null;
    $_SESSION['memory_second']  = null;
    $_SESSION['memory_moves']   = 0;
    
    // START SESSION TRACKING
    $_SESSION['memory_session_id'] = startGameSession($conn, $_SESSION['user'], 'memory');
}

// Handle Reset
if (isset($_GET['reset'])) {
    // END SESSION TRACKING
    if (isset($_SESSION['memory_session_id'])) {
        $isComplete = (count($_SESSION['memory_matched']) === count($_SESSION['memory_cards']));
        endGameSession($conn, $_SESSION['memory_session_id'], $isComplete);
    }
    
    unset($_SESSION['memory_cards'], $_SESSION['memory_matched'], $_SESSION['memory_first'], $_SESSION['memory_second'], $_SESSION['memory_moves'], $_SESSION['memory_close'], $_SESSION['memory_saved'], $_SESSION['memory_session_id']);
    header("Location: memory.php");
    exit();
}

$cards = $_SESSION['memory_cards'];
$isGameOver = count($_SESSION['memory_matched']) === count($cards);
$displayScore = max(0, 20 - $_SESSION['memory_moves']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Match - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="quiz-container">
        <h2>🧠 Memory Match</h2>

        <div class="stats">
            <strong>Score:</strong> <?php echo $displayScore; ?> | 
            <strong>Moves:</strong> <?php echo $_SESSION['memory_moves']; ?>
        </div>

        <?php if ($isGameOver): ?>
            <div class="win-message">🎉 Congratulations! Final Score: <?php echo $displayScore; ?> / 20</div>
        <?php endif; ?>

        <div class="memory-board">
            <?php foreach($cards as $i => $word): ?>
                <?php
                    $isMatched = in_array($i, $_SESSION['memory_matched']);
                    $isRevealed = ($_SESSION['memory_first'] === $i || $_SESSION['memory_second'] === $i);
                    $class = "memory-card";
                    if ($isMatched) $class .= " matched";
                    elseif ($isRevealed) $class .= " revealed";
                    else $class .= " hidden";
                ?>
                <?php if ($isMatched): ?>
                    <div class="<?php echo $class; ?>"><?php echo $word; ?></div>
                <?php else: ?>
                    <a href="memory.php?card=<?php echo $i; ?>" class="<?php echo $class; ?>">
                        <?php echo $isRevealed ? $word : "?"; ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div class="game-actions">
            <a href="memory.php?reset=1" class="btn btn-primary">🔄 Restart Game</a>
            <?php if (!$isGameOver): ?>
                <a href="exit-game.php?game=memory&session=<?php echo $_SESSION['memory_session_id'] ?? 0; ?>" 
                   onclick="return confirm('Are you sure you want to exit? Your progress will be lost.');" 
                   class="btn btn-secondary">🚪 Exit Game</a>
            <?php endif; ?>
            <a href="games.php" class="btn btn-secondary">← Back to Games</a>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
    <script>
    // Prevent page shake: lock scroll position across page reloads
    (function() {
        var savedY = sessionStorage.getItem('memory_scrollY');
        if (savedY !== null) {
            // Instantly restore position without animation
            document.documentElement.style.scrollBehavior = 'auto';
            window.scrollTo(0, parseInt(savedY, 10));
            document.documentElement.style.scrollBehavior = '';
        }
    })();
    // Save position before any card link is clicked
    document.querySelectorAll('.memory-card, a.memory-card').forEach(function(el) {
        el.addEventListener('click', function() {
            sessionStorage.setItem('memory_scrollY', window.scrollY);
        });
    });
    // Clear on reset/exit
    document.querySelectorAll('a[href*="reset"], a[href*="exit"]').forEach(function(el) {
        el.addEventListener('click', function() {
            sessionStorage.removeItem('memory_scrollY');
        });
    });
    </script>
</body>
</html>