<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

if (!isset($_GET['product_id'])) die("Product ID missing");
$product_id = $_GET['product_id'];

// Fetch product info
$stmt = $pdo->prepare("SELECT product_id, product_name FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $h1 = isset($_POST['heat_resistance']) ? 1 : 0;
    $h2 = isset($_POST['temperature_tolerance']) ? 1 : 0;
    $h3 = isset($_POST['overheating_protection']) ? 1 : 0;
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];
    $tested_by = $_SESSION['username'] ?? $_SESSION['admin_id'];

    $sql = "INSERT INTO heat_tests (product_id, heat_resistance, temperature_tolerance, overheating_protection, status, remarks, tested_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$product_id, $h1, $h2, $h3, $status, $remarks, $tested_by]);

    header("Location: test_durability.php?product_id=$product_id");
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<style>
:root {
  --primary: #22272a;
  --accent: #ff9800;
  --background: #f9fafb;
  --divider: #D6D6D6;
  --white: #fff;
}
body {
  background: var(--background);
  min-height: 100vh;
  font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
  color: var(--primary);
  margin: 0;
  padding: 0;
}
.test-form-title {
  color: var(--primary);
  font-weight: 900;
  font-size: 2.2rem;
  letter-spacing: 1px;
  margin: 2.5rem 0;
  text-align: center;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.8rem;
}
.heat-form-card {
  background: var(--white);
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  padding: 2.2rem 2rem;
  max-width: 520px;
  margin: 0 auto;
  border: 1.5px solid var(--divider);
}
.heat-product-info {
  font-weight: 700;
  color: var(--accent);
  font-size: 1.15rem;
  margin-bottom: 1.8rem;
  text-align: center;
  letter-spacing: 0.4px;
}
.custom-checkbox {
  display: flex;
  align-items: center;
  font-weight: 600;
  font-size: 1.12rem;
  color: var(--primary);
  cursor: pointer;
  margin-bottom: 1rem;
}
.custom-checkbox input[type="checkbox"] {
  appearance: none;
  width: 22px;
  height: 22px;
  border: 2px solid var(--accent);
  border-radius: 5px;
  background: #f8f8f8;
  margin-right: 12px;
  transition: 0.2s;
  position: relative;
}
.custom-checkbox input[type="checkbox"]:checked {
  background: var(--accent);
  border-color: var(--primary);
}
.custom-checkbox input[type="checkbox"]:checked:after {
  content: '\2714';
  font-size: 1.1rem;
  color: white;
  position: absolute;
  top: -2px;
  left: 4px;
}
.form-control, .form-select {
  background: #f9f9f9;
  color: var(--primary);
  border: 1.5px solid var(--divider);
  border-radius: 10px;
  font-size: 1.1rem;
  padding: 0.9rem 1.1rem;
  margin-bottom: 1.2rem;
  transition: 0.2s;
}
.form-control:focus, .form-select:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 2px rgba(255,152,0,0.25);
  background: #fff;
  outline: none;
}
.btn-primary {
  background: linear-gradient(90deg, var(--accent), var(--primary));
  border: none;
  border-radius: 12px;
  font-weight: 700;
  padding: 1rem;
  font-size: 1.15rem;
  letter-spacing: 0.4px;
  transition: all 0.25s ease;
  box-shadow: 0 4px 16px rgba(0,0,0,0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.6rem;
  color: white;
}
.btn-primary:hover {
  background: linear-gradient(90deg, var(--primary), var(--accent));
  transform: translateY(-2px) scale(1.03);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}
@media (max-width: 700px) {
  .test-form-title {
    font-size: 1.4rem;
    margin: 1.5rem 0;
  }
  .heat-form-card {
    padding: 1.2rem;
    width: 95%;
  }
  .custom-checkbox {
    font-size: 1rem;
  }
}
</style>

<div class="container py-4">
  <div class="test-form-title"><i class="bi bi-thermometer-half"></i> Heat Test</div>

  <div class="heat-form-card">
    <div class="heat-product-info">
      Product: <?= htmlspecialchars($product['product_name']) ?> (ID: <?= htmlspecialchars($product['product_id']) ?>)
    </div>

    <form method="POST">
      <label class="custom-checkbox">
        <input type="checkbox" name="heat_resistance"> Heat Resistance
      </label>
      <label class="custom-checkbox">
        <input type="checkbox" name="temperature_tolerance"> Temperature Tolerance
      </label>
      <label class="custom-checkbox">
        <input type="checkbox" name="overheating_protection"> Overheating Protection
      </label>

      <div class="mb-3">
        <label>Status</label>
        <select name="status" required class="form-select">
          <option value="">Select</option>
          <option value="Pass">Pass</option>
          <option value="Fail">Fail</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Remarks</label>
        <textarea name="remarks" class="form-control" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-check-circle"></i> Submit and Go to Durability Test
      </button>
    </form>
  </div>
</div>

<?php include '../includes/footer_admin.php'; ?>
