<?php
// this file is included at the top of every page
session_start();

require __DIR__ . "/config.php";
require __DIR__ . "/classes/Database.php";
require __DIR__ . "/classes/User.php";
require __DIR__ . "/classes/Customer.php";
require __DIR__ . "/classes/BusinessOwner.php";
require __DIR__ . "/classes/Admin.php";
require __DIR__ . "/classes/Category.php";
require __DIR__ . "/classes/Store.php";
require __DIR__ . "/classes/Listing.php";
require __DIR__ . "/classes/Product.php";
require __DIR__ . "/classes/Service.php";
require __DIR__ . "/classes/ListingImage.php";
require __DIR__ . "/classes/PasswordReset.php";
require __DIR__ . "/classes/UserService.php";
require __DIR__ . "/classes/CatalogService.php";
require __DIR__ . "/classes/StoreManagementService.php";
require __DIR__ . "/classes/AdminService.php";

$db = new Database($db_host, $db_name, $db_user, $db_pass);
$userService = new UserService($db);
$catalogService = new CatalogService($db);
$storeService = new StoreManagementService($db);
$adminService = new AdminService($db);

$currentUser = null;
if (isset($_SESSION["user_id"])) {
    $currentUser = $userService->getUserById($_SESSION["user_id"]);
}

// token to protect the forms (CSRF)
if (!isset($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(16));
}

// print text safely in HTML
function e($text)
{
    return htmlspecialchars((string) $text);
}

function redirect($page)
{
    header("Location: " . $page);
    exit;
}

function setMessage($text, $type = "danger")
{
    $_SESSION["message"] = $text;
    $_SESSION["message_type"] = $type;
}

function showMessage()
{
    if (isset($_SESSION["message"])) {
        echo '<div class="container mt-3"><div class="alert alert-' . $_SESSION["message_type"] . '">'
            . e($_SESSION["message"]) . '</div></div>';
        unset($_SESSION["message"], $_SESSION["message_type"]);
    }
}

// only this type of user can open the page
function requireRole($role)
{
    global $currentUser;
    if ($currentUser == null) {
        redirect("../frontend/login.php");
    }
    if ($currentUser->getRole() != $role) {
        die("You are not allowed to open this page.");
    }
}

function requireApprovedOwner()
{
    global $currentUser;
    requireRole("BUSINESS_OWNER");
    if (!$currentUser->isApproved()) {
        redirect("../frontend/owner-dashboard.php");
    }
}

// used at the top of every action file
function checkForm()
{
    if ($_SERVER["REQUEST_METHOD"] != "POST" || ($_POST["token"] ?? "") !== $_SESSION["token"]) {
        die("Invalid request.");
    }
}
