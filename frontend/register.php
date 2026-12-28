<?php
require "../backend/init.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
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
        <h1 class="mb-4">Create an account</h1>
        <form action="../backend/actions/register.php" method="post">
            <input type="hidden" name="token" value="<?= $_SESSION["token"] ?>">
            <label class="form-label" for="fullName">Full name</label>
            <input type="text" class="form-control mb-3" id="fullName" name="fullName" maxlength="100" required>

            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control mb-3" id="email" name="email" required>

            <label class="form-label" for="phoneNumber">Phone number</label>
            <input type="tel" class="form-control mb-3" id="phoneNumber" name="phoneNumber" required>

            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control " id="password" name="password" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}" required>
            <div class="form-text mb-3">At least 8 characters, with uppercase, lowercase, a number and a symbol.</div>

            <label class="form-label" for="confirmation">Confirm password</label>
            <input type="password" class="form-control mb-3" id="confirmation" name="confirmation" required>

            <label class="form-label" for="role">Account type</label>
            <select class="form-select mb-4" id="role" name="role" required>
                <option value="">Choose...</option>
                <option value="CUSTOMER">Customer</option>
                <option value="BUSINESS_OWNER">Business Owner</option>
            </select>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>

    <script src="script.js"></script>

</body>
</html>
