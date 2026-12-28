<?php
require "../backend/init.php";
$store = $catalogService->getPublishedStore($_GET["id"] ?? 0);
if ($store == null) {
    redirect("index.php");
}
$listings = $catalogService->getStoreListings($store->getId());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Marketplace</a>
            <?php if ($currentUser) { ?>
                <div class="d-flex gap-2">
                    <?php if ($currentUser->getRole() != "CUSTOMER") { ?>
                        <a class="btn btn-outline-primary" href="<?= $currentUser->getHomePage() ?>">Dashboard</a>
                    <?php } ?>
                    <form action="../backend/actions/logout.php" method="post">
                        <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
                        <button type="submit" class="btn btn-primary">Log out</button>
                    </form>
                </div>
            <?php } else { ?>
                <div>
                    <a class="btn btn-outline-primary" href="login.php">Log in</a>
                    <a class="btn btn-primary" href="register.php">Register</a>
                </div>
            <?php } ?>
        </div>
    </nav>

    <?php showMessage(); ?>

    <div class="container my-4">
        <h1><?= e($store->getName()) ?></h1>
        <p><?= e($store->getDescription()) ?></p>
        <p class="text-muted">Contact: <?= e($store->getContactInformation()) ?></p>

        <h2 class="h4 mt-4 mb-3">Products and services</h2>
        <div class="row g-3">
            <?php foreach ($listings as $listing) { ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <?php $images = $listing->getImages(); ?>
                        <?php if (count($images) > 0) { ?>
                            <img src="uploads/<?= e($images[0]->getUrl()) ?>" class="card-img-top" alt="" style="height: 200px; object-fit: cover;">
                        <?php } ?>
                        <div class="card-body">
                            <span class="badge text-bg-secondary mb-2"><?= $listing->getTypeName() ?></span>
                            <h5 class="card-title"><?= e($listing->getName()) ?></h5>
                            <p class="card-text"><?= e($listing->getDescription()) ?></p>
                            <p class="fw-bold mb-0"><?= number_format($listing->getPrice(), 2) ?> JOD</p>
                            <?php if (!$listing->isAvailable()) { ?>
                                <p class="text-danger mb-0">Unavailable</p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php if (count($listings) == 0) { ?>
                <p class="text-muted">No products or services yet.</p>
            <?php } ?>
        </div>
    </div>

</body>
</html>
