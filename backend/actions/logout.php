<?php
require "../init.php";
checkForm();

$userService->logout();
redirect("../../frontend/index.php");
