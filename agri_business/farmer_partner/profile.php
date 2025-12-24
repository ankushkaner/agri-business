<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['farmer_partner']);

$uid = $_SESSION['user']['id'];
$success = '';
$error = '';

/* -----------------------------
   FETCH EXISTING PROFILE
------------------------------*/
$stmt = $conn->prepare("
    SELECT *
    FROM farmer_partner_profiles
    WHERE user_id = ?
");
$stmt->execute([$uid]);
$profile = $stmt->fetch();

/* -----------------------------
   SAVE / UPDATE PROFILE
------------------------------*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name       = $_POST['name'] ?? '';
    $mobile     = $_POST['mobile'] ?? '';
    $address    = $_POST['address'] ?? '';
    $city       = $_POST['city'] ?? '';
    $directions = $_POST['directions'] ?? '';
    $bank       = $_POST['bank'] ?? '';

    if (!$name || !$mobile || !$address || !$city) {
        $error = "Please fill all required fields";
    } else {

        /* Upload files only if provided */
        $aadhar = $profile['aadhar_file'] ?? null;
        $pan    = $profile['pan_file'] ?? null;

        if (!empty($_FILES['aadhar']['name'])) {
            $aadhar = "uploads/aadhar/" . time() . "_" . basename($_FILES['aadhar']['name']);
            move_uploaded_file($_FILES['aadhar']['tmp_name'], "../" . $aadhar);
        }

        if (!empty($_FILES['pan']['name'])) {
            $pan = "uploads/pan/" . time() . "_" . basename($_FILES['pan']['name']);
            move_uploaded_file($_FILES['pan']['tmp_name'], "../" . $pan);
        }

        $stmt = $conn->prepare("
            INSERT INTO farmer_partner_profiles
            (user_id, full_name, mobile, address, city, directions,
             aadhar_file, pan_file, bank_details, profile_status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
            ON DUPLICATE KEY UPDATE
                full_name = VALUES(full_name),
                mobile = VALUES(mobile),
                address = VALUES(address),
                city = VALUES(city),
                directions = VALUES(directions),
                aadhar_file = VALUES(aadhar_file),
                pan_file = VALUES(pan_file),
                bank_details = VALUES(bank_details)
        ");

        $stmt->execute([
            $uid,
            $name,
            $mobile,
            $address,
            $city,
            $directions,
            $aadhar,
            $pan,
            $bank
        ]);

        $success = "Profile saved successfully";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farmer Partner Profile | Krushi Seva</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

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

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="text-success mb-3">Farmer Partner Profile</h4>

            <?php if ($success) { ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php } ?>

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" name="name"
                           value="<?= htmlspecialchars($profile['full_name'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mobile Number</label>
                    <input class="form-control" name="mobile"
                           value="<?= htmlspecialchars($profile['mobile'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address (as per Aadhar)</label>
                    <textarea class="form-control" name="address" required><?= htmlspecialchars($profile['address'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">City</label>
                    <input class="form-control" name="city"
                           value="<?= htmlspecialchars($profile['city'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Directions</label>
                    <textarea class="form-control" name="directions"><?= htmlspecialchars($profile['directions'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bank Details</label>
                    <textarea class="form-control" name="bank"><?= htmlspecialchars($profile['bank_details'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Aadhar</label>
                    <input type="file" name="aadhar" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload PAN</label>
                    <input type="file" name="pan" class="form-control">
                </div>

                <button class="btn btn-success w-100">
                    Save Profile
                </button>

            </form>
        </div>
    </div>
</div>

<footer class="text-center text-muted mt-5 mb-3">
    © 2025 Sushila Kaner Krushi Seva
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
