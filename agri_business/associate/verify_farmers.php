<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['associate']);

$aid = $_SESSION['user']['id'];

/* -----------------------------
   VERIFY FARMER ACTION
------------------------------*/
if (isset($_GET['verify'])) {
    $fid = (int) $_GET['verify'];

    $stmt = $conn->prepare("
        UPDATE farmers
        SET verification_status = 'verified',
            verified_by = ?,
            verified_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$aid, $fid]);

    // Redirect to avoid resubmission
    header("Location: verify_farmers.php");
    exit;
}

/* -----------------------------
   FETCH PENDING FARMERS
------------------------------*/
$stmt = $conn->prepare("
    SELECT id, name, city
    FROM farmers
    WHERE verification_status = 'pending'
    ORDER BY id DESC
");
$stmt->execute();
$farmers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Farmers | Krushi Seva</title>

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

<!-- ================= FARMER VERIFICATION ================= -->
<div class="container mt-5">

    <div class="mb-4 text-center">
        <h3 class="text-success fw-bold">Farmer Verification</h3>
        <p class="text-muted">
            Verify farmer details before approval
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (!empty($farmers)) { ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-success">
                            <tr>
                                <th>Name</th>
                                <th>City</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($farmers as $f) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($f['name']) ?></td>
                                    <td><?= htmlspecialchars($f['city']) ?></td>
                                    <td class="text-center">
                                        <a
                                            href="?verify=<?= $f['id'] ?>"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Verify this farmer?')"
                                        >
                                            Verify
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            <?php } else { ?>

                <div class="alert alert-info text-center">
                    No pending farmers for verification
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
