<?php
require "../backend/init.php";
requireApprovedOwner();
$store = $storeService->getStore($currentUser);
if ($store == null) {
    redirect("create-store.php");
}

$listing = $storeService->getListing($store, $_GET["id"] ?? 0);
if ($listing == null) {
    redirect("my-products.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit product</title>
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
        <h1 class="mb-4">Edit product</h1>
        <form action="../backend/actions/edit-product.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <input type="hidden" name="listingId" value="<?= $listing->getId() ?>">

            <label class="form-label" for="name">Name</label>
            <input type="text" class="form-control mb-3" id="name" name="name" value="<?= e($listing->getName()) ?>" required>

            <label class="form-label" for="description">Description</label>
            <textarea class="form-control mb-3" id="description" name="description" rows="3" required><?= e($listing->getDescription()) ?></textarea>

            <label class="form-label" for="price">Price (JOD)</label>
            <input type="number" class="form-control mb-3" id="price" name="price" value="<?= $listing->getPrice() ?>" min="0.01" step="0.01" required>

            <?php foreach ($listing->getImages() as $image) { ?>
                <div class="border rounded p-3 mb-3">
                    <img src="uploads/<?= e($image->getUrl()) ?>" alt="" class="img-thumbnail mb-2" style="max-height: 120px;">
                    <label class="d-block">
                        <input type="checkbox" name="removeImages[]" value="<?= $image->getId() ?>"> Remove this image
                    </label>
                </div>
            <?php } ?>

            <label class="form-label" for="images">Add new images (optional)</label>
            <input type="file" class="form-control mb-3" id="images" name="images[]" accept="image/*" multiple>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="available" name="available" <?= $listing->isAvailable() ? "checked" : "" ?>>
                <label class="form-check-label" for="available">Available</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Save changes</button>
        </form>
        <p class="text-center mt-3"><a href="my-products.php">Cancel</a></p>
    </div>

</body>
</html>
