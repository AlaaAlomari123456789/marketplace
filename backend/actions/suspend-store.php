<?php
require "../init.php";
checkForm();
requireRole("ADMIN");

$adminService->suspendStore($_POST["storeId"]);
redirect("../../frontend/admin.php");
