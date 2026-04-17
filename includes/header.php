<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<script>
(function() {
  const stored = localStorage.getItem('qp_theme');
  if (stored === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
})();
</script>
<header class="animate__animated animate__fadeInDown">
    <div class="logo">QuickPlay</div>
    <nav>
        <div class="nav-center">
            <a href="../pages/index.php">Home</a>
            <a href="../games/games.php">Games</a>
            <a href="../pages/leaderboard.php">Leaderboard</a>
            <a href="../pages/about.php">About</a>
            <a href="../pages/contact.php">Contact</a>
        </div>
        <div class="nav-right">
            <?php if (isset($_SESSION['user'])): ?>
                <a href="../pages/profile.php" class="welcome">👤 <?= htmlspecialchars($_SESSION['user']); ?></a>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <a href="../admin/dashboard.php" style="background: rgba(82,183,136,0.3); color: #fff; padding: 7px 15px; border-radius: 10px; font-weight: 600; border:1px solid rgba(116,198,157,0.4);">⚙️ Admin</a>
                <?php endif; ?>
                <a href="../auth/logout.php" class="logout">Logout</a>
            <?php else: ?>
                <a href="../auth/login.php">Login</a>
                <a href="../auth/register.php">Register</a>
            <?php endif; ?>
            <button class="theme-toggle-btn" id="darkToggleBtn" title="Toggle dark mode" aria-label="Toggle dark mode">
                <span class="theme-icon">🌙</span>
            </button>
        </div>
    </nav>
</header>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const btn = document.getElementById('darkToggleBtn');
  if (!btn) return;
  function updateIcon() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    btn.querySelector('.theme-icon').textContent = isDark ? '☀️' : '🌙';
  }
  updateIcon();
  btn.addEventListener('click', function() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    if (isDark) {
      document.documentElement.removeAttribute('data-theme');
      localStorage.setItem('qp_theme', 'light');
    } else {
      document.documentElement.setAttribute('data-theme', 'dark');
      localStorage.setItem('qp_theme', 'dark');
    }
    updateIcon();
  });
});
</script>
