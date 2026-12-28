<?php
require "../init.php";
checkForm();
requireApprovedOwner();

$error = $storeService->createStore($currentUser, trim($_POST["name"]), trim($_POST["description"]),
    trim($_POST["contactInfo"]), $_POST["categories"] ?? []);

if ($error != "") {
    setMessage($error);
    redirect("../../frontend/create-store.php");
}
setMessage("Your store has been created.", "success");
redirect("../../frontend/my-products.php");
