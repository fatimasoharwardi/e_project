<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'manufacturer') {
    header("Location: ../login_manufacturer.php");
    exit();
}

// Step 1: Get all products for the logged-in manufacturer
$stmt = $pdo->prepare("SELECT * FROM products WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$products = $stmt->fetchAll();

// Step 2: Fetch latest test for each product by matching product_id from tests with products.id
$testResults = [];
if ($products) {
    $productIds = array_column($products, 'id');  // products.id, not product_id
    if ($productIds) {
        $in = str_repeat('?,', count($productIds) - 1) . '?';
        $testStmt = $pdo->prepare("
            SELECT * FROM tests 
            WHERE product_id IN ($in)
            ORDER BY tested_at DESC
        ");
        $testStmt->execute($productIds);
        foreach ($testStmt->fetchAll() as $row) {
            if (!isset($testResults[$row['product_id']])) {
                $testResults[$row['product_id']] = $row;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Products</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #2d2b2a;
      --accent: #d97e1a;
      --background: #ffffff;
      --divider: #D6D6D6;
      --input-bg: #f5f3f1;
      --input-focus: #ffe5c7;
      --section-bg: #f7f6f4;
    }
    body {
      background: var(--section-bg);
      min-height: 100vh;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      font-size: 1.04rem;
      font-weight: 400;
      letter-spacing: 0.01em;
    }
    .products-title-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin-top: 2.5rem;
      margin-bottom: 2.2rem;
      gap: 0.7rem;
      background: var(--background);
      border-radius: 32px;
      box-shadow: 0 12px 48px 0 rgba(44, 62, 80, 0.18), 0 1.5px 0 var(--divider);
      border: 2.5px solid var(--divider);
      padding: 3.5rem 3.5rem 2.6rem 3.5rem;
      max-width: 820px;
      margin-left: auto;
      margin-right: auto;
      position: relative;
      overflow: hidden;
      z-index: 1;
      animation: fadeInDown 1.1s cubic-bezier(.77,0,.18,1) both;
    }
    .products-title-section::before {
      content: "";
      position: absolute;
      left: -80px;
      top: -80px;
      width: 220px;
      height: 220px;
      background: radial-gradient(circle, var(--primary) 0%, #fff0 80%);
      opacity: 0.11;
      z-index: 0;
      border-radius: 50%;
      animation: float1 6s ease-in-out infinite alternate;
    }
    .products-title-section::after {
      content: "";
      position: absolute;
      right: -80px;
      bottom: -80px;
      width: 220px;
      height: 220px;
      background: radial-gradient(circle, var(--accent) 0%, #fff0 80%);
      opacity: 0.13;
      z-index: 0;
      border-radius: 50%;
      animation: float2 7s ease-in-out infinite alternate;
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-40px);}
      to { opacity: 1; transform: none;}
    }
    @keyframes float1 {
      0% { transform: translateY(0);}
      100% { transform: translateY(18px);}
    }
    @keyframes float2 {
      0% { transform: translateY(0);}
      100% { transform: translateY(-18px);}
    }
    .products-title {
      font-size: 2.7rem;
      font-weight: 900;
      color: var(--primary);
      letter-spacing: 2px;
      text-align: center;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      position: relative;
      display: inline-block;
      margin-bottom: 0.2rem;
      z-index: 1;
      text-shadow: 0 2px 8px #f5f3f1, 0 1px 0 #fff, 0 2px 16px #d97e1a22;
      animation: fadeInDown 1.2s 0.1s cubic-bezier(.77,0,.18,1) both;
    }
    .products-title::after {
      content: "";
      display: block;
      width: 80px;
      height: 6px;
      background: linear-gradient(90deg, var(--accent) 60%, var(--primary) 100%);
      border-radius: 3px;
      margin: 18px auto 0 auto;
      box-shadow: 0 2px 8px #ffe5c7;
      animation: fadeInDown 1.3s 0.2s cubic-bezier(.77,0,.18,1) both;
    }
    .products-desc {
      color: var(--primary);
      font-size: 1.22rem;
      font-weight: 500;
      text-align: center;
      max-width: 650px;
      margin: 0 auto;
      letter-spacing: 0.3px;
      z-index: 1;
      text-shadow: 0 1px 0 #fff, 0 2px 8px #f5f3f1;
      margin-bottom: 0.2rem;
      animation: fadeInDown 1.2s 0.15s cubic-bezier(.77,0,.18,1) both;
    }
    .products-desc b {
      color: var(--accent);
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .products-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 2.2rem;
      justify-content: center;
      margin: 0 auto 2rem auto;
      max-width: 1300px;
    }
    .product-card {
      background: linear-gradient(120deg, #fff 80%, #f5f3f1 100%);
      border-radius: 18px;
      box-shadow: 0 6px 28px 0 rgba(44, 62, 80, 0.13);
      padding: 1.5rem 1.3rem 1.7rem 1.3rem;
      width: 295px;
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: box-shadow 0.18s, transform 0.13s, border 0.18s, background 0.18s;
      border: 2px solid var(--divider);
      position: relative;
      font-weight: 400;
      min-height: 410px;
      animation: fadeInDown 1.1s cubic-bezier(.77,0,.18,1) both;
    }
    .product-card:hover {
      box-shadow: 0 16px 48px 0 rgba(44, 62, 80, 0.18);
      transform: translateY(-3px) scale(1.03);
      border-color: var(--primary);
      background: linear-gradient(120deg, #f5f3f1 60%, #fff 100%);
    }
    .product-image {
      width: 112px;
      height: 112px;
      object-fit: cover;
      border-radius: 14px;
      margin-bottom: 1.1rem;
      background: var(--input-bg);
      border: 2px solid var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
    }
    .product-name {
      font-size: 1.22rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 0.3rem;
      text-align: center;
      letter-spacing: 0.3px;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    }
    .product-id {
      font-size: 1.03rem;
      color: var(--accent);
      margin-bottom: 0.3rem;
      text-align: center;
      font-weight: 500;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    }
    .product-detail-list {
      width: 100%;
      margin-bottom: 0.7rem;
      margin-top: 0.2rem;
      padding-left: 0;
      list-style: none;
      color: var(--primary);
      font-size: 1.01rem;
      font-weight: 400;
      letter-spacing: 0.1px;
    }
    .product-detail-list li {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 0.2rem;
    }
    .product-detail-list i {
      color: var(--primary);
      font-size: 1.13rem;
      margin-right: 2px;
      opacity: 0.8;
    }
    .status-badge {
      font-size: 1.03rem;
      font-weight: 700;
      border-radius: 8px;
      padding: 0.28em 1.2em;
      margin-bottom: 0.3rem;
      display: inline-block;
      text-transform: capitalize;
      letter-spacing: 0.1px;
      box-shadow: 0 1px 3px var(--divider);
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      background: #f5f3f1;
      border: 1.5px solid var(--divider);
    }
    .status-Pending { background: #ffc10722; color: #d97e1a; border-color: #ffc107; }
    .status-Passed { background: #e6f9ed; color: #28a745; border-color: #28a745; }
    .status-Failed { background: #fbeaea; color: #dc3545; border-color: #dc3545; }
    .status-Tested { background: #e3eafc; color: #274690; border-color: #4a69bd; }
    .show-details-btn {
      background: var(--primary);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: 700;
      font-size: 1.08rem;
      padding: 0.7rem 1.2rem;
      margin-top: 1.1rem;
      transition: background 0.18s, box-shadow 0.18s, transform 0.13s;
      box-shadow: 0 1px 4px rgba(44,62,80,0.08);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      letter-spacing: 0.3px;
      font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
      outline: none;
      min-width: 120px;
      justify-content: center;
    }
    .show-details-btn:hover, .show-details-btn:focus {
      background: var(--accent);
      color: #fff;
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 4px 16px rgba(44, 62, 80, 0.13);
    }
    .show-details-btn i {
      font-size: 1.18rem;
      margin-right: 2px;
      transition: transform 0.18s;
    }
    .show-details-btn:hover i, .show-details-btn:focus i {
      transform: translateX(4px) scale(1.13);
    }
    @media (max-width: 992px) {
      .products-grid {
        gap: 1rem;
        max-width: 100%;
      }
      .product-card {
        width: 90vw;
        max-width: 340px;
      }
    }
    @media (max-width: 600px) {
      .products-title {
        font-size: 1.2rem;
      }
      .product-card {
        padding: 0.6rem 0.4rem 0.8rem 0.4rem;
      }
      .product-image {
        width: 70px;
        height: 70px;
      }
      .show-details-btn {
        font-size: 0.93rem;
        padding: 0.5rem 0.8rem;
      }
    }
  </style>
</head>
<body>
<?php include_once __DIR__ . '/../includes/header_manufacturer.php'; ?>
<div class="container-fluid px-0">
  <div class="products-title-section">
    <div class="products-title"><i class="bi bi-box-seam"></i> My Products</div>
    <div class="products-desc">
      Here you can view all your submitted products and their latest test status.<br>
      Click <b>Show Details</b> to see the full test report and product information.
    </div>
  </div>
  <div class="products-grid">
    <?php if (count($products) > 0): ?>
      <?php foreach ($products as $product): 
        $productId = $product['id'];
        $img = !empty($product['image']) ? htmlspecialchars($product['image'])
              : (!empty($product['product_image']) ? htmlspecialchars($product['product_image'])
              : "https://via.placeholder.com/120?text=No+Image");
        $status = isset($testResults[$productId]) ? 'Tested' : (!empty($product['status']) ? $product['status'] : 'Pending');
        // Add more details for the product
      ?>
        <div class="product-card">
          <img src="<?= $img ?>" alt="Product Image" class="product-image">
          <div class="product-name"><?= htmlspecialchars($product['product_name']) ?></div>
          <div class="product-id">ID: <?= htmlspecialchars($product['product_id']) ?></div>
          <ul class="product-detail-list">
            <?php if (!empty($product['category'])): ?>
              <li><i class="bi bi-tags"></i> Category: <?= htmlspecialchars($product['category']) ?></li>
            <?php endif; ?>
            <?php if (!empty($product['brand'])): ?>
              <li><i class="bi bi-building"></i> Brand: <?= htmlspecialchars($product['brand']) ?></li>
            <?php endif; ?>
            <?php if (!empty($product['manufacture_date'])): ?>
              <li><i class="bi bi-calendar"></i> Mfg: <?= htmlspecialchars($product['manufacture_date']) ?></li>
            <?php endif; ?>
            <?php if (!empty($product['expiry_date'])): ?>
              <li><i class="bi bi-calendar2-x"></i> Exp: <?= htmlspecialchars($product['expiry_date']) ?></li>
            <?php endif; ?>
            <?php if (!empty($product['test_id'])): ?>
              <li><i class="bi bi-clipboard-check"></i> Test ID: <?= htmlspecialchars($product['test_id']) ?></li>
            <?php endif; ?>
          </ul>
          <span class="status-badge status-<?= htmlspecialchars($status) ?>">
            <?= htmlspecialchars($status) ?>
          </span>
          <a href="/project/srs_testing/manufacturer/view_test_result.php?product_id=<?= $productId ?>" class="show-details-btn">
            <i class="bi bi-eye"></i> Show Details
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="text-center text-muted w-100 py-5">
        <i class="bi bi-emoji-frown" style="font-size:2rem;color:var(--accent);"></i>
        <div>No products added yet.<br>Add your first product to get started!</div>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
