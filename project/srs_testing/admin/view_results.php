<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

// Get all products with manufacturer name
$stmt = $pdo->query("SELECT p.*, u.name AS manufacturer_name FROM products p LEFT JOIN users u ON p.user_id = u.id");
$products = $stmt->fetchAll();

function getTestStatus($pdo, $table, $product_id) {
    $q = $pdo->prepare("SELECT status FROM $table WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
    $q->execute([$product_id]);
    $row = $q->fetch();
    return $row ? $row['status'] : 'Pending';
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

.pending-title {
  color: var(--charcoal-black);
  font-weight: 900;
  font-size: 2.1rem;
  letter-spacing: 1px;
  margin-bottom: 2.2rem;
  margin-top: 2.5rem;
  text-align: center;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.7rem;
}

.pending-table {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.06);
  padding: 2.2rem 1.2rem 1.2rem 1.2rem;
  margin: 0 auto 2.5rem auto;
  max-width: 1200px;
  border: 1px solid var(--divider);
}

.table {
  border-radius: 14px;
  overflow: hidden;
  margin-top: 1rem;
  background: var(--background);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.table thead {
  background-color: var(--charcoal-black);
  color: #fff;
}

.table th,
.table td {
  vertical-align: middle;
  font-size: 1.07rem;
  text-align: center;
  border-bottom: 1px solid var(--divider);
  padding: 0.75rem 0.5rem;
}

.table-hover tbody tr {
  transition: all 0.3s ease;
}

.table-hover tbody tr:hover {
  background-color: var(--charcoal-black-light);
  color: #fff;
  transform: scale(1.01);
  cursor: pointer;
}

.badge {
  padding: 6px 10px;
  font-size: 0.85rem;
  border-radius: 8px;
  transition: all 0.2s ease;
}

.badge-success {
  background-color: #28a745 !important;
}

.badge-danger {
  background-color: #dc3545 !important;
}

.badge-secondary {
  background-color: var(--divider) !important;
  color: var(--charcoal-black-dark);
}

.badge:hover {
  box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
}

.btn-warning {
  background-color: var(--orange);
  border: none;
  color: #fff;
  transition: all 0.3s ease;
}

.btn-info {
  background-color: var(--charcoal-black-light);
  border: none;
  color: #fff;
  transition: all 0.3s ease;
}

.btn-warning:hover {
  background-color: #e68900;
  transform: scale(1.05);
}

.btn-info:hover {
  background-color: #1a1d1f;
  transform: scale(1.05);
  color: #fff;
}

@media (max-width: 1200px) {
  .pending-table {
    padding: 1rem 0.2rem;
    max-width: 100%;
  }

  .table th,
  .table td {
    font-size: 0.97rem;
  }
}

@media (max-width: 700px) {
  .pending-title {
    font-size: 1.3rem;
  }

  .pending-table {
    padding: 0.5rem 0.1rem;
  }

  .table th,
  .table td {
    font-size: 0.89rem;
  }
}
</style>

<div class="container-fluid px-0">
  <div class="pending-title mb-4">
    <i class="bi bi-clipboard-data"></i> Test Results Overview
  </div>
  <div class="pending-table">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>Test ID</th>
            <th>Product Name</th>
            <th>Image</th>
            <th>Manufacturer</th>
            <th>Voltage Test</th>
            <th>Heat Test</th>
            <th>Durability Test</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><?= htmlspecialchars($p['test_id'] ?? '-') ?></td>
              <td><?= htmlspecialchars($p['product_name']) ?></td>
              <td>
                <?php if (!empty($p['product_image'])): ?>
                  <img src="<?= htmlspecialchars($p['product_image']) ?>" alt="Product Image" style="max-width:60px;max-height:60px;border-radius:8px;box-shadow:0 2px 8px rgba(39,70,144,0.07);">
                <?php else: ?>
                  <span class="text-muted">No Image</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($p['manufacturer_name'] ?? '-') ?></td>
              <td>
                <?php
                  $status = getTestStatus($pdo, 'voltage_tests', $p['id']);
                  $badge = $status === 'Pass' ? 'success' : ($status === 'Fail' ? 'danger' : 'secondary');
                ?>
                <span class="badge bg-<?= $badge ?>"><?= $status ?></span>
              </td>
              <td>
                <?php
                  $status = getTestStatus($pdo, 'heat_tests', $p['id']);
                  $badge = $status === 'Pass' ? 'success' : ($status === 'Fail' ? 'danger' : 'secondary');
                ?>
                <span class="badge bg-<?= $badge ?>"><?= $status ?></span>
              </td>
              <td>
                <?php
                  $status = getTestStatus($pdo, 'durability_tests', $p['id']);
                  $badge = $status === 'Pass' ? 'success' : ($status === 'Fail' ? 'danger' : 'secondary');
                ?>
                <span class="badge bg-<?= $badge ?>"><?= $status ?></span>
              </td>
              <td>
                <a href="update_test.php?product_id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Update</a>
                <a href="view_test_result.php?product_id=<?= $p['id'] ?>" class="btn btn-info btn-sm">View Test</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../includes/footer_admin.php'; ?>

