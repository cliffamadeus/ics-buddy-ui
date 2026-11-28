<?php
// app/index.php — main application dashboard
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard · Polymer Paper</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <!-- Sticky Navbar -->
  <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

  <!-- Ionic-style Backdrop -->
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <!-- Main App Layout -->
  <div class="app-layout">
    <!-- Sidebar -->
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="main-content">
      <div class="content-wrapper">
        
        <div class="dashboard-header">
          <h2>Dashboard</h2>
          <p>Welcome back, Alex. Here is what's happening today.</p>
        </div>

        <!-- Stats Row -->
        <div class="stats-row">
          <div class="stat-card md-card">
            <span class="material-icons">people</span>
            <div>
              <h3>125</h3>
              <p>Registered users</p>
            </div>
          </div>
          <div class="stat-card md-card">
            <span class="material-icons">local_activity</span>
            <div>
              <h3>48</h3>
              <p>Active activities</p>
            </div>
          </div>
          <div class="stat-card md-card">
            <span class="material-icons">history</span>
            <div>
              <h3>1,240</h3>
              <p>Recorded actions</p>
            </div>
          </div>
        </div>

        <!-- Recent Activity Table -->
        <div class="detail-card md-card">
          <h4><span class="material-icons">list_alt</span> Recent Activity Log</h4>
          <div class="table-responsive">
            <table class="activity-table">
              <thead>
                <tr>
                  <th>User</th>
                  <th>Action</th>
                  <th>Target</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Alex Morgan</td>
                  <td>Updated profile settings</td>
                  <td>User Profile</td>
                  <td>2 mins ago</td>
                  <td><span class="badge success">Success</span></td>
                </tr>
                <tr>
                  <td>Jane Doe</td>
                  <td>Created a new project</td>
                  <td>Project "Apollo"</td>
                  <td>1 hour ago</td>
                  <td><span class="badge success">Success</span></td>
                </tr>
                <tr>
                  <td>System</td>
                  <td>Automated database backup</td>
                  <td>DB Core</td>
                  <td>3 hours ago</td>
                  <td><span class="badge success">Success</span></td>
                </tr>
                <tr>
                  <td>Mark Smith</td>
                  <td>Failed login attempt</td>
                  <td>Auth System</td>
                  <td>5 hours ago</td>
                  <td><span class="badge warning">Warning</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
      </div>
    </main>
  </div>

  <script>
    (function() {
      const menuToggle = document.getElementById('menuToggle');
      const sidebarBackdrop = document.getElementById('sidebarBackdrop');

      // Toggle menu using body class
      function toggleMenu() {
        document.body.classList.toggle('menu-open');
      }

      // Close menu
      function closeMenu() {
        document.body.classList.remove('menu-open');
      }

      if (menuToggle) {
        menuToggle.addEventListener('click', toggleMenu);
      }

      // Close when clicking outside (backdrop)
      if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', closeMenu);
      }

      // Close with Escape key
      document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
          closeMenu();
        }
      });
    })();
  </script>
</body>
</html>