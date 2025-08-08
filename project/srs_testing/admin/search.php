<?php 
include '../includes/auth_check.php'; 
include '../includes/db.php';  

if ($_SESSION['role'] !== 'admin') {     
    header("Location: ../login_admin.php");     
    exit(); 
}  

$where = []; 
$params = [];  

if (!empty($_GET['product_id'])) {     
    $where[] = "p.product_id = ?";     
    $params[] = $_GET['product_id']; 
} 
if (!empty($_GET['status'])) {     
    $where[] = "p.status = ?";     
    $params[] = $_GET['status']; 
}  

$sql = "SELECT p.*, u.name AS manufacturer FROM products p JOIN users u ON p.user_id = u.id"; 
if ($where) {     
    $sql .= " WHERE " . implode(" AND ", $where); 
} 
$sql .= " ORDER BY p.tested_at DESC";  

$stmt = $pdo->prepare($sql); 
$stmt->execute($params); 
$results = $stmt->fetchAll(); 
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
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: var(--charcoal-black);
  margin: 0;
  padding: 0;
}
.search-title {
  color: var(--accent);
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
.search-form-section {
  background: var(--white);
  border-radius: 18px;
  box-shadow: 0 8px 32px 0 rgba(34,39,42,0.08);
  padding: 2.2rem 1.2rem 1.2rem 1.2rem;
  margin: 0 auto 2.5rem auto;
  max-width: 900px;
}
.table {
  border-radius: 14px;
  overflow: hidden;
  margin-top: 1rem;
  background: var(--white);
  box-shadow: 0 2px 8px rgba(34,39,42,0.05);
}
.table thead {
  background-color: var(--charcoal-black-dark);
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
  box-shadow: 0 4px 12px rgba(34,39,42,0.08);
}
.badge-success {
  background-color: #28a745;
}
.badge-danger {
  background-color: #dc3545;
}
.badge-warning {
  background-color: #ffc107;
  color: var(--charcoal-black);
}
.form-control,
.form-select {
  border-radius: 10px;
  border: 1px solid var(--divider);
  font-size: 1rem;
}
.form-control:focus,
.form-select:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 0.15rem rgba(255,152,0,0.18);
}
.btn-primary {
  background-color: var(--accent);
  border: none;
  border-radius: 10px;
  font-weight: 600;
  font-size: 1rem;
  transition: all 0.3s ease;
}
.btn-primary:hover {
  background-color: #b45d0e;
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
@media (max-width: 1100px) {
  .search-form-section {
    padding: 1rem 0.2rem;
    max-width: 100%;
  }
  .table th,
  .table td {
    font-size: 0.97rem;
  }
}
@media (max-width: 700px) {
  .search-title {
    font-size: 1.3rem;
  }
  .search-form-section {
    padding: 0.5rem 0.1rem;
  }
  .table th,
  .table td {
    font-size: 0.89rem;
  }
  .search-form-section form .row.g-3 {
    flex-direction: column;
    gap: 0.7rem !important;
  }
  .search-form-section form .col-md-3,
  .search-form-section form .col-md-2 {
    width: 100%;
    max-width: 100%;
  }
}
.search-form-section form .row.g-3 {
  display: flex;
  flex-wrap: wrap;
  gap: 0.7rem;
  align-items: center;
  justify-content: flex-start;
}
.search-form-section form .col-md-3 {
  flex: 1 1 220px;
  min-width: 180px;
  margin-right: 0.5rem;
}
.search-form-section form .col-md-2 {
  flex: 1 1 150px;
  min-width: 120px;
  margin-right: 0.5rem;
}
.search-form-section form .col-md-2:last-child {
  margin-right: 0;
}
</style>

<div class="container-fluid px-0">
  <div class="search-title mb-4">
    <i class="bi bi-search"></i> Advanced Search & Filter
  </div>

  <div class="search-form-section mb-4">
    <form method="GET" class="row g-3">
      <div class="col-md-3">
        <input type="text" name="product_id" class="form-control" placeholder="Product ID" value="<?= htmlspecialchars($_GET['product_id'] ?? '') ?>">
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select">
          <option value="">Status</option>
          <option value="Passed" <?= (isset($_GET['status']) && $_GET['status'] == 'Passed') ? 'selected' : '' ?>>Passed</option>
          <option value="Failed" <?= (isset($_GET['status']) && $_GET['status'] == 'Failed') ? 'selected' : '' ?>>Failed</option>
          <option value="Pending" <?= (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
      </div>
    </form>
  </div>

  <?php if ($results): ?>
    <div class="search-form-section">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead>
            <tr>
              <th>Product ID</th>
              <th>Name</th>
              <th>Image</th>
              <th>Manufacturer</th>
              <th>Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($results as $row): ?>
              <tr>
                <td><?= htmlspecialchars($row['product_id']) ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td>
                  <?php if (!empty($row['product_image'])): ?>
                    <img src="<?= htmlspecialchars($row['product_image']) ?>" alt="Product Image" style="max-width:60px;max-height:60px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                  <?php else: ?>
                    <span class="text-muted">No Image</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['manufacturer']) ?></td>
                <td>
                  <?php if ($row['status'] == 'Passed'): ?>
                    <span class="badge bg-success">Passed</span>
                  <?php elseif ($row['status'] == 'Failed'): ?>
                    <span class="badge bg-danger">Failed</span>
                  <?php else: ?>
                    <span class="badge bg-warning text-dark">Pending</span>
                  <?php endif; ?>
                </td>
                <td><?= nl2br(htmlspecialchars($row['remarks'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php else: ?>
    <div class="text-center text-muted mb-5">No results found.</div>
  <?php endif; ?>
</div>
<?php include '../includes/footer_admin.php'; ?>

