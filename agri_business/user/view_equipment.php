<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['user']);

/* -----------------------------
   CITY FILTER
------------------------------*/
$city = $_GET['city'] ?? '';

/* -----------------------------
   FETCH APPROVED EQUIPMENT
------------------------------*/
$sql = "
    SELECT
        e.id,
        e.equipment_name,
        e.rent_rate,
        e.equipment_photo,
        p.full_name AS farmer_name,
        p.city,
        p.mobile
    FROM farmer_partner_equipment e
    JOIN farmer_partner_profiles p ON p.user_id = e.user_id
    JOIN users u ON u.id = p.user_id
    WHERE
        p.profile_status = 'admin_approved'
        AND e.status = 'approved'
";

$params = [];

if ($city !== '') {
    $sql .= " AND p.city = ?";
    $params[] = $city;
}

$sql .= " ORDER BY p.city, e.equipment_name";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$equipment = $stmt->fetchAll();

/* -----------------------------
   FETCH CITY LIST
------------------------------*/
$stmt = $conn->prepare("
    SELECT DISTINCT city
    FROM farmer_partner_profiles
    WHERE profile_status = 'admin_approved'
    ORDER BY city
");
$stmt->execute();
$cities = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Equipment | Krushi Seva</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
<div class="container">
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
        <img src="../assets/images/logo.png" height="40" class="me-2">
        <strong>Sushila Kaner Krushi Seva</strong>
    </a>
    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-light text-success me-2">Dashboard</a>
        <a href="../public/logout.php" class="btn btn-light text-success">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-5">

<div class="text-center mb-4">
    <h3 class="text-success fw-bold">Available Equipment</h3>
    <p class="text-muted">Admin approved Farmer Partner equipment</p>
</div>

<!-- CITY FILTER -->
<form method="GET" class="row g-2 mb-4 justify-content-center">
    <div class="col-md-4">
        <select name="city" class="form-select">
            <option value="">All Cities</option>
            <?php foreach ($cities as $c) { ?>
                <option value="<?= htmlspecialchars($c['city']) ?>"
                    <?= ($city === $c['city']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['city']) ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-success w-100">Filter</button>
    </div>
</form>

<!-- EQUIPMENT LIST -->
<div class="row g-4">

<?php if ($equipment) { foreach ($equipment as $e) {

    $maskedPhone = substr($e['mobile'], 0, 3) . "XXXX" . substr($e['mobile'], -2);
    $pid = md5($e['mobile'] . $e['id']);
?>

<div class="col-md-6 col-lg-4">
<div class="card h-100 shadow-sm">

<?php if ($e['equipment_photo']) { ?>
<img src="../<?= htmlspecialchars($e['equipment_photo']) ?>"
     class="card-img-top"
     style="height:200px; object-fit:cover;">
<?php } ?>

<div class="card-body">
<h5 class="text-success"><?= htmlspecialchars($e['equipment_name']) ?></h5>

<p><b>Rent:</b> ₹<?= htmlspecialchars($e['rent_rate']) ?> / day</p>
<p><b>Farmer:</b> <?= htmlspecialchars($e['farmer_name']) ?></p>
<p><b>City:</b> <?= htmlspecialchars($e['city']) ?></p>

<p class="mb-2">
<b>Contact:</b>
<span id="mobile<?= $pid ?>"><?= $maskedPhone ?></span>
</p>

<button class="btn btn-outline-success btn-sm mb-2"
onclick="document.getElementById('mobile<?= $pid ?>').innerText='<?= $e['mobile'] ?>'">
Show Number
</button>

<!-- BOOKING -->
<button class="btn btn-success btn-sm mb-2"
data-bs-toggle="modal"
data-bs-target="#book<?= $e['id'] ?>">
Request Booking
</button>

<!-- MAP -->
<a href="map_view.php?city=<?= urlencode($e['city']) ?>"
class="btn btn-outline-primary btn-sm mb-2">
View Map
</a>

</div>
</div>
</div>

<!-- BOOKING MODAL -->
<div class="modal fade" id="book<?= $e['id'] ?>" tabindex="-1">
<div class="modal-dialog">
<form method="POST" action="request_equipment.php" class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Request Equipment</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="equipment_id" value="<?= $e['id'] ?>">

<label class="form-label">Select Date</label>
<input type="date" name="request_date" class="form-control" required>
</div>

<div class="modal-footer">
<button class="btn btn-success">Submit</button>
</div>

</form>
</div>
</div>

<?php }} else { ?>

<div class="alert alert-info text-center">
No approved equipment available
</div>

<?php } ?>

</div>
</div>

<footer class="text-center text-muted mt-5 mb-3">
© 2025 Sushila Kaner Krushi Seva
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
