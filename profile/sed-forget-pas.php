<?php
session_start();
include 'connection.php';
require_once __DIR__ . '/../src/mail.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $select = mysqli_query($conn, "SELECT * FROM `sgin_up` WHERE (email = '$email')") or die('query failed');
       if(mysqli_num_rows($select) > 0){
         $row = mysqli_fetch_assoc($select);
         $send_email = $row['email'];
            $verfi_code = rand(000000, 999999);
            $subject = 'Verification Code from SMC Turbo';
            $body = buildEmailBody('Your 6 Digit Verification Code Will be', $verfi_code, "You're almost ready to get started. Please enter the six digit code below to verify your email address and enjoy exclusive cleaning services with us!");
            if (sendMail($send_email, $subject, $body)) {
                $update_verf_query = mysqli_query($conn, "UPDATE `sgin_up` SET verification_code = '$verfi_code' WHERE email = '$send_email'") or die('query failed');
                if($update_verf_query){
                    $_SESSION['forgot-email-check'] = $send_email;
                    header('Location: eamilverify.php');
                    exit;
                }else{
                    $_SESSION['forgot-message'] = "query wrong";
                }
            } else {
                $_SESSION['forgot-message'] = "Message cannot be sent";
            }
        }else{
            $_SESSION['forgot-message'] = "Invalid Email";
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
    @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    }
    html,body{
    display: grid;
    height: 100%;
    width: 100%;
    place-items: center;
    background: #f2f2f2;
    /* background: linear-gradient(-135deg, #c850c0, #4158d0); */
    }
    ::selection{
    background: #4158d0;
    color: #fff;
    }
    .wrapper{
    width: 380px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0px 15px 20px rgba(0,0,0,0.1);
    }
    .wrapper .title{
    font-size: 35px;
    font-weight: 600;
    text-align: center;
    line-height: 100px;
    color: #fff;
    user-select: none;
    border-radius: 15px 15px 0 0;
    background: linear-gradient(-135deg, #c850c0, #4158d0);
    }
    .wrapper form{
    padding: 20px 10px 95px 10px;
    }
    .wrapper form .field{
    height: 50px;
    width: 100%;
    margin-top: 20px;
    position: relative;
    }
    .wrapper form .field input{
    height: 100%;
    width: 100%;
    outline: none;
    font-size: 17px;
    padding-left: 20px;
    border: 1px solid lightgrey;
    border-radius: 25px;
    transition: all 0.3s ease;
    }
    .wrapper form .field input:focus,
    form .field input:valid{
    border-color: #4158d0;
    }
    .wrapper form .field label{
    position: absolute;
    top: 50%;
    left: 20px;
    color: #999999;
    font-weight: 400;
    font-size: 17px;
    pointer-events: none;
    transform: translateY(-50%);
    transition: all 0.3s ease;
    }
    form .field input:focus ~ label,
    form .field input:valid ~ label{
    top: 0%;
    font-size: 16px;
    color: #4158d0;
    background: #fff;
    transform: translateY(-50%);
    }
    form .content{
    display: flex;
    width: 100%;
    height: 50px;
    font-size: 16px;
    align-items: center;
    justify-content: space-around;
    }
    form .content .checkbox{
    display: flex;
    align-items: center;
    justify-content: center;
    }
    form .content input{
    width: 15px;
    height: 15px;
    background: red;
    }
    form .content label{
    color: #262626;
    user-select: none;
    padding-left: 5px;
    }
    form .content .pass-link{
    color: "";
    }
    form .field input[type="submit"]{
    color: #fff;
    border: none;
    padding-left: 0;
    margin-top: -10px;
    font-size: 20px;
    font-weight: 500;
    cursor: pointer;
    background: linear-gradient(-135deg, #c850c0, #4158d0);
    transition: all 0.3s ease;
    }
    form .field input[type="submit"]:active{
    transform: scale(0.95);
    }
    form .signup-link{
    color: #262626;
    margin-top: 20px;
    text-align: center;
    }
    form .pass-link a,
    form .signup-link a{
    color: #4158d0;
    text-decoration: none;
    }
    form .pass-link a:hover,
    form .signup-link a:hover{
    text-decoration: underline;
    }
    .alert-color{
     background: linear-gradient(-135deg, #c850c0, #4158d0);
     color: white;
     position: relative;
    }
    .backbutton {
        position: absolute;
        display: flex;
        text-align: start;
        font-size: 200%;
        top: 15px;
        left: 20px;
        z-index: 10;
    }

    .backbutton i:hover {
        color: rgb(52, 96, 226);
    }
    @media (max-width:750px) {
        .wrapper {
            width: 356px;
            margin: 0% 3% 0%;
        }
    }
</style>
<body>
<?php 
   if(isset($_SESSION['forgot-message'])){
     ?>
     <div class="alert alert-color alert-dismissible fade show my-0" role="alert">
     <strong>Hey!</strong> <?=$_SESSION['forgot-message']; ?>.
     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
     </div>
     <?php
     unset($_SESSION['forgot-message']);
  }  
     ?>
     <div class="backbutton">
            <a href="login.php"><i class="fas fa-arrow-left"></i></a>
    </div>
  <div class="wrapper container">
     <div class="title">
        Change Password
     </div>
     <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <div class="field">
           <input type="text" name="email" required>
           <label>Enter Email</label>
        <div class="field">
           <input type="submit" value="Submit">
        </div>
     </form>
  </div>
</body>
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
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</html>