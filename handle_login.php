<?php
    session_start();
    $email= filter_var( $_REQUEST["email"], FILTER_SANITIZE_EMAIL);
if (!empty($email)&& !empty($_REQUEST["password"])) {
    require_once("classes.php");
   $user=  user::login($email,md5($_REQUEST["password"])); 
   if (!empty($user)) {
    $_SESSION["user"]= serialize($user);
    if ($user->role=="admin") {
        header("location:frontend/admins/home.php");
    }elseif ($user->role=="subscriber") {
        header("location:frontend/subscribers/home.php");
    }
   }else {
    header("location:index.php?msg2=no_user");
   }

}else {
    header("location:index.php?msg2=empty");
}

?>