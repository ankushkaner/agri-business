<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['admin']);

$success = '';
$error   = '';

/* -----------------------------
   CREATE ASSOCIATE (POST)
------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($name && $email && $phone && $password) {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare("
                INSERT INTO users (name, email, phone, password, role)
                VALUES (?, ?, ?, ?, 'associate')
            ");
            $stmt->execute([$name, $email, $phone, $hashed]);

            $success = "Associate created successfully";

        } catch (PDOException $e) {
            $error = "Email already exists";
        }

    } else {
        $error = "All fields are required";
    }
}

/* -----------------------------
   FETCH ASSOCIATES
------------------------------*/
$stmt = $conn->prepare("
    SELECT name, email, phone
    FROM users
    WHERE role = 'associate'
    ORDER BY name
");
$stmt->execute();
$associates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Associates | Krushi Seva</title>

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
            <a href="dashboard.php" class="btn btn-light text-success me-2">Dashboard</a>
            <a href="../public/logout.php" class="btn btn-light text-success">Logout</a>
        </div>
    </div>
</nav>

<!-- ================= CREATE ASSOCIATE ================= -->
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="text-success mb-3">Create Associate</h4>

            <?php if ($success) { ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php } ?>

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php } ?>

            <form method="POST">
                <input class="form-control mb-3" name="name" placeholder="Associate Name" required>
                <input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
                <input class="form-control mb-3" name="phone" placeholder="Phone" required>
                <input class="form-control mb-3" name="password" type="password" placeholder="Temporary Password" required>

                <button class="btn btn-success w-100">Create Associate</button>
            </form>
        </div>
    </div>
</div>

<!-- ================= ASSOCIATES LIST ================= -->
<div class="container mt-5">
    <div class="mb-3 text-center">
        <h3 class="text-success fw-bold">Associates</h3>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if ($associates) { ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-success">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($associates as $a) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($a['name']) ?></td>
                                    <td><?= htmlspecialchars($a['email']) ?></td>
                                    <td><?= htmlspecialchars($a['phone']) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="alert alert-info text-center">No associates found</div>
            <?php } ?>

        </div>
    </div>
</div>

<footer class="text-center text-muted mt-5 mb-3">
    © 2025 Sushila Kaner Krushi Seva
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
