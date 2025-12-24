<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['farmer_partner']);

$uid = $_SESSION['user']['id'];
$success = '';
$error = '';

/* -----------------------------
   SAVE EQUIPMENT
------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $equipment = $_POST['equipment'] ?? '';
    $rate      = $_POST['rate'] ?? '';

    if (!$equipment) {
        $error = "Equipment name is required";
    } else {

        $photo = null;
        if (!empty($_FILES['photo']['name'])) {
            $photo = "uploads/equipment/" . time() . "_" . basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], "../" . $photo);
        }

        $stmt = $conn->prepare("
            INSERT INTO farmer_partner_equipment
            (user_id, equipment_name, equipment_photo, rent_rate, status)
            VALUES (?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([
            $uid,
            $equipment,
            $photo,
            $rate
        ]);

        $success = "Equipment added successfully";
    }
}

/* -----------------------------
   FETCH MY EQUIPMENT
------------------------------*/
$stmt = $conn->prepare("
    SELECT equipment_name, rent_rate, status
    FROM farmer_partner_equipment
    WHERE user_id = ?
    ORDER BY id DESC
");
$stmt->execute([$uid]);
$equipment_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Equipment | Krushi Seva</title>

    <!-- Bootstrap CSS -->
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

<!-- ================= EQUIPMENT FORM ================= -->
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="text-success mb-3">Add Equipment</h4>

            <?php if ($success) { ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php } ?>

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Equipment Name</label>
                    <input class="form-control" name="equipment"
                           placeholder="e.g. Tractor, Rotavator">
                </div>

                <div class="mb-3">
                    <label class="form-label">Rent Rate (per day)</label>
                    <input class="form-control" name="rate"
                           placeholder="e.g. 1200">
                </div>

                <div class="mb-3">
                    <label class="form-label">Equipment Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>

                <button class="btn btn-success w-100">
                    Save Equipment
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ================= EQUIPMENT LIST ================= -->
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="text-success mb-3">My Equipment</h5>

            <?php if ($equipment_list) { ?>
                <table class="table table-bordered">
                    <thead class="table-success">
                        <tr>
                            <th>Equipment</th>
                            <th>Rent Rate</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($equipment_list as $e) { ?>
                            <tr>
                                <td><?= htmlspecialchars($e['equipment_name']) ?></td>
                                <td><?= htmlspecialchars($e['rent_rate']) ?></td>
                                <td>
                                    <?php if ($e['status'] === 'approved') { ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php } else { ?>
                                        <span class="badge bg-warning">Pending</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class="alert alert-info">
                    No equipment added yet
                </div>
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
