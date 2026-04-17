<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

// Get game statistics
$games = ['quiz', 'quick_math', 'memory', 'wordle'];
$gameStats = [];
$gameLabels = [];
$totalPlaysData = [];
$avgScoreData = [];
$highScoreData = [];

$gameNames = [
    'quiz' => 'Quiz Master',
    'quick_math' => 'Quick Math',
    'memory' => 'Memory Match',
    'wordle' => 'Word Guesser'
];

foreach ($games as $game) {
    $result = $conn->query("SELECT COUNT(*) as plays, AVG(score) as avg_score, MAX(score) as high_score FROM scores WHERE game_type='$game'");
    $stats = $result->fetch_assoc();
    $gameStats[$game] = $stats;
    
    $gameLabels[] = $gameNames[$game];
    $totalPlaysData[] = $stats['plays'];
    $avgScoreData[] = round($stats['avg_score'], 1);
    $highScoreData[] = $stats['high_score'];
}

// Get top players overall
$topPlayers = $conn->query("SELECT username, SUM(score) as total_score, COUNT(*) as games_played FROM scores GROUP BY username ORDER BY total_score DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

// Recent activity
$recentScores = $conn->query("SELECT username, game_type, score, played_at FROM scores ORDER BY played_at DESC LIMIT 15")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>(function(){var s=localStorage.getItem("qp_theme");if(s==="dark")document.documentElement.setAttribute("data-theme","dark");})()</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
        <header class="admin-header">
        <div class="admin-header-left">
            <div class="admin-logo-icon">🎮</div>
            <div class="admin-logo">QuickPlay <span>Admin Panel</span></div>
        </div>
        <nav class="admin-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="users.php">Users</a>
            <a href="questions.php">Questions</a>
            <a href="sessions.php">Sessions</a>
            <a href="feedback.php">Feedback</a>
            <a href="analytics.php" class="active">Analytics</a>
            <a href="../pages/index.php">← Site</a>
        </nav>
        <div class="admin-user">
            <div class="admin-user-badge">
                <div class="admin-user-avatar">👤</div>
                <span class="admin-user-name"><?php echo htmlspecialchars($_SESSION['user']); ?></span>
            </div>
            <button class="admin-theme-btn" id="adminThemeBtn" title="Toggle theme">🌙</button>
            <a href="../auth/logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="admin-container">
        <h2>Analytics & Statistics</h2>

        <h3>Game Performance Charts</h3>
        <div class="chart-grid">
            <div class="chart-card">
                <h4>Total Plays by Game</h4>
                <canvas id="playsChart"></canvas>
            </div>
            <div class="chart-card">
                <h4>Average Scores</h4>
                <canvas id="avgScoreChart"></canvas>
            </div>
        </div>

        <div class="chart-card" style="margin-top: 20px;">
            <h4>Game Statistics Comparison</h4>
            <canvas id="comparisonChart"></canvas>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 30px;">
            <div>
                <h3>Top 10 Players (Total Score)</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Username</th>
                                <th>Total Score</th>
                                <th>Games Played</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topPlayers as $i => $p): ?>
                            <tr>
                                <td>
                                    <?php 
                                    if ($i === 0) echo '🥇';
                                    elseif ($i === 1) echo '🥈';
                                    elseif ($i === 2) echo '🥉';
                                    else echo $i + 1;
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($p['username']); ?></td>
                                <td><strong><?php echo $p['total_score']; ?></strong></td>
                                <td><?php echo $p['games_played']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h3>Recent Activity</h3>
                <div class="activity-list">
                    <?php foreach ($recentScores as $s): ?>
                    <div class="activity-item">
                        <strong><?php echo htmlspecialchars($s['username']); ?></strong> 
                        played <span style="color: #007BFF;"><?php echo $gameNames[$s['game_type']]; ?></span>
                        <span style="color: #28a745; font-weight: bold;">Score: <?php echo $s['score']; ?></span>
                        <br>
                        <small style="color: #999;"><?php echo date('M d, Y - h:i A', strtotime($s['played_at'])); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
    // Total Plays Chart
    const playsCtx = document.getElementById('playsChart').getContext('2d');
    new Chart(playsCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($gameLabels); ?>,
            datasets: [{
                label: 'Total Plays',
                data: <?php echo json_encode($totalPlaysData); ?>,
                backgroundColor: ['#007BFF', '#28a745', '#ffc107', '#dc3545'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Average Score Chart
    const avgCtx = document.getElementById('avgScoreChart').getContext('2d');
    new Chart(avgCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($gameLabels); ?>,
            datasets: [{
                data: <?php echo json_encode($avgScoreData); ?>,
                backgroundColor: ['#007BFF', '#28a745', '#ffc107', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Comparison Chart
    const compCtx = document.getElementById('comparisonChart').getContext('2d');
    new Chart(compCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($gameLabels); ?>,
            datasets: [
                {
                    label: 'Total Plays',
                    data: <?php echo json_encode($totalPlaysData); ?>,
                    borderColor: '#007BFF',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Average Score',
                    data: <?php echo json_encode($avgScoreData); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
    </script>
<script>
document.addEventListener("DOMContentLoaded",function(){
  var btn=document.getElementById("adminThemeBtn");
  if(!btn)return;
  function upd(){var d=document.documentElement.getAttribute("data-theme")==="dark";btn.textContent=d?"☀️":"🌙";}
  upd();
  btn.addEventListener("click",function(){
    var d=document.documentElement.getAttribute("data-theme")==="dark";
    if(d){document.documentElement.removeAttribute("data-theme");localStorage.setItem("qp_theme","light");}
    else{document.documentElement.setAttribute("data-theme","dark");localStorage.setItem("qp_theme","dark");}
    upd();
  });
  var cards=document.querySelectorAll(".stat-card,.admin-card,.feedback-item,.table-container,.metric-card");
  var obs=new IntersectionObserver(function(entries){
    entries.forEach(function(e,i){
      if(e.isIntersecting){
        setTimeout(function(){e.target.classList.add("animate__animated","animate__fadeInUp");},i*80);
        obs.unobserve(e.target);
      }
    });
  },{threshold:0.1});
  cards.forEach(function(c){obs.observe(c);});
});
</script>
</body>
</html>