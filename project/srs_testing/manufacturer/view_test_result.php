<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manufacturer') {
    header("Location: ../login_manufacturer.php");
    exit();
}

if (!isset($_GET['product_id'])) die("Product ID missing");
$product_id = $_GET['product_id'];

// Check product ownership and fetch all product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();
if (!$product || $product['user_id'] != $_SESSION['user_id']) {
    die("Unauthorized access");
}

// Fetch latest voltage test
$vtest = $pdo->prepare("SELECT * FROM voltage_tests WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
$vtest->execute([$product_id]);
$voltage = $vtest->fetch();

// Fetch latest heat test
$htest = $pdo->prepare("SELECT * FROM heat_tests WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
$htest->execute([$product_id]);
$heat = $htest->fetch();

// Fetch latest durability test
$dtest = $pdo->prepare("SELECT * FROM durability_tests WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
$dtest->execute([$product_id]);
$durability = $dtest->fetch();

// Fetch latest tested_at from any test table for this product
$latest_tested_at = null;
foreach (['voltage_tests', 'heat_tests', 'durability_tests'] as $tbl) {
    $cols = $pdo->query("SHOW COLUMNS FROM $tbl LIKE 'tested_at'")->fetch();
    if ($cols) {
        $row = $pdo->query("SELECT tested_at FROM $tbl WHERE product_id = $product_id ORDER BY tested_at DESC LIMIT 1")->fetch();
        if ($row && !empty($row['tested_at']) && (!$latest_tested_at || strtotime($row['tested_at']) > strtotime($latest_tested_at))) {
            $latest_tested_at = $row['tested_at'];
        }
    }
}

// --- Custom: Show alert if any test failed ---
$failedTests = [];
if ($voltage && strtolower($voltage['status']) === 'fail') $failedTests[] = 'Voltage Test';
if ($heat && strtolower($heat['status']) === 'fail') $failedTests[] = 'Heat Test';
if ($durability && strtolower($durability['status']) === 'fail') $failedTests[] = 'Durability Test';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Test Results</title>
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
      --white: #fff;
    }
    body {
      background: var(--background);
      min-height: 100vh;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      font-size: 1.04rem;
      font-weight: 400;
      letter-spacing: 0.01em;
      color: var(--charcoal-black);
    }
    .test-title {
      color: var(--accent);
      font-weight: 900;
      font-size: 2.1rem;
      letter-spacing: 0.7px;
      margin: 2.2rem auto 1.5rem auto;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.7rem;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    }
    .product-info-card {
      background: var(--white);
      border-radius: 14px;
      box-shadow: 0 4px 18px 0 rgba(34,39,42,0.09);
      padding: 1.1rem 1.2rem;
      margin: 0 auto 1.5rem auto;
      max-width: 650px;
      display: flex;
      gap: 1.1rem;
      align-items: center;
      font-weight: 400;
    }
    .product-info-img {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: 10px;
      background: #f7fafc;
      border: 1px solid var(--divider);
      flex-shrink: 0;
    }
    .product-info-details {
      flex: 1;
    }
    .product-info-details h3 {
      font-size: 1.09rem;
      font-weight: 400;
      color: var(--charcoal-black-dark);
      margin-bottom: 0.2rem;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    }
    .product-info-details .info-row {
      font-size: 0.98rem;
      color: var(--accent);
      margin-bottom: 0.13rem;
      font-weight: 400;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    }
    .test-results-section {
      background: var(--white);
      border-radius: 14px;
      box-shadow: 0 4px 18px 0 rgba(34,39,42,0.09);
      padding: 1.5rem 1.2rem 1.2rem 1.2rem;
      margin: 0 auto 2rem auto;
      max-width: 900px;
    }
    .test-results-grid {
      display: flex;
      gap: 2rem;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    .test-block {
      flex: 1 1 250px;
      min-width: 250px;
      background: var(--background);
      border-radius: 10px;
      box-shadow: 0 2px 8px 0 rgba(34,39,42,0.07);
      padding: 1.1rem 1rem 1rem 1rem;
      margin-bottom: 1.2rem;
      border: 1px solid var(--divider);
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
    .test-block .test-header {
      font-size: 1.08rem;
      font-weight: 600;
      margin-bottom: 0.7rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .test-block .test-header.voltage { color: var(--accent); }
    .test-block .test-header.heat { color: #b8860b; }
    .test-block .test-header.durability { color: #218838; }
    .test-block .test-row {
      font-size: 0.97rem;
      color: var(--charcoal-black-dark);
      margin-bottom: 0.18rem;
      font-weight: 400;
      display: flex;
      gap: 0.5rem;
    }
    .test-block .test-row b {
      min-width: 120px;
      font-weight: 500;
      color: var(--accent);
    }
    .test-block .badge {
      font-size: 0.93rem;
      font-weight: 400;
      border-radius: 7px;
      padding: 0.18em 0.8em;
      margin-bottom: 0.3rem;
      display: inline-block;
      text-transform: capitalize;
      letter-spacing: 0.1px;
      box-shadow: 0 1px 3px var(--divider);
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    }
    .test-block .badge-success {
      background-color: #28a745;
      color: #fff;
    }
    .test-block .badge-danger {
      background-color: #dc3545;
      color: #fff;
    }
    .test-block .text-muted {
      font-size: 0.95rem;
      color: #b2bec3 !important;
      margin-top: 0.5rem;
    }
    @media (max-width: 900px) {
      .test-results-grid {
        flex-direction: column;
        gap: 1.2rem;
      }
      .test-block {
        min-width: 0;
        width: 100%;
      }
    }
    @media (max-width: 700px) {
      .test-title {
        font-size: 1.05rem;
        padding: 0.7rem 0.2rem;
      }
      .product-info-card {
        flex-direction: column;
        align-items: flex-start;
        max-width: 98vw;
        gap: 0.6rem;
      }
      .product-info-img {
        width: 65px;
        height: 65px;
      }
      .test-block .test-header {
        font-size: 0.98rem;
      }
      .test-block .test-row {
        font-size: 0.89rem;
      }
    }
  </style>
</head>
<body>
<?php include_once __DIR__ . '/../includes/header_manufacturer.php'; ?>

<?php if (!empty($failedTests)): ?>
  <div class="alert alert-danger d-flex align-items-center" role="alert" style="max-width:700px;margin:32px auto 0 auto;">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <div>
      <b>Alert:</b> Your product <b><?= htmlspecialchars($product['product_name']) ?></b> has failed the following test<?= count($failedTests) > 1 ? 's' : '' ?>:
      <b><?= htmlspecialchars(implode(', ', $failedTests)) ?></b>. Please review the test results and take corrective action.
    </div>
  </div>
<?php endif; ?>

<div class="container py-4">
  <div class="test-title mb-4"><i class="bi bi-clipboard-data"></i> Test Results</div>
  <!-- Product Info Section -->
  <div class="product-info-card">
    <img src="<?= !empty($product['product_image']) ? htmlspecialchars($product['product_image']) : 'https://via.placeholder.com/120?text=No+Image' ?>" alt="Product Image" class="product-info-img">
    <div class="product-info-details">
      <h3><?= htmlspecialchars($product['product_name']) ?></h3>
      <div class="info-row"><b>Product ID:</b> <?= htmlspecialchars($product['product_id']) ?></div>
      <?php if (!empty($product['revision'])): ?>
        <div class="info-row"><b>Revision:</b> <?= htmlspecialchars($product['revision']) ?></div>
      <?php endif; ?>
      <?php if (!empty($product['manufacturer_number'])): ?>
        <div class="info-row"><b>Manufacturer Number:</b> <?= htmlspecialchars($product['manufacturer_number']) ?></div>
      <?php endif; ?>
      <?php if (!empty($product['test_id'])): ?>
        <div class="info-row"><b>Test ID:</b> <?= htmlspecialchars($product['test_id']) ?></div>
      <?php endif; ?>
      <!-- Add more fields as needed -->
    </div>
  </div>
  <!-- Test Results Section -->
  <div class="test-results-section">
    <div class="test-results-grid">
      <!-- Voltage Test -->
      <div class="test-block">
        <div class="test-header voltage"><i class="bi bi-lightning-charge"></i> Voltage Test</div>
        <?php if ($voltage): ?>
          <div class="test-row"><b>Voltage Level:</b> <?= $voltage['voltage_level'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Voltage Stability:</b> <?= $voltage['voltage_stability'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Spike Protection:</b> <?= $voltage['voltage_spike_protection'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Status:</b> <span class="badge badge-<?= $voltage['status']=='Pass'?'success':'danger' ?>"><?= htmlspecialchars($voltage['status']) ?></span></div>
          <div class="test-row"><b>Remarks:</b> <?= nl2br(htmlspecialchars($voltage['remarks'])) ?></div>
        <?php else: ?>
          <div class="text-muted">No voltage test performed.</div>
        <?php endif; ?>
      </div>
      <!-- Heat Test -->
      <div class="test-block">
        <div class="test-header heat"><i class="bi bi-thermometer-half"></i> Heat Test</div>
        <?php if ($heat): ?>
          <div class="test-row"><b>Heat Resistance:</b> <?= $heat['heat_resistance'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Temperature Tolerance:</b> <?= $heat['temperature_tolerance'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Overheating Protection:</b> <?= $heat['overheating_protection'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Status:</b> <span class="badge badge-<?= $heat['status']=='Pass'?'success':'danger' ?>"><?= htmlspecialchars($heat['status']) ?></span></div>
          <div class="test-row"><b>Remarks:</b> <?= nl2br(htmlspecialchars($heat['remarks'])) ?></div>
        <?php else: ?>
          <div class="text-muted">No heat test performed.</div>
        <?php endif; ?>
      </div>
      <!-- Durability Test -->
      <div class="test-block">
        <div class="test-header durability"><i class="bi bi-hourglass-split"></i> Durability Test</div>
        <?php if ($durability): ?>
          <div class="test-row"><b>Drop Test:</b> <?= $durability['drop_test'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Water Resistance:</b> <?= $durability['water_resistance'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Material Strength:</b> <?= $durability['material_strength'] ? 'Yes' : 'No' ?></div>
          <div class="test-row"><b>Status:</b> <span class="badge badge-<?= $durability['status']=='Pass'?'success':'danger' ?>"><?= htmlspecialchars($durability['status']) ?></span></div>
          <div class="test-row"><b>Remarks:</b> <?= nl2br(htmlspecialchars($durability['remarks'])) ?></div>
        <?php else: ?>
          <div class="text-muted">No durability test performed.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>
