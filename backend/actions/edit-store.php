<?php
require "../init.php";
checkForm();
requireApprovedOwner();

$error = $storeService->updateStore($currentUser, trim($_POST["name"]), trim($_POST["description"]),
    trim($_POST["contactInfo"]));

if ($error != "") {
    setMessage($error);
    redirect("../../frontend/edit-store.php");
}
setMessage("Store updated.", "success");
redirect("../../frontend/my-products.php");
