<?php
require "../init.php";
checkForm();
requireRole("ADMIN");

$error = $adminService->editCategory($_POST["categoryId"], trim($_POST["categoryName"]));
if ($error != "") {
    setMessage($error);
}
redirect("../../frontend/admin.php");
