<?php
require "../backend/init.php";
$categories = $catalogService->getAllCategories();
$stores = $catalogService->getPublishedStores();
$icons = [1 => "cup-hot", 2 => "bag", 3 => "palette", 4 => "gem", 5 => "briefcase"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marketplace | Home</title>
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

    <main class="container my-4">
        <section class="hero-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="hero-label mb-3">SUPPORT LOCAL BUSINESSES</div>
                    <h1 class="mb-3">Shop local. Discover more.</h1>
                    <p class="mb-4">Discover unique products and services from small businesses across Jordan.</p>
                    <a href="#stores" class="btn btn-accent px-4 py-2">Explore stores</a>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <i class="bi bi-bag-heart" style="font-size: 130px; color: #E9C5A2;"></i>
                </div>
            </div>
        </section>

        <form class="d-flex gap-2 mb-5" action="search.php" method="get">
            <input type="text" class="form-control" name="keyword" placeholder="Search products and services">
            <button type="submit" class="btn btn-primary px-4">Search</button>
        </form>

        <section class="mb-5">
            <h2 class="mb-4">Browse categories</h2>
            <div class="row row-cols-2 row-cols-md-5 g-3">
                <?php foreach ($categories as $category) { ?>
                    <div class="col">
                        <a class="category-card" href="search.php?categoryId=<?= $category->getId() ?>">
                            <div class="category-icon">
                                <i class="bi bi-<?= $icons[$category->getId()] ?? "tag" ?>"></i>
                            </div>
                            <span class="fw-semibold"><?= e($category->getName()) ?></span>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </section>

        <section id="stores" class="mb-5">
            <h2 class="mb-4">Discover local stores</h2>
            <div class="row g-4">
                <?php foreach ($stores as $store) { ?>
                    <div class="col-md-6">
                        <div class="card store-card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-shop me-2"></i><?= e($store->getName()) ?></h5>
                                <p class="text-muted small"><?= e($store->getCategoryNames()) ?></p>
                                <p class="card-text"><?= e($store->getDescription()) ?></p>
                                <a class="btn btn-outline-primary" href="store.php?id=<?= $store->getId() ?>">View store</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <?php if (count($stores) == 0) { ?>
                    <p class="text-muted">No stores yet.</p>
                <?php } ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container text-center">
            <h5 class="text-white mb-2"><i class="bi bi-shop me-2"></i>Marketplace</h5>
            <p class="mb-2">Supporting small and local businesses across Jordan.</p>
            <p class="small mb-0">&copy; 2026 Marketplace. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
