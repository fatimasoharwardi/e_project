<?php
if (!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>SRS Testing System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
:root {
  --charcoal-black: #22272a;
  --charcoal-black-dark: #181b1d;
  --charcoal-black-light: #2d3236;
  --orange: #ff9800;
  --accent: #ff9800;
  --background: #f9fafb;
  --divider: #D6D6D6;
}
body {
  background: var(--background);
  color: var(--charcoal-black);
  font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
  margin: 0;
  padding: 0;
}
.srs-admin-navbar {
  width: 100%;
  background: #fff;
  border-bottom: 2px solid var(--divider);
  box-shadow: 0 2px 8px rgba(34,39,42,0.07);
  padding: 0.7rem 2vw;
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1100;
  display: none;
}
.srs-admin-navbar .navbar-brand {
  font-weight: 900;
  font-size: 1.3rem;
  color: var(--charcoal-black);
  letter-spacing: 1.2px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.srs-admin-navbar .navbar-toggler {
  border: none;
  outline: none;
}
.srs-sidebar {
  min-height: 100vh;
  background: var(--charcoal-black-dark);
  color: #f8f9fa;
  padding-top: 30px;
  position: fixed;
  left: 0;
  top: 0;
  width: 220px;
  z-index: 1000;
  transition: left 0.25s;
}
.srs-sidebar-link {
  color: #f8f9fa;
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 0.7rem;
  padding: 10px 20px;
  margin-bottom: 5px;
  border-radius: 6px;
  font-size: 1.08rem;
  font-weight: 500;
  transition: background 0.2s, color 0.2s;
  background: none;
}
.srs-sidebar-link i {
  font-size: 1.2rem;
  color: var(--accent);
  transition: color 0.2s;
}
.srs-sidebar-link.active, .srs-sidebar-link:hover {
  background: var(--charcoal-black-light);
  color: var(--accent);
}
.srs-sidebar-link.active i, .srs-sidebar-link:hover i {
  color: #fff;
}
.srs-main-content {
  margin-left: 230px;
  padding: 20px;
  transition: margin-left 0.25s;
}
/* Responsive for 1000px and below */
@media (max-width: 1000px) {
  .srs-main-content {
    margin-left: 0;
    padding: 16px 2vw;
  }
  .srs-sidebar {
    width: 160px;
  }
}
/* Responsive for 850px and below (tablet screens) */
@media (max-width: 850px) {
  .srs-main-content {
    margin-left: 0;
    padding: 12px 1vw;
  }
  .srs-sidebar {
    display: none;
  }
  .srs-admin-navbar {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
  }
  .offcanvas-top {
    display: block !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100vw !important;
    border-bottom: 2px solid var(--divider);
    border-right: none !important;
    border-left: none !important;
    border-top: none !important;
    border-radius: 0 !important;
  }
}
/* Responsive for 700px and below (mobile) */
@media (max-width: 700px) {
  .srs-main-content {
    margin-left: 0;
    padding: 10px 0.5vw;
  }
  .srs-sidebar {
    display: none;
  }
  .srs-admin-navbar {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
  }
  .offcanvas-top {
    display: block !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    width: 100vw !important;
    border-bottom: 2px solid var(--divider);
    border-right: none !important;
    border-left: none !important;
    border-top: none !important;
    border-radius: 0 !important;
  }
}
</style>
</head>
<body>
<!-- Responsive Admin Navbar for small screens -->
<nav class="srs-admin-navbar d-lg-none">
  <a class="navbar-brand" href="/project/srs_testing/admin/dashboard.php">
    <i class="bi bi-speedometer2"></i> Admin Panel
  </a>
  <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarOffcanvas" aria-controls="adminSidebarOffcanvas" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
</nav>
<!-- Offcanvas Sidebar for small screens -->
<div class="offcanvas offcanvas-top" tabindex="-1" id="adminSidebarOffcanvas" aria-labelledby="adminSidebarOffcanvasLabel" style="background:var(--charcoal-black-dark);color:#fff;">
  <div class="offcanvas-header" style="background:var(--charcoal-black-light);">
    <h5 class="offcanvas-title" id="adminSidebarOffcanvasLabel"><i class="bi bi-person-circle"></i> Admin Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body p-0">
    <div class="d-flex flex-column" style="padding:20px 0;">
      <a href="/project/srs_testing/admin/dashboard.php" class="srs-sidebar-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="/project/srs_testing/admin/manage_users.php" class="srs-sidebar-link"><i class="bi bi-people"></i> Manage Users</a>
      <a href="/project/srs_testing/admin/view_all_products.php" class="srs-sidebar-link"><i class="bi bi-box-seam"></i> View All Products</a>
      <a href="/project/srs_testing/admin/view_pending.php" class="srs-sidebar-link"><i class="bi bi-hourglass-split"></i> Pending Products</a>
      <a href="/project/srs_testing/admin/view_results.php" class="srs-sidebar-link"><i class="bi bi-clipboard-data"></i> Test Results</a>
      <a href="/project/srs_testing/admin/search.php" class="srs-sidebar-link"><i class="bi bi-search"></i> Search & Filter</a>
      <a href="/project/srs_testing/admin/view_messages.php" class="srs-sidebar-link"><i class="bi bi-envelope"></i> View Messages</a>
      <a href="/project/srs_testing/logout.php" class="srs-sidebar-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</div>
<!-- Desktop Sidebar -->
<div class="srs-sidebar d-none d-lg-block">
  <h4 class="mb-4 text-center" style="color:var(--accent);font-weight:900;">Admin Panel</h4>
  <a href="/project/srs_testing/admin/dashboard.php" class="srs-sidebar-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="/project/srs_testing/admin/manage_users.php" class="srs-sidebar-link"><i class="bi bi-people"></i> Manage Users</a>
  <a href="/project/srs_testing/admin/view_all_products.php" class="srs-sidebar-link"><i class="bi bi-box-seam"></i> View All Products</a>
  <a href="/project/srs_testing/admin/view_pending.php" class="srs-sidebar-link"><i class="bi bi-hourglass-split"></i> Pending Products</a>
  <a href="/project/srs_testing/admin/view_results.php" class="srs-sidebar-link"><i class="bi bi-clipboard-data"></i> Test Results</a>
  <a href="/project/srs_testing/admin/search.php" class="srs-sidebar-link"><i class="bi bi-search"></i> Search & Filter</a>
  <a href="/project/srs_testing/admin/view_messages.php" class="srs-sidebar-link"><i class="bi bi-envelope"></i> View Messages</a>
  <a href="/project/srs_testing/logout.php" class="srs-sidebar-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>
<div class="srs-main-content">
  <!-- Page content starts here -->
