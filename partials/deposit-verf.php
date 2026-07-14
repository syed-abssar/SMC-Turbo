
<?php
session_start();
include('connection.php');
require_once __DIR__ . '/../src/mail.php';             
$user_id = $_SESSION['unique_deposit'];
$select_userdata = "SELECT * FROM `trasaction_details` WHERE `trasaction_details`.`unique_id` = '$user_id'";
$select_result = mysqli_query($conn, $select_userdata);
if(mysqli_num_rows($select_result) > 0){
  $userdata = mysqli_fetch_assoc($select_result);
}
$email = $userdata['email'];

if($_SERVER["REQUEST_METHOD"] == "POST"){   
    if(isset($_POST['check_verfy'])){
        $first = $_POST['first'];
        $second = $_POST['second'];
        $third = $_POST['third'];
        $fourth = $_POST['fourth'];
        $fifth = $_POST['fifth'];
        $sixth = $_POST['sixth'];
        $verfy_user = $first.$second.$third.$fourth.$fifth.$sixth;
        $select_user_data = "SELECT * FROM trasaction_details WHERE unique_id = '$user_id'";
        $select_query_run = mysqli_query($conn , $select_user_data);
        if(mysqli_num_rows($select_query_run) > 0){
            $data = mysqli_fetch_assoc($select_query_run);
            $verfy_code = $data['check_verification'];
            if($verfy_code == $verfy_user){
                $update_query = mysqli_query($conn, "UPDATE `trasaction_details` SET verfy_isset = '11' WHERE unique_id = '$user_id'") or die('query failed');
                if($update_query){
                    $_SESSION['inform-user'] = "Deposit request have been sent!";
                    header('location:../wallet.php');
                    exit;
                }
            }else{$_SESSION['verfy_message'] = "Enter Invalid Verification Code";}
        }
    }
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['delet_information'])){
        $email = $_SESSION['email_verf'];
            $delet_data = "DELETE FROM `trasaction_details` WHERE `trasaction_details`.`unique_id` = '$user_id'";
            $run_delet = mysqli_query($conn, $delet_data);
            if($run_delet){
                $decline_img = $userdata['transaction_image'];
                if(file_exists("../uploads/$decline_img")){
                    unlink("../uploads/$decline_img");
                    header('location:deposit.php');
                    exit;
                }else{
                    $_SESSION['deposite_error'] = "something went wrong";
                    header('location:deposit.php');
                    exit;
                }
            }
    }
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['again_ver'])){
            $email = $userdata['email'];
            $verfi_code = rand(000000, 999999);
            $subject = 'Verification Code from SMC Turbo';
            $body = buildEmailBody('Your 6 Digit Verification Code Will be', $verfi_code, "You're almost ready to get started. Please enter the six digit code below to verify your email address and enjoy exclusive cleaning services with us!");
            if (sendMail($email, $subject, $body)) {
                    $update_verf_query = mysqli_query($conn, "UPDATE `trasaction_details` SET check_verification = '$verfi_code' WHERE unique_id = '$user_id'") or die('query failed');
                    if($update_verf_query){
                        $_SESSION['verfy_message'] = "Resend the six digit code on your gmail";
                    }else{
                        $_SESSION['verfy_message'] = "query wrong";
                    }
            } else {
                $_SESSION['verfy_message'] = "Message could not be sent";
            }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>SMC Turbo</title>
</head>
<style>
    body {
        background-color: rgba(44, 46, 62, 0.965);
    }

    .height-100 {
        height: 100vh;
    }

    .card {
        width: 400px;
        border: none;
        height: 300px;
        box-shadow: 4px 5px 10px 0px #d2dae3;
        z-index: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .card h6 {
        color: rgb(52, 96, 226);
        font-size: 20px;
    }

    .inputs input {
        width: 40px;
        height: 40px;
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        margin: 0;
    }
    .card-2 div button{
    cursor: pointer;
    border: none;
    background: white;
    color: blue;
   }

    .card-2 {
        background-color: #fff;
        padding: 10px;
        width: 350px;
        height: 100px;
        bottom: -50px;
        left: 20px;
        position: absolute;
        border-radius: 5px;
    }

    .card-2 .content {
        margin-top: 50px;
    }

    .card-2 .content a {
        color: rgb(52, 96, 226);
    }

    .form-control:focus {
        box-shadow: none;
        border: 2px solid rgb(52, 96, 226);
    }

    .validate {
        border-radius: 20px;
        height: 40px;
        background-color: rgb(52, 96, 226);
        border: 1px solid rgb(52, 96, 226);
        width: 140px;
    }
    @media (max-width:750px) {
        .card {
        width: 300px;
        margin: 0% 4%;
        height: 450px;
        box-shadow: 4px 5px 10px 0px #d2dae3;
    }
    .card-2{
        width: 280px;
    }
    }
    .backbutton {
        position: absolute;
        display: flex;
        text-align: start;
        font-size: 200%;
        margin: 2%;
        z-index: 10;
    }

    .backbutton i:hover {
        color: rgb(52, 96, 226);
    }
    .alert-color {
        position: absolute;
        background: linear-gradient(-135deg, #c850c0, #4158d0);
        width: 60rem;
        left: 50%;
    transform: translateX(-50%);
        align-self: center;
        border-radius: 1.5rem;
        box-shadow: 1px 3px 20px #b5bad3;
        display: flex;
        flex-direction: row;
        color: white;
    }
</style>

<body>
<div class="backbutton">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <input type="hidden" name="email" value="<?= $email ?>">
            <button type="submit" name="delet_information"><i class="fas fa-arrow-left"></i></button>
        </form>
    </div>
    <?php
    if(isset($_SESSION['verfy_message'])){
         ?>
         <div class="alert alert-color alert-dismissible fade show my-5" role="alert">
         <strong>Hey!</strong> <?=$_SESSION['verfy_message']; ?>.
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
         </div>
         <?php
         unset($_SESSION['verfy_message']);
      }  
         ?>
    <div class="container height-100 d-flex justify-content-center align-items-center">
        <div class="position-relative">
            <div class="card p-2 text-center">
                <h6>Please enter the Six Digit Code <br> to verify your account</h6>
                <div> <span>A code has been sent to Gmail <?php echo $email;?></span> </div>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
                    <div id="otp" class="inputs d-flex flex-row justify-content-center mt-2"> <input
                            class="my-2 mx-md-2  text-center form-control rounded" name="first" type="text" id="first" maxlength="1" /> <input
                            class="my-2 mx-md-2  text-center form-control rounded" name="second" type="text" id="second" maxlength="1" /> <input
                            class="my-2 mx-md-2  text-center form-control rounded" name="third" type="text" id="third" maxlength="1" /> <input
                            class="my-2 mx-md-2  text-center form-control rounded" name="fourth" type="text" id="fourth" maxlength="1" /> <input
                            class="my-2 mx-md-2  text-center form-control rounded" name="fifth" type="text" id="fifth" maxlength="1" /> <input
                            class="my-2 mx-md-2  text-center form-control rounded" name="sixth" type="text" id="sixth" maxlength="1" /> </div>
                    <div class="mt-4"> <button class="btn btn-danger px-4 validate" type="submit" name="check_verfy">Validate</button> </div>
                </form>     
            </div>

            <div class="card-2">
                
                    <div class="content d-flex justify-content-center align-items-center"> <span>Didn't get the code</span>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
                        <input type="hidden" name="email" value="<?=$email?>">
                        <button type="submit" name="again_ver" class="text-decoration-none ms-3">Resend</button>
                    </form>
                    </div>
                
            </div>
        </div>
    </div>
</body>
<script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"
        integrity="sha512-16esztaSRplJROstbIIdwX3N97V1+pZvV33ABoG1H2OyTttBxEGkTsoIVsiP1iaTtM8b3+hu2kB6pQ4Clr5yug=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"
        integrity="sha512-Ic9xkERjyZ1xgJ5svx3y0u3xrvfT/uPkV99LBwe68xjy/mGtO+4eURHZBW2xW4SZbFrF1Tf090XqB+EVgXnVjw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</html>