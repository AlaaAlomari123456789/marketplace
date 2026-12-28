<?php
require "../init.php";
checkForm();

$error = $userService->register(trim($_POST["fullName"]), trim($_POST["email"]), trim($_POST["phoneNumber"]),
    $_POST["password"], $_POST["confirmation"], $_POST["role"]);

if ($error != "") {
    setMessage($error);
    redirect("../../frontend/register.php");
}
$user = $userService->getUserById($_SESSION["user_id"]);
redirect("../../frontend/" . $user->getHomePage());
