<?php
session_start();
require_once("../../classes.php");

// Only a logged-in admin may delete accounts, and only through POST.
$user = isset($_SESSION["user"]) ? unserialize($_SESSION["user"], ['allowed_classes' => ['Admin', 'Subscriber']]) : null;
if (!($user instanceof Admin) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(403);
    exit("Forbidden");
}

$target = (int) ($_POST["user_id"] ?? 0);
if ($target > 0 && $target !== (int) $user->id) { // an admin cannot delete themselves
    $user->delete_account($target);
}
header("location:home.php?msg=done");
exit;
