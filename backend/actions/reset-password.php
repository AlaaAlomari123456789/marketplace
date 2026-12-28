<?php
require "../init.php";
checkForm();

$error = $userService->completePasswordReset($_POST["email"], $_POST["code"],
    $_POST["newPassword"], $_POST["confirmation"]);

if ($error != "") {
    setMessage($error);
    redirect("../../frontend/reset-password.php?email=" . urlencode($_POST["email"]) . "&code=" . urlencode($_POST["code"]));
}
setMessage("Password changed. You can log in now.", "success");
redirect("../../frontend/login.php");
