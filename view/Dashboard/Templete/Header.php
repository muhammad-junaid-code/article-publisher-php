<?php
session_start();
?>
<!DOCTYPE html>
<!-- Website - www.codingnepalweb.com -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="/Article/css/Dashboard/style.css" />
    <!-- Boxicons CDN Link -->
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  </head>
  <body>
    <div class="sidebar">
      <div class="logo-details">
        <i class="bx bxl-c-plus-plus"></i>
        <span class="logo_name">IJLASS</span>
      </div>
      <ul class="nav-links">
        <li>
          <a href="?page=dashboard" class="active">
            <i class="bx bx-grid-alt"></i>
            <span class="links_name">Dashboard</span>
          </a>
        </li>
        <li>
          <a href="?page=Form">
            <i class="bx bx-box"></i>
            <span class="links_name">Form</span>
          </a>
        </li>
        <li>
        <a href="?page=ApprovedTable">
            <i class="bx bx-list-ul"></i>
            <span class="links_name">Approved</span>
          </a>
        </li>
        <li>
        <a href="?page=Commented">
            <i class="bx bx-list-ul"></i>
            <span class="links_name">Comments</span>
          </a>
        </li>
        <li>
        <a href="?page=PendingTable">
            <i class="bx bx-list-ul"></i>
            <span class="links_name">Pending</span>
          </a>
        </li>
        <li>
        <a href="?page=Rejected">
            <i class="bx bx-list-ul"></i>
            <span class="links_name">Rejected</span>
          </a>
        </li>

        <li>
          <a href="?page=Additional">
            <i class="bx bx-pie-chart-alt-2"></i>
            <span class="links_name">Additional</span>
          </a>
        </li>
        
        <li class="log_out">
            <form action="/Article/controller/Dashboard/Logout.php" method="POST" style="display: inline;">
                <button type="submit" style="border: none; background: none; color: white; cursor: pointer; display: flex; align-items: center; padding: 0; gap: 0;">
                    <i class="bx bx-log-out" style="margin-right: 2px;"></i>
                    <span class="links_name" style="margin: 0;">Log out</span>
                </button>
            </form>
        </li>
        
        
        
        
      </ul>
    </div>
    <section class="home-section">
      <nav>
        <div class="sidebar-button">
          <i class="bx bx-menu sidebarBtn"></i>
          <span class="dashboard">Dashboard</span>
        </div>
        <form method="POST" action="?page=Search" style="margin: 0; padding: 0; display: flex; width: 100%;">
            <div class="search-box">
                <input type="text" placeholder="Search Title..." name="txtsearch"/>
                <button type="submit"><i class="bx bx-search"></i></button>
            </div>
        </form>
        <div class="profile-details">
            <a href="?page=Profile" style="text-decoration: none; color: inherit; display: flex; align-items: center;">
                <img src="<?php echo $_SESSION['Profile_Pic']; ?>" alt="profilepic" style="margin-right: 8px;"/>
                <span class="admin_name" style="display: inline-block; max-width: 9ch; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <?php echo $_SESSION['Name']; ?>
                </span>
            </a>
            <i class="bx bx-chevron-down"></i>
        </div>
        
        
      </nav>

      <div class="home-content">

        <div class="sales-boxes">
        <div class="recent-sales box" style="width: 100%; max-width: 800px;">
            