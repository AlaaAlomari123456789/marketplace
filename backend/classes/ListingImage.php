<?php
class ListingImage
{
    private $imageId;
    private $imageUrl;

    public function __construct($row)
    {
        $this->imageId = $row["image_id"];
        $this->imageUrl = $row["image_url"];
    }

    public function getId() { return $this->imageId; }
    public function getUrl() { return $this->imageUrl; }
}
