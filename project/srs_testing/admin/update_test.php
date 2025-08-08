<?php
include '../includes/auth_check.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login_admin.php");
    exit();
}

if (!isset($_GET['product_id'])) die("Product ID missing");
$product_id = $_GET['product_id'];

// Fetch product info
$stmt = $pdo->prepare("SELECT product_id, product_name FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

// Fetch latest test data for pre-fill
function fetchTest($pdo, $table, $product_id) {
    $q = $pdo->prepare("SELECT * FROM $table WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
    $q->execute([$product_id]);
    return $q->fetch();
}
$voltage = fetchTest($pdo, 'voltage_tests', $product_id);
$heat = fetchTest($pdo, 'heat_tests', $product_id);
$durability = fetchTest($pdo, 'durability_tests', $product_id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Voltage
    $v1 = isset($_POST['voltage_level']) ? 1 : 0;
    $v2 = isset($_POST['voltage_stability']) ? 1 : 0;
    $v3 = isset($_POST['voltage_spike_protection']) ? 1 : 0;
    $vstatus = $_POST['voltage_status'];
    $vremarks = $_POST['voltage_remarks'];
    $tested_by = $_SESSION['username']; // Always use username

    // Heat
    $h1 = isset($_POST['heat_resistance']) ? 1 : 0;
    $h2 = isset($_POST['temperature_tolerance']) ? 1 : 0;
    $h3 = isset($_POST['overheating_protection']) ? 1 : 0;
    $hstatus = $_POST['heat_status'];
    $hremarks = $_POST['heat_remarks'];

    // Durability
    $d1 = isset($_POST['drop_test']) ? 1 : 0;
    $d2 = isset($_POST['water_resistance']) ? 1 : 0;
    $d3 = isset($_POST['material_strength']) ? 1 : 0;
    $dstatus = $_POST['durability_status'];
    $dremarks = $_POST['durability_remarks'];

    // Helper to generate a unique 12-digit test_id
    function generateTestId($pdo, $table) {
        do {
            $test_id = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
            $exists = $pdo->prepare("SELECT 1 FROM $table WHERE test_id = ?");
            $exists->execute([$test_id]);
        } while ($exists->fetch());
        return $test_id;
    }

    foreach (array(
        array('voltage_tests', array(
            'voltage_level' => $v1,
            'voltage_stability' => $v2,
            'voltage_spike_protection' => $v3,
            'status' => $vstatus,
            'remarks' => $vremarks,
            'tested_by' => $tested_by
        )),
        array('heat_tests', array(
            'heat_resistance' => $h1,
            'temperature_tolerance' => $h2,
            'overheating_protection' => $h3,
            'status' => $hstatus,
            'remarks' => $hremarks,
            'tested_by' => $tested_by
        )),
        array('durability_tests', array(
            'drop_test' => $d1,
            'water_resistance' => $d2,
            'material_strength' => $d3,
            'status' => $dstatus,
            'remarks' => $dremarks,
            'tested_by' => $tested_by
        ))
    ) as $test) {
        $table = $test[0];
        $fields = $test[1];

        $check = $pdo->prepare("SELECT id FROM $table WHERE product_id = ? ORDER BY tested_at DESC LIMIT 1");
        $check->execute(array($product_id));
        $row = $check->fetch();

        if ($row) {
            $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($fields)));
            $sql = "UPDATE $table SET $set WHERE id = ?";
            $params = array_values($fields);
            $params[] = $row['id'];
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $test_id = generateTestId($pdo, $table);
            $cols = 'test_id, ' . implode(', ', array_keys($fields));
            $qs = implode(', ', array_fill(0, count($fields) + 1, '?'));
            $sql = "INSERT INTO $table (product_id, $cols) VALUES (?, $qs)";
            $params = array_merge(array($product_id, $test_id), array_values($fields));
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
    }

    $final_status = (
        strtolower($vstatus) === 'fail' ||
        strtolower($hstatus) === 'fail' ||
        strtolower($dstatus) === 'fail'
    ) ? 'Failed' : 'Passed';

    // Remove remarks field since it doesn't exist in products table
    // $final_remarks = trim($vremarks . ' ' . $hremarks . ' ' . $dremarks);

    $mysqli = new mysqli("localhost", "root", "", "srs_testing");
    if ($mysqli->connect_errno) {
        die("Failed to connect to MySQL: " . $mysqli->connect_error);
    }
    // Remove remarks from update query
    $stmt = $mysqli->prepare("UPDATE products SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $final_status, $product_id);
    $stmt->execute();
    $stmt->close();
    $mysqli->close();

    header("Location: view_test_result.php?product_id=$product_id");
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<!-- Custom Theme Styling -->
<style>
:root {
  --charcoal-black: #22272a;
  --charcoal-black-dark: #181b1d;
  --charcoal-black-light: #2d3236;
  --orange: #ff9800;
  --background: #f9fafb;
  --divider: #D6D6D6;
}

body {
  background-color: var(--background);
  color: var(--charcoal-black);
}

.card-header {
  background-color: var(--charcoal-black-light);
  color: #fff;
  font-weight: 600;
}

.card-header.heat {
  background-color: var(--orange);
  color: var(--charcoal-black);
}

.card-header.durability {
  background-color: var(--charcoal-black-dark);
  color: #fff;
}

.btn-custom {
  background-color: var(--orange);
  border: none;
  color: var(--charcoal-black-dark);
  font-weight: bold;
}

.btn-custom:hover {
  background-color: #e18700;
  color: white;
}
</style>

<div class="container py-4">
  <h2 class="mb-4 text-center fw-bold" style="color: var(--charcoal-black);">
    <i class="bi bi-pencil-square"></i> Update All Tests
  </h2>
  <div class="mb-3 fw-bold" style="color: var(--charcoal-black);">
    Product: <?= htmlspecialchars($product['product_name']) ?> (ID: <?= htmlspecialchars($product['product_id']) ?>)
  </div>

  <form method="POST" style="max-width:600px;margin:0 auto;">
    <!-- Voltage Test -->
    <div class="card mb-4">
      <div class="card-header"><i class="bi bi-lightning-charge"></i> Voltage Test</div>
      <div class="card-body">
        <div class="mb-3">
          <label><input type="checkbox" name="voltage_level" <?= !empty($voltage['voltage_level']) ? 'checked' : '' ?>> Voltage Level is Normal</label>
        </div>
        <div class="mb-3">
          <label><input type="checkbox" name="voltage_stability" <?= !empty($voltage['voltage_stability']) ? 'checked' : '' ?>> Voltage Stability</label>
        </div>
        <div class="mb-3">
          <label><input type="checkbox" name="voltage_spike_protection" <?= !empty($voltage['voltage_spike_protection']) ? 'checked' : '' ?>> Spike Protection Working</label>
        </div>
        <div class="mb-3">
          <label>Status</label>
          <select name="voltage_status" required class="form-select">
            <option value="">Select</option>
            <option value="Pass" <?= ($voltage['status'] ?? '') === 'Pass' ? 'selected' : '' ?>>Pass</option>
            <option value="Fail" <?= ($voltage['status'] ?? '') === 'Fail' ? 'selected' : '' ?>>Fail</option>
          </select>
        </div>
        <div class="mb-3">
          <label>Remarks</label>
          <textarea name="voltage_remarks" class="form-control" rows="2"><?= htmlspecialchars($voltage['remarks'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- Heat Test -->
    <div class="card mb-4">
      <div class="card-header heat"><i class="bi bi-thermometer-half"></i> Heat Test</div>
      <div class="card-body">
        <div class="mb-3">
          <label><input type="checkbox" name="heat_resistance" <?= !empty($heat['heat_resistance']) ? 'checked' : '' ?>> Heat Resistance</label>
        </div>
        <div class="mb-3">
          <label><input type="checkbox" name="temperature_tolerance" <?= !empty($heat['temperature_tolerance']) ? 'checked' : '' ?>> Temperature Tolerance</label>
        </div>
        <div class="mb-3">
          <label><input type="checkbox" name="overheating_protection" <?= !empty($heat['overheating_protection']) ? 'checked' : '' ?>> Overheating Protection</label>
        </div>
        <div class="mb-3">
          <label>Status</label>
          <select name="heat_status" required class="form-select">
            <option value="">Select</option>
            <option value="Pass" <?= ($heat['status'] ?? '') === 'Pass' ? 'selected' : '' ?>>Pass</option>
            <option value="Fail" <?= ($heat['status'] ?? '') === 'Fail' ? 'selected' : '' ?>>Fail</option>
          </select>
        </div>
        <div class="mb-3">
          <label>Remarks</label>
          <textarea name="heat_remarks" class="form-control" rows="2"><?= htmlspecialchars($heat['remarks'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- Durability Test -->
    <div class="card mb-4">
      <div class="card-header durability"><i class="bi bi-hourglass-split"></i> Durability Test</div>
      <div class="card-body">
        <div class="mb-3">
          <label><input type="checkbox" name="drop_test" <?= !empty($durability['drop_test']) ? 'checked' : '' ?>> Drop Test</label>
        </div>
        <div class="mb-3">
          <label><input type="checkbox" name="water_resistance" <?= !empty($durability['water_resistance']) ? 'checked' : '' ?>> Water Resistance</label>
        </div>
        <div class="mb-3">
          <label><input type="checkbox" name="material_strength" <?= !empty($durability['material_strength']) ? 'checked' : '' ?>> Material Strength</label>
        </div>
        <div class="mb-3">
          <label>Status</label>
          <select name="durability_status" required class="form-select">
            <option value="">Select</option>
            <option value="Pass" <?= ($durability['status'] ?? '') === 'Pass' ? 'selected' : '' ?>>Pass</option>
            <option value="Fail" <?= ($durability['status'] ?? '') === 'Fail' ? 'selected' : '' ?>>Fail</option>
          </select>
        </div>
        <div class="mb-3">
          <label>Remarks</label>
          <textarea name="durability_remarks" class="form-control" rows="2"><?= htmlspecialchars($durability['remarks'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-custom w-100">
      <i class="bi bi-check-circle"></i> Update All Tests
    </button>
  </form>
</div>
<?php include '../includes/footer_admin.php'; ?>
