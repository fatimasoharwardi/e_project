<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

$stmt = $pdo->query("SELECT p.*, u.name FROM products p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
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
.products-title {
  color: var(--accent);
  font-weight: 900;
  font-size: 2.1rem;
  letter-spacing: 0.5px;
  margin: 2.5rem 0 1.5rem 0;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.6rem;
}
.products-table {
  background: var(--white);
  border-radius: 18px;
  box-shadow: 0 10px 28px rgba(34, 39, 42, 0.08);
  padding: 2rem 1.2rem;
  max-width: 1100px;
  margin: 0 auto 3rem auto;
  border: 1px solid var(--divider);
}
.table {
  background: var(--white);
  border-radius: 12px;
  overflow: hidden;
  margin-top: 1rem;
}
.table thead {
  background-color: var(--charcoal-black-dark);
  color: #fff;
}
.table th, .table td {
  vertical-align: middle;
  text-align: center;
  padding: 0.7rem;
  font-size: 1.05rem;
  border-bottom: 1px solid var(--divider);
}
.table-hover tbody tr:hover {
  background-color: var(--charcoal-black-light);
  color: #fff;
  transition: all 0.3s ease-in-out;
}
img.product-img {
  max-width: 55px;
  max-height: 55px;
  border-radius: 8px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.08);
  transition: transform 0.25s ease;
}
img.product-img:hover {
  transform: scale(1.07);
}
.badge {
  font-size: 0.85rem;
  padding: 0.45em 0.75em;
  border-radius: 12px;
}
@media (max-width: 900px) {
  .products-table {
    padding: 0.8rem;
    max-width: 100%;
  }
  .products-title {
    font-size: 1.3rem;
  }
  .table th, .table td {
    font-size: 0.85rem;
    padding: 0.5rem;
  }
}
</style>

<div class="container-fluid px-0">
  <div class="products-title">
    <i class="bi bi-box-seam"></i> All Products
  </div>

  <div class="products-table">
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
                  <img src="<?= htmlspecialchars($p['product_image']) ?>" alt="Product Image" class="product-img">
                <?php else: ?>
                  <span class="text-muted">No Image</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($p['status'] == 'Passed'): ?>
                  <span class="badge bg-success">Passed</span>
                <?php elseif ($p['status'] == 'Failed'): ?>
                  <span class="badge bg-danger">Failed</span>
                <?php elseif (
                  $pdo->query("SELECT 1 FROM voltage_tests WHERE product_id = {$p['id']} LIMIT 1")->fetch() ||
                  $pdo->query("SELECT 1 FROM heat_tests WHERE product_id = {$p['id']} LIMIT 1")->fetch() ||
                  $pdo->query("SELECT 1 FROM durability_tests WHERE product_id = {$p['id']} LIMIT 1")->fetch()
                ): ?>
                  <span class="badge bg-info text-dark">Tested</span>
                <?php else: ?>
                  <span class="badge bg-warning text-dark">Pending</span>
                <?php endif; ?>
              </td>
              <td><?= !empty($p['test_id']) ? htmlspecialchars($p['test_id']) : '-' ?></td>
              <td><?= htmlspecialchars($p['company_name'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer_admin.php'; ?>

