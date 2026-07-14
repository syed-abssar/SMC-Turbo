<?php
session_start();
include('connection.php');
require_once '../../src/mail.php';

if(isset($_POST['delete'])){
    
    $deletdataid = mysqli_real_escape_string($conn , $_POST['iddel']);

    $deletdata ="DELETE FROM sgin_up WHERE `sgin_up`.`id` = '$deletdataid'";

    $resultdelete = mysqli_query($conn, $deletdata);

    if($resultdelete){
            $_SESSION['registermessage'] = "User information deleted successfully!";
            header('location:../register-user.php');
    }else{
          
            $_SESSION['registermessage'] = "something went wrong";
            header('location:../register-user.php');
    }
               
}
if(isset($_POST['delete_plans'])){
        
        $oldimage = $_POST["old_image"];
        $deletdataid = mysqli_real_escape_string($conn , $_POST['iddel']);
    
        $deletdata ="DELETE FROM plans WHERE `plans`.`id` = '$deletdataid'";
    
        $resultdelete = mysqli_query($conn, $deletdata);

        if($resultdelete){
                if(file_exists("../../uploads/$oldimage")){
                        unlink("../../uploads/$oldimage");
                }
                $_SESSION['plansmessage'] = "Plans information deleted successfully!";
                header('location:../plan-holder.php');
        }else{
              
                $_SESSION['plansmessage'] = "something went wrong";
                header('location:../plan-holder.php');
        }
                   
}
if(isset($_POST['update_value'])){

        $id = $_POST["id_update"];
        $oldimage = $_POST["old"];
        $name = $_POST["name"];
        $pkgweekly = $_POST["pkg_weekly"];
        $pkgtotal = $_POST["pkg_total"];
        $pkgprice = $_POST["price"];
        $images = $_FILES["images_updates"]["name"];
        $path = "../../uploads/";
        $image_ext = pathinfo($images, PATHINFO_EXTENSION);
        $filename = time().'.'.$image_ext;

     if($images != ''){
        $update_img = $filename;
       } else{
        $update_img = $oldimage;
       }

        $sqlplan = "UPDATE plans 
        SET package_img='$update_img', 
            package_name='$name', 
            package_price='$pkgprice',
            pkg_weekly='$pkgweekly', 
            pkg_total='$pkgtotal' 
        WHERE id='$id'";

        $planqueery = mysqli_query($conn, $sqlplan);
        if ($planqueery) {
                if($_FILES["images_updates"]["name"] != ''){
                move_uploaded_file($_FILES["images_updates"]["tmp_name"], $path.'/'.$filename);
                if(file_exists("../../uploads/$oldimage")){
                        unlink("../../uploads/$oldimage");
                }
                $_SESSION['creatplan'] = "Plans information updated successfully!";
                header('location:../plan-holder.php');
          }   
        } else {
                $_SESSION['creatplan'] = "Queery error!";
                header('location:../plan-holder.php');
        }
        $_SESSION['creatplan'] = "Plans information updated successfully!";
        header('location:../plan-holder.php');
}
if(isset($_POST['decline_request'])){
        $decline_img = $_POST['decline_img'];
        $decline_id = $_POST['dec_id'];
        $select_userdata = "SELECT * FROM trasaction_details WHERE `trasaction_details`.`id` = '$decline_id'";
        $select_result = mysqli_query($conn, $select_userdata);
        if(mysqli_num_rows($select_result) > 0){
            $userdata = mysqli_fetch_assoc($select_result);
            $email = $userdata['email'];
            $amount_tran = $userdata['deposit_price'];
            $deletrow = "DELETE FROM trasaction_details WHERE `trasaction_details`.`id` = '$decline_id'";
            $run_decline_request = mysqli_query($conn, $deletrow);
            if($run_decline_request){
                if(file_exists("../../uploads/$decline_img")){
                    unlink("../../uploads/$decline_img");
                }
                sendMail($email, 'Deposit Request Declined', buildEmailBody('Your deposit request has been declined', "$ $amount_tran Deposit request decline", 'You provided invalid deposit credentials. For more information, contact our team at smcturbocom@gmail.com'));
                $_SESSION['transaction_requests'] = "Decliend deposit request successfully";
                header('location:../deposit-request.php');
            } else {
                $_SESSION['transaction_requests'] = "Something went wrong";
                header('location:../deposit-request.php');
            }
        }else{
                echo "dec_id worng";
        }
}
if(isset($_POST['accept_request'])){
        $accept_username = $_POST['accept_username'];
        $acp_price = $_POST['acp_price'];
        $acp_id = $_POST['acp_id'];
        $acp_img = $_POST['acp_img'];
        $user_deti = "SELECT * FROM `sgin_up` WHERE `username`= '$accept_username'";
        $user_run = mysqli_query($conn, $user_deti);

        if(mysqli_num_rows($user_run) > 0){

               $details =  mysqli_fetch_assoc($user_run);
               if (is_numeric($details['total_amount']) && is_numeric($acp_price)) {

                $new_amount = floatval($details['total_amount']) + $acp_price;

                $new_deposit = floatval($details['deposit_amount']) + $acp_price;

                $proceed = "11";

                $add_amount = "UPDATE `sgin_up` SET
                total_amount = '$new_amount', deposit_amount = '$new_deposit' WHERE username = '$accept_username'";

               $run_query = mysqli_query($conn, $add_amount);
                if($run_query){
                        $update_proced = "UPDATE `trasaction_details` SET `proceed` = '$proceed' WHERE `trasaction_details`.`id` = '$acp_id'";

                        $update_query = mysqli_query($conn, $update_proced);

                        if($update_query){
                                if(file_exists("../../uploads/$acp_img")){
                                        unlink("../../uploads/$acp_img");
                                }else{
                                        
                                        $_SESSION['transaction_requests'] = "something went wrong";
                                        header('location:../deposit-request.php');
                                }
                                $email = $details['email'];
                                sendMail($email, 'Deposit Request Approved', buildEmailBody('Your deposit request has been approved.', "$ $acp_price Deposit Request Approved", "Your deposit request has been approved. Your deposit amount $ $acp_price has been added to your wallet. Your new wallet amount is $ $new_amount."));
                                $_SESSION['transaction_requests'] = "User request Accept succesfully";
                                 header('location:../deposit-request.php');
                        }
                
                }
        }else{
                echo "make it in a function";
        }
        }else{
                
                 $_SESSION['transaction_requests'] = "something went wrong";
                 header('location:../deposit-request.php');
        }
}
if(isset($_POST['withdraw_decline'])){


        $decline_id = $_POST['dec_id'];
        $select_userdata = "SELECT * FROM withdrwa_details WHERE `withdrwa_details`.`id` = '$decline_id'";
        $select_result = mysqli_query($conn, $select_userdata);
        if(mysqli_num_rows($select_result) > 0){
            $userdata = mysqli_fetch_assoc($select_result);
                $deletrow = "DELETE FROM withdrwa_details WHERE `withdrwa_details`.`id` = '$decline_id'";
                $amount_tran = $userdata['withdraw_price'];
                $email = $userdata['email'];
                $run_decline_request = mysqli_query($conn, $deletrow);
                if($run_decline_request){
                        $_SESSION['withdraw_requests'] = "Transaction Declined succesfully!";
                        sendMail($email, 'Withdraw Request Declined', buildEmailBody('Your Withdraw request has been declined', "$ $amount_tran Withdraw request decline", 'You provided invalid Withdraw credentials. For more information, contact our team at smcturbocom@gmail.com'));
                        header('location:../withdraw-request.php');
                
                }
        }
}
if(isset($_POST['withdraw_accept'])){
        $accept_username = $_POST['accept_username'];
        $acp_price = $_POST['acp_price'];
        $acp_id = $_POST['acp_id'];
        $user_deti = "SELECT * FROM `sgin_up` WHERE `username`= '$accept_username'";
        $user_run = mysqli_query($conn, $user_deti);

        if(mysqli_num_rows($user_run) > 0){

               $details =  mysqli_fetch_assoc($user_run);
               if (is_numeric($details['total_amount']) && is_numeric($acp_price)) {

                $new_amount = floatval($details['total_amount']) - $acp_price;

                $new_deposit = floatval($details['withdraw_amount']) + $acp_price;

                $proceed = "11";

                $add_amount = "UPDATE `sgin_up` SET
                total_amount = '$new_amount', withdraw_amount = '$new_deposit' WHERE username = '$accept_username'";

               $run_query = mysqli_query($conn, $add_amount);
                        if($run_query){
                                $update_proced = "UPDATE `withdrwa_details` SET `proceed` = '$proceed' WHERE `withdrwa_details`.`id` = '$acp_id'";

                                $update_query = mysqli_query($conn, $update_proced);

                                if($update_query){
                                        $email = $details['email'];
                                        sendMail($email, 'Withdraw Request Approved', buildEmailBody('Your withdraw request has been approved.', "$ $acp_price Withdraw Request Approved", "Your Withdraw request has been approved. Your deposit amount $ $acp_price has been deduct to your wallet. Your new wallet amount is $ $new_amount."));
                                        $_SESSION['withdraw_requests'] = "User Deposit request Accept succesfully";
                                        header('location:../withdraw-request.php');
                                }else{
                                        $_SESSION['withdraw_requests'] = "update run queery error";
                                        header('location:../withdraw-request.php');
                                }
                
                        }else{
                                $_SESSION['withdraw_requests'] = "run queery error";
                                header('location:../withdraw-request.php');
                        }
        }else{
                $_SESSION['withdraw_requests'] = "make a function error";
                header('location:../withdraw-request.php');
        }
        }else{
                
                 $_SESSION['withdraw_requests'] = "something went wrong";
                 header('location:../withdraw-request.php');
        }
}
?>