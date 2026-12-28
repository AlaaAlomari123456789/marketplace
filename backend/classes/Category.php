<?php
class Category
{
    private $categoryId;
    private $categoryName;

    public function __construct($row)
    {
        $this->categoryId = $row["category_id"];
        $this->categoryName = $row["category_name"];
    }

    public function getId() { return $this->categoryId; }
    public function getName() { return $this->categoryName; }
}
