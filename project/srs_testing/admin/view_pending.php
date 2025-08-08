<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

$stmt = $pdo->query("
    SELECT p.*, u.name
    FROM products p
    JOIN users u ON p.user_id = u.id
    WHERE 
    NOT EXISTS (SELECT 1 FROM voltage_tests v WHERE v.product_id = p.id)
    AND NOT EXISTS (SELECT 1 FROM heat_tests h WHERE h.product_id = p.id)
    AND NOT EXISTS (SELECT 1 FROM durability_tests d WHERE d.product_id = p.id)
    ORDER BY p.created_at DESC
");
$products = $stmt->fetchAll();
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
  --white: #fff;
}
body {
  background: var(--background);
  font-family: 'Segoe UI', sans-serif;
  color: var(--charcoal-black);
}
.pending-title {
  color: var(--accent);
  font-weight: 900;
  font-size: 2.1rem;
  margin: 2.5rem 0 2rem;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.7rem;
}
.pending-table {
  background: var(--white);
  border-radius: 18px;
  box-shadow: 0 10px 28px rgba(34, 39, 42, 0.08);
  padding: 2rem 1.2rem;
  margin: 0 auto 3rem auto;
  max-width: 1080px;
  border: 1px solid var(--divider);
}
.table {
  border-radius: 12px;
  background: var(--white);
  box-shadow: 0 2px 8px rgba(34, 39, 42, 0.07);
  overflow: hidden;
}
.table thead {
  background-color: var(--charcoal-black-dark);
  color: var(--white);
}
.table th, .table td {
  vertical-align: middle;
  font-size: 1.05rem;
  text-align: center;
  padding: 0.7rem;
  border-bottom: 1px solid var(--divider);
}
.table-hover tbody tr:hover {
  background-color: var(--charcoal-black-light);
  color: #fff;
  transition: background 0.3s ease;
}
.btn-primary {
  background: var(--accent);
  border: none;
  padding: 0.45rem 1.1rem;
  font-size: 0.9rem;
  font-weight: 600;
  border-radius: 8px;
  color: var(--white);
  transition: background 0.2s;
}
.btn-primary:hover {
  background-color: #fb8c00;
}
.badge.bg-warning {
  font-size: 0.9rem;
  border-radius: 6px;
  padding: 0.35rem 0.7rem;
}
@media (max-width: 900px) {
  .pending-table {
    padding: 1rem 0.5rem;
    max-width: 100%;
  }
  .pending-title {
    font-size: 1.5rem;
  }
  .table th, .table td {
    font-size: 0.9rem;
    padding: 0.5rem;
  }
}
</style>

<div class="container-fluid px-0">
  <div class="pending-title">
    <i class="bi bi-hourglass-split"></i> Pending Products for Testing
  </div>

  <div class="pending-table">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>Product ID</th>
            <th>Manufacturer</th>
            <th>Product Name</th>
            <th>Image</th>
            <th>Status</th>
            <th>Test ID</th>
            <th>Company</th>
            <th>Test</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['product_id']) ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['product_name']) ?></td>
            <td>
              <?php if (!empty($p['product_image'])): ?>
                <img src="<?= htmlspecialchars($p['product_image']) ?>" alt="Product Image" style="max-width:60px;max-height:60px;border-radius:8px;box-shadow:0 2px 8px rgba(30, 58, 138, 0.1);">
              <?php elseif (!empty($p['image'])): ?>
                <img src="<?= htmlspecialchars($p['image']) ?>" alt="Product Image" style="max-width:60px;max-height:60px;border-radius:8px;box-shadow:0 2px 8px rgba(30, 58, 138, 0.1);">
              <?php else: ?>
                <span class="text-muted">No Image</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge bg-warning text-dark">Pending</span>
            </td>
            <td>
              <?= !empty($p['test_id']) ? htmlspecialchars($p['test_id']) : '-' ?>
            </td>
            <td><?= htmlspecialchars($p['company_name'] ?? '-') ?></td>
            <td>
              <a href="test_voltage.php?product_id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">Test</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer_admin.php'; ?>

