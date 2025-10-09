<?php
session_start();

$errors=[];
if (empty($_REQUEST["name"])) $errors["name"] = "UserName is Required";
if (empty($_REQUEST["email"])) $errors["email"] = "E-Mail is Required";
if (empty($_REQUEST["phone"])) $errors["phone"] = "Phone is Required";
if (empty($_REQUEST["password"])||empty($_REQUEST["cpassword"])) 
{$errors["password"] = "Password is Required";}
elseif ($_REQUEST["password"]!= $_REQUEST["cpassword"]) {
    {$errors["cpassword"] = "Confirmation Password must equal password";}
}

$name=htmlspecialchars(trim($_REQUEST["name"])) ;
$email=filter_var($_REQUEST["email"],FILTER_SANITIZE_EMAIL) ;
$phone= htmlspecialchars($_REQUEST["phone"]);
$password= htmlspecialchars($_REQUEST["password"]) ;
$cpassword= htmlspecialchars($_REQUEST["cpassword"]) ;

if (!empty($email)&& !filter_var($_REQUEST["email"],FILTER_VALIDATE_EMAIL))$errors["email"]="Invalid Email";

if (empty($errors)) {
    require_once('classes.php');
    try {
        $rslt=Subscriber::register($name,$email,md5($password),$phone);
        header("location:index.php");
    } catch (\Throwable $th) {
        header("location:register.php? msg=dublicate");
        //throw $th;
    }


}else {
    $_SESSION["errors"]=$errors; 
    header("location:register.php");
}
?>