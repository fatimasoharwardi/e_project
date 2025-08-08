<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

if (!isset($_GET['product_id'])) die("Product ID missing");
$product_id = $_GET['product_id'];

$stmt = $pdo->prepare("SELECT product_id, product_name FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $d1 = isset($_POST['drop_test']) ? 1 : 0;
    $d2 = isset($_POST['water_resistance']) ? 1 : 0;
    $d3 = isset($_POST['material_strength']) ? 1 : 0;
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];
    $tested_by = $_SESSION['username'] ?? $_SESSION['admin_id'];

    $sql = "INSERT INTO durability_tests (product_id, drop_test, water_resistance, material_strength, status, remarks, tested_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$product_id, $d1, $d2, $d3, $status, $remarks, $tested_by]);

    header("Location: view_test_result.php?product_id=$product_id");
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
  font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
  color: var(--primary);
}
.test-form-title {
  color: var(--primary);
  font-weight: 800;
  font-size: 2rem;
  text-align: center;
  margin: 2.5rem 0 2rem 0;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.6rem;
}
.durability-form-card {
  background-color: var(--white);
  border-radius: 16px;
  border: 1.5px solid var(--divider);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  max-width: 520px;
  margin: auto;
  padding: 2rem;
}
.durability-product-info {
  font-weight: 600;
  color: var(--accent);
  font-size: 1.05rem;
  text-align: center;
  margin-bottom: 1.5rem;
}
.custom-checkbox {
  display: flex;
  align-items: center;
  gap: 0.7rem;
  font-weight: 600;
  font-size: 1.1rem;
  margin-bottom: 12px;
  cursor: pointer;
  color: var(--primary);
}
.custom-checkbox input[type="checkbox"] {
  width: 20px;
  height: 20px;
  appearance: none;
  background-color: #fff;
  border: 2px solid var(--accent);
  border-radius: 4px;
  position: relative;
}
.custom-checkbox input[type="checkbox"]:checked {
  background-color: var(--accent);
  border-color: var(--primary);
}
.custom-checkbox input[type="checkbox"]:checked:after {
  content: '✓';
  position: absolute;
  color: #fff;
  font-size: 1rem;
  left: 4px;
  top: 0px;
}
.form-label {
  font-weight: 600;
  color: var(--primary);
}
.form-control, .form-select {
  border-radius: 8px;
  border: 1.5px solid var(--divider);
  padding: 0.75rem 1rem;
  font-size: 1rem;
  color: var(--primary);
  background-color: #f9fafb;
}
.form-control:focus, .form-select:focus {
  border-color: var(--accent);
  outline: none;
  background-color: #fff;
}
.btn-primary {
  background: linear-gradient(90deg, var(--accent), var(--primary));
  border: none;
  color: #fff;
  font-weight: 700;
  padding: 0.85rem;
  font-size: 1.05rem;
  border-radius: 10px;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  transition: background 0.2s, transform 0.15s;
}
.btn-primary:hover {
  background: linear-gradient(90deg, var(--primary), var(--accent));
  transform: translateY(-1px);
}
@media (max-width: 700px) {
  .test-form-title {
    font-size: 1.4rem;
    margin: 1.2rem 0;
  }
  .durability-form-card {
    padding: 1.2rem 0.8rem;
  }
  .custom-checkbox {
    font-size: 1rem;
  }
}
</style>

<div class="container py-4">
  <div class="test-form-title"><i class="bi bi-hourglass-split"></i> Durability Test</div>
  <div class="durability-form-card">
    <div class="durability-product-info">
      Product: <?= htmlspecialchars($product['product_name']) ?> (ID: <?= htmlspecialchars($product['product_id']) ?>)
    </div>
    <form method="POST">
      <label class="custom-checkbox">
        <input type="checkbox" name="drop_test"> Drop Test
      </label>
      <label class="custom-checkbox">
        <input type="checkbox" name="water_resistance"> Water Resistance
      </label>
      <label class="custom-checkbox">
        <input type="checkbox" name="material_strength"> Material Strength
      </label>

      <div class="mb-3 mt-4">
        <label class="form-label">Status</label>
        <select name="status" required class="form-select">
          <option value="">Select</option>
          <option value="Pass">Pass</option>
          <option value="Fail">Fail</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Remarks</label>
        <textarea name="remarks" class="form-control" rows="3"></textarea>
      </div>

      <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Submit Final Test</button>
    </form>
  </div>
</div>
<?php include '../includes/footer_admin.php'; ?>

