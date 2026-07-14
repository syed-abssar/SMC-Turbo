<?php
session_start();
include('profile/connection.php');

$wallet_error = "";

if (isset($_GET['plan_submit'])) {
    $previous_plan_name = $_GET['purchase_name'];
    $plandetails = "SELECT * FROM `plans` WHERE `plans`.`package_name` = '$previous_plan_name'";
    $details_result = mysqli_query($conn, $plandetails);

    if ($fetch_details = mysqli_fetch_assoc($details_result)) {
    } else {
        $fetch_details = null;
    }
} else {
    $fetch_details = null;
}

if (isset($_POST['checkout_plan'])) {
    if (isset($_POST['checkbox'])) {
        if (isset($_SESSION['author-user'])) {
            $user_details = $_SESSION['user_id'];
            $select_user = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`id` = '$user_details'";
            $run_user = mysqli_query($conn, $select_user);

            if ($user_alldata = mysqli_fetch_assoc($run_user)) {
                $wallet_amount = floatval($user_alldata['total_amount']);
                $plane_price = floatval($fetch_details['package_price']);
                $user_id = $user_alldata['id'];

                if ($wallet_amount >= $plane_price) {
                    if (empty($_POST['refer_id'])) {
                        $_SESSION['successfully_purchased'] = "Your plan purchase successfully";
                        $plane_name = $fetch_details['package_name'];
                        $new_amount = $wallet_amount - $plane_price;
                        $add_amount = "UPDATE `sgin_up` SET
                            total_amount = '$new_amount', buy_package_price = '$plane_price', buy_package_name = '$plane_name'
                            WHERE id = '$user_id'";
                        $run_query = mysqli_query($conn, $add_amount);
                        header('Location: dashboard.php');
                        exit;
                    } elseif (!empty($_POST['refer_id'])) {
                        $refer_id = $_POST['refer_id'];
                        $selcet_table = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`refer_id` = '$refer_id'";
                        $table_run = mysqli_query($conn, $selcet_table);

                        if ($table_run && $referperson_data = mysqli_fetch_assoc($table_run)) {
                            $plane_name = $fetch_details['package_name'];
                            $_SESSION['successfully_purchased'] = "Your plan purchase successfully";
                            $new_amount = $wallet_amount - $plane_price;
                            $add_amount = "UPDATE `sgin_up` SET total_amount = '$new_amount', buy_package_price = '$plane_price',
                                buy_package_name = '$plane_name', which_referyou = '$refer_id' WHERE id = '$user_id'";
                            $run_query = mysqli_query($conn, $add_amount);
                            $refer_name = $referperson_data['username'];
                            $refer_reward = $plane_price * 0.08;
                            $direct_ref_amt = $referperson_data['refer_reward'] + $refer_reward;
                            $direct_total = $referperson_data['total_amount'] + $refer_reward;
                            $direct_add = "UPDATE `sgin_up` SET total_amount = '$direct_total', refer_reward = '$direct_ref_amt'
                                WHERE username = '$refer_name'";
                            $direct_query = mysqli_query($conn, $direct_add);

                            $first_refer = $referperson_data['which_referyou'];
                            if (!$direct_query) {
                                $wallet_error = "Something went wrong in direct";
                            }

                                if (!empty($first_refer)) {
                                    $selcet_first = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`refer_id` = '$first_refer'";
                                    $f_run = mysqli_query($conn, $selcet_first);

                                if ($f_run && $first_person_data = mysqli_fetch_assoc($f_run)) {
                                    $first_r_name = $first_person_data['username'];
                                    $first_r_reward = $plane_price * 0.03;
                                    $first_ref_amt = $first_person_data['refer_reward'] + $first_r_reward;
                                    $first_total = $first_person_data['total_amount'] + $first_r_reward;
                                    $first_add = "UPDATE `sgin_up` SET total_amount = '$first_total', refer_reward = '$first_ref_amt'
                                        WHERE username = '$first_r_name'";
                                    $first_query = mysqli_query($conn, $first_add);

                                    $second_refer = $first_person_data['which_referyou'];
                                    if (!$first_query) {
                                        $wallet_error = "Something went wrong in first Refer person data";
                                    }

                                    if (!empty($second_refer)) {
                                        $selcet_second = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`refer_id` = '$second_refer'";
                                        $s_run = mysqli_query($conn, $selcet_second);

                                        if ($s_run && $second_person_data = mysqli_fetch_assoc($s_run)) {
                                            $second_r_name = $second_person_data['username'];
                                            $second_r_reward = $plane_price * 0.02;
                                            $second_ref_amt = $second_person_data['refer_reward'] + $second_r_reward;
                                            $second_total = $second_person_data['total_amount'] + $second_r_reward;
                                            $second_add = "UPDATE `sgin_up` SET total_amount = '$second_total', refer_reward = '$second_ref_amt'
                                                WHERE username = '$second_r_name'";
                                            $second_query = mysqli_query($conn, $second_add);

                                            $third_refer = $second_person_data['which_referyou'];
                                            if (!$second_query) {
                                                $wallet_error = "Something went wrong in second Refer person data";
                                            }

                                            if (!empty($third_refer)) {
                                                $selcet_third = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`refer_id` = '$third_refer'";
                                                $t_run = mysqli_query($conn, $selcet_third);

                                                if ($t_run && $third_person_data = mysqli_fetch_assoc($t_run)) {
                                                    $third_r_name = $third_person_data['username'];
                                                    $third_r_reward = $plane_price * 0.01;
                                                    $third_ref_amt = $third_person_data['refer_reward'] + $third_r_reward;
                                                    $third_total = $third_person_data['total_amount'] + $third_r_reward;
                                                    $third_add = "UPDATE `sgin_up` SET total_amount = '$third_total',
                                                     refer_reward = '$third_ref_amt' WHERE username = '$third_r_name'";
                                                    $third_query = mysqli_query($conn, $third_add);

                                                    $fouth_refer = $third_person_data['which_referyou'];
                                                    if (!$third_query) {
                                                        $wallet_error = "Something went wrong in third Refer person data";
                                                    }

                                                    if (!empty($fouth_refer)) {
                                                        $selcet_fourth = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`refer_id` 
                                                        = '$fouth_refer'";
                                                        $t_run = mysqli_query($conn, $selcet_fourth);

                                                        if ($t_run && $fourth_person_data = mysqli_fetch_assoc($t_run)) {
                                                            $fourth_r_name = $fourth_person_data['username'];
                                                            $fourth_r_reward = $plane_price * 0.01;
                                                            $fourth_ref_amt = $fourth_person_data['refer_reward'] + $fourth_r_reward;
                                                            $fourth_total = $fourth_person_data['total_amount'] + $fourth_r_reward;
                                                            $fourth_add = "UPDATE `sgin_up` SET total_amount = '$fourth_total', refer_reward
                                                             = '$fourth_ref_amt'
                                                                WHERE username = '$fourth_r_name'";
                                                            $fourth_query = mysqli_query($conn, $fourth_add);
                                                            if (!$fourth_query) {
                                                                $wallet_error = "Something went wrong in third Refer person data";
                                                            }                          
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }                              
                            }
                            $_SESSION['plan_done'] = "Plan purchased successfully";
                            header('Location: dashboard.php');
                            exit;
                        }
                    } else {
                        $wallet_error = "Invalid Refer Id";
                    }
                } else {
                    $wallet_error = "You have insufficient Balance in your wallet";
                }
            } else {
                echo "Something Went Wrong";
            }
        } else {
            $_SESSION['message'] = "Please login first to purchase plan";
            header('location:profile/login.php');
            exit();
        }
    } else {
        $wallet_error = "Please select this option";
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
            font-family: 'Roboto', sans-serif!important;
            margin:0;
            padding:0;
            box-sizing: border-box;
            background-image: url("images/backwallet.webp");
        }

        .mainscreen
        {
            max-height: initial;
            min-height: 100vh;
            padding-top: 7%;
            width: 100%;
            display: flex;
            flex-direction: column;
            background-color: #DFDBE5;
            background-image: url("images/backwallet.webp");
            color:#963E7B;
        }

        .card {
            width: 60rem;
            margin: auto;
            background: white;
            align-self: center;
            border-radius: 1.5rem;
            box-shadow: 4px 3px 20px #3535358c;
            display:flex;
            flex-direction: row;    
        }

        .leftside {
            background: #030303;
            width: 25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-top-left-radius: 1.5rem;
            border-bottom-left-radius: 1.5rem;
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

        p{
            display:block;
            font-size: 1.1rem;
            font-weight: 400;
            margin: .8rem 0;
        }
        .error-wallet{
            color: rgba(202, 27, 0, 0.84);
        }
        .inputbox
        {
            color:#030303;
            width: 100%;
            padding: 0.5rem;
            border: none;
            border-bottom: 1.5px solid #ccc;
            margin-bottom: 1rem;
            border-radius: 0.3rem;
            font-family: 'Roboto', sans-serif;
            color: #615a5a;
            font-size: 1.1rem;
            font-weight: 500;
        outline:none;
        }

        .expcvv {
            display:flex;
            justify-content: space-between;
            padding-top: 0.6rem;
        }

        .expcvv_text{
            padding-right: 1rem;
        }
        .expcvv_text2{
            padding:0 1rem;
        }

        .button{
            background: linear-gradient(
        135deg
        , #753370 0%, #298096 100%);
            padding: 15px;
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 400;
            font-size: 1.2rem;
            margin-top: 10px;
            width:100%;
            letter-spacing: .11rem;
            outline:none;
        }

        .button:hover
        {
            transform: scale(1.05) translateY(-3px);
            box-shadow: 3px 3px 6px #38373785;
        }
        @media only screen and (max-width: 1000px) {
            .card{
                flex-direction: column;
                width: auto;
            
            }

            .leftside{
                width: 100%;
                border-top-right-radius: 0;
                border-bottom-left-radius: 0;
            border-top-right-radius:0;
            border-radius:0;
            }

            .rightside{
                width:auto;
                border-bottom-left-radius: 1.5rem;
                padding:0.5rem 3rem 2.3rem 2rem;
            border-radius:0;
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
        .backbutton{
            position: absolute;
            display: flex;
            text-align: start;
            font-size: 200%;
            margin: 2%;
            z-index: 10;
        }
        .backbutton i{
            color: #e9e9e9;
        }
        .backbutton  i:hover{
            color: #753370;
        }
        @media (max-width:750px) {
            .backbutton{
                margin: 3% 10%;
                font-size: 170%;
            }
        }
        @media (max-width:380px) {
            .backbutton{
                margin: 2%;
                font-size: 150%;
            }
        }
</style>

<body>
    <div class="backbutton">
        <a href="plans.php"><i class="fas fa-arrow-left"></i>
            </div></a>
        
    <div class="mainscreen">
    
        <!-- <img src="https://image.freepik.com/free-vector/purple-background-with-neon-frame_52683-34124.jpg"  class="bgimg " alt="">--> 
          <div class="card">
            <div class="leftside">
              <img
                src="uploads/<?=$fetch_details['package_img'];?>"
                class="product"
                alt="Shoes"
              />
            </div>
            <div class="rightside">
              <form action="" method="POST">
                <h1>CheckOut</h1>
                <h2>Payment Information</h2>
                <p>UserName</p>
                    <p class="inputbox pb-1" id="card_number">
                        <?= $fetch_details['package_name'];?></p>
                <p>Amount</p>
                <input type="text" class="inputbox" name="card_number" id="card_number" value="<?=$fetch_details['package_price'];?>"/>
                <p>Refer id</p>
                <input type="text" class="inputbox" name="refer_id" id="card_number">
               <div class="checkbox-card"> 
                    <input class="d-flex mt-2 mb-1" type="checkbox" name="checkbox" id="play-with-wallet">
                    <p class="d-flex">Pay With Wallet</p>
                </div>
                <p class="error-wallet mt-0 mb-3"><?php echo $wallet_error; ?></p>
    <div class="expcvv">
    
                <p></p>
                <button type="submit" name="checkout_plan" class="button">CheckOut</button>
              </form>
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