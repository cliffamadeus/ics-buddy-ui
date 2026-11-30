<?php
// app/home.php
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home · Polymer Paper</title>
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
          <h2>Welcome, Alex</h2>
          <p>Select an applet to get started with your daily tasks.</p>
        </div>

        <!-- Applet Grid -->
        <div class="applet-grid">
          
          <!-- Enrollment Applet -->
          <div class="applet-card md-card">
            <div class="applet-icon-wrapper" style="background-color: var(--primary-50); color: var(--primary-500);">
              <span class="material-icons">assignment_ind</span>
            </div>
            <div class="applet-content">
              <h3>Enrollment</h3>
              <p>Manage student registrations, subject loading, and section assignments.</p>
            </div>
            <div class="applet-action">
              <button class="btn-text">Open <span class="material-icons">arrow_forward</span></button>
            </div>
          </div>

          <!-- Clearance Applet -->
          <div class="applet-card md-card">
            <div class="applet-icon-wrapper" style="background-color: var(--accent-50); color: var(--accent-600);">
              <span class="material-icons">fact_check</span>
            </div>
            <div class="applet-content">
              <h3>Clearance</h3>
              <p>Process and track student and faculty clearances for the current semester.</p>
            </div>
            <div class="applet-action">
              <button class="btn-text">Open <span class="material-icons">arrow_forward</span></button>
            </div>
          </div>

          <!-- Consultation Applet -->
          <div class="applet-card md-card">
            <div class="applet-icon-wrapper" style="background-color: #E3F2FD; color: #1976D2;">
              <span class="material-icons">forum</span>
            </div>
            <div class="applet-content">
              <h3>Consultation</h3>
              <p>Schedule and manage one-on-one meetings with students and advisees.</p>
            </div>
            <div class="applet-action">
              <button class="btn-text">Open <span class="material-icons">arrow_forward</span></button>
            </div>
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

      function toggleMenu() {
        document.body.classList.toggle('menu-open');
      }

      function closeMenu() {
        document.body.classList.remove('menu-open');
      }

      if (menuToggle) {
        menuToggle.addEventListener('click', toggleMenu);
      }

      if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', closeMenu);
      }

      document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
          closeMenu();
        }
      });
    })();
  </script>
</body>
</html>