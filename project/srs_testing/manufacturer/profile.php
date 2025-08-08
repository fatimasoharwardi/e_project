<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manufacturer') {
    header("Location: ../login_manufacturer.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $company_name = $_POST['company_name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $country = $_POST['country'];
    $website = $_POST['website'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];

    // Handle profile_pic upload
    $profile_pic = $user['profile_pic'];
    if (!empty($_FILES['profile_pic']['name'])) {
        $upload_dir = "../uploads/profile_pics/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_name = uniqid() . "_" . basename($_FILES['profile_pic']['name']);
        $tmp_name = $_FILES['profile_pic']['tmp_name'];
        $dest = $upload_dir . $file_name;
        if (move_uploaded_file($tmp_name, $dest)) {
            $profile_pic = $file_name;
        }
    }

    $sql = "UPDATE users SET name=?, email=?, company_name=?, address=?, phone=?, city=?, country=?, website=?, gender=?, birthday=?, profile_pic=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $name, $email, $company_name, $address, $phone, $city, $country, $website, $gender, $birthday, $profile_pic, $userId
    ]);
    header("Location: profile.php?updated=1");
    exit();
}

// Refresh user data after update
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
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
    }
    body {
      background-color: var(--background);
      color: var(--charcoal-black);
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      min-height: 100vh;
    }
    .profile-container {
      display: flex;
      gap: 2rem;
      max-width: 1100px;
      margin: 2rem auto;
      align-items: flex-start;
    }
    .profile-sidebar {
      background: #fff;
      color: var(--charcoal-black);
      padding: 2rem 1.2rem;
      border-radius: 18px;
      width: 30%;
      min-width: 260px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.10);
      text-align: center;
      border: 1.5px solid var(--divider);
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .profile-avatar img {
      border-radius: 50%;
      width: 120px;
      height: 120px;
      object-fit: cover;
      border: 3px solid var(--orange);
      margin-bottom: 1rem;
      background: var(--background);
      box-shadow: 0 2px 8px rgba(255,152,0,0.08);
    }
    .profile-name {
      font-size: 1.35rem;
      font-weight: 800;
      color: var(--orange);
      margin-bottom: 0.2rem;
      letter-spacing: 0.5px;
    }
    .profile-role {
      font-size: 1rem;
      font-weight: 600;
      color: var(--accent);
      margin-bottom: 0.7rem;
    }
    .profile-contact-list {
      list-style: none;
      padding: 0;
      margin: 1rem 0;
      text-align: left;
      width: 100%;
    }
    .profile-contact-list li {
      margin-bottom: 0.7rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: var(--charcoal-black-dark);
      font-size: 1.01rem;
    }
    .profile-sidebar .btn-edit,
    .profile-sidebar .btn-logout {
      width: 48%;
      display: inline-block;
      margin-top: 10px;
      margin-bottom: 0;
      font-size: 1.07rem;
      letter-spacing: 0.5px;
      font-weight: 700;
      border-radius: 8px;
      padding: 10px 0;
      box-shadow: 0 2px 8px rgba(255,152,0,0.08);
      transition: background 0.18s, color 0.18s;
    }
    .profile-sidebar .btn-edit {
      background-color: var(--orange);
      color: #fff;
      border: none;
      margin-right: 2%;
    }
    .profile-sidebar .btn-edit:hover {
      background-color: var(--charcoal-black);
      color: var(--accent);
    }
    .profile-sidebar .btn-logout {
      background-color: transparent;
      border: 1.5px solid var(--divider);
      color: var(--charcoal-black);
    }
    .profile-sidebar .btn-logout:hover {
      background-color: var(--orange);
      color: #fff;
      border-color: var(--orange);
    }
    .profile-main {
      width: 70%;
    }
    .profile-section {
      background: #fff;
      border-radius: 18px;
      padding: 1.5rem 1.2rem;
      margin-bottom: 1.5rem;
      box-shadow: 0 2px 10px rgba(34,39,42,0.10);
      border: 1.5px solid var(--divider);
      transition: box-shadow 0.18s;
    }
    .profile-section h5 {
      color: var(--accent);
      font-weight: 800;
      font-size: 1.15rem;
      margin-bottom: 1rem;
      letter-spacing: 0.5px;
    }
    .profile-label {
      color: var(--charcoal-black-dark);
      font-weight: 600;
      font-size: 1.01rem;
    }
    .profile-value {
      color: var(--charcoal-black);
      font-size: 1.01rem;
    }
    .profile-edit-input,
    .profile-edit-input:focus {
      background: var(--background);
      color: var(--charcoal-black);
      border: 1px solid var(--divider);
    }
    .profile-edit-modal {
      background: #fff;
      color: var(--charcoal-black);
      border-radius: 18px;
      border: 1.5px solid var(--divider);
      box-shadow: 0 4px 24px rgba(34,39,42,0.10);
    }
    .profile-edit-modal-header {
      background-color: var(--accent);
      color: #fff;
      border-bottom: 1px solid var(--divider);
      border-top-left-radius: 18px;
      border-top-right-radius: 18px;
    }
    .profile-edit-modal-title {
      color: #fff;
      font-weight: 800;
      letter-spacing: 1px;
    }
    .profile-edit-modal-body,
    .profile-edit-modal-footer {
      background-color: #fff;
      color: var(--charcoal-black);
      border-bottom-left-radius: 18px;
      border-bottom-right-radius: 18px;
    }
    .profile-edit-btn,
    .profile-edit-cancel {
      width: 48%;
      font-weight: 700;
      border-radius: 8px;
      padding: 10px 0;
      font-size: 1.07rem;
      letter-spacing: 0.5px;
      margin-top: 0;
      margin-bottom: 0;
      box-shadow: 0 2px 8px rgba(255,152,0,0.08);
      transition: background 0.18s, color 0.18s;
      display: inline-block;
    }
    .profile-edit-btn {
      background-color: var(--orange);
      color: #fff;
      border: none;
      margin-right: 2%;
    }
    .profile-edit-btn:hover {
      background-color: var(--charcoal-black);
      color: var(--accent);
    }
    .profile-edit-cancel {
      background-color: transparent;
      border: 1.5px solid var(--divider);
      color: var(--charcoal-black);
    }
    .profile-edit-cancel:hover {
      background-color: var(--orange);
      color: #fff;
      border-color: var(--orange);
    }
    .profile-actions {
      display: flex;
      gap: 4%;
      margin-top: 18px;
    }
    @media (max-width: 900px) {
      .profile-container {
        flex-direction: column;
        padding: 1rem;
      }
      .profile-sidebar, .profile-main {
        width: 100%;
      }
      .profile-actions {
        flex-direction: column;
        gap: 10px;
      }
      .profile-sidebar .btn-edit,
      .profile-sidebar .btn-logout,
      .profile-edit-btn,
      .profile-edit-cancel {
        width: 100%;
        margin-right: 0;
      }
    }
    @media (max-width: 600px) {
      .profile-section, .profile-sidebar {
        padding: 0.8rem 0.5rem;
      }
      .profile-container {
        gap: 1rem;
      }
    }
  </style>
