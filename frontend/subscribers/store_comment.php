<?php
session_start();
require_once("../../classes.php");

$user = isset($_SESSION["user"]) ? unserialize($_SESSION["user"], ['allowed_classes' => ['Admin', 'Subscriber']]) : null;
if (empty($user)) {
    header("location:../../index.php?msg=noAuth");
    exit;
}

// Go back to the page the comment came from, but only to a known page of this app
// (never redirect to an arbitrary client-supplied Referer URL).
$back = basename((string) parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH));
if (!in_array($back, ['home.php', 'profile.php'], true)) {
    $back = 'home.php';
}
$comment = trim($_POST["comment"] ?? '');
if ($comment !== '') {
    $user->store_comment($comment, (int) ($_POST["post_id"] ?? 0), $user->id);
    header("location:" . $back . "?msg=addedcomm");
} else {
    header("location:" . $back . "?msg=emptycomm");
}
exit;
