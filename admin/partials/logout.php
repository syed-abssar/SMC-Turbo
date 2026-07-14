<?php
session_start();

if(isset($_SESSION['admin_logout'])){

    unset($_SESSION['admin_user_id']);
    unset($_SESSION['adminlogin']);
    unset($_SESSION['admin_logout']);
    $_SESSION['message'] = "logout successfully";
    header('Location: ../login.php');
    exit();
}else{
    header('Location: ../login.php');
    exit;
}

?>