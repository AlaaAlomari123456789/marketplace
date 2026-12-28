<?php
require "../backend/init.php";
requireApprovedOwner();
if ($storeService->getStore($currentUser)) {
    redirect("owner-dashboard.php");
}
$categories = $catalogService->getAllCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create store</title>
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
        <h1 class="mb-4">Create your store</h1>
        <form action="../backend/actions/create-store.php" method="post">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <label class="form-label" for="name">Store name</label>
            <input type="text" class="form-control mb-3" id="name" name="name" maxlength="100" required>

            <label class="form-label" for="description">Description</label>
            <textarea class="form-control mb-3" id="description" name="description" rows="3" required></textarea>

            <label class="form-label" for="categories">Categories (hold Ctrl to choose more than one)</label>
            <select class="form-select mb-3" id="categories" name="categories[]" multiple required>
                <?php foreach ($categories as $category) { ?>
                    <option value="<?= $category->getId() ?>"><?= e($category->getName()) ?></option>
                <?php } ?>
            </select>

            <label class="form-label" for="contactInfo">Contact information</label>
            <input type="text" class="form-control mb-3" id="contactInfo" name="contactInfo" maxlength="150" required>

            <button type="submit" class="btn btn-primary w-100">Create store</button>
        </form>
    </div>

</body>
</html>
