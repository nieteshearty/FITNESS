<?php
// admin_dashboard.php converted from admin_dashboard.html
session_start();

if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin']) || (int)$_SESSION['is_admin'] !== 1) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Fitness Education</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #4CAF50;
      --primary-dark: #45a049;
      --sidebar-width: 250px;
      --header-height: 70px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f3e3d2; /* soft brown background */
      color: #333;
    }

    /* SIDEBAR */
    .sidebar {
      width: var(--sidebar-width);
      background-color: #8b5a2b; /* brown sidebar */
      color: white;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      padding: 20px 0;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      z-index: 100;
      transition: transform 0.3s ease;
    }

    .sidebar.closed {
      transform: translateX(-100%);
    }

    .sidebar-header {
      padding: 0 20px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      margin-bottom: 20px;
    }

    .sidebar h2 {
      text-align: center;
      font-size: 1.5rem;
      margin: 0;
      color: #fff;
    }

    .sidebar-menu {
      padding: 0 15px;
    }

    .menu-item {
      display: flex;
      align-items: center;
      padding: 12px 20px;
      color: #b3b8d4;
      text-decoration: none;
      margin: 5px 0;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    .menu-item:hover, .menu-item.active {
      background-color: rgba(255,255,255,0.1);
      color: #fff;
    }

    .menu-item i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
    }

    /* Ensure sidebar links are stacked and styled even without .menu-item class */
    .sidebar a {
      display: block;
      padding: 10px 20px;
      color: #f5efe6;
      text-decoration: none;
      margin: 5px 15px;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    .sidebar a:hover {
      background-color: rgba(255,255,255,0.12);
      color: #ffffff;
    }

    /* MAIN CONTENT */
    .main {
      margin-left: var(--sidebar-width);
      padding: 16px;
      min-height: 100vh;
      width: 100%;
      transition: margin-left 0.3s ease;
    }

    .main.full-width {
      margin-left: 0;
    }

    /* Header */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .sidebar-toggle {
        border: none;
        background: #1e1e1e;
        color: #f5efe6;
        border-radius: 4px;
        padding: 6px 10px;
        cursor: pointer;
        font-weight: 600;
        margin-right: 8px;
    }

    .sidebar-toggle:hover {
        background: #333333;
    }

    .header h1 {
        margin: 0;
        font-size: 1.5rem;
        color: #2c3e50;
    }
    
    .user-menu {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .user-info {
        text-align: right;
    }
    
    .user-name {
        font-weight: 600;
        color: #2c3e50;
    }
    
    .user-role {
        font-size: 0.8rem;
        color: #7f8c8d;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #3498db;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        cursor: pointer;
    }
    
    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        transition: transform 0.3s ease;
    }
    
    .card {
        flex: 1;
        min-width: 200px;
        background: white;
        border-radius: 10px;
        padding: 14px 16px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        text-align: center;
    }

    .card h3 {
        margin-bottom: 15px;
        color: #1e1e1e;
    }

    .card p {
        font-size: 14px;
        color: #555;
        margin-bottom: 15px;
    }

    .card a {
        padding: 10px 15px;
        background-color: #1e1e1e;
        color: #d4b96a;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.2s;
    }

    .card a:hover {
        background-color: #333;
    }

    /* Side box buttons on each row */
    .row-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: stretch;
        gap: 12px;
        margin-bottom: 12px;
    }

    .side-box-link {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 70px;
        border: 2px solid #1e1e1e;
        border-radius: 8px;
        text-transform: uppercase;
        font-weight: 600;
        font-size: 0.9rem;
        color: #1e1e1e;
        background-color: #ffffff;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .side-box-link:hover {
        background-color: #1e1e1e;
        color: #d4b96a;
        transform: translateY(-2px);
    }

  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>RM's FITSPHERE</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_users.php">Users</a>
    <a href="manage_workouts.php">Workout Programs</a>
    <a href="admin_nutrition.php">Nutrition Plans</a>
    <a href="admin_logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="header">
        <div style="display:flex; align-items:center; gap:8px;">
            <button id="sidebarToggle" class="sidebar-toggle">☰</button>
            <h1>Admin Dashboard</h1>
        </div>
        <p>Manage users, workouts, reports, and nutrition plans.</p>
    </div>

    <div class="card-container">
        <!-- Row 1: Users / Reports -->
        <div class="row-wrapper">
            <a href="admin_users.php" class="side-box-link">Manage Users</a>
            <a href="admin_reports.php" class="side-box-link">View Reports</a>
        </div>

        <!-- Row 2: Workouts / Nutrition -->
        <div class="row-wrapper">
            <a href="admin_workouts.php" class="side-box-link">Manage Workouts</a>
            <a href="admin_nutrition.php" class="side-box-link">Manage Nutrition</a>
        </div>
    </div>

</div>

<script>
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.querySelector('.sidebar');
  const main = document.querySelector('.main');

  if (sidebarToggle && sidebar && main) {
    sidebarToggle.addEventListener('click', () => {
      sidebar.classList.toggle('closed');
      main.classList.toggle('full-width');
    });
  }
</script>

</body>
</html>
