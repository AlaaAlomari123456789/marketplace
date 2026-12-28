<?php
require "../backend/init.php";
requireRole("ADMIN");
$requests = $adminService->viewRegistrationRequests();
$stores = $adminService->viewStores();
$categories = $catalogService->getAllCategories();
$listings = $adminService->viewListings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin dashboard</title>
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

    <div class="container my-4">
        <h1 class="mb-4">Admin dashboard</h1>

        <h2 class="h4">Business registration requests</h2>
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <tr><th>Owner</th><th>Email</th><th>Actions</th></tr>
                <?php foreach ($requests as $owner) { ?>
                    <tr>
                        <td><?= e($owner->getFullName()) ?></td>
                        <td><?= e($owner->getEmail()) ?></td>
                        <td>
                            <form action="../backend/actions/review-business.php" method="post">
                                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                                <input type="hidden" name="ownerId" value="<?= $owner->getId() ?>">
                                <button class="btn btn-sm btn-success" name="decision" value="APPROVED">Approve</button>
                                <button class="btn btn-sm btn-outline-danger" name="decision" value="REJECTED">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <h2 class="h4 mt-4">Stores</h2>
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <tr><th>Store</th><th>Status</th><th>Actions</th></tr>
                <?php foreach ($stores as $store) { ?>
                    <tr>
                        <td><?= e($store->getName()) ?></td>
                        <td><?= $store->isPublished() ? "Published" : "Suspended" ?></td>
                        <td>
                            <?php if ($store->isPublished()) { ?>
                                <form action="../backend/actions/suspend-store.php" method="post">
                                    <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                                    <input type="hidden" name="storeId" value="<?= $store->getId() ?>">
                                    <button class="btn btn-sm btn-outline-danger">Suspend</button>
                                </form>
                            <?php } else { ?>
                                <form action="../backend/actions/restore-store.php" method="post">
                                    <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                                    <input type="hidden" name="storeId" value="<?= $store->getId() ?>">
                                    <button class="btn btn-sm btn-outline-success">Restore</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <h2 class="h4 mt-4">Category management</h2>
        <form action="../backend/actions/add-category.php" method="post" class="mb-3">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <label class="form-label" for="categoryName">New category name</label>
            <div class="input-group">
                <input type="text" class="form-control" id="categoryName" name="categoryName" required>
                <button class="btn btn-primary">Add category</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <tr><th>Category</th><th>Actions</th></tr>
                <?php foreach ($categories as $category) { ?>
                    <tr>
                        <td><?= e($category->getName()) ?></td>
                        <td>
                            <form action="../backend/actions/edit-category.php" method="post" class="d-flex gap-2 mb-2">
                                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                                <input type="hidden" name="categoryId" value="<?= $category->getId() ?>">
                                <input type="text" class="form-control form-control-sm" name="categoryName" value="<?= e($category->getName()) ?>" required>
                                <button class="btn btn-sm btn-outline-primary">Edit</button>
                            </form>
                            <form action="../backend/actions/remove-category.php" method="post">
                                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                                <input type="hidden" name="categoryId" value="<?= $category->getId() ?>">
                                <button class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <h2 class="h4 mt-4">Products and services</h2>
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <tr><th>Product or service</th><th>Store</th><th>Actions</th></tr>
                <?php foreach ($listings as $listing) { ?>
                    <tr>
                        <td><?= e($listing["name"]) ?></td>
                        <td><?= e($listing["store_name"]) ?></td>
                        <td>
                            <form action="../backend/actions/admin-remove-product.php" method="post" class="remove-form">
                                <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                                <input type="hidden" name="listingId" value="<?= $listing["listing_id"] ?>">
                                <button class="btn btn-sm btn-outline-danger">Remove</button>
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
