<?php
// a listing is a product or a service
abstract class Listing
{
    protected $listingId;
    protected $storeId;
    protected $name;
    protected $description;
    protected $price;
    protected $available;
    protected $images;

    public function __construct($row, $images = [])
    {
        $this->listingId = $row["listing_id"];
        $this->storeId = $row["store_id"];
        $this->name = $row["name"];
        $this->description = $row["description"];
        $this->price = $row["price"];
        $this->available = $row["available"];
        $this->images = $images;
    }

    public function getId() { return $this->listingId; }
    public function getStoreId() { return $this->storeId; }
    public function getName() { return $this->name; }
    public function getDescription() { return $this->description; }
    public function getPrice() { return $this->price; }
    public function isAvailable() { return $this->available == 1; }
    public function getImages() { return $this->images; }

    abstract public function getTypeName();
}
