<?php
// everything the visitor can see
class CatalogService
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function createStore($row)
    {
        $names = $this->db->select(
            "SELECT c.category_name FROM categories c
             JOIN store_categories sc ON c.category_id = sc.category_id
             WHERE sc.store_id = ?", [$row["store_id"]]
        );
        return new Store($row, implode(", ", array_column($names, "category_name")));
    }

    public function createListing($row)
    {
        $images = [];
        $rows = $this->db->select("SELECT * FROM listing_images WHERE listing_id = ?", [$row["listing_id"]]);
        foreach ($rows as $imageRow) {
            $images[] = new ListingImage($imageRow);
        }
        if ($row["type"] == "SERVICE") {
            return new Service($row, $images);
        }
        return new Product($row, $images);
    }

    public function getPublishedStores()
    {
        $rows = $this->db->select("SELECT * FROM stores WHERE is_published = 1 ORDER BY store_name");
        return array_map([$this, "createStore"], $rows);
    }

    public function getPublishedStore($storeId)
    {
        $row = $this->db->selectOne("SELECT * FROM stores WHERE store_id = ? AND is_published = 1", [$storeId]);
        return $row ? $this->createStore($row) : null;
    }

    public function getAllCategories()
    {
        $categories = [];
        foreach ($this->db->select("SELECT * FROM categories ORDER BY category_id") as $row) {
            $categories[] = new Category($row);
        }
        return $categories;
    }

    public function getStoreListings($storeId)
    {
        $rows = $this->db->select("SELECT * FROM listings WHERE store_id = ? AND removed = 0", [$storeId]);
        return array_map([$this, "createListing"], $rows);
    }

    // search by keyword, category and price range (empty values are ignored)
    public function search($keyword, $categoryId, $minPrice, $maxPrice)
    {
        $sql = "SELECT l.* FROM listings l
                JOIN stores s ON l.store_id = s.store_id
                WHERE l.removed = 0 AND s.is_published = 1";
        $values = [];

        if ($keyword != "") {
            $sql .= " AND (l.name LIKE ? OR l.description LIKE ?)";
            $values[] = "%" . $keyword . "%";
            $values[] = "%" . $keyword . "%";
        }
        if ($categoryId != "") {
            $sql .= " AND l.listing_id IN (SELECT listing_id FROM listing_categories WHERE category_id = ?)";
            $values[] = $categoryId;
        }
        if ($minPrice != "") {
            $sql .= " AND l.price >= ?";
            $values[] = $minPrice;
        }
        if ($maxPrice != "") {
            $sql .= " AND l.price <= ?";
            $values[] = $maxPrice;
        }
        return array_map([$this, "createListing"], $this->db->select($sql . " ORDER BY l.name", $values));
    }
}
