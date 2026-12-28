<?php
require "../init.php";
checkForm();
requireRole("ADMIN");

$error = $adminService->removeCategory($_POST["categoryId"]);
if ($error != "") {
    setMessage($error);
}
redirect("../../frontend/admin.php");
