<?php
require "../init.php";
checkForm();
requireRole("ADMIN");

$error = $adminService->addCategory(trim($_POST["categoryName"]));
if ($error != "") {
    setMessage($error);
}
redirect("../../frontend/admin.php");
