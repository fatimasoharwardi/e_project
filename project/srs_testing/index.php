<?php
session_start();
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit();
} elseif (isset($_SESSION['user_id']) && $_SESSION['role'] === 'manufacturer') {
    header("Location: manufacturer/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SRS Testing Portal</title>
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
      min-height: 100vh;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--charcoal-black);
    }

    .welcome-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      padding: 2.5rem 2rem;
      max-width: 420px;
      width: 100%;
      margin: 0 auto;
      text-align: center;
      transition: transform 0.2s, box-shadow 0.3s;
    }

    .welcome-card:hover {
      box-shadow: 0 14px 36px rgba(0, 0, 0, 0.15);
      transform: translateY(-3px);
    }

    .welcome-title {
      color: var(--charcoal-black);
      font-weight: 900;
      font-size: 2.2rem;
      letter-spacing: 1px;
      margin-bottom: 1.3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
    }

    .welcome-title .bi {
      color: var(--orange);
      font-size: 2.4rem;
    }

    .welcome-desc {
      color: #555;
      font-size: 1.1rem;
      margin-bottom: 2rem;
      font-weight: 500;
    }

    .action-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 1.1rem;
      font-weight: 700;
      border-radius: 12px;
      padding: 0.95rem 1.2rem;
      margin: 0.5rem 0;
      width: 100%;
      transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.15s;
      border: none;
      text-decoration: none;
    }

    
    .action-btn.admin {
       background: linear-gradient(90deg, #ff9800, #ffb84d);
      border: none;
      border-radius: 10px;
      font-weight: 700;
      padding: 0.9rem;
      font-size: 1.1rem;
      margin-top: 0.3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: all 0.2s ease;
      color: #fff;

    }

    .action-btn.admin:hover {
     background: linear-gradient(90deg, #ffb84d, #ff9800);
      box-shadow: 0 8px 20px rgba(255, 152, 0, 0.3);
      transform: translateY(-2px);
      color: #fff;
    }

    .action-btn.manufacturer {
     background: linear-gradient(90deg, #ff9800, #ffb84d);
      border: none;
      border-radius: 10px;
      font-weight: 700;
      padding: 0.9rem;
      font-size: 1.1rem;
      margin-top: 0.3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: all 0.2s ease;
      color: #fff;
    }

    .action-btn.manufacturer:hover {
       background: linear-gradient(90deg, #ffb84d, #ff9800);
      box-shadow: 0 8px 20px rgba(255, 152, 0, 0.3);
      transform: translateY(-2px);
      color: #fff;
    }

    .action-btn.register {
      background: transparent;
      color: var(--charcoal-black);
      border: 2px solid var(--orange);
    }

    .action-btn.register:hover {
      background: var(--orange);
      color: #fff;
      transform: translateY(-2px) scale(1.03);
    }

    @media (max-width: 600px) {
      .welcome-card {
        padding: 1.1rem;
        max-width: 100%;
      }

      .welcome-title {
        font-size: 1.6rem;
      }

      .action-btn {
        font-size: 1rem;
        padding: 0.8rem 1rem;
      }
    }
  </style>
</head>
<body>
  <div class="welcome-card shadow-lg">
    <div class="welcome-title mb-3">
      <i class="bi bi-shield-check"></i>
      SRS Testing Portal
    </div>
    <div class="welcome-desc mb-4">
      Welcome! Please select your login or register as a manufacturer to get started.
    </div>
    <a href="login_admin.php" class="action-btn admin mb-2">
      <i class="bi bi-person-lock"></i> Admin Login
    </a>
    <a href="login_manufacturer.php" class="action-btn manufacturer mb-2">
      <i class="bi bi-person-circle"></i> Manufacturer Login
    </a>
    <a href="register.php" class="action-btn register mb-2">
      <i class="bi bi-person-plus"></i> Register Manufacturer
    </a>
  </div>
</body>
</html>
