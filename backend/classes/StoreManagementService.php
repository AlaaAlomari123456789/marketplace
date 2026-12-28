<?php
// everything the business owner can do
class StoreManagementService
{
    private $db;
    private $uploadFolder;
    private $imageTypes = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp", "image/gif" => "gif"];

    public function __construct($db)
    {
        $this->db = $db;
        $this->uploadFolder = __DIR__ . "/../../frontend/uploads/";
    }

    public function getStore($owner)
    {
        $row = $this->db->selectOne("SELECT * FROM stores WHERE owner_id = ?", [$owner->getId()]);
        return $row ? (new CatalogService($this->db))->createStore($row) : null;
    }

    public function createStore($owner, $name, $description, $contact, $categories)
    {
        if ($name == "" || $description == "" || $contact == "" || count($categories) == 0) {
            return "Please fill all the fields.";
        }
        if ($this->getStore($owner)) {
            return "You already have a store.";
        }
        $storeId = $this->db->add(
            "INSERT INTO stores (owner_id, store_name, description, contact_information) VALUES (?, ?, ?, ?)",
            [$owner->getId(), $name, $description, $contact]
        );
        foreach ($categories as $categoryId) {
            $this->db->add("INSERT INTO store_categories (store_id, category_id) VALUES (?, ?)", [$storeId, $categoryId]);
        }
        return "";
    }

    public function updateStore($owner, $name, $description, $contact)
    {
        if ($name == "" || $description == "" || $contact == "") {
            return "Please fill all the fields.";
        }
        // the owner id in WHERE means he can only edit his own store
        $this->db->update(
            "UPDATE stores SET store_name = ?, description = ?, contact_information = ? WHERE owner_id = ?",
            [$name, $description, $contact, $owner->getId()]
        );
        return "";
    }

    // returns the listing only if it belongs to this store
    public function getListing($store, $listingId)
    {
        $row = $this->db->selectOne(
            "SELECT * FROM listings WHERE listing_id = ? AND store_id = ? AND removed = 0",
            [$listingId, $store->getId()]
        );
        return $row ? (new CatalogService($this->db))->createListing($row) : null;
    }

    public function getListings($store)
    {
        return (new CatalogService($this->db))->getStoreListings($store->getId());
    }

    private function checkListing($name, $description, $price)
    {
        if ($name == "" || $description == "") {
            return "Please fill all the fields.";
        }
        if (!is_numeric($price) || $price <= 0) {
            return "Enter a valid price.";
        }
        return "";
    }

    // returns an error message if one of the files is not a valid image
    private function checkImages($files)
    {
        if (!$files) {
            return "";
        }
        for ($i = 0; $i < count($files["name"]); $i++) {
            if ($files["error"][$i] == UPLOAD_ERR_NO_FILE) {
                continue;
            }
            // check the real type of the file, not only its name
            if ($files["error"][$i] != UPLOAD_ERR_OK || $files["size"][$i] > 2 * 1024 * 1024
                || !isset($this->imageTypes[mime_content_type($files["tmp_name"][$i])])) {
                return "Images must be JPG, PNG, WEBP or GIF, up to 2 MB.";
            }
        }
        return "";
    }

    public function addListing($store, $type, $name, $description, $price, $available, $categories, $files)
    {
        $error = $this->checkListing($name, $description, $price) ?: $this->checkImages($files);
        if ($error != "") {
            return $error;
        }
        if (($type != "PRODUCT" && $type != "SERVICE") || count($categories) == 0) {
            return "Choose a type and a category.";
        }
        $listingId = $this->db->add(
            "INSERT INTO listings (store_id, type, name, description, price, available) VALUES (?, ?, ?, ?, ?, ?)",
            [$store->getId(), $type, $name, $description, $price, $available]
        );
        foreach ($categories as $categoryId) {
            $this->db->add("INSERT INTO listing_categories (listing_id, category_id) VALUES (?, ?)", [$listingId, $categoryId]);
        }
        $this->saveImages($listingId, $files);
        return "";
    }

    public function editListing($store, $listingId, $name, $description, $price, $available, $removeImages, $files)
    {
        $listing = $this->getListing($store, $listingId);
        if (!$listing) {
            return "Product not found.";
        }
        $error = $this->checkListing($name, $description, $price) ?: $this->checkImages($files);
        if ($error != "") {
            return $error;
        }
        $this->db->update(
            "UPDATE listings SET name = ?, description = ?, price = ?, available = ? WHERE listing_id = ?",
            [$name, $description, $price, $available, $listingId]
        );
        foreach ($listing->getImages() as $image) {
            if (in_array($image->getId(), $removeImages)) {
                $this->db->remove("DELETE FROM listing_images WHERE image_id = ?", [$image->getId()]);
                @unlink($this->uploadFolder . $image->getUrl());
            }
        }
        $this->saveImages($listingId, $files);
        return "";
    }

    // we keep the row and only mark it as removed
    public function removeListing($store, $listingId)
    {
        $this->db->update("UPDATE listings SET removed = 1 WHERE listing_id = ? AND store_id = ?",
            [$listingId, $store->getId()]);
    }

    private function saveImages($listingId, $files)
    {
        if (!$files) {
            return;
        }
        for ($i = 0; $i < count($files["name"]); $i++) {
            if ($files["error"][$i] == UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $extension = $this->imageTypes[mime_content_type($files["tmp_name"][$i])];
            $fileName = uniqid("img_", true) . "." . $extension;
            move_uploaded_file($files["tmp_name"][$i], $this->uploadFolder . $fileName);
            $this->db->add("INSERT INTO listing_images (listing_id, image_url) VALUES (?, ?)", [$listingId, $fileName]);
        }
    }
}
