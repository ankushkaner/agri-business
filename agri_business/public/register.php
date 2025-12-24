<?php
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'user';

    if ($name && $email && $phone && $password) {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // ✅ PDO prepared statement
        $stmt = $conn->prepare("
            INSERT INTO users (name, email, phone, password, role)
            VALUES (?, ?, ?, ?, ?)
        ");

        try {
            $stmt->execute([$name, $email, $phone, $hashed, $role]);
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $error = "Email already registered or invalid data";
        }

    } else {
        $error = "All fields are required";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Krushi Seva</title>

    <!-- Bootstrap CSS ONLY -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="../assets/images/logo.png" height="40" class="me-2">
            <strong>Sushila Kaner Krushi Seva</strong>
        </a>
    </div>
</nav>

<!-- ================= REGISTER FORM ================= -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h4 class="text-center text-success fw-bold mb-4">
                        Create Account
                    </h4>

                    <?php if (!empty($error)) { ?>
                        <div class="alert alert-danger text-center">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php } ?>

                    <form method="POST" novalidate>

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter full name"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter email"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                placeholder="Enter phone number"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Create password"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Register As</label>
                            <select name="role" class="form-select">
                                <option value="user">Customer</option>
                                <option value="farmer_partner">Farmer_Partner</option>
                            </select>
                        </div>

                        <button class="btn btn-success w-100">
                            Register
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <small>
                            Already have an account?
                            <a href="login.php" class="text-success fw-bold">
                                Login
                            </a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="text-center text-muted mt-5">
    © 2025 Sushila Kaner Krushi Seva
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
