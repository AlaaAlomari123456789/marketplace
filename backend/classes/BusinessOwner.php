<?php
class BusinessOwner extends User
{
    private $approvalStatus;

    public function __construct($row)
    {
        parent::__construct($row);
        $this->approvalStatus = $row["approval_status"];
    }

    public function getApprovalStatus() { return $this->approvalStatus; }

    public function isApproved()
    {
        return $this->approvalStatus == "APPROVED";
    }

    public function getHomePage()
    {
        return "owner-dashboard.php";
    }
}
