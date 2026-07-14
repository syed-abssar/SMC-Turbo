<?php
session_start();
include('connection.php');
require_once __DIR__ . '/../src/mail.php';

$user_id = $_SESSION['user_id'];
$select_userdata = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`id` = '$user_id'";
$select_result = mysqli_query($conn, $select_userdata);
if(mysqli_num_rows($select_result) > 0){
  $userdata = mysqli_fetch_assoc($select_result);
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['deposit_amount'])){
        $username = $userdata['username'];
        $email = $userdata['email'];
        $deposit_amount = $_POST['amount']; 
        $images = $_FILES["deposit_img"]["name"];
        $path = "../uploads/";
        $image_ext = pathinfo($images, PATHINFO_EXTENSION);
        $filename = time().'.'.$image_ext;
        if($deposit_amount >= 30){
                $verfi_code = rand(000000, 999999);
                $unique_id = strtoupper(bin2hex(random_bytes(3)));
                $inset_amount = "INSERT INTO `trasaction_details` (`unique_id`, `username`, `email`, `deposit_price`, `transaction_image`, `check_verification`)
                VALUES ('$unique_id', '$username', '$email', '$deposit_amount', '$filename', '$verfi_code')";
                $run_deposit_query = mysqli_query($conn, $inset_amount);
                if($run_deposit_query){
                    move_uploaded_file($_FILES["deposit_img"]["tmp_name"], $path.'/'.$filename);
                $subject = 'Verification Code from SMC Turbo';
                $body = buildEmailBody('Your 6 Digit Verification Code Will be', $verfi_code, "You're almost ready to get started. Please enter the six digit code below to verify your email address and enjoy exclusive cleaning services with us!");
                if (sendMail($email, $subject, $body)) {
                    $_SESSION['unique_deposit'] = $unique_id;
                    header('location:deposit-verf.php');
                } else {
                    $_SESSION['deposite_error'] = "Message cannot be sent";
                }
                }else{
                    $_SESSION['deposite_error'] = "Something went wrong";
                }
            }else{
            $_SESSION['deposite_error'] = "deposit amount must be exceeds $30.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>SMC Turbo</title>
</head>
<style>
    body {
        font-family: 'Roboto', sans-serif !important;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        background-image: url("../images/backwallet.webp");
    }

    .mainscreen {
        max-height: initial;
        min-height: 100vh;
        padding-top: 7%;
        width: 100%;
        display: flex;
        flex-direction: column;
        background-color: #DFDBE5;
        background-image: url("../images/backwallet.webp");
        color: #9b2d7a;
    }

    .card {
        width: 60rem;
        margin: auto;
        background: white;
        align-self: center;
        border-radius: 1.5rem;
        box-shadow: 4px 3px 20px #3535358c;
        display: flex;
        flex-direction: row;
    }

    .leftside {
        background: #030303;
        width: 25rem;
        border-top-left-radius: 1.5rem;
        border-bottom-left-radius: 1.5rem;
    }

    .leftside h1 {
        display: flex;
        justify-content: center;
        margin-top: 32% !important;
    }

    .product {
        object-fit: cover;
        width: 20em;
        height: 20em;
        border-radius: 100%;
    }

    .rightside {
        background-color: #ffffff;
        width: 35rem;
        border-bottom-right-radius: 1.5rem;
        border-top-right-radius: 1.5rem;
        padding: 1rem 2rem 3rem 3rem;
    }

    p {
        display: block;
        font-size: 1.1rem;
        font-weight: 400;
        margin: .8rem 0;
    }

    .error-wallet {
        color: rgba(202, 27, 0, 0.84);
    }

    .inputbox {
        color: #030303;
        width: 100%;
        border: none;
        border-bottom: 1.5px solid #ccc;
        margin-bottom: 0.7rem;
        border-radius: 0.3rem;
        font-family: 'Roboto', sans-serif;
        color: #615a5a;
        font-size: 1.1rem;
        font-weight: 500;
        outline: none;
    }

    .expcvv {
        display: flex;
        justify-content: space-between;
        padding-top: 0.6rem;
    }

    .expcvv_text {
        padding-right: 1rem;
    }

    .expcvv_text2 {
        padding: 0 1rem;
    }

    .button {
        background: linear-gradient(135deg, #753370 0%, #298096 100%);
        padding: 15px;
        border: none;
        border-radius: 50px;
        color: white;
        font-weight: 400;
        font-size: 1.2rem;
        margin-top: 10px;
        width: 100%;
        letter-spacing: .11rem;
        outline: none;
    }

    .button:hover {
        transform: scale(1.05) translateY(-3px);
        box-shadow: 3px 3px 6px #38373785;
    }

    #file-upload-number {
        background-color: #753370;
    }

    .copy-button {
        display: flex;
        position: absolute;
        margin: 0% 0% 3% 42%;
        background: linear-gradient(135deg, #753370 0%, #298096 100%);
        border: none;
        border-radius: 50px;
        color: white;
        font-weight: 100;
        padding: .2rem 1%;
        letter-spacing: .11rem;
        outline: none;
        text-decoration: none;
    }

    .copy-button:hover {
        transform: scale(1.05) translateY(-3px);
        box-shadow: 3px 3px 6px #38373785;
    }

    @media only screen and (max-width: 1000px) {
        .card {
            flex-direction: column;
            width: auto;

        }

        .leftside {
            width: 100%;
            border-top-right-radius: 0;
            border-bottom-left-radius: 0;
            border-top-right-radius: 0;
            border-radius: 0;
        }

        .rightside {
            width: auto;
            border-bottom-left-radius: 1.5rem;
            padding: 0.5rem 3rem 2.3rem 2rem;
            border-radius: 0;
        }

        .copy-button {
            display: flex;
            padding: .4rem 1%;
            margin: 0% 0% 0% 65%;
        }

        .leftside h1 {
            display: flex;
            justify-content: center;
            margin-top: 5% !important;
        }
    }

    .checkbox-card {
        display: flex;
        align-items: center;
    }

    .checkbox-card p {
        margin-right: 10px;
    }

    .checkbox-card input[type="checkbox"] {
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #ccc;
        margin-right: 10px;
    }

    .checkbox-card input[type="checkbox"]:checked {
        background-color: #753370;
        border-color: #753370;
    }

    .backbutton {
        position: absolute;
        display: flex;
        text-align: start;
        font-size: 200%;
        margin: 2%;
        z-index: 10;
    }

    .backbutton i {
        color: #e9e9e9;
    }

    .backbutton i:hover {
        color: #753370;
    }

    @media (max-width:750px) {
        .backbutton {
            margin: 3% 10%;
            font-size: 170%;
        }

        .copy-button {
            display: flex;
            padding: .2rem 1%;
            margin: 0% 0% 0% 65%;
        }
    }

    @media (max-width:380px) {
        .backbutton {
            margin: 2%;
            font-size: 150%;
        }
    }

    .alert-color {
        background: rgba(39, 40, 51, 0.965);
        width: 60rem;
        margin: auto;
        align-self: center;
        border-radius: 1.5rem;
        box-shadow: 1px 3px 20px #b5bad3;
        display: flex;
        flex-direction: row;
        color: #ac2985;
    }
</style>

<body>
    <div class="backbutton">
        <a href="../wallet.php"><i class="fas fa-arrow-left"></i>
    </div></a>


    <div class="mainscreen">
        <?php
                if(isset($_SESSION['deposite_error'])){
            ?>
        <div class="alert alert-color alert-dismissible fade show mt-3" role="alert">
            <strong>Hey!</strong>
            <?=$_SESSION['deposite_error']; ?>.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php
            unset($_SESSION['deposite_error']);
        }  
            ?>
        <!-- <img src="https://image.freepik.com/free-vector/purple-background-with-neon-frame_52683-34124.jpg"  class="bgimg " alt="">-->
        <div class="card">
            <div class="leftside">
                <h1 class="my-md-5 my-3">Deposit Money</h1>
                <p class="mx-3 pb-3">You can complete a deposit transaction using the provided address.
                    We accept deposits exclusively in <b>Ustd trc 20 wallet.</b>
                    For your deposit to be processed, please ensure it exceeds <b> $30. Additionally</b>,
                    include a clear image of your transaction.</p>
            </div>
            <div class="rightside">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                    <p>UserName</p>
                    <p class="inputbox pb-1" id="card_number">
                        <?=$userdata['username'] ?>
                    <p>Enter Deposit Amount</p>
                    <input type="number" name="amount" class="inputbox" placeholder="enter amount" required>
                    <p>Account Adress</p>
                    <div class="input-group-myself">
                        <input type="button" class="copy-button text-white" value="Copy"
                            onclick="copyText('account_address')" id="copied">
                        <p class="inputbox pb-1" id="account_address">TT3yeXQS7c2csSmmm8zjULnippe2v1ifVz</p>
                    </div>
                    <p>Transaction ScreenShot</p>
                    <input type="file" name="deposit_img" class="inputbox image-inputbox" id="card_number"
                        required>
                    <p class="error-wallet mt-0 mb-3"></p>
                    <div class="expcvv">

                        <p></p>
                        <button type="submit" name="deposit_amount" class="button">Deposit</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function copyText(elementId) {
            var copyText = document.getElementById(elementId);
            var textArea = document.createElement("textarea");
            textArea.value = copyText.textContent;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand("copy");
            document.body.removeChild(textArea);
            document.getElementById("copied").value = "Copied";
            setTimeout(function () {
                document.getElementById("copied").value = "Copy";
            }, 1000);
        }
    </script>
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