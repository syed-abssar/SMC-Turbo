<?php
session_start();
include('connection.php');
require_once __DIR__ . '/../src/mail.php';
    $email = $_SESSION['email_verf'];
if(isset($_SESSION['email_verf'])){
        
        if(isset($_POST['check_verfy'])){
            $first = $_POST['first'];
            $second = $_POST['second'];
            $third = $_POST['third'];
            $fourth = $_POST['fourth'];
            $fifth = $_POST['fifth'];
            $sixth = $_POST['sixth'];
            $verfy_user = $first.$second.$third.$fourth.$fifth.$sixth;
            $select_user_data = "SELECT * FROM sgin_up WHERE email = '$email'";
            $select_query_run = mysqli_query($conn , $select_user_data);
            if(mysqli_num_rows($select_query_run) > 0){
                $data = mysqli_fetch_assoc($select_query_run);
                $verfy_code = $data['verification_code'];
                if($verfy_code == $verfy_user){
                    $update_query = mysqli_query($conn, "UPDATE `sgin_up` SET verfy_isset = '11' WHERE email = '$email'") or die('query failed');
                    if($update_query){
                        $_SESSION['message'] = "Information Added Successfully!";
                        header('location:login.php');
                        exit;
                    }
                }else{$_SESSION['verfy_message'] = "Enter Invalid Verification Code";
                header('Location: verification-check.php');
                exit;}
            }
        }
}
if(isset($_POST['delet_information'])){
    $email = $_SESSION['email_verf'];
        $delet_data = "DELETE FROM `sgin_up` WHERE `sgin_up`.`email` = '$email'";
        $run_delet = mysqli_query($conn, $delet_data);
        if($run_delet){
            header('location:sgin-up.php');
            exit;
        }
}
if(isset($_POST['again_ver'])){
        $email = $_SESSION['email_verf'];
        $verfi_code = rand(000000, 999999);
        $subject = 'Verification Code from SMC Turbo';
        $body = buildEmailBody('Your 6 Digit Verification Code Will be', $verfi_code, "You're almost ready to get started. Please enter the six digit code below to verify your email address and enjoy exclusive cleaning services with us!");
        if (sendMail($email, $subject, $body)) {
            $update_verf_query = mysqli_query($conn, "UPDATE `sgin_up` SET verification_code = '$verfi_code' WHERE email = '$email'") or die('query failed');
            if($update_verf_query){
                $_SESSION['verfy_message'] = "Resend the six digit code on your gmail";
                header('Location: verification-check.php');
                exit;
            }else{
                $_SESSION['verfy_message'] = "query wrong";
                header('Location: verification-check.php');
                exit;
            }
        } else {
            $_SESSION['verfy_message'] = "Message could not be sent";
            header('Location: verification-check.php');
            exit;
        }
}

?>