<?php
require "../init.php";
checkForm();
requireApprovedOwner();

$store = $storeService->getStore($currentUser);
if ($store == null) {
    redirect("../../frontend/create-store.php");
}

$storeService->removeListing($store, $_POST["listingId"]);
setMessage("Removed.", "success");
redirect("../../frontend/my-products.php");
