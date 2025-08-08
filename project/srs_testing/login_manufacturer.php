<?php
include 'includes/db.php';
session_start();
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'manufacturer') {
    header("Location: manufacturer/dashboard.php");
    exit();
}
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'manufacturer'");
    $stmt->execute([$email]);
    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch();
        // Use password_verify for secure password checking
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];
            header("Location: manufacturer/dashboard.php");
            exit();
        } else {
            $error = "Wrong password.";
        }
    } else {
        $error = "No manufacturer account found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manufacturer Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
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
      font-family: 'Inter', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1rem;
    }

    .login-card {
      background: #fff;
      border-radius: 16px;
      padding: 2.5rem 2rem;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
    }

    .login-title {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--charcoal-black);
      margin-bottom: 1.8rem;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .login-title .bi {
      color: var(--orange);
      font-size: 1.8rem;
    }

    .form-control {
      background: #f9fafb;
      border: 1.5px solid var(--divider);
      border-radius: 8px;
      padding: 0.85rem 1rem;
      font-size: 1rem;
      margin-bottom: 1rem;
      color: var(--charcoal-black-dark);
    }

    .form-control:focus {
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.2);
      background: #fff;
      color: var(--charcoal-black-dark);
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

    .btn-primary .bi {
      font-size: 1.2rem;
    }

    .alert-danger {
      background: #ffeaea;
      color: #b30000;
      border: 1px solid #e1bcbc;
      border-radius: 6px;
      padding: 0.75rem;
      font-size: 0.95rem;
      margin-bottom: 1rem;
      text-align: center;
    }

    .register-link {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.95rem;
      color: var(--charcoal-black);
    }

    .register-link:hover {
      color: var(--orange);
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="card-body">
      <div class="login-title">
        <i class="bi bi-person-circle"></i>
        Manufacturer Login
      </div>
      <?php if (isset($error)) echo "<div class='alert-danger'>$error</div>"; ?>
      <form method="POST" action="login_manufacturer.php" autocomplete="off">
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        <button type="submit" name="login" class="btn btn-primary w-100">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </button>
      </form>
      <div class="text-center mt-3">
        <a href="register.php" class="register-link">
          <i class="bi bi-person-plus"></i> Register as Manufacturer
        </a>
      </div>
    </div>
  </div>
</body>
</html>
