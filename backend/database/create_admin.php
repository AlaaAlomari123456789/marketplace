<?php
// run from the terminal: php backend/database/create_admin.php admin@example.com "Admin#12345"
if (php_sapi_name() != "cli") {
    die("Not allowed");
}
require __DIR__ . "/../init.php";

if (count($argv) < 3) {
    die("Write the email and the password.\n");
}
$userService->createAdmin($argv[1], $argv[2]);
echo "Admin created.\n";
