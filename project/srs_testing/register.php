<?php
if (!isset($_SESSION)) session_start();
include 'includes/db.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];
    $company = $_POST['company']; // still use this variable for input
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Use company_name in the SQL
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, gender, birthday, company_name, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, 'manufacturer')");
    $result = $stmt->execute([$name, $email, $phone, $gender, $birthday, $company, $password]);

    if($result){
        echo "<script>alert('Registration successful'); window.location.href='login_manufacturer.php';</script>";
    } else {
        echo "<script>alert('Error: Registration failed');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manufacturer Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .register-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      padding: 2.5rem;
      max-width: 520px;
      width: 100%;
      transition: box-shadow 0.3s ease;
    }
    .register-card:hover {
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.15);
    }
    .register-title {
      font-size: 2rem;
      font-weight: 700;
      color: var(--charcoal-black);
      text-align: center;
      margin-bottom: 1.8rem;
    }
    .form-control {
      background: #f1f1f1;
      border: 1px solid var(--divider);
      border-radius: 10px;
      padding: 0.9rem 1.1rem;
      font-size: 1rem;
    }
    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 2px #ff980033;
    }
    .icon-input {
      position: relative;
      margin-bottom: 1.2rem;
    }
    .icon-input .bi {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #aaa;
    }
    .icon-input input,
    .icon-input select {
      padding-left: 2.5rem;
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
      width: 100%;
      max-width: 100%;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #ffb84d, #ff9800);
      box-shadow: 0 8px 20px rgba(255, 152, 0, 0.3);
      transform: translateY(-2px);
    }
    .login-link {
      text-align: center;
      margin-top: 1.2rem;
      display: block;
      color: var(--charcoal-black);
      text-decoration: underline;
      font-weight: 600;
    }
     .login-link:hover {
      color: var(--orange);
    }
    @media (max-width: 600px) {
      .register-card {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="register-card">
    <h2 class="register-title">👤 Manufacturer Registration</h2>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" action="register.php" autocomplete="off">
      <div class="icon-input">
        <input type="text" name="name" required class="form-control" placeholder="Full Name">
        <i class="bi bi-person"></i>
      </div>
      <div class="icon-input">
        <input type="email" name="email" required class="form-control" placeholder="Email">
        <i class="bi bi-envelope"></i>
      </div>
      <div class="icon-input">
        <input type="text" name="phone" required class="form-control" placeholder="Phone">
        <i class="bi bi-telephone"></i>
      </div>
      <div class="icon-input">
        <select name="gender" required class="form-control">
          <option value="">Select Gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
        <i class="bi bi-gender-ambiguous"></i>
      </div>
      <div class="icon-input">
        <input type="date" name="birthday" required class="form-control" placeholder="Birthday">
        <i class="bi bi-calendar"></i>
      </div>
      <div class="icon-input">
        <input type="text" name="company" required class="form-control" placeholder="Company Name">
        <i class="bi bi-building"></i>
      </div>
      <div class="icon-input">
        <input type="password" name="password" required class="form-control" placeholder="Password">
        <i class="bi bi-lock"></i>
      </div>
      <button type="submit" name="register" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Register
      </button>
    </form>
    <a href="login_manufacturer.php" class="login-link">
      Already registered? Login here
    </a>
  </div>
</body>
</html>
