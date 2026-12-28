<?php
require "../backend/init.php";
requireApprovedOwner();
$store = $storeService->getStore($currentUser);
if ($store == null) {
    redirect("create-store.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit store</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Marketplace</a>
        </div>
    </nav>

    <?php showMessage(); ?>

    <div class="container my-5" style="max-width: 500px;">
        <h1 class="mb-4">Edit store</h1>
        <form action="../backend/actions/edit-store.php" method="post">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <label class="form-label" for="name">Store name</label>
            <input type="text" class="form-control mb-3" id="name" name="name" value="<?= e($store->getName()) ?>" required>

            <label class="form-label" for="description">Description</label>
            <textarea class="form-control mb-3" id="description" name="description" rows="3" required><?= e($store->getDescription()) ?></textarea>

            <label class="form-label" for="contactInfo">Contact information</label>
            <input type="text" class="form-control mb-3" id="contactInfo" name="contactInfo" value="<?= e($store->getContactInformation()) ?>" required>

            <button type="submit" class="btn btn-primary w-100">Save changes</button>
        </form>
        <p class="text-center mt-3"><a href="my-products.php">Cancel</a></p>
    </div>

</body>
</html>
