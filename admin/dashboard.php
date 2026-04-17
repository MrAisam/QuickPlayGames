<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/db.php';

// Get statistics
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$totalQuestions = $conn->query("SELECT COUNT(*) as count FROM questions")->fetch_assoc()['count'];
$totalScores = $conn->query("SELECT COUNT(*) as count FROM scores")->fetch_assoc()['count'];
$totalFeedback = $conn->query("SELECT COUNT(*) as count FROM feedback")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>(function(){var s=localStorage.getItem("qp_theme");if(s==="dark")document.documentElement.setAttribute("data-theme","dark");})()</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - QuickPlay</title>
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
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="users.php">Users</a>
            <a href="questions.php">Questions</a>
            <a href="sessions.php">Sessions</a>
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
        <h2>Dashboard Overview</h2>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3><?php echo $totalUsers; ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">❓</div>
                <div class="stat-info">
                    <h3><?php echo $totalQuestions; ?></h3>
                    <p>Quiz Questions</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-info">
                    <h3><?php echo $totalScores; ?></h3>
                    <p>Game Scores</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">💬</div>
                <div class="stat-info">
                    <h3><?php echo $totalFeedback; ?></h3>
                    <p>Feedback Received</p>
                </div>
            </div>
        </div>

        <h3>Management Options</h3>

        <div class="admin-cards">
            <div class="admin-card">
                <div class="card-icon">❓</div>
                <h4>Manage Questions</h4>
                <p>Add, edit, or remove quiz questions</p>
                <a href="questions.php" class="card-btn">Manage</a>
            </div>

            <div class="admin-card">
                <div class="card-icon">👥</div>
                <h4>Manage Users</h4>
                <p>View and manage user accounts</p>
                <a href="users.php" class="card-btn">Manage</a>
            </div>

            <div class="admin-card">
             <div class="card-icon">📊</div>
                 <h4>Game Sessions</h4>
                 <p>Monitor active and completed game sessions</p>
                  <a href="sessions.php" class="card-btn">View Sessions</a>
            </div>

            <div class="admin-card">
                <div class="card-icon">💬</div>
                <h4>View Feedback</h4>
                <p>Read user feedback and suggestions</p>
                <a href="feedback.php" class="card-btn">Manage</a>
            </div>

            <div class="admin-card">
                <div class="card-icon">🔑</div>
                <h4>Login History</h4>
                <p>Track user login activity and patterns</p>
                <a href="login-history.php" class="card-btn">View History</a>
            </div>
            
            <div class="admin-card">
                <div class="card-icon">📊</div>
                <h4>Analytics</h4>
                <p>View detailed statistics and reports</p>
                <a href="analytics.php" class="card-btn">View Stats</a>
            </div>

            <div class="admin-card home">
                <div class="card-icon">🏠</div>
                <h4>Return to Site</h4>
                <p>Go back to the main website</p>
                <a href="../pages/index.php" class="card-btn">Go Home</a>
            </div>
        </div>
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