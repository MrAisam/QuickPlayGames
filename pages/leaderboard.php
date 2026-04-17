<?php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = "⚠️ Please login first.";
    header("Location: ../auth/login.php");
    exit();
}

include '../config/db.php';

$games = [
    'quiz'       => ['name' => 'Quiz',       'icon' => '🧠', 'max' => 5],
    'quick_math' => ['name' => 'Quick Math',  'icon' => '🔢', 'max' => 5],
    'memory'     => ['name' => 'Memory Match','icon' => '🃏', 'max' => 20],
    'wordle'     => ['name' => 'Word Guesser','icon' => '🔤', 'max' => 6],
];

$leaderboards = [];
foreach ($games as $key => $game) {
    $stmt = $conn->prepare("SELECT username, MAX(score) as best_score FROM scores WHERE game_type = ? GROUP BY username ORDER BY best_score DESC LIMIT 10");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $leaderboards[$key] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="leaderboard-container">
        <h2 class="animate__animated animate__fadeInDown">🏆 Leaderboard</h2>
        <p class="leaderboard-sub animate__animated animate__fadeIn">Top 10 players per game</p>

        <div class="leaderboard-grid">
            <?php foreach ($games as $key => $game): ?>
                <div class="leaderboard-card lb-item">
                    <div class="leaderboard-header">
                        <span><?php echo $game['icon']; ?></span>
                        <h3><?php echo $game['name']; ?></h3>
                        <small>Max Score: <?php echo $game['max']; ?></small>
                    </div>

                    <?php if (empty($leaderboards[$key])): ?>
                        <p class="no-scores">No scores yet!</p>
                    <?php else: ?>
                        <table class="leaderboard-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Player</th>
                                    <th>Best Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($leaderboards[$key] as $rank => $entry): ?>
                                    <tr class="<?php echo $entry['username'] === $_SESSION['user'] ? 'current-user' : ''; ?>">
                                        <td>
                                            <?php if ($rank === 0) echo '🥇';
                                            elseif ($rank === 1) echo '🥈';
                                            elseif ($rank === 2) echo '🥉';
                                            else echo ($rank + 1); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($entry['username']); ?></td>
                                        <td><?php echo $entry['best_score']; ?> / <?php echo $game['max']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const cards = document.querySelectorAll(".lb-item");
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add("animate__animated", "animate__fadeInUp");
                    }, index * 120);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        cards.forEach(card => observer.observe(card));
    });
    </script>
</body>
</html>
