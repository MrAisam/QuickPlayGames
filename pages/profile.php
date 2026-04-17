<?php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = "⚠️ Please login first.";
    header("Location: ../auth/login.php");
    exit();
}

include '../config/db.php';

$username = $_SESSION['user'];

// Fetch user info
$stmt = $conn->prepare("SELECT username, email, gender, dob FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch best score per game
$stmt = $conn->prepare("SELECT game_type, MAX(score) as best_score, COUNT(*) as times_played FROM scores WHERE username = ? GROUP BY game_type");
$stmt->bind_param("s", $username);
$stmt->execute();
$scoresResult = $stmt->get_result();

$scores = [];
while ($row = $scoresResult->fetch_assoc()) {
    $scores[$row['game_type']] = $row;
}
$stmt->close();

$games = [
    'quiz'       => ['name' => 'Quiz Master',  'icon' => '🧠', 'max' => 5],
    'quick_math' => ['name' => 'Quick Math',   'icon' => '🔢', 'max' => 5],
    'memory'     => ['name' => 'Memory Match', 'icon' => '🃏', 'max' => 20],
    'wordle'     => ['name' => 'Word Guesser', 'icon' => '🔤', 'max' => 6],
];

$dob = new DateTime($user['dob']);
$age = $dob->diff(new DateTime())->y;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="profile-container">
        <div class="profile-header animate__animated animate__fadeInDown">
            <div class="profile-avatar">👤</div>
            <h2><?php echo htmlspecialchars($user['username']); ?></h2>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <div class="profile-info">
            <div class="info-card">
                <span class="info-label">Gender</span>
                <span class="info-value"><?php echo htmlspecialchars($user['gender']); ?></span>
            </div>
            <div class="info-card">
                <span class="info-label">Date of Birth</span>
                <span class="info-value"><?php echo $dob->format('d M Y'); ?></span>
            </div>
            <div class="info-card">
                <span class="info-label">Age</span>
                <span class="info-value"><?php echo $age; ?> years</span>
            </div>
        </div>

        <h3 class="section-title">🎮 Game Statistics</h3>

        <div class="profile-games">
            <?php foreach ($games as $key => $game): ?>
                <div class="profile-game-card">
                    <div class="game-icon"><?php echo $game['icon']; ?></div>
                    <h4><?php echo $game['name']; ?></h4>
                    <?php if (isset($scores[$key])): ?>
                        <p class="best-score">Best: <?php echo $scores[$key]['best_score']; ?> / <?php echo $game['max']; ?></p>
                        <p class="times-played">Played: <?php echo $scores[$key]['times_played']; ?> times</p>
                    <?php else: ?>
                        <p class="not-played">Not played yet</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
<script>
document.addEventListener("DOMContentLoaded",function(){
  const items=document.querySelectorAll(".profile-game-card, .info-card");
  const obs=new IntersectionObserver((entries)=>{
    entries.forEach((e,i)=>{
      if(e.isIntersecting){
        setTimeout(()=>e.target.classList.add("animate__animated","animate__fadeInUp"),i*100);
        obs.unobserve(e.target);
      }
    });
  },{threshold:0.15});
  items.forEach(i=>obs.observe(i));
});
</script>
</body>
</html>