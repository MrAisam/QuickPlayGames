// QuickPlay Dark Mode Toggle
(function() {
  const stored = localStorage.getItem('qp_theme');
  if (stored === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
})();

document.addEventListener('DOMContentLoaded', function() {
  const btn = document.getElementById('darkToggleBtn');
  if (!btn) return;
  function updateIcon() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    btn.innerHTML = isDark ? '&#9728;&#65039; Light Mode' : '&#127769; Dark Mode';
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
