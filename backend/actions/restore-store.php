<?php
require "../init.php";
checkForm();
requireRole("ADMIN");

$adminService->restoreStore($_POST["storeId"]);
redirect("../../frontend/admin.php");
