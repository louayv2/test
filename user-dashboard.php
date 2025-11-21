<?php
// user-dashboard.php
// This file creates a single dashboard page with a left navigation and in-page sections that include
// the existing account partials: account-delete.html, account-payment-details.html, account-profile.php,
// account-settings.html, account-travelers.html, account-wishlist.html
// The partials are expected to be relative to this file and to contain fragment HTML (no <html>/<body> wrappers).
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>User Dashboard</title>
  <style>
    /* Minimal dashboard styles (dark-themed) */
    :root{--bg:#1f2430;--panel:#23262b;--muted:#9aa0a6;--accent:#6c5ce7;--card:#141517}
    body{margin:0;font-family:Inter,system-ui,Segoe UI,Roboto,'Helvetica Neue',Arial;background:var(--bg);color:#e6e6e6}
    .container{display:flex;gap:24px;max-width:1200px;margin:28px auto;padding:0 16px}
    .sidebar{width:260px;background:var(--panel);padding:22px;border-radius:12px;box-sizing:border-box}
    .profile{display:flex;align-items:center;gap:12px;margin-bottom:18px}
    .avatar{width:64px;height:64px;border-radius:50%;background:#555;flex:0 0 64px}
    .profile-info{line-height:1}
    .profile-info h3{margin:0;font-size:18px}
    .profile-info p{margin:2px 0 0;color:var(--muted);font-size:13px}
    nav ul{list-style:none;padding:0;margin:12px 0 0}
    nav li{margin:8px 0}
    nav a{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;color:inherit;text-decoration:none}
    nav a.active{background:#2f3340;color:#fff;box-shadow:inset 0 0 0 1px rgba(255,255,255,0.02)}
    .signout{color:#ff6b6b;margin-top:20px;display:block;text-decoration:none}

    .main{flex:1}
    .panel{background:var(--card);padding:20px;border-radius:12px}
    .section{display:none}
    .section.active{display:block}

    /* small responsive */
    @media (max-width:880px){.container{flex-direction:column;padding:12px}.sidebar{width:100%}}
  </style>
</head>
<body>
  <div class="container">
    <aside class="sidebar" aria-label="Account navigation">
      <div class="profile">
        <div class="avatar" aria-hidden="true"></div>
        <div class="profile-info">
          <h3><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User Name'); ?></h3>
          <p><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'email@example.com'); ?></p>
        </div>
      </div>
      <nav>
        <ul>
          <li><a href="#profile" data-section="profile" class="nav-link">My Profile</a></li>
          <li><a href="#travelers" data-section="travelers" class="nav-link">Travelers</a></li>
          <li><a href="#payment" data-section="payment" class="nav-link">Payment Details</a></li>
          <li><a href="#wishlist" data-section="wishlist" class="nav-link">Wishlist</a></li>
          <li><a href="#settings" data-section="settings" class="nav-link">Settings</a></li>
          <li><a href="#delete" data-section="delete" class="nav-link">Delete Profile</a></li>
        </ul>
      </nav>
      <a class="signout" href="/logout.php">Sign Out</a>
    </aside>

    <main class="main">
      <div class="panel">
        <div id="profile" class="section">
          <?php
            // Expect this partial to contain the profile form/content only
            if(file_exists(__DIR__ . '/account-profile.php')){
              include __DIR__ . '/account-profile.php';
            } else {
              echo '<h2>Profile</h2><p>account-profile.php not found.</p>';
            }
          ?>
        </div>

        <div id="travelers" class="section">
          <?php
            if(file_exists(__DIR__ . '/account-travelers.html')){
              include __DIR__ . '/account-travelers.html';
            } else {
              echo '<h2>Travelers</h2><p>account-travelers.html not found.</p>';
            }
          ?>
        </div>

        <div id="payment" class="section">
          <?php
            if(file_exists(__DIR__ . '/account-payment-details.html')){
              include __DIR__ . '/account-payment-details.html';
            } else {
              echo '<h2>Payment Details</h2><p>account-payment-details.html not found.</p>';
            }
          ?>
        </div>

        <div id="wishlist" class="section">
          <?php
            if(file_exists(__DIR__ . '/account-wishlist.html')){
              include __DIR__ . '/account-wishlist.html';
            } else {
              echo '<h2>Wishlist</h2><p>account-wishlist.html not found.</p>';
            }
          ?>
        </div>

        <div id="settings" class="section">
          <?php
            if(file_exists(__DIR__ . '/account-settings.html')){
              include __DIR__ . '/account-settings.html';
            } else {
              echo '<h2>Settings</h2><p>account-settings.html not found.</p>';
            }
          ?>
        </div>

        <div id="delete" class="section">
          <?php
            if(file_exists(__DIR__ . '/account-delete.html')){
              include __DIR__ . '/account-delete.html';
            } else {
              echo '<h2>Delete Account</h2><p>account-delete.html not found.</p>';
            }
          ?>
        </div>

      </div>
    </main>
  </div>

  <script>
    // Basic tab/hash navigation: show section and toggle active link
    (function(){
      const links = document.querySelectorAll('.nav-link');
      const sections = document.querySelectorAll('.section');

      function show(id, push){
        sections.forEach(s=> s.classList.toggle('active', s.id===id));
        links.forEach(a=> a.classList.toggle('active', a.dataset.section===id));
        if(push){
          history.replaceState(null, '', '#'+id);
        }
      }

      links.forEach(a=> a.addEventListener('click', function(e){
        e.preventDefault();
        show(this.dataset.section, true);
      }));

      // On load, choose section from hash or default to profile
      const hash = (location.hash||'#profile').replace('#','');
      const initial = Array.from(sections).some(s=>s.id===hash) ? hash : 'profile';
      show(initial, false);
    })();
  </script>
</body>
</html>
