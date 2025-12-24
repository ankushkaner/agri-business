<?php include "../config/db.php"; ?>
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

<!-- ================= HERO (FULL IMAGE, NO CSS) ================= -->
<div class="position-relative">
    <img src="../assets/images/hero_farm.jpg" class="img-fluid w-100" alt="Krushi Seva">

    <div class="position-absolute top-50 start-50 translate-middle text-center">
        <div class="bg-dark bg-opacity-50 p-4 rounded text-white">
            <h1 class="fw-bold">Connecting Farmers & Machines</h1>
        </div>
    </div>
</div>

<!-- ================= WHY KRUSHI SEVA ================= -->
<div class="container my-5">
    <div class="text-center mb-4">
        <h2 class="text-success fw-bold">Why Krushi Seva?</h2>
        <p class="text-muted">
            A trusted agriculture service platform
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="verified_farmers.php" class="text-decoration-none">
               <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-success">✅ Verified Farmers</h5>
                           <p class="card-text">
                             Farmers verified and approved by Admin.
                           </p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
             <a href="real_equipment.php" class="text-decoration-none">
                <div class="card h-100 shadow-sm">
                     <div class="card-body text-center">
                          <h5 class="card-title text-success">🚜 Real Equipment</h5>
                             <p class="card-text">
                               Real machines available for rent.
                             </p>
                     </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">🛡 Trusted Associates</h5>
                    <p class="card-text">
                        Associates manage farmers, staff, and verifications.
                    </p>
                </div>
            </div>
        </div>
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
