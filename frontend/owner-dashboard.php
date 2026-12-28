<?php
require "../backend/init.php";
requireRole("BUSINESS_OWNER");
$store = $storeService->getStore($currentUser);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Business owner dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Marketplace</a>
            <form action="../backend/actions/logout.php" method="post">
                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                <button type="submit" class="btn btn-outline-danger">Log out</button>
            </form>
        </div>
    </nav>

    <?php showMessage(); ?>

    <div class="container my-5" style="max-width: 700px;">
        <h1 class="mb-4">Business owner dashboard</h1>
        <p>Welcome, <?= e($currentUser->getFullName()) ?></p>

        <?php if ($currentUser->getApprovalStatus() == "PENDING") { ?>
            <div class="alert alert-warning">
                <h5>Account status: Pending</h5>
                <p class="mb-0">Your request is waiting for the administrator approval.</p>
            </div>
        <?php } elseif ($currentUser->getApprovalStatus() == "REJECTED") { ?>
            <div class="alert alert-danger">
                <h5>Account status: Rejected</h5>
                <p class="mb-0">Your business registration request has been rejected.</p>
            </div>
        <?php } elseif ($store == null) { ?>
            <div class="alert alert-success">
                <h5>Account status: Approved</h5>
                <a href="create-store.php" class="btn btn-primary">Create store</a>
            </div>
        <?php } else { ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5>My store</h5>
                    <p><?= e($store->getName()) ?><?= $store->isPublished() ? "" : " (Suspended)" ?></p>
                    <a href="edit-store.php" class="btn btn-outline-primary">Edit store</a>
                    <a href="my-products.php" class="btn btn-primary">Manage products</a>
                </div>
            </div>
        <?php } ?>
    </div>

</body>
</html>
