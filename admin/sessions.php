<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Build query based on filter
$whereClause = "";
if ($filter === 'active') {
    $whereClause = "WHERE ended_at IS NULL";
} elseif ($filter === 'completed') {
    $whereClause = "WHERE ended_at IS NOT NULL AND completed = 1";
} elseif ($filter === 'abandoned') {
    $whereClause = "WHERE ended_at IS NOT NULL AND completed = 0";
}

// Fetch sessions
$result = $conn->query("SELECT * FROM game_sessions $whereClause ORDER BY started_at DESC LIMIT 100");
$sessions = [];
while ($row = $result->fetch_assoc()) {
    $sessions[] = $row;
}

// Get statistics
$totalSessions = $conn->query("SELECT COUNT(*) as count FROM game_sessions")->fetch_assoc()['count'];
$activeSessions = $conn->query("SELECT COUNT(*) as count FROM game_sessions WHERE ended_at IS NULL")->fetch_assoc()['count'];
$completedSessions = $conn->query("SELECT COUNT(*) as count FROM game_sessions WHERE completed = 1")->fetch_assoc()['count'];
$abandonedSessions = $conn->query("SELECT COUNT(*) as count FROM game_sessions WHERE completed = 0 AND ended_at IS NOT NULL")->fetch_assoc()['count'];

// Calculate completion rate
$completionRate = $totalSessions > 0 ? round(($completedSessions / $totalSessions) * 100, 1) : 0;

// Get average play time for completed sessions
$avgTimeResult = $conn->query("SELECT AVG(TIMESTAMPDIFF(SECOND, started_at, ended_at)) as avg_seconds FROM game_sessions WHERE ended_at IS NOT NULL AND completed = 1")->fetch_assoc();
$avgPlayTime = $avgTimeResult['avg_seconds'] ? gmdate("i:s", $avgTimeResult['avg_seconds']) : "N/A";

$gameNames = [
    'quiz' => 'Quiz Master',
    'quick_math' => 'Quick Math',
    'memory' => 'Memory Match',
    'wordle' => 'Word Guesser'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>(function(){var s=localStorage.getItem("qp_theme");if(s==="dark")document.documentElement.setAttribute("data-theme","dark");})()</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Sessions - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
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
            <a href="sessions.php" class="active">Sessions</a>
            <a href="feedback.php">Feedback</a>
            <a href="analytics.php">Analytics</a>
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
        <h2>Game Sessions Monitoring</h2>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <h3><?php echo $totalSessions; ?></h3>
                    <p>Total Sessions</p>
                </div>
            </div>
            
            <div class="stat-card" style="background: #d4edda;">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <h3><?php echo $completedSessions; ?></h3>
                    <p>Completed</p>
                </div>
            </div>
            
            <div class="stat-card" style="background: #fff3cd;">
                <div class="stat-icon">🎮</div>
                <div class="stat-info">
                    <h3><?php echo $activeSessions; ?></h3>
                    <p>Active Now</p>
                </div>
            </div>
            
            <div class="stat-card" style="background: #f8d7da;">
                <div class="stat-icon">❌</div>
                <div class="stat-info">
                    <h3><?php echo $abandonedSessions; ?></h3>
                    <p>Abandoned</p>
                </div>
            </div>
        </div>

        <div class="session-metrics">
            <div class="metric-card">
                <strong>Completion Rate:</strong>
                <span class="metric-value"><?php echo $completionRate; ?>%</span>
            </div>
            <div class="metric-card">
                <strong>Avg Play Time:</strong>
                <span class="metric-value"><?php echo $avgPlayTime; ?> min</span>
            </div>
        </div>

        <div class="filter-tabs">
            <a href="sessions.php?filter=all" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">All Sessions</a>
            <a href="sessions.php?filter=active" class="filter-tab <?php echo $filter === 'active' ? 'active' : ''; ?>">Active</a>
            <a href="sessions.php?filter=completed" class="filter-tab <?php echo $filter === 'completed' ? 'active' : ''; ?>">Completed</a>
            <a href="sessions.php?filter=abandoned" class="filter-tab <?php echo $filter === 'abandoned' ? 'active' : ''; ?>">Abandoned</a>
        </div>

        <?php if (empty($sessions)): ?>
            <div class="form-box" style="text-align: center;">
                <p style="color: #999; font-size: 1.1rem;">No sessions found.</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Game</th>
                            <th>Started</th>
                            <th>Ended</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><?php echo htmlspecialchars($s['username']); ?></td>
                            <td><?php echo $gameNames[$s['game_type']]; ?></td>
                            <td><?php echo date('M d, h:i A', strtotime($s['started_at'])); ?></td>
                            <td>
                                <?php 
                                if ($s['ended_at']) {
                                    echo date('M d, h:i A', strtotime($s['ended_at']));
                                } else {
                                    echo '<span style="color: #ffc107; font-weight: bold;">⏱ In Progress</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php 
                                if ($s['ended_at']) {
                                    $start = new DateTime($s['started_at']);
                                    $end = new DateTime($s['ended_at']);
                                    $diff = $start->diff($end);
                                    echo $diff->format('%i:%s');
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if (!$s['ended_at']): ?>
                                    <span class="status-badge active">🎮 Active</span>
                                <?php elseif ($s['completed']): ?>
                                    <span class="status-badge completed">✅ Completed</span>
                                <?php else: ?>
                                    <span class="status-badge abandoned">❌ Abandoned</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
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