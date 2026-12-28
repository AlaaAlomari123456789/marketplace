<?php
// parent class for all users
abstract class User
{
    protected $userId;
    protected $fullName;
    protected $email;
    protected $phoneNumber;
    protected $role;

    public function __construct($row)
    {
        $this->userId = $row["user_id"];
        $this->fullName = $row["full_name"];
        $this->email = $row["email"];
        $this->phoneNumber = $row["phone_number"];
        $this->role = $row["role"];
    }

    public function getId() { return $this->userId; }
    public function getFullName() { return $this->fullName; }
    public function getEmail() { return $this->email; }
    public function getPhoneNumber() { return $this->phoneNumber; }
    public function getRole() { return $this->role; }

    // every user type has its own home page (polymorphism)
    abstract public function getHomePage();
}
