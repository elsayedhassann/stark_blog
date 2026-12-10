<?php
session_start();
require_once("../../classes.php");

$user = isset($_SESSION["user"]) ? unserialize($_SESSION["user"], ['allowed_classes' => ['Admin', 'Subscriber']]) : null;
if (empty($user)) {
    header("location:../../index.php?msg=noAuth");
    exit;
}

$title = trim($_POST["title"] ?? '');
$content = trim($_POST["content"] ?? '');

if ($_SERVER["REQUEST_METHOD"] === "POST" && $title !== '' && $content !== '') {
    $imageName = null;
    if (!empty($_FILES["image"]["name"])) {
        $imageName = save_uploaded_image($_FILES["image"], "../../images/posts");
    }
    $user->store_posts($title, $content, $imageName, $user->id);
    header("location:profile.php?msg=done");
} else {
    header("location:profile.php?msg=required_fields");
}
exit;
