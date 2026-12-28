<?php
require "../init.php";
checkForm();

$user = $userService->login(trim($_POST["email"]), $_POST["password"]);

if ($user == null) {
    setMessage("Wrong email or password.");
    redirect("../../frontend/login.php");
}
redirect("../../frontend/" . $user->getHomePage());
