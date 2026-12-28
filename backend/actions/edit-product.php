<?php
require "../init.php";
checkForm();
requireApprovedOwner();

$store = $storeService->getStore($currentUser);
if ($store == null) {
    redirect("../../frontend/create-store.php");
}

$error = $storeService->editListing($store, $_POST["listingId"], trim($_POST["name"]), trim($_POST["description"]),
    $_POST["price"], isset($_POST["available"]) ? 1 : 0, $_POST["removeImages"] ?? [], $_FILES["images"] ?? null);

if ($error != "") {
    setMessage($error);
    redirect("../../frontend/edit-product.php?id=" . (int) $_POST["listingId"]);
}
setMessage("Changes saved.", "success");
redirect("../../frontend/my-products.php");
