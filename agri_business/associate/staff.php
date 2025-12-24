<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['associate']);

$aid = $_SESSION['user']['id'];

/* -----------------------------
   ADD STAFF
------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $role  = $_POST['role'] ?? '';

    if ($name && $phone && $role) {
        $stmt = $conn->prepare("
            INSERT INTO associate_staff (associate_id, name, phone, role)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$aid, $name, $phone, $role]);
    }
}

/* -----------------------------
   FETCH STAFF
------------------------------*/
$stmt = $conn->prepare("
    SELECT name, phone, role
    FROM associate_staff
    WHERE associate_id = ?
    ORDER BY id DESC
");
$stmt->execute([$aid]);
$staff = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Associate Staff | Krushi Seva</title>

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

<!-- ================= STAFF MANAGEMENT ================= -->
<div class="container mt-5">

    <div class="mb-4 text-center">
        <h3 class="text-success fw-bold">Associate Staff</h3>
        <p class="text-muted">
            Add and manage your staff members
        </p>
    </div>

    <div class="row g-4">

        <!-- ADD STAFF FORM -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-success mb-3">Add Staff</h5>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Staff Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <input type="text" name="role" class="form-control" placeholder="Field / Office" required>
                        </div>

                        <button class="btn btn-success w-100">
                            Add Staff
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- STAFF LIST -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-success mb-3">My Staff</h5>

                    <?php if (!empty($staff)) { ?>
                        <table class="table table-bordered table-striped">
                            <thead class="table-success">
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($staff as $s) { ?>
                                    <tr>
                                        <td><?= htmlspecialchars($s['name']) ?></td>
                                        <td><?= htmlspecialchars($s['phone']) ?></td>
                                        <td><?= htmlspecialchars($s['role']) ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } else { ?>
                        <div class="alert alert-info text-center">
                            No staff added yet
                        </div>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
