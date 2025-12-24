<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['associate','farmer_partner']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Associate Dashboard | Krushi Seva</title>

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

    <div class="mb-4 text-center">
        <h2 class="text-success fw-bold">Associate Dashboard</h2>
        <p class="text-muted">
            Manage staff, verify farmers, and control operations
        </p>
    </div>

    <div class="row g-4">

        <!-- Staff Management -->
        <!-- <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">👥 Manage Staff</h5>
                    <p class="card-text">
                        Add and manage associate staff members.
                    </p>
                    <a href="staff.php" class="btn btn-success w-100">
                        Add / View Staff
                    </a>
                </div>
            </div>
        </div> -->

        <!-- Farmer Verification -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">✅ Verify Farmers</h5>
                    <p class="card-text">
                        Verify farmer details before making them live.
                    </p>
                    <a href="approve_farmers.php" class="btn btn-success w-100">
                        Verify Farmers
                    </a>
                </div>
            </div>
        </div>

        <!-- Future Extension -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">🚜 Equipment</h5>
                    <p class="card-text">
                        Manage equipment and availability (coming soon).
                    </p>
                    <button class="btn btn-outline-success w-100" disabled>
                        Coming Soon
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="text-center text-muted mt-5 mb-3">
    © 2025 Sushila Kaner Krushi Seva
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
