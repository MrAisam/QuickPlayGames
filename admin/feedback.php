<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

// Delete feedback
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM feedback WHERE id=$id");
    header("Location: feedback.php");
    exit();
}

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$whereClause = $filter !== 'all' ? "WHERE status='$filter'" : "";

// Fetch feedback
$result = $conn->query("SELECT * FROM feedback $whereClause ORDER BY submitted_at DESC");
$feedback = [];
while ($row = $result->fetch_assoc()) {
    $feedback[] = $row;
}

// Get counts
$totalFeedback = $conn->query("SELECT COUNT(*) as count FROM feedback")->fetch_assoc()['count'];
$pendingCount = $conn->query("SELECT COUNT(*) as count FROM feedback WHERE status='pending'")->fetch_assoc()['count'];
$reviewedCount = $conn->query("SELECT COUNT(*) as count FROM feedback WHERE status='reviewed'")->fetch_assoc()['count'];
$resolvedCount = $conn->query("SELECT COUNT(*) as count FROM feedback WHERE status='resolved'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>(function(){var s=localStorage.getItem("qp_theme");if(s==="dark")document.documentElement.setAttribute("data-theme","dark");})()</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback - Admin</title>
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
            <a href="sessions.php">Sessions</a>
            <a href="feedback.php" class="active">Feedback</a>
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
        <h2>User Feedback</h2>

        <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
            <div class="stat-card">
                <div class="stat-icon">💬</div>
                <div class="stat-info">
                    <h3><?php echo $totalFeedback; ?></h3>
                    <p>Total</p>
                </div>
            </div>
            <div class="stat-card" style="background: #fff3cd;">
                <div class="stat-icon">⏳</div>
                <div class="stat-info">
                    <h3><?php echo $pendingCount; ?></h3>
                    <p>Pending</p>
                </div>
            </div>
            <div class="stat-card" style="background: #d1ecf1;">
                <div class="stat-icon">👁</div>
                <div class="stat-info">
                    <h3><?php echo $reviewedCount; ?></h3>
                    <p>Reviewed</p>
                </div>
            </div>
            <div class="stat-card" style="background: #d4edda;">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <h3><?php echo $resolvedCount; ?></h3>
                    <p>Resolved</p>
                </div>
            </div>
        </div>

        <div class="filter-tabs">
            <a href="feedback.php?filter=all" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">All</a>
            <a href="feedback.php?filter=pending" class="filter-tab <?php echo $filter === 'pending' ? 'active' : ''; ?>">Pending</a>
            <a href="feedback.php?filter=reviewed" class="filter-tab <?php echo $filter === 'reviewed' ? 'active' : ''; ?>">Reviewed</a>
            <a href="feedback.php?filter=resolved" class="filter-tab <?php echo $filter === 'resolved' ? 'active' : ''; ?>">Resolved</a>
        </div>

        <?php if (empty($feedback)): ?>
            <div class="form-box" style="text-align: center;">
                <p style="color: #999; font-size: 1.1rem;">No feedback found.</p>
            </div>
        <?php else: ?>
            <div class="feedback-list">
                <?php foreach ($feedback as $f): ?>
                <div class="feedback-item">
                    <div class="feedback-header">
                        <div>
                            <strong>From:</strong> <?php echo htmlspecialchars($f['username']); ?>
                            <span style="color: #999; margin-left: 15px; font-size: 0.9rem;">
                                📅 <?php echo date('M d, Y - h:i A', strtotime($f['submitted_at'])); ?>
                            </span>
                            <span class="status-badge <?php echo $f['status']; ?>" style="margin-left: 10px;">
                                <?php echo ucfirst($f['status']); ?>
                            </span>
                        </div>
                        <a href="feedback.php?delete=<?php echo $f['id']; ?>" onclick="return confirm('Delete this feedback?')" class="delete-link">Delete</a>
                    </div>
                    <div class="feedback-subject">
                        <strong>Subject:</strong> <?php echo htmlspecialchars($f['subject']); ?>
                    </div>
                    <div class="feedback-message">
                        <?php echo nl2br(htmlspecialchars($f['message'])); ?>
                    </div>

                    <div class="feedback-actions">
    <?php if ($f['status'] !== 'resolved'): ?>
        <button onclick="showReplyForm(<?php echo $f['id']; ?>)" class="status-btn reviewed">📧 Reply</button>
    <?php endif; ?>
    <a href="update-feedback-status.php?id=<?php echo $f['id']; ?>&status=pending" class="status-btn pending">Mark Pending</a>
    <a href="update-feedback-status.php?id=<?php echo $f['id']; ?>&status=reviewed" class="status-btn reviewed">Mark Reviewed</a>
    <a href="update-feedback-status.php?id=<?php echo $f['id']; ?>&status=resolved" class="status-btn resolved">Mark Resolved</a>
</div>
<div id="reply-form-<?php echo $f['id']; ?>" style="display: none; margin-top: 15px;">
    <form method="POST" action="send-feedback-reply.php">
        <input type="hidden" name="feedback_id" value="<?php echo $f['id']; ?>">
        <input type="hidden" name="user_email" value="<?php echo $f['username']; ?>">
        <input type="hidden" name="subject" value="<?php echo htmlspecialchars($f['subject']); ?>">
        <textarea name="reply" rows="4" placeholder="Write your reply..." required style="width: 100%; padding: 10px; border-radius: 6px; border: 2px solid #e1e1e1;"></textarea>
        <button type="submit" style="margin-top: 10px; background: #007BFF;">Send Reply</button>
    </form>
</div>
<?php if ($f['admin_reply']): ?>
    <div style="margin-top: 10px; padding: 10px; background: #e7f3ff; border-left: 4px solid #007BFF; border-radius: 4px;">
        <strong>Admin Reply:</strong><br>
        <?php echo nl2br(htmlspecialchars($f['admin_reply'])); ?>
    </div>
<?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    <script>
function showReplyForm(id) {
    document.getElementById('reply-form-' + id).style.display = 'block';
}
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