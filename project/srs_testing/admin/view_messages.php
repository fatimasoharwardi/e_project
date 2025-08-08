<?php
session_start();
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

// Fetch all contact messages
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC");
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
  min-height: 100vh;
  font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
  color: var(--charcoal-black-dark);
}

.messages-title {
  color: var(--charcoal-black);
  font-weight: 900;
  font-size: 2.1rem;
  letter-spacing: 1px;
  margin: 2.5rem 0 2rem;
  text-align: center;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.7rem;
}

.messages-table {
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(34, 39, 42, 0.15);
  padding: 2.2rem 1.2rem;
  margin: 0 auto 2.5rem auto;
  max-width: 1100px;
}

.table {
  border-radius: 14px;
  overflow: hidden;
  margin-top: 1rem;
  background: linear-gradient(90deg, #ffffff 60%, #f0f2f4 100%);
  box-shadow: 0 2px 8px rgba(34, 39, 42, 0.07);
}

.table thead {
  background-color: var(--charcoal-black);
  color: #fff;
}

.table th, .table td {
  vertical-align: middle;
  font-size: 1.07rem;
  text-align: center;
  border-bottom: 1px solid var(--divider);
  padding: 0.75rem 0.5rem;
  font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
  color: var(--charcoal-black-dark);
}

.table-hover tbody tr:hover {
  background-color: #f2f3f5;
  transition: background 0.2s;
}

.view-btn {
  padding: 0.35rem 0.9rem;
  font-size: 0.94rem;
  font-weight: 600;
  border-radius: 8px;
  color: #fff;
  background: linear-gradient(135deg, var(--orange), var(--charcoal-black-light));
  border: none;
  text-decoration: none;
  transition: all 0.3s ease;
}

.view-btn:hover {
  background: linear-gradient(135deg, var(--charcoal-black-light), var(--orange));
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

@media (max-width: 1100px) {
  .messages-table {
    padding: 1rem 0.5rem;
    max-width: 100%;
  }
  .table th, .table td {
    font-size: 0.97rem;
  }
}

@media (max-width: 700px) {
  .messages-title {
    font-size: 1.3rem;
  }
  .messages-table {
    padding: 0.5rem;
  }
  .table th, .table td {
    font-size: 0.89rem;
  }
}
</style>

<div class="container-fluid px-0">
  <div class="messages-title mb-4">
    <i class="bi bi-envelope"></i> User Messages
  </div>

  <div class="messages-table">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>User ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($stmt as $row): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['user_id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td>
              <?php
                $msg = strip_tags($row['message']);
                echo htmlspecialchars(mb_strlen($msg) > 60 ? mb_substr($msg, 0, 60) . '...' : $msg);
              ?>
            </td>
            <td>
              <a href="view_message_detail.php?id=<?= $row['id'] ?>" class="view-btn">View</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer_admin.php'; ?>
