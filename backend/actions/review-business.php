<?php
require "../init.php";
checkForm();
requireRole("ADMIN");

if ($_POST["decision"] == "APPROVED") {
    $adminService->approveBusiness($_POST["ownerId"]);
} else {
    $adminService->rejectBusiness($_POST["ownerId"]);
}
redirect("../../frontend/admin.php");
