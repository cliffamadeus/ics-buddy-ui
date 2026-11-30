<?php
// app/calendar.php
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calendar · Polymer Paper</title>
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
        
        <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center;">
          <div>
            <h2>Calendar</h2>
            <p>Manage your schedule and events.</p>
          </div>
          <button class="btn-primary md-card">
            <span class="material-icons">add</span> New Event
          </button>
        </div>

        <!-- Calendar Card -->
        <div class="detail-card md-card calendar-container">
          <div class="calendar-header">
            <button class="menu-toggle" style="color: var(--text-main);"><span class="material-icons">chevron_left</span></button>
            <h3>October 2024</h3>
            <button class="menu-toggle" style="color: var(--text-main);"><span class="material-icons">chevron_right</span></button>
          </div>
          
          <!-- Calendar Grid -->
          <div class="calendar-grid">
            <!-- Days of Week -->
            <div class="cal-day-name">Sun</div>
            <div class="cal-day-name">Mon</div>
            <div class="cal-day-name">Tue</div>
            <div class="cal-day-name">Wed</div>
            <div class="cal-day-name">Thu</div>
            <div class="cal-day-name">Fri</div>
            <div class="cal-day-name">Sat</div>

            <!-- Empty slots for previous month -->
            <div class="cal-day empty"></div>
            <div class="cal-day empty"></div>
            <div class="cal-day">1</div>
            <div class="cal-day">2</div>
            <div class="cal-day">3</div>
            <div class="cal-day">4</div>
            <div class="cal-day">5</div>

            <!-- Current Month Days -->
            <div class="cal-day">6</div>
            <div class="cal-day">7</div>
            <div class="cal-day">8</div>
            <div class="cal-day">9</div>
            <div class="cal-day today">10</div> <!-- Example Today -->
            <div class="cal-day">11</div>
            <div class="cal-day">12</div>

            <div class="cal-day">13</div>
            <div class="cal-day">14</div>
            <div class="cal-day">15</div>
            <div class="cal-day has-event">16<span class="event-dot"></span></div>
            <div class="cal-day">17</div>
            <div class="cal-day">18</div>
            <div class="cal-day">19</div>

            <div class="cal-day">20</div>
            <div class="cal-day">21</div>
            <div class="cal-day">22</div>
            <div class="cal-day">23</div>
            <div class="cal-day">24</div>
            <div class="cal-day">25</div>
            <div class="cal-day">26</div>

            <div class="cal-day">27</div>
            <div class="cal-day">28</div>
            <div class="cal-day">29</div>
            <div class="cal-day">30</div>
            <div class="cal-day">31</div>
            <div class="cal-day empty"></div>
            <div class="cal-day empty"></div>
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