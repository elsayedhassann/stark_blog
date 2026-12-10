<?php
session_start();

$email = filter_var($_POST["email"] ?? '', FILTER_SANITIZE_EMAIL);
$password = $_POST["password"] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($email) && $password !== '') {
    require_once("classes.php");
    // plain password is passed in; verification happens in User::login()
    $user = User::login($email, $password);
    if (!empty($user)) {
        session_regenerate_id(true); // prevent session fixation
        $_SESSION["user"] = serialize($user);
        if ($user->role == "admin") {
            header("location:frontend/admins/home.php");
        } elseif ($user->role == "subscriber") {
            header("location:frontend/subscribers/home.php");
        }
    } else {
        header("location:index.php?msg2=no_user");
    }
} else {
    header("location:index.php?msg2=empty");
}
exit;
