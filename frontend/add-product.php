<?php
require "../backend/init.php";
requireApprovedOwner();
$store = $storeService->getStore($currentUser);
if ($store == null) {
    redirect("create-store.php");
}
$categories = $catalogService->getAllCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add product</title>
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
        <h1 class="mb-4">Add a product or service</h1>
        <form action="../backend/actions/add-product.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <label class="form-label" for="type">Type</label>
            <select class="form-select mb-3" id="type" name="type" required>
                <option value="">Choose...</option>
                <option value="PRODUCT">Product</option>
                <option value="SERVICE">Service</option>
            </select>

            <label class="form-label" for="name">Name</label>
            <input type="text" class="form-control mb-3" id="name" name="name" maxlength="150" required>

            <label class="form-label" for="description">Description</label>
            <textarea class="form-control mb-3" id="description" name="description" rows="3" required></textarea>

            <label class="form-label" for="price">Price (JOD)</label>
            <input type="number" class="form-control mb-3" id="price" name="price" min="0.01" step="0.01" required>

            <label class="form-label" for="categories">Categories (hold Ctrl to choose more than one)</label>
            <select class="form-select mb-3" id="categories" name="categories[]" multiple required>
                <?php foreach ($categories as $category) { ?>
                    <option value="<?= $category->getId() ?>"><?= e($category->getName()) ?></option>
                <?php } ?>
            </select>

            <label class="form-label" for="images">Images (optional)</label>
            <input type="file" class="form-control mb-3" id="images" name="images[]" accept="image/*" multiple>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="available" name="available" checked>
                <label class="form-check-label" for="available">Available</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Add</button>
        </form>
        <p class="text-center mt-3"><a href="my-products.php">Cancel</a></p>
    </div>

</body>
</html>
