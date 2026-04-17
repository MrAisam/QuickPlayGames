<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="games-container">
        <h2 class="animate__animated animate__fadeInDown">🎮 Select Your Game</h2>
        <p class="animate__animated animate__fadeIn">Choose from our exciting collection of games!</p>
        
        <div class="games-grid">
            <div class="game-card">
                <div class="game-icon">🧠</div>
                <h3>Quiz Game</h3>
                <p>Test your knowledge with challenging questions across various topics!</p>
                <a href="quiz.php"><button type="button">Play Quiz</button></a>
            </div>

            <div class="game-card">
                <div class="game-icon">🃏</div>
                <h3>Memory Match</h3>
                <p>Challenge your memory by matching pairs of cards!</p>
                <a href="memory.php"><button type="button">Play Memory</button></a>
            </div>

            <div class="game-card">
                <div class="game-icon">🔢</div>
                <h3>Quick Math Challenge</h3>
                <p>Perform fast calculations and answer the basic math questions!</p>
                <a href="quick-math.php"><button type="button">Play Math</button></a>
            </div>

            <div class="game-card">
                <div class="game-icon">📝</div>
                <h3>Word Master</h3>
                <p>Find words, make words, and expand your vocabulary!</p>
                <a href="word-guesser.php"><button type="button">Play Words</button></a>
            </div>
        </div>

        <p class="note animate__animated animate__fadeInUp">✨ More games coming soon! Stay tuned for updates!</p>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
