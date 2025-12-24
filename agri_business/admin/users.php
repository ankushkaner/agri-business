<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['admin']);

/* -----------------------------
   FETCH ALL USERS
------------------------------*/
$stmt = $conn->prepare("
    SELECT name, email, role
    FROM users
    ORDER BY role, name
");
$stmt->execute();
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Users | Krushi Seva</title>

    <!-- Bootstrap CSS ONLY -->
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
            <a href="dashboard.php" class="btn btn-light text-success me-2">
                Dashboard
            </a>
            <a href="../public/logout.php" class="btn btn-light text-success">
                Logout
            </a>
        </div>
    </div>
</nav>

<!-- ================= USERS LIST ================= -->
<div class="container mt-5">

    <div class="mb-4 text-center">
        <h3 class="text-success fw-bold">All Users</h3>
        <p class="text-muted">
            List of all registered users
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (!empty($users)) { ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($u['name']) ?></td>
                                    <td><?= htmlspecialchars($u['email']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars(ucfirst($u['role'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            <?php } else { ?>

                <div class="alert alert-info text-center">
                    No users found
                </div>

            <?php } ?>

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
