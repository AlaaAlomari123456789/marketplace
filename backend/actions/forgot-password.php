<?php
require "../init.php";
checkForm();

$userService->resetPassword(trim($_POST["email"]), $site_url);
setMessage("If this email is registered, a reset link has been sent.", "success");
redirect("../../frontend/forgot-password.php");
