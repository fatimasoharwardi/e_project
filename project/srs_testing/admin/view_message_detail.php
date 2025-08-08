<?php
session_start();
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

if (!isset($_GET['id'])) die("Message ID missing");
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) die("Message not found");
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
  font-family: 'Segoe UI', Arial, sans-serif;
  margin: 0;
  padding: 0;
}

.msg-detail-card {
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(34, 39, 42, 0.15);
  padding: 2.2rem 2rem;
  margin: 3rem auto;
  max-width: 620px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.msg-detail-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 26px rgba(34, 39, 42, 0.2);
}

.msg-detail-title {
  color: var(--charcoal-black);
  font-weight: 800;
  font-size: 1.7rem;
  margin-bottom: 1.8rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.6rem;
}

.msg-detail-title i {
  color: var(--orange);
}

.msg-detail-label {
  font-weight: 700;
  color: var(--charcoal-black-dark);
  margin-bottom: 0.25rem;
}

.msg-detail-value {
  font-size: 1.08rem;
  color: var(--charcoal-black-light);
  margin-bottom: 1.2rem;
  word-break: break-word;
}

.back-btn {
  display: inline-block;
  margin-top: 1.5rem;
  padding: 0.6rem 1.6rem;
  background: linear-gradient(90deg, var(--orange), var(--charcoal-black-light));
  border-radius: 10px;
  color: white;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.3s ease;
}

.back-btn:hover {
  background: linear-gradient(90deg, var(--charcoal-black-light), var(--orange));
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
}
</style>

<div class="msg-detail-card">
  <div class="msg-detail-title"><i class="bi bi-envelope-fill"></i> Message Detail</div>
  
  <div class="msg-detail-label">User ID:</div>
  <div class="msg-detail-value"><?= htmlspecialchars($row['user_id']) ?></div>
  
  <div class="msg-detail-label">Name:</div>
  <div class="msg-detail-value"><?= htmlspecialchars($row['name']) ?></div>
  
  <div class="msg-detail-label">Email:</div>
  <div class="msg-detail-value"><?= htmlspecialchars($row['email']) ?></div>
  
  <div class="msg-detail-label">Subject:</div>
  <div class="msg-detail-value"><?= htmlspecialchars($row['subject']) ?></div>
  
  <div class="msg-detail-label">Message:</div>
  <div class="msg-detail-value"><?= nl2br(htmlspecialchars($row['message'])) ?></div>

  <a href="messages.php" class="back-btn"><i class="bi bi-arrow-left-circle"></i> Back to Messages</a>
</div>

<?php include '../includes/footer_admin.php'; ?>

