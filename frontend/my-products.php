<?php
require "../backend/init.php";
requireApprovedOwner();
$store = $storeService->getStore($currentUser);
if ($store == null) {
    redirect("create-store.php");
}
$listings = $storeService->getListings($store);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Marketplace</a>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-primary" href="edit-store.php">Edit store</a>
                <form action="../backend/actions/logout.php" method="post">
                    <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                    <button type="submit" class="btn btn-outline-danger">Log out</button>
                </form>
            </div>
        </div>
    </nav>

    <?php showMessage(); ?>

    <div class="container my-5">
        <div class="d-flex justify-content-between mb-4">
            <h1>My products</h1>
            <a class="btn btn-primary align-self-center" href="add-product.php">Add product</a>
        </div>

        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <tr>
                    <th>Name</th>
                    <th>Price (JOD)</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($listings as $listing) { ?>
                    <tr>
                        <td><?= e($listing->getName()) ?></td>
                        <td><?= number_format($listing->getPrice(), 2) ?></td>
                        <td><?= $listing->isAvailable() ? "Available" : "Unavailable" ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="edit-product.php?id=<?= $listing->getId() ?>">Edit</a>
                            <form class="d-inline remove-form" action="../backend/actions/remove-product.php" method="post">
                                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                                <input type="hidden" name="listingId" value="<?= $listing->getId() ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <script src="script.js"></script>

</body>
</html>
