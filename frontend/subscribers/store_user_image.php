<?php
session_start();
require_once('../../classes.php');

$user = isset($_SESSION["user"]) ? unserialize($_SESSION["user"], ['allowed_classes' => ['Admin', 'Subscriber']]) : null;
if (empty($user)) {
    header("location:../../index.php?msg=noAuth");
    exit;
}

$imageName = !empty($_FILES["image"]["name"])
    ? save_uploaded_image($_FILES["image"], "../../images/users")
    : null;

if ($imageName !== null) {
    $user->update_profile_pic($imageName, $user->id);
    $user->image = $imageName;
    $_SESSION["user"] = serialize($user);
    header("location:profile.php?msg=sucupdate");
} else {
    header("location:profile.php?msg=empty");
}
exit;
