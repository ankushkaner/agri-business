<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['associate']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Krushi Seva</title>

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
<?php
$associate_id = $_SESSION['user']['id'];
$success = '';
$error   = '';

/* -----------------------------
   APPROVE FARMER
------------------------------*/
if (isset($_GET['approve'])) {

    $profile_id = (int) $_GET['approve'];

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("
            SELECT *
            FROM farmer_partner_profiles
            WHERE id = ?
              AND profile_status = 'pending'
        ");
        $stmt->execute([$profile_id]);
        $profile = $stmt->fetch();

        if (!$profile) {
            throw new Exception("Invalid or already approved profile");
        }

        $stmt = $conn->prepare("
            UPDATE farmer_partner_profiles
            SET profile_status = 'associate_approved'
            WHERE id = ?
        ");
        $stmt->execute([$profile_id]);

        $stmt = $conn->prepare("
            INSERT INTO farmers (user_id, name, phone, address, city, directions)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $profile['user_id'],
            $profile['full_name'],
            $profile['mobile'],
            $profile['address'],
            $profile['city'],
            $profile['directions']
        ]);

        $conn->commit();
        $success = "Farmer Partner approved by Associate";

    } catch (Exception $e) {
        $conn->rollBack();
        $error = $e->getMessage();
    }
}

/* -----------------------------
   REJECT FARMER
------------------------------*/
if (isset($_POST['reject_profile'])) {

    $profile_id = (int) $_POST['profile_id'];
    $reason     = trim($_POST['reason']);

    if ($reason === '') {
        $error = "Rejection reason is required";
    } else {
        $stmt = $conn->prepare("
            UPDATE farmer_partner_profiles
            SET profile_status = 'rejected',
                rejection_reason = ?
            WHERE id = ?
        ");
        $stmt->execute([$reason, $profile_id]);

        $success = "Farmer Partner rejected successfully";
    }
}

/* -----------------------------
   VIEW DETAILS
------------------------------*/
$viewProfile = null;
$equipment   = [];

if (isset($_GET['view'])) {

    $pid = (int) $_GET['view'];

    $stmt = $conn->prepare("
        SELECT p.*, u.email
        FROM farmer_partner_profiles p
        JOIN users u ON u.id = p.user_id
        WHERE p.id = ?
    ");
    $stmt->execute([$pid]);
    $viewProfile = $stmt->fetch();

    if ($viewProfile) {
        $stmt = $conn->prepare("
            SELECT equipment_name, rent_rate, equipment_photo
            FROM farmer_partner_equipment
            WHERE user_id = ?
        ");
        $stmt->execute([$viewProfile['user_id']]);
        $equipment = $stmt->fetchAll();
    }
}

/* -----------------------------
   FETCH PENDING LIST
------------------------------*/
$stmt = $conn->prepare("
    SELECT p.id, p.full_name, p.city, u.email
    FROM farmer_partner_profiles p
    JOIN users u ON u.id = p.user_id
    WHERE p.profile_status = 'pending'
    ORDER BY p.id DESC
");
$stmt->execute();
$farmers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Associate Approval | Krushi Seva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<h3 class="text-success text-center mb-4">
    Farmer Partner Approval (Associate)
</h3>

<?php if ($success) { ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php } ?>

<?php if ($error) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>

<!-- ================= LIST ================= -->
<div class="card shadow-sm mb-4">
<div class="card-body">

<h5 class="text-success mb-3">Pending Farmer Partners</h5>

<table class="table table-bordered table-hover">
<thead class="table-success">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>City</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach ($farmers as $f) { ?>
<tr>
    <td><?= htmlspecialchars($f['full_name']) ?></td>
    <td><?= htmlspecialchars($f['email']) ?></td>
    <td><?= htmlspecialchars($f['city']) ?></td>
    <td>
        <a href="?view=<?= $f['id'] ?>" class="btn btn-info btn-sm">
            View Details
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

<!-- ================= DETAILS ================= -->
<?php if ($viewProfile) { ?>
<div class="card shadow-sm">
<div class="card-body">

<h5 class="text-success mb-3">Farmer Partner Details</h5>

<p><b>Name:</b> <?= htmlspecialchars($viewProfile['full_name']) ?></p>
<p><b>Email:</b> <?= htmlspecialchars($viewProfile['email']) ?></p>
<p><b>Mobile:</b> <?= htmlspecialchars($viewProfile['mobile']) ?></p>
<p><b>City:</b> <?= htmlspecialchars($viewProfile['city']) ?></p>
<p><b>Address:</b> <?= nl2br(htmlspecialchars($viewProfile['address'])) ?></p>
<p><b>Directions:</b> <?= nl2br(htmlspecialchars($viewProfile['directions'])) ?></p>
<p><b>Bank Details:</b><br><?= nl2br(htmlspecialchars($viewProfile['bank_details'])) ?></p>

<p>
<b>Aadhar:</b>
<a href="../<?= htmlspecialchars($viewProfile['aadhar_file']) ?>" target="_blank">View</a>
</p>

<p>
<b>PAN:</b>
<a href="../<?= htmlspecialchars($viewProfile['pan_file']) ?>" target="_blank">View</a>
</p>

<hr>

<h6 class="text-success">Equipment</h6>

<?php if ($equipment) { ?>
<table class="table table-bordered">
<tr>
    <th>Photo</th>
    <th>Equipment</th>
    <th>Rent</th>
</tr>
<?php foreach ($equipment as $e) { ?>
<tr>
    <td>
        <?php if ($e['equipment_photo']) { ?>
            <img src="../<?= htmlspecialchars($e['equipment_photo']) ?>" width="120">
        <?php } ?>
    </td>
    <td><?= htmlspecialchars($e['equipment_name']) ?></td>
    <td><?= htmlspecialchars($e['rent_rate']) ?></td>
</tr>
<?php } ?>
</table>
<?php } else { ?>
<div class="alert alert-warning">No equipment added</div>
<?php } ?>

<div class="d-flex gap-2 mt-3">

<a href="?approve=<?= $viewProfile['id'] ?>"
   class="btn btn-success"
   onclick="return confirm('Approve this Farmer Partner?')">
   Approve
</a>

<button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
    Reject
</button>

</div>

</div>
</div>
<?php } ?>

</div>

<!-- ================= REJECT MODAL ================= -->
<?php if ($viewProfile) { ?>
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title text-danger">Reject Farmer Partner</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="profile_id" value="<?= $viewProfile['id'] ?>">

        <div class="mb-3">
          <label class="form-label">Reason for rejection</label>
          <textarea name="reason" class="form-control" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" name="reject_profile">Reject</button>
      </div>

    </form>
  </div>
</div>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
