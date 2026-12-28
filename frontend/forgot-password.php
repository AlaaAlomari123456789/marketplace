<?php
require "../backend/init.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password</title>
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
        <h1 class="mb-4">Forgot password</h1>
        <form action="../backend/actions/forgot-password.php" method="post">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <p>Enter your email and we will send you a password reset link.</p>

            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control mb-3" id="email" name="email" required>

            <button type="submit" class="btn btn-primary w-100">Send reset link</button>
        </form>
        <p class="text-center mt-3"><a href="login.php">Back to log in</a></p>
    </div>

</body>
</html>
