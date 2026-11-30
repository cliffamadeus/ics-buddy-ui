<?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-paper">
    <div class="sidebar-header">
      <span class="material-icons">spa</span>
      <span>paper·ly</span>
    </div>

    <a href="home.php" class="nav-item <?php echo $current_page == 'home.php' ? 'active' : ''; ?>">
      <span class="material-icons">home</span>
      <span>Home</span>
    </a>
    <a href="index.php" class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
      <span class="material-icons">dashboard</span>
      <span>Dashboard</span>
    </a>
    <a href="calendar.php" class="nav-item <?php echo $current_page == 'calendar.php' ? 'active' : ''; ?>">
      <span class="material-icons">calendar_today</span>
      <span>Calendar</span>
    </a>
    <a href="#" class="nav-item">
      <span class="material-icons">person</span>
      <span>Profile</span>
    </a>
    <a href="#" class="nav-item">
      <span class="material-icons">folder_shared</span>
      <span>Projects</span>
    </a>
    <a href="#" class="nav-item">
      <span class="material-icons">settings</span>
      <span>Settings</span>
    </a>

    <div class="sidebar-footer">
      <span class="material-icons">eco</span>
      <span>material paper · v1.0</span>
    </div>
  </div>
</aside>