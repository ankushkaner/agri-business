<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['farmer_partner']);

$uid = $_SESSION['user']['id'];

/* -----------------------------
   FETCH PROFILE STATUS
------------------------------*/
$stmt = $conn->prepare("
    SELECT profile_status
    FROM farmer_partner_profiles
    WHERE user_id = ?
");
$stmt->execute([$uid]);
$profile = $stmt->fetch();

$status = isset($profile['profile_status']) ? $profile['profile_status'] : 'not_created';

/* -----------------------------
   STATUS LABEL (PHP 7.3 SAFE)
------------------------------*/
$status_text  = 'Profile Not Completed';
$status_class = 'secondary';

if ($status === 'pending') {
    $status_text  = 'Pending Associate Review';
    $status_class = 'warning';
} elseif ($status === 'associate_approved') {
    $status_text  = 'Approved by Associate (Waiting Admin)';
    $status_class = 'info';
} elseif ($status === 'admin_approved') {
    $status_text  = 'Fully Approved';
    $status_class = 'success';
} elseif ($status === 'rejected') {
    $status_text  = 'Rejected';
    $status_class = 'danger';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farmer Partner Dashboard | Krushi Seva</title>

    <!-- Bootstrap CSS ONLY -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="../public/index.php">
            <img src="../assets/images/logo.png" height="40" class="me-2">
            <strong>Sushila Kaner Krushi Seva</strong>
        </a>

        <div class="ms-auto">
            <a href="../public/logout.php" class="btn btn-light text-success">
                Logout
            </a>
        </div>
    </div>
</nav>

<!-- ================= DASHBOARD ================= -->
<div class="container mt-5">

    <div class="text-center mb-4">
        <h2 class="text-success fw-bold">Farmer Partner Dashboard</h2>
        <p class="text-muted">
            Complete your profile, upload equipment, and track approval status
        </p>
    </div>

    <!-- STATUS CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center">
            <h5 class="mb-2">Profile Status</h5>
            <span class="badge bg-<?= $status_class ?> fs-6">
                <?= htmlspecialchars($status_text) ?>
            </span>
        </div>
    </div>

    <div class="row g-4">

        <!-- PROFILE -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="text-success">👤 Complete Profile</h5>
                    <p>
                        Upload Aadhar, PAN, bank details, and address.
                    </p>
                    <a href="profile.php" class="btn btn-success w-100">
                        Manage Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- EQUIPMENT -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="text-success">🚜 My Equipment</h5>
                    <p>
                        Add equipment photos and rent rates.
                    </p>
                    <a href="add_equipment.php" class="btn btn-success w-100">
                        Manage Equipment
                    </a>
                </div>
            </div>
        </div>

        <!-- APPROVAL INFO -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="text-success">🛡 Approval Process</h5>
                    <p>
                        Associate → Admin approval required to go live.
                    </p>

                    <?php if ($status === 'admin_approved') { ?>
                        <span class="badge bg-success">LIVE</span>
                    <?php } else { ?>
                        <span class="badge bg-secondary">NOT LIVE</span>
                    <?php } ?>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="text-center text-muted mt-5 mb-3">
    © 2025 Sushila Kaner Krushi Seva
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
