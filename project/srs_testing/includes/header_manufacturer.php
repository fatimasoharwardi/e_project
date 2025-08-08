<?php if (!isset($_SESSION)) session_start(); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<nav class="hello-navbar navbar-expand-lg navbar-light fixed-top" style="background: #fff; padding-left: 3vw; padding-right: 3vw;  width: 100%; z-index: 1050; border-bottom: 2.5px solid #ffe5c7;">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="hello-navbar-brand fw-bold d-flex align-items-center gap-2" href="/project/srs_testing/manufacturer/dashboard.php" style="font-weight:900;">
      <img src="/project/srs_testing/includes/logo.png" alt="Logo" style="height:55px;width:auto;vertical-align:middle;display:block;">
    </a>
    <button class="hello-navbar-toggler navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#helloOffcanvasNavbar" aria-controls="helloOffcanvasNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-top hello-offcanvas" style="background:#fff;color:#22272a;max-height:100vh;" tabindex="-1" id="helloOffcanvasNavbar" aria-labelledby="helloOffcanvasNavbarLabel">
      <div class="offcanvas-header border-bottom hello-offcanvas-header">
        <h5 class="offcanvas-title" id="helloOffcanvasNavbarLabel"><i class="bi bi-person-circle"></i> Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body hello-offcanvas-body">
        <ul class="hello-navbar-nav navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="hello-nav-item nav-item">
            <a class="hello-nav-link nav-link" href="/project/srs_testing/manufacturer/dashboard.php">
              <i class="bi bi-house-door hello-nav-icon"></i> Home
            </a>
          </li>
          <li class="hello-nav-item nav-item">
            <a class="hello-nav-link nav-link" href="/project/srs_testing/manufacturer/add_product.php">
              <i class="bi bi-plus-square hello-nav-icon"></i> Add Product
            </a>
          </li>
          <li class="hello-nav-item nav-item">
            <a class="hello-nav-link nav-link" href="/project/srs_testing/manufacturer/view_products.php">
              <i class="bi bi-box-seam hello-nav-icon"></i> View Products
            </a>
          </li>
          <li class="hello-nav-item nav-item">
            <a class="hello-nav-link nav-link" href="/project/srs_testing/manufacturer/profile.php">
              <i class="bi bi-person-circle hello-nav-icon"></i> Profile
            </a>
          </li>
          <li class="hello-nav-item nav-item">
            <a class="hello-nav-link nav-link" href="/project/srs_testing/manufacturer/contact.php">
              <i class="bi bi-chat-dots hello-nav-icon"></i> Contact Us
            </a>
          </li>
          <li class="hello-nav-item nav-item">
            <a class="hello-nav-link nav-link" href="/project/srs_testing/manufacturer/about.php">
              <i class="bi bi-info-circle hello-nav-icon"></i> About
            </a>
          </li>
          <li class="hello-nav-item nav-item">
            <a class="hello-nav-link nav-link text-danger fw-bold" href="/project/srs_testing/logout.php">
              <i class="bi bi-box-arrow-right hello-nav-icon"></i> Logout
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>
:root {
  --primary: #22272a;
  --accent: #ff9800;
  --background: #fff;
  --divider: #ffe5c7;
}
body {
  padding-top: 74px !important;
  overflow-x: hidden;
}
.hello-navbar {
  box-shadow: 0 2px 8px rgba(34,39,42,0.08);
  font-family: 'Poppins', 'Inter', Arial, sans-serif;
  font-weight: 500;
  background: var(--background) !important;
  min-height: 70px;
  width: 100% !important;
  overflow-x: hidden;
  border-bottom: 2.5px solid var(--divider);
}
.hello-navbar-brand {
  font-weight: 900;
  font-size: 2.25rem;
  letter-spacing: 1.2px;
  color: var(--primary) !important;
  text-shadow: 0 1px 0 #fff, 0 2px 8px #ffe5c7;
  gap: 8px;
  flex direction: row;
}
.hello-nav-link {
  font-weight: 500;
  font-size: 1.09rem;
  margin-left: 1rem;
  color: var(--primary) !important;
  transition: color 0.18s, border-bottom 0.18s, background 0.18s;
  display: flex;
  align-items: center;
  gap: 7px;
  border-bottom: 2.5px solid transparent;
  background: none !important;
  min-height: 54px;
  border-radius: 10px 10px 0 0;
  padding: 0.85rem 1rem 0.85rem 0.8rem; /* top/bottom gap increased */
  margin-bottom: 0 !important;
  position: relative;
}
.hello-nav-link .hello-nav-icon {
  font-size: 1.25rem;
  color: var(--accent);
  margin-right: 6px;
  transition: color 0.18s, transform 0.18s;
}
.hello-nav-link:hover .hello-nav-icon,
.hello-nav-link.active .hello-nav-icon {
  color: var(--primary);
  transform: scale(1.18) rotate(-8deg);
}
.hello-nav-link:hover, .hello-nav-link.active {
  color: var(--accent) !important;
  border-bottom: 2.5px solid var(--accent);
  background: #fffbe8 !important;
  text-decoration: none;
}
.text-danger {
  color: #dc3545 !important;
}
.fw-bold {
  font-weight: 700 !important;
}
@media (max-width: 991.98px) {
  .hello-navbar-nav .hello-nav-link {
    margin-left: 0;
    margin-bottom: 10px;
    min-height: 48px;
    border-radius: 8px;
    padding: 0.85rem 0.8rem; /* top/bottom gap increased for mobile */
  }
  .hello-navbar {
    padding-left: 2vw !important;
    padding-right: 2vw !important;
    min-height: 60px;
  }
}
@media (max-width: 767.98px) {
  .hello-navbar {
    min-height: 56px;
  }
}
.hello-offcanvas {
  height: auto !important;
  max-height: 100vh !important;
  border-bottom: 2.5px solid var(--divider);
}
.hello-offcanvas-header {
  background: #fffbe8;
}
</style>
