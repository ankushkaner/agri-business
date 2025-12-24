<?php
include "../config/db.php";

/* -----------------------------
   FETCH APPROVED FARMER PARTNERS (LIMIT 10)
------------------------------*/
$stmt = $conn->prepare("
    SELECT
        full_name,
        city
    FROM farmer_partner_profiles
    WHERE profile_status = 'admin_approved'
    ORDER BY id DESC
    LIMIT 10
");
$stmt->execute();
$farmers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sushila Kaner Krushi Seva</title>

    <!-- Bootstrap 5 CSS ONLY -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="../assets/images/logo.png" height="40" class="me-2">
            <strong>Sushila Kaner Krushi Seva</strong>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light text-success ms-lg-2" href="register.php">
                        Register
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">

<h3 class="text-success text-center mb-4">Verified Farmer Partners</h3>

<div class="row g-4">

<?php if ($farmers) { foreach ($farmers as $f) { ?>

<div class="col-md-6 col-lg-4">
<div class="card shadow-sm h-100 text-center">

<?php if (!empty($f['profile_photo'])) { ?>
<img src="../<?= htmlspecialchars($f['profile_photo']) ?>"
     class="card-img-top"
     style="height:200px; object-fit:cover;">
<?php } else { ?>
<div class="d-flex align-items-center justify-content-center bg-light"
     style="height:200px;">
    <span class="fs-1 text-muted">👨‍🌾</span>
</div>
<?php } ?>

<div class="card-body">
<h5 class="text-success"><?= htmlspecialchars($f['full_name']) ?></h5>
<p class="mb-0"><b>City:</b> <?= htmlspecialchars($f['city']) ?></p>
</div>

</div>
</div>

<?php }} else { ?>

<div class="alert alert-info text-center">
No verified farmers available
</div>

<?php } ?>

</div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="bg-success text-white text-center py-3 mt-5">
    © 2025 Sushila Kaner Krushi Seva · All Rights Reserved
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
