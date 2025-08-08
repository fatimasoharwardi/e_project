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
$stmt = $pdo->prepare("SELECT product_id, product_name, product_image FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();
$product_image = !empty($product['product_image']) ? $product['product_image'] : 'https://via.placeholder.com/120?text=No+Image';

// Fetch latest tests
$voltage = $pdo->prepare("SELECT * FROM voltage_tests WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
$voltage->execute([$product_id]);
$voltage = $voltage->fetch();

$heat = $pdo->prepare("SELECT * FROM heat_tests WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
$heat->execute([$product_id]);
$heat = $heat->fetch();

$durability = $pdo->prepare("SELECT * FROM durability_tests WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
$durability->execute([$product_id]);
$durability = $durability->fetch();

$latest_tested_at = null;
foreach (["voltage_tests", "heat_tests", "durability_tests"] as $tbl) {
    $row = $pdo->query("SELECT tested_at FROM $tbl WHERE product_id = $product_id ORDER BY tested_at DESC LIMIT 1")->fetch();
    if ($row && (!$latest_tested_at || strtotime($row['tested_at']) > strtotime($latest_tested_at))) {
        $latest_tested_at = $row['tested_at'];
    }
}
?>
<?php include '../includes/header.php'; ?>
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
  font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
}
.test-title {
  color: var(--charcoal-black);
  font-weight: 700;
  font-size: 2.1rem;
  margin: 2rem auto 1.5rem auto;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.7rem;
}
.test-title i {
  color: var(--orange);
}
.product-info-card {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.06);
  padding: 1.5rem;
  margin: 0 auto 2rem auto;
  max-width: 700px;
  display: flex;
  gap: 1.5rem;
  border: 1px solid var(--divider);
}
.product-info-img {
  width: 110px;
  height: 110px;
  object-fit: cover;
  border-radius: 14px;
  background: var(--background);
  border: 1.5px solid var(--divider);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}
.product-info-details {
  flex: 1;
}
.product-info-details h3 {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--charcoal-black);
  margin-bottom: 0.4rem;
}
.product-info-details .info-row {
  font-size: 1.05rem;
  color: var(--charcoal-black-light);
  margin-bottom: 0.18rem;
}
.product-info-details .info-row b {
  color: var(--orange);
}
.test-results-section {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.06);
  padding: 2rem 1.5rem;
  margin: 0 auto 2rem auto;
  max-width: 1000px;
  border: 1px solid var(--divider);
}
.test-results-grid {
  display: flex;
  gap: 2rem;
  flex-wrap: wrap;
  justify-content: center;
}
.test-block {
  flex: 1 1 280px;
  background: var(--background);
  border-radius: 14px;
  box-shadow: 0 2px 12px rgba(0,0,0,0.04);
  padding: 1.5rem;
  border: 1px solid var(--divider);
  transition: border 0.2s ease;
}
.test-block:hover {
  border: 1px solid var(--orange);
}
.test-header {
  font-size: 1.15rem;
  font-weight: 700;
  margin-bottom: 0.7rem;
  color: var(--charcoal-black);
  display: flex;
  gap: 0.5rem;
  align-items: center;
}
.test-header i {
  color: var(--orange);
}
.test-row {
  font-size: 1rem;
  margin-bottom: 0.4rem;
  color: var(--charcoal-black-dark);
}
.test-row b {
  min-width: 140px;
  display: inline-block;
  color: var(--charcoal-black-light);
}
.badge {
  font-size: 0.95rem;
  font-weight: 600;
  padding: 0.3rem 0.7rem;
  border-radius: 6px;
  display: inline-block;
}
.bg-success { background-color: #28a745; color: #fff; }
.bg-danger { background-color: #dc3545; color: #fff; }
.text-muted { color: #aaa !important; }
</style>

<div class="container py-4">
  <div class="test-title"><i class="bi bi-clipboard-data"></i> Test Results</div>
  <div class="product-info-card">
    <img src="<?= htmlspecialchars($product_image) ?>" alt="Product Image" class="product-info-img">
    <div class="product-info-details">
      <h3><?= htmlspecialchars($product['product_name']) ?></h3>
      <div class="info-row"><b>Product ID:</b> <?= htmlspecialchars($product['product_id']) ?></div>
      <?php if ($latest_tested_at): ?>
      <div class="info-row"><b>Test Date:</b> <?= htmlspecialchars($latest_tested_at) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="test-results-section">
    <div class="test-results-grid">
      <!-- Voltage Test -->
      <div class="test-block">
        <div class="test-header"><i class="bi bi-lightning-charge"></i> Voltage Test</div>
        <?php if ($voltage): ?>
          <div class="test-row"><b>Voltage Level:</b> <?= $voltage['voltage_level'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Voltage Stability:</b> <?= $voltage['voltage_stability'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Spike Protection:</b> <?= $voltage['voltage_spike_protection'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Status:</b> <span class="badge bg-<?= $voltage['status']=='Pass'?'success':'danger' ?>"><?= htmlspecialchars($voltage['status']) ?></span></div>
          <div class="test-row"><b>Remarks:</b> <?= nl2br(htmlspecialchars($voltage['remarks'])) ?></div>
        <?php else: ?>
          <div class="text-muted">No voltage test performed.</div>
        <?php endif; ?>
      </div>

      <!-- Heat Test -->
      <div class="test-block">
        <div class="test-header"><i class="bi bi-thermometer-half"></i> Heat Test</div>
        <?php if ($heat): ?>
          <div class="test-row"><b>Heat Resistance:</b> <?= $heat['heat_resistance'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Temperature Tolerance:</b> <?= $heat['temperature_tolerance'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Overheating Protection:</b> <?= $heat['overheating_protection'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Status:</b> <span class="badge bg-<?= $heat['status']=='Pass'?'success':'danger' ?>"><?= htmlspecialchars($heat['status']) ?></span></div>
          <div class="test-row"><b>Remarks:</b> <?= nl2br(htmlspecialchars($heat['remarks'])) ?></div>
        <?php else: ?>
          <div class="text-muted">No heat test performed.</div>
        <?php endif; ?>
      </div>

      <!-- Durability Test -->
      <div class="test-block">
        <div class="test-header"><i class="bi bi-hourglass-split"></i> Durability Test</div>
        <?php if ($durability): ?>
          <div class="test-row"><b>Drop Test:</b> <?= $durability['drop_test'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Water Resistance:</b> <?= $durability['water_resistance'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Material Strength:</b> <?= $durability['material_strength'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Status:</b> <span class="badge bg-<?= $durability['status']=='Pass'?'success':'danger' ?>"><?= htmlspecialchars($durability['status']) ?></span></div>
          <div class="test-row"><b>Remarks:</b> <?= nl2br(htmlspecialchars($durability['remarks'])) ?></div>
        <?php else: ?>
          <div class="text-muted">No durability test performed.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer_admin.php'; ?>

