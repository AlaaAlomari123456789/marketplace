<?php
require "../init.php";
checkForm();
requireApprovedOwner();

$store = $storeService->getStore($currentUser);
if ($store == null) {
    redirect("../../frontend/create-store.php");
}

$error = $storeService->addListing($store, $_POST["type"], trim($_POST["name"]), trim($_POST["description"]),
    $_POST["price"], isset($_POST["available"]) ? 1 : 0, $_POST["categories"] ?? [], $_FILES["images"] ?? null);

if ($error != "") {
    setMessage($error);
    redirect("../../frontend/add-product.php");
}
setMessage("Added successfully.", "success");
redirect("../../frontend/my-products.php");
