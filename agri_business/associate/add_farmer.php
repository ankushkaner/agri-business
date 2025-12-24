<?php
include "../config/db.php";
include "../config/auth.php";
require_role(['associate']);

$associate_id = $_SESSION['user']['id'];

/* -----------------------------
   ASSOCIATE APPROVE FARMER
------------------------------*/
if (isset($_GET['approve'])) {

    $profile_id = (int) $_GET['approve'];

    try {
        $conn->beginTransaction();

        /* 1️⃣ Get farmer partner profile + user data */
        $stmt = $conn->prepare("
            SELECT 
                p.user_id,
                p.full_name,
                p.mobile,
                p.address,
                p.city,
                p.directions
            FROM farmer_partner_profiles p
            WHERE p.id = ?
              AND p.profile_status = 'pending'
        ");
        $stmt->execute([$profile_id]);
        $profile = $stmt->fetch();

        if (!$profile) {
            throw new Exception("Invalid or already approved profile");
        }

        /* 2️⃣ Update profile status */
        $stmt = $conn->prepare("
            UPDATE farmer_partner_profiles
            SET profile_status = 'associate_approved'
            WHERE id = ?
        ");
        $stmt->execute([$profile_id]);

        /* 3️⃣ Insert into farmers table (ONLY ONCE) */
        $stmt = $conn->prepare("
            INSERT INTO farmers
            (user_id, name, phone, address, city, directions)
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
        $success = "Farmer approved successfully";

    } catch (Exception $e) {
        $conn->rollBack();
        $error = $e->getMessage();
    }
}

/* -----------------------------
   FETCH PENDING FARMER PARTNERS
------------------------------*/
$stmt = $conn->prepare("
    SELECT 
        p.id,
        p.full_name,
        p.city,
        u.email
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
    <title>Approve Farmer Partners</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="text-success text-center mb-4">
        Farmer Partner Approval (Associate)
    </h3>

    <?php if (!empty($success)) { ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php } ?>

    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php } ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if ($farmers) { ?>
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
                                    <a
                                      href="?approve=<?= $f['id'] ?>"
                                      class="btn btn-success btn-sm"
                                      onclick="return confirm('Approve this Farmer Partner?')"
                                    >
                                      Approve
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <div class="alert alert-info text-center">
                    No pending Farmer Partners
                </div>
            <?php } ?>

        </div>
    </div>
</div>

</body>
</html>
