<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $username = $_GET['username'];
    
    // Don't allow deleting yourself
    if ($username !== $_SESSION['user']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        $conn->query("DELETE FROM scores WHERE username='$username'");
        header("Location: users.php");
        exit();
    }
}

// Toggle admin status
if (isset($_GET['toggle_admin'])) {
    $id = $_GET['toggle_admin'];
    $username = $_GET['username'];
    
    // Don't allow removing your own admin
    if ($username !== $_SESSION['user']) {
        $conn->query("UPDATE users SET is_admin = 1 - is_admin WHERE id=$id");
        header("Location: users.php");
        exit();
    }
}

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>(function(){var s=localStorage.getItem("qp_theme");if(s==="dark")document.documentElement.setAttribute("data-theme","dark");})()</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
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
            <a href="users.php" class="active">Users</a>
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
        <h2>Manage Users</h2>
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
            <p style="color:var(--text-muted);margin:0;">Total registered users: <strong style="color:var(--clr-primary);"><?php echo count($users); ?></strong></p>
            <div style="position:relative;display:flex;align-items:center;">
                <span style="position:absolute;left:12px;font-size:0.95rem;pointer-events:none;">🔍</span>
                <input type="text" id="userSearch" placeholder="Search users…"
                    style="padding:9px 14px 9px 36px;border:2px solid var(--border-color);border-radius:var(--radius-md);
                    background:var(--bg-input);color:var(--text-primary);font-size:0.92rem;width:240px;
                    transition:border-color 0.2s;outline:none;"
                    onfocus="this.style.borderColor='var(--border-focus)'"
                    onblur="this.style.borderColor='var(--border-color)'"
                >
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Registered</th>
                        <th>Admin</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?php echo $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><?php echo htmlspecialchars($u['gender']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($u['dob'])); ?></td>
                        <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <?php if ($u['is_admin'] == 1): ?>
                                <span style="color: #28a745; font-weight: bold;">✓ Admin</span>
                            <?php else: ?>
                                <span style="color: #999;">User</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['username'] === $_SESSION['user']): ?>
                                <span style="color: #999; font-size: 0.9rem;">You</span>
                            <?php else: ?>
                                <a href="users.php?toggle_admin=<?php echo $u['id']; ?>&username=<?php echo urlencode($u['username']); ?>" 
                                   style="color: #007BFF; text-decoration: none; margin-right: 10px;"
                                   onclick="return confirm('Toggle admin status for <?php echo htmlspecialchars($u['username']); ?>?')">
                                    <?php echo $u['is_admin'] == 1 ? 'Remove Admin' : 'Make Admin'; ?>
                                </a>
                                <a href="users.php?delete=<?php echo $u['id']; ?>&username=<?php echo urlencode($u['username']); ?>" 
                                   class="delete-link"
                                   onclick="return confirm('Delete user <?php echo htmlspecialchars($u['username']); ?>? This will also delete their scores.')">
                                    Delete
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('userSearch');
    if (!searchInput) return;
    searchInput.addEventListener('input', function() {
        var q = this.value.toLowerCase().trim();
        var rows = document.querySelectorAll('tbody tr');
        var shown = 0;
        rows.forEach(function(row) {
            var text = row.textContent.toLowerCase();
            var match = !q || text.includes(q);
            row.style.display = match ? '' : 'none';
            if (match) shown++;
        });
        var noRes = document.getElementById('noSearchResults');
        if (q && shown === 0) {
            if (!noRes) {
                noRes = document.createElement('tr');
                noRes.id = 'noSearchResults';
                noRes.innerHTML = '<td colspan="8" style="text-align:center;padding:24px;color:var(--text-muted);font-style:italic;">No users match "' + q + '"</td>';
                document.querySelector('tbody').appendChild(noRes);
            } else {
                noRes.style.display = '';
                noRes.querySelector('td').textContent = 'No users match "' + q + '"';
            }
        } else if (noRes) {
            noRes.style.display = 'none';
        }
    });
});
</script>
</body>
</html>