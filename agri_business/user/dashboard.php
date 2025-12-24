<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['user']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard | Krushi Seva</title>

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

<!-- ================= USER DASHBOARD ================= -->
<div class="container mt-5">

    <div class="mb-4 text-center">
        <h2 class="text-success fw-bold">User Dashboard</h2>
        <p class="text-muted">
            View verified farmers and available equipment
        </p>
    </div>

    <div class="row g-4 justify-content-center">

        <!-- View Equipment -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">🚜 View Equipment</h5>
                    <p class="card-text">
                        Browse equipment from verified farmers.
                    </p>
                    <a href="view_equipment.php" class="btn btn-success w-100">
                        View Equipment
                    </a>
                </div>
            </div>
        </div>

        <!-- Future Feature -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title text-success">📅 Bookings</h5>
                    <p class="card-text">
                        View and manage your bookings (coming soon).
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
