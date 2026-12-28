<?php
class Store
{
    private $storeId;
    private $ownerId;
    private $storeName;
    private $description;
    private $contactInformation;
    private $isPublished;
    private $categoryNames;

    public function __construct($row, $categoryNames = "")
    {
        $this->storeId = $row["store_id"];
        $this->ownerId = $row["owner_id"];
        $this->storeName = $row["store_name"];
        $this->description = $row["description"];
        $this->contactInformation = $row["contact_information"];
        $this->isPublished = $row["is_published"];
        $this->categoryNames = $categoryNames;
    }

    public function getId() { return $this->storeId; }
    public function getOwnerId() { return $this->ownerId; }
    public function getName() { return $this->storeName; }
    public function getDescription() { return $this->description; }
    public function getContactInformation() { return $this->contactInformation; }
    public function isPublished() { return $this->isPublished == 1; }
    public function getCategoryNames() { return $this->categoryNames; }
}
