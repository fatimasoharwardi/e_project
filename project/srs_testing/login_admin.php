<?php
include 'includes/db.php';
session_start();

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);

    if ($stmt->rowCount() == 1) {
        $admin = $stmt->fetch();

        // Plain text password check (no hashing)
        if ($password === $admin['password']) {
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['role'] = $admin['role'];
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No admin found with this email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f1f3f5 0%, #f9fafb 100%);
      min-height: 100vh;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .admin-login-card {
      background: #fff;
      border: 1.5px solid #e1e5ec;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
      padding: 2.7rem 2.2rem 2.2rem;
      max-width: 410px;
      width: 100%;
      transition: box-shadow 0.3s, transform 0.2s;
    }
    .admin-login-card:hover {
      box-shadow: 0 16px 48px rgba(0, 0, 0, 0.10);
      transform: translateY(-3px) scale(1.01);
    }
    .admin-login-title {
      color: #22272a;
      font-weight: 800;
      font-size: 2rem;
      margin-bottom: 2rem;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
    }
    .admin-login-title .bi {
      font-size: 2rem;
      color: #ff9800;
    }
    label {
      font-weight: 600;
      color: #2d3236;
      margin-bottom: 0.4rem;
      font-size: 1.05rem;
    }
    .icon-input {
      position: relative;
      margin-bottom: 1.3rem;
    }
    .icon-input input {
      padding-left: 2.5rem;
    }
    .icon-input .bi {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #b0b0b0;
      font-size: 1.2rem;
      pointer-events: none;
    }
    .form-control {
      background: #f8f9fb;
      color: #22272a;
      border: 1.5px solid #ccc;
      border-radius: 10px;
      font-size: 1.05rem;
      padding: 0.85rem 1rem;
    }
    .form-control:focus {
      border-color: #ff9800;
      box-shadow: 0 0 0 2px #ff980033;
      background: #ffffff;
    }
    .btn-primary {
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
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #ffb84d, #ff9800);
      box-shadow: 0 8px 20px rgba(255, 152, 0, 0.3);
      transform: translateY(-2px);
    }
    .alert-danger {
      border-radius: 10px;
      font-weight: 600;
      padding: 0.8rem 1rem;
      margin-bottom: 1.1rem;
      font-size: 1.05rem;
      text-align: center;
      background: #ffeaea;
      color: #c0392b;
      border: 1.5px solid #c0392b33;
    }
    @media (max-width: 600px) {
      .admin-login-card {
        padding: 1rem;
      }
      .admin-login-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="admin-login-card shadow-lg">
    <div class="card-body">
      <div class="admin-login-title mb-4">
        <i class="bi bi-person-lock"></i>
        Admin Login
      </div>
      <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
      <form method="POST" action="" autocomplete="off">
        <div class="mb-3 icon-input">
          <input type="email" name="email" id="email" required class="form-control" placeholder="Enter your email">
          <i class="bi bi-envelope-at"></i>
        </div>
        <div class="mb-3 icon-input">
          <input type="password" name="password" id="password" required class="form-control" placeholder="Enter your password">
          <i class="bi bi-lock"></i>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </button>
      </form>
    </div>
  </div>
</body>
</html>