</head>
<body>
<?php include_once __DIR__ . '/../includes/header_manufacturer.php'; ?>

<?php if (isset($_GET['updated'])): ?>
  <div id="profile-updated-alert" class="alert alert-success text-center" style="max-width:480px;margin:1.2rem auto;">✅ Profile updated successfully!</div>
  <script>
    setTimeout(function() {
      var alertBox = document.getElementById('profile-updated-alert');
      if (alertBox) alertBox.style.display = 'none';

      // Remove `?updated=1` from URL without refreshing
      if (window.history.replaceState) {
        const cleanUrl = window.location.href.split('?')[0];
        window.history.replaceState(null, null, cleanUrl);
      }
    }, 5000);
  </script>
<?php endif; ?>

<div class="profile-container">
  <!-- Sidebar -->
  <div class="profile-sidebar">
    <div class="profile-avatar">
      <?php
        $profile_pic = !empty($user['profile_pic']) ? "../uploads/profile_pics/" . htmlspecialchars($user['profile_pic']) : "../assets/default_user.png";
      ?>
      <img src="<?= $profile_pic ?>" alt="Profile Picture" class="img-thumbnail rounded-circle">
    </div>
    <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
    <div class="profile-role"><i class="bi bi-person-badge"></i> <?= ucfirst($user['role']) ?></div>
    <div class="d-flex justify-content-between w-100" style="gap:4%;">
      <a href="#editProfileModal" data-bs-toggle="modal" class="btn btn-primary btn-edit"><i class="bi bi-pencil"></i> Edit Profile</a>
      <a href="../logout.php" class="btn btn-outline-danger btn-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
    <ul class="profile-contact-list">
      <li><i class="bi bi-envelope"></i> <span><?= htmlspecialchars($user['email']) ?></span></li>
      <li><i class="bi bi-telephone"></i> <span><?= htmlspecialchars($user['phone'] ?? '-') ?></span></li>
      <li><i class="bi bi-building"></i> <span><?= htmlspecialchars($user['company_name']) ?></span></li>
      <li><i class="bi bi-geo-alt"></i> <span><?= htmlspecialchars($user['city']) ?></span></li>
    </ul>
  </div>
  <!-- Main Details -->
  <div class="profile-main">
    <div class="profile-section">
      <h5><i class="bi bi-person-lines-fill"></i> Personal Information</h5>
      <div class="row">
        <div class="col-md-6">
          <span class="profile-label">Full Name:</span>
          <span class="profile-value"><?= htmlspecialchars($user['name']) ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Gender:</span>
          <span class="profile-value"><?= htmlspecialchars($user['gender']) ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Date of Birth:</span>
          <span class="profile-value"><?= htmlspecialchars($user['birthday']) ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Email:</span>
          <span class="profile-value"><?= htmlspecialchars($user['email']) ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Phone:</span>
          <span class="profile-value"><?= htmlspecialchars($user['phone'] ?? '-') ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Company Name:</span>
          <span class="profile-value"><?= htmlspecialchars($user['company_name']) ?></span>
        </div>
        <div class="col-md-12">
          <span class="profile-label">Address:</span>
          <span class="profile-value"><?= htmlspecialchars($user['address']) ?></span>
        </div>
      </div>
    </div>
    <div class="profile-section">
      <h5><i class="bi bi-person-vcard"></i> Account Info</h5>
      <div class="row">
        <div class="col-md-6">
          <span class="profile-label">Username:</span>
          <span class="profile-value"><?= htmlspecialchars($user['name']) ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Registration Date:</span>
          <span class="profile-value"><?= htmlspecialchars($user['created_at']) ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Account Status:</span>
          <span class="profile-value"><?= isset($user['status']) ? htmlspecialchars(ucfirst($user['status'])) : 'Active' ?></span>
        </div>
        <div class="col-md-6">
          <span class="profile-label">Last Login:</span>
          <span class="profile-value"><?= htmlspecialchars($user['last_login'] ?? '-') ?></span>
        </div>
      </div>
    </div>
    <div class="profile-section">
      <h5><i class="bi bi-file-earmark-image"></i> Uploaded Documents</h5>
      <div>
        <span class="profile-label">Profile Picture:</span>
        <img src="<?= $profile_pic ?>" alt="Profile Picture" class="img-thumbnail rounded-circle" style="width:70px;height:70px;">
      </div>
      <!-- Add more document fields here if needed -->
    </div>
    <div class="profile-actions d-flex justify-content-between">
      <a href="#editProfileModal" data-bs-toggle="modal" class="btn btn-primary profile-edit-btn"><i class="bi bi-pencil"></i> Edit Profile</a>
      <a href="../logout.php" class="btn btn-outline-danger profile-edit-cancel"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content profile-edit-modal">
      <form action="profile.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header profile-edit-modal-header">
          <h5 class="modal-title profile-edit-modal-title" id="editProfileModalLabel"><i class="bi bi-pencil"></i> Edit Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body profile-edit-modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Company Name</label>
              <input type="text" name="company_name" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['company_name']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">City</label>
              <input type="text" name="city" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Country</label>
              <input type="text" name="country" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['country'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Website</label>
              <input type="text" name="website" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['website'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select profile-edit-input">
                <option value="Male" <?= (isset($user['gender']) && $user['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= (isset($user['gender']) && $user['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= (isset($user['gender']) && $user['gender'] == 'Other') ? 'selected' : '' ?>>Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Birthday</label>
              <input type="date" name="birthday" class="form-control profile-edit-input" value="<?= htmlspecialchars($user['birthday'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Profile Picture</label>
              <input type="file" name="profile_pic" class="form-control profile-edit-input">
            </div>
          </div>
        </div>
        <div class="modal-footer profile-edit-modal-footer d-flex justify-content-between">
          <button type="submit" class="btn btn-primary profile-edit-btn"><i class="bi bi-check-circle"></i> Save Changes</button>
          <button type="button" class="btn btn-outline-danger profile-edit-cancel" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
