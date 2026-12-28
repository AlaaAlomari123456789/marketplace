<?php
require "../backend/init.php";
$email = $_GET["email"] ?? "";
$code = $_GET["code"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password</title>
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
        <h1 class="mb-4">Reset password</h1>
        <form action="../backend/actions/reset-password.php" method="post">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <input type="hidden" name="email" value="<?= e($email) ?>">
            <input type="hidden" name="code" value="<?= e($code) ?>">

            <label class="form-label" for="newPassword">New password</label>
            <input type="password" class="form-control " id="newPassword" name="newPassword" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}" required>
            <div class="form-text mb-3">At least 8 characters, with uppercase, lowercase, a number and a symbol.</div>

            <label class="form-label" for="confirmation">Confirm new password</label>
            <input type="password" class="form-control mb-3" id="confirmation" name="confirmation" required>

            <button type="submit" class="btn btn-primary w-100">Reset password</button>
        </form>
    </div>

    <script src="script.js"></script>

</body>
</html>
