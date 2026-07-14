<?php
session_start();

if(isset($_SESSION['author-confirm'])){

    unset($_SESSION['author-confirm']);
    unset($_SESSION['user_id']);
    unset($_SESSION['author-user']);
    unset($_SESSION['author-email']);

    header('location:../index.php');
    exit();
}else{
    header('Location: ../index.php');
    exit;
}

?>