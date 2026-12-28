<?php
require "../backend/init.php";
$keyword = trim($_GET["keyword"] ?? "");
$categoryId = $_GET["categoryId"] ?? "";
$minPrice = $_GET["minPrice"] ?? "";
$maxPrice = $_GET["maxPrice"] ?? "";
$categories = $catalogService->getAllCategories();
$results = $catalogService->search($keyword, $categoryId, $minPrice, $maxPrice);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search</title>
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
        <form class="row g-2 mb-4" action="search.php" method="get">
            <div class="col-md-4">
                <input type="text" class="form-control" name="keyword" value="<?= e($keyword) ?>" placeholder="Keyword">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="categoryId">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= $category->getId() ?>" <?= $categoryId == $category->getId() ? "selected" : "" ?>>
                            <?= e($category->getName()) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" name="minPrice" value="<?= e($minPrice) ?>" min="0" step="0.01" placeholder="Min price">
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" name="maxPrice" value="<?= e($maxPrice) ?>" min="0" step="0.01" placeholder="Max price">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Go</button>
            </div>
        </form>

        <h1 class="h3 mb-3">Results</h1>
        <div class="row g-3">
            <?php foreach ($results as $listing) { ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= e($listing->getName()) ?></h5>
                            <p class="fw-bold"><?= number_format($listing->getPrice(), 2) ?> JOD</p>
                            <a class="btn btn-outline-primary" href="store.php?id=<?= $listing->getStoreId() ?>">View store</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php if (count($results) == 0) { ?>
                <p class="text-muted">No results found.</p>
            <?php } ?>
        </div>
    </div>

</body>
</html>
