<?php
// everything the admin can do
class AdminService
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function viewRegistrationRequests()
    {
        $owners = [];
        $rows = $this->db->select("SELECT * FROM users WHERE role = 'BUSINESS_OWNER' AND approval_status = 'PENDING'");
        foreach ($rows as $row) {
            $owners[] = new BusinessOwner($row);
        }
        return $owners;
    }

    public function approveBusiness($ownerId)
    {
        $this->changeStatus($ownerId, "APPROVED");
    }

    public function rejectBusiness($ownerId)
    {
        $this->changeStatus($ownerId, "REJECTED");
    }

    private function changeStatus($ownerId, $status)
    {
        $this->db->update("UPDATE users SET approval_status = ? WHERE user_id = ? AND role = 'BUSINESS_OWNER'",
            [$status, $ownerId]);
    }

    public function viewStores()
    {
        $stores = [];
        foreach ($this->db->select("SELECT * FROM stores ORDER BY store_name") as $row) {
            $stores[] = new Store($row);
        }
        return $stores;
    }

    public function viewListings()
    {
        return $this->db->select(
            "SELECT l.listing_id, l.name, s.store_name FROM listings l
             JOIN stores s ON l.store_id = s.store_id WHERE l.removed = 0"
        );
    }

    public function suspendStore($storeId)
    {
        $this->db->update("UPDATE stores SET is_published = 0 WHERE store_id = ?", [$storeId]);
    }

    public function restoreStore($storeId)
    {
        $this->db->update("UPDATE stores SET is_published = 1 WHERE store_id = ?", [$storeId]);
    }

    public function removeListing($listingId)
    {
        $this->db->update("UPDATE listings SET removed = 1 WHERE listing_id = ?", [$listingId]);
    }

    private function checkCategoryName($name, $categoryId = 0)
    {
        if ($name == "") {
            return "Category name is required.";
        }
        $found = $this->db->selectOne(
            "SELECT * FROM categories WHERE category_name = ? AND category_id != ?", [$name, $categoryId]);
        return $found ? "This category name is already used." : "";
    }

    public function addCategory($name)
    {
        $error = $this->checkCategoryName($name);
        if ($error == "") {
            $this->db->add("INSERT INTO categories (category_name) VALUES (?)", [$name]);
        }
        return $error;
    }

    public function editCategory($categoryId, $name)
    {
        $error = $this->checkCategoryName($name, $categoryId);
        if ($error == "") {
            $this->db->update("UPDATE categories SET category_name = ? WHERE category_id = ?", [$name, $categoryId]);
        }
        return $error;
    }

    public function removeCategory($categoryId)
    {
        $used = $this->db->selectOne(
            "SELECT category_id FROM store_categories WHERE category_id = ?
             UNION SELECT category_id FROM listing_categories WHERE category_id = ?", [$categoryId, $categoryId]);
        if ($used) {
            return "This category is in use and cannot be removed.";
        }
        $this->db->remove("DELETE FROM categories WHERE category_id = ?", [$categoryId]);
        return "";
    }
}
