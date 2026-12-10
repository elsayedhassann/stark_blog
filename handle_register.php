<?php
session_start();

$errors = [];
$name = trim($_POST["name"] ?? '');
$email = trim($_POST["email"] ?? '');
$phone = trim($_POST["phone"] ?? '');
$password = $_POST["password"] ?? '';
$cpassword = $_POST["cpassword"] ?? '';

if ($name === '') $errors["name"] = "UserName is Required";
if ($email === '') $errors["email"] = "E-Mail is Required";
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Invalid Email";
if ($phone === '') $errors["phone"] = "Phone is Required";
if ($password === '' || $cpassword === '') {
    $errors["password"] = "Password is Required";
} elseif ($password !== $cpassword) {
    $errors["cpassword"] = "Confirmation Password must equal password";
} elseif (strlen($password) < 8) {
    $errors["password"] = "Password must be at least 8 characters";
}

if (empty($errors)) {
    require_once('classes.php');
    try {
        // Subscriber::register() hashes the password with password_hash().
        // Output escaping happens when data is displayed, not before storing.
        Subscriber::register($name, $email, $password, $phone);
        header("location:index.php");
    } catch (\Throwable $th) {
        header("location:register.php?msg=dublicate");
    }
} else {
    $_SESSION["errors"] = $errors;
    header("location:register.php");
}
exit;
