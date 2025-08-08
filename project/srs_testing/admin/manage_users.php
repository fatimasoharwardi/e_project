<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY id DESC");
$users = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<style>
:root {
  --primary: #2d2b2a;
  --accent: #d97e1a;
  --bg-light: #f8f9fa;
  --white: #ffffff;
  --divider: #D6D6D6;
}

body {
  background-color: var(--bg-light);
  font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
  color: var(--primary);
}

.users-title {
  font-size: 2rem;
  font-weight: 800;
  text-align: center;
  margin: 2rem auto 1.5rem auto;
  color: var(--primary);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.6rem;
}

.users-title .bi {
  color: var(--accent);
  font-size: 2.2rem;
}

.users-table {
  background: var(--white);
  border-radius: 16px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  padding: 1.8rem 1rem;
  margin: 0 auto 2.5rem auto;
  max-width: 1000px;
  border: 1px solid var(--divider);
}

.table {
  border-radius: 12px;
  overflow: hidden;
  margin-top: 1rem;
  background: var(--white);
}

.table thead {
  background-color: var(--primary);
  color: #fff;
}

.table th, .table td {
  text-align: center;
  vertical-align: middle;
  font-size: 1.05rem;
  padding: 0.7rem;
  border-bottom: 1px solid var(--divider);
}

.table-hover tbody tr:hover {
  background-color: #eeeeee;
  transition: background 0.2s ease;
}

.btn-danger {
  background-color: var(--primary);
  border: none;
  font-weight: 600;
  padding: 0.4rem 1rem;
  font-size: 0.95rem;
  border-radius: 8px;
  color: #fff;
  transition: background 0.2s;
}

.btn-danger:hover {
  background-color: var(--accent);
  color: #fff;
}

@media (max-width: 1100px) {
  .users-table {
    padding: 1rem 0.5rem;
    max-width: 100%;
  }
  .table th, .table td {
    font-size: 0.95rem;
  }
}

@media (max-width: 700px) {
  .users-title {
    font-size: 1.4rem;
    padding: 0 1rem;
  }
  .table th, .table td {
    font-size: 0.85rem;
    padding: 0.5rem;
  }
}
</style>

<div class="container-fluid px-0">
  <div class="users-title">
    <i class="bi bi-people"></i> Manage Users
  </div>
  <div class="users-table">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Birthday</th>
            <th>Company</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['gender'] ?? '') ?></td>
            <td><?= htmlspecialchars($u['birthday'] ?? '') ?></td>
            <td><?= htmlspecialchars($u['company_name'] ?? $u['company'] ?? '') ?></td>
            <td>
              <a href="delete_user.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer_admin.php'; ?>
