<?php
require "../init.php";
checkForm();
requireRole("ADMIN");

$adminService->removeListing($_POST["listingId"]);
redirect("../../frontend/admin.php");
