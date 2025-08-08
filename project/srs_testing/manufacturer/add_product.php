<?php
include '../includes/auth_check.php';
include '../includes/db.php';
if ($_SESSION['role'] !== 'manufacturer') {
    header("Location: ../login_manufacturer.php");
    exit();
}

if (isset($_POST['add'])) {
    // Auto generate 10 digit unique product ID
    $product_id = str_pad(mt_rand(1, 9999999999), 10, '0', STR_PAD_LEFT);

    // Auto generate 12 digit unique test ID for products table only
    function generateTestId($pdo) {
        do {
            $test_id = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
            // Check only in products table for uniqueness
            $q = $pdo->prepare("SELECT 1 FROM products WHERE test_id = ?");
            $q->execute([$test_id]);
            $exists = $q->fetch();
        } while ($exists);
        return $test_id;
    }
    $test_id = generateTestId($pdo);

    $name = trim($_POST['product_name']);
    $desc = trim($_POST['description']);
    $code = trim($_POST['product_code']);
    $rev = trim($_POST['revision']);
    $manu = trim($_POST['manufacture_no']);

    // Handle image upload
    $imagePath = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $imgTmp = $_FILES['product_image']['tmp_name'];
        $imgName = uniqid('prod_') . '_' . basename($_FILES['product_image']['name']);
        $imgDest = '../uploads/' . $imgName;
        if (move_uploaded_file($imgTmp, $imgDest)) {
            $imagePath = $imgDest;
        }
    }

    // Insert product with test_id
    $stmt = $pdo->prepare("INSERT INTO products 
        (user_id, product_id, product_name, description, product_code, revision, manufacture_no, status, product_image, test_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', ?, ?)");

    if ($stmt->execute([$_SESSION['user_id'], $product_id, $name, $desc, $code, $rev, $manu, $imagePath, $test_id])) {
        $msg = "✅ Product added successfully. <br>Product ID: <b>$product_id</b><br>Test ID: <b>$test_id</b>";
    } else {
        $error = "❌ Failed to add product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Product</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #22272a;
      --accent: #ff9800;
      --background: #f6f7fa;
      --divider: #D6D6D6;
      --input-bg: #f5f3f1;
      --input-focus: #ffe5c7;
    }
    body {
      background: var(--background);
      font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
      color: var(--primary);
      min-height: 100vh;
      position: relative;
    }
    .bg-circles {
      position: fixed;
      left: 50%;
      top: 50%;
      width: 100vw;
      height: 100vh;
      z-index: 0;
      pointer-events: none;
      transform: translate(-50%, -50%);
    }
    .bg-circles span {
      position: absolute;
      border-radius: 50%;
      opacity: 0.09;
      filter: blur(2px);
      pointer-events: none;
    }
    .bg-circles .circle1 {
      width: 320px; height: 320px;
      left: 10vw; top: 10vh;
      background: var(--accent);
    }
    .bg-circles .circle2 {
      width: 220px; height: 220px;
      right: 8vw; bottom: 12vh;
      background: var(--primary);
    }
    .add-product-section {
      padding: 40px 0 40px 0;
      position: relative;
      z-index: 1;
    }
    .card {
      border-radius: 26px;
      box-shadow: 0 8px 32px rgba(34,39,42,0.13);
      padding: 2.8rem 2.5rem 2.5rem 2.5rem;
      border: 2px solid var(--divider);
      background: #fff;
      position: relative;
      z-index: 1;
      margin-top: 18px;
    }
    .card-title {
      color: var(--primary);
      font-weight: 900;
      text-align: center;
      font-size: 2.1rem;
      letter-spacing: 1.2px;
      margin-bottom: 0.7rem;
      text-transform: uppercase;
      position: relative;
      text-shadow: 0 1px 0 #fff, 0 2px 8px #ffe5c7;
    }
    .card-title::after {
      content: "";
      display: block;
      width: 60px;
      height: 5px;
      background: var(--accent);
      border-radius: 2px;
      margin: 16px auto 0 auto;
      box-shadow: 0 2px 8px #ffe5c7;
      opacity: 0.8;
    }
    .form-label {
      font-weight: 700;
      color: var(--primary);
      letter-spacing: 0.5px;
      margin-bottom: 3px;
    }
    .form-control {
      border-radius: 12px;
      border: 1.5px solid var(--divider);
      background: var(--input-bg);
      font-size: 1.08rem;
      color: var(--primary);
      padding: 0.85rem 1.1rem;
      margin-bottom: 0.7rem;
      transition: border-color 0.18s, box-shadow 0.18s;
    }
    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 2px var(--input-focus);
      background: #fff;
      color: var(--primary);
    }
    .btn-primary {
      background: var(--accent);
      border: none;
      border-radius: 12px;
      font-weight: 800;
      font-size: 1.13rem;
      padding: 0.85rem 0;
      margin-top: 0.7rem;
      color: #fff;
      letter-spacing: 1px;
      text-transform: uppercase;
      box-shadow: 0 2px 12px rgba(255,140,0,0.13);
      border: 2px solid var(--primary);
      transition: background 0.18s, color 0.18s, box-shadow 0.18s, border-color 0.18s, transform 0.13s;
    }
    .btn-primary:hover, .btn-primary:focus {
      background: var(--primary);
      color: var(--accent);
      box-shadow: 0 8px 32px rgba(255,140,0,0.13);
      border-color: var(--accent);
      transform: translateY(-2px) scale(1.04);
    }
    .alert {
      border-radius: 12px;
      font-weight: 600;
      text-align: center;
      font-size: 1.08rem;
      letter-spacing: 0.3px;
      margin-bottom: 1.2rem;
      box-shadow: 0 2px 8px rgba(255,152,0,0.07);
    }
    .add-product-extra {
      margin-top: 2.2rem;
      background: #fff8e1;
      border-radius: 14px;
      padding: 1.3rem 1.5rem;
      border: 1.5px solid var(--accent);
      color: var(--primary);
      font-size: 1.08rem;
      font-weight: 500;
      box-shadow: 0 2px 8px rgba(255,152,0,0.07);
      text-align: center;
    }
    @media (max-width: 991px) {
      .card { padding: 1.5rem 0.8rem 1.5rem 0.8rem;}
      .add-product-section { padding: 20px 0 10px 0;}
    }
  </style>
</head>
<body>
<div class="bg-circles">
  <span class="circle1"></span>
  <span class="circle2"></span>
</div>
<?php include_once __DIR__ . '/../includes/header_manufacturer.php'; ?>

<div class="container add-product-section">
  <div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
      <div class="card">
        <h3 class="card-title mb-4">Add Product</h3>

        <?php if (isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST" enctype="multipart/form-data" autocomplete="off">
          <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" name="product_name" id="product_name" required class="form-control" placeholder="e.g. LED Bulb 9W">
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" required class="form-control" rows="3" placeholder="Product description..."></textarea>
          </div>
          <div class="mb-3">
            <label for="product_code" class="form-label">Product Code</label>
            <input type="text" name="product_code" id="product_code" required class="form-control" placeholder="e.g. LDB-9W-XP">
          </div>
          <div class="mb-3">
            <label for="revision" class="form-label">Revision</label>
            <input type="text" name="revision" id="revision" required class="form-control" placeholder="e.g. Rev A1">
          </div>
          <div class="mb-3">
            <label for="manufacture_no" class="form-label">Manufacture No</label>
            <input type="text" name="manufacture_no" id="manufacture_no" required class="form-control" placeholder="e.g. MNF202501">
          </div>
          <div class="mb-3">
            <label for="product_image" class="form-label">Product Image</label>
            <input type="file" name="product_image" id="product_image" class="form-control" accept="image/*">
          </div>
          <button type="submit" name="add" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Add Product</button>
        </form>

        <div class="add-product-extra mt-4">
          <i class="bi bi-info-circle" style="color:var(--accent);font-size:1.3rem;margin-right:4px;"></i>
          Please ensure all product details are accurate. Uploaded images should be clear and under 2MB. For help, contact <b>support@srstesting.com</b>.
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
