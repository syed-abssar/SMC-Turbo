<?php include('profile/navbar.php');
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
        background-color: rgba(44, 46, 62, 0.965);
    }

    .upperportion {
        background-color: rgb(113 136 204);
        display: flex;
    }

    .content button {
        display: flex;
    }

    .botom-content h1 {
        text-align: center;
        color: white;
        font-family: "Times New Roman", Times, serif;
        padding: 9px 0%;
    }

    .botom-content h1 span {
        color: rgb(52, 96, 226);
    }

    .for-myself {
        margin-top: 11%;
    }
    .white-sgin-up a {
    color: white !important;
    }
    #topnav{
        top: 0px !important;
    }
</style>
<?php
// Include database connection file
include('profile/connection.php');

// Get user ID from session
$user_id = $_SESSION['user_id'];

// Select user data based on user ID
$select_userdata = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`id` = '$user_id'";
$select_result = mysqli_query($conn, $select_userdata);
if(mysqli_num_rows($select_result) > 0){
  $data_m = mysqli_fetch_assoc($select_result);
}
$check_plan = $data_m['buy_package_name'];
if(empty($check_plan)){
    header('Location: purchaseplan.php');
    exit;
}
$count_refer_query = "SELECT COUNT(*) AS ref_count FROM `sgin_up` WHERE `which_referyou` = (SELECT `refer_id` FROM `sgin_up` WHERE `id` = '$user_id')";
$count_refer_result = mysqli_query($conn, $count_refer_query);
$count = 0;
if($count_refer_result && $count_row = mysqli_fetch_assoc($count_refer_result)){
    $count = $count_row['ref_count'];
}
?>
<style>
    .upper{
        padding-top: 10%;
    }
    .botom-content {
        background-color: rgba(39, 40, 51, 0.965);
        height: auto;
        width: 100%;
    }
    .botom-content h1 {
        text-align: center;
        color: white;
        font-family: "Times New Roman", Times, serif;
        padding: 9px 0%;
    }
    .botom-content h1 span {
        color: rgb(52, 96, 226);
    }
    .card {
    background-color: #fff;
    border-radius: 10px;
    border: none;
    box-shadow: 20px 20px 20px white;
    position: relative;
    margin-bottom: 30px;
    box-shadow: 0 0.46875rem 2.1875rem rgba(90,97,105,0.1), 0 0.9375rem 1.40625rem rgba(90,97,105,0.1), 0 0.25rem 0.53125rem rgba(90,97,105,0.12), 0 0.125rem 0.1875rem rgba(90,97,105,0.1);
    }
    .l-bg-cherry {
        background: linear-gradient(to right, #493240, #f09) !important;
        color: #fff;
    }

    .l-bg-blue-dark {
        background: linear-gradient(to right, #373b44, #4286f4) !important;
        color: #fff;
    }

    .l-bg-green-dark {
        background: linear-gradient(to right, #0a504a, #38ef7d) !important;
        color: #fff;
    }

    .l-bg-orange-dark {
        background: linear-gradient(to right, #a86008, #ffba56) !important;
        color: #fff;
    }

    .card .card-statistic-3 .card-icon-large .fas, .card .card-statistic-3 .card-icon-large .far, .card .card-statistic-3 .card-icon-large .fab, .card .card-statistic-3 .card-icon-large .fal {
        font-size: 110px;
    }

    .card .card-statistic-3 .card-icon {
        text-align: center;
        line-height: 50px;
        margin-left: 15px;
        color: black !important;
        position: absolute;
        right: -5px;
        top: 20px;
        opacity: 0.1;
        font-size: 460%;
        box-shadow: 7px 2px 10px white;
    }

    .l-bg-cyan {
        background: linear-gradient(135deg, #289cf5, #84c0ec) !important;
        color: #fff;
    }

    .l-bg-green {
        background: linear-gradient(135deg, #23bdb8 0%, #43e794 100%) !important;
        color: #fff;
    }

    .l-bg-orange {
        background: linear-gradient(to right, #f9900e, #ffba56) !important;
        color: #fff;
    }

    .l-bg-cyan {
        background: linear-gradient(135deg, #289cf5, #84c0ec) !important;
        color: #fff;
    }
    .text-right span i{
        color: white;
    }
    @media (max-width:1200px) {
        .upper{
        padding-top: 18%;
    }
        }
        @media (max-width:700px) {
        .card .card-statistic-3 .card-icon {
        font-size: 370%;
        }
        .card{
            margin: 4% 3%;
        }
        .linebreak {
            width: 67%;
        }
        .upper{
        padding-top: 24%;
    }
    }
</style>
<body>
    <div class="botom-content mb-5 upper">
        <h1 class="mb-1">User <span> Dashboard</span></h1>
        <div class="linebreak"></div>
    </div>
    <div class="container my-2">
        <div class="row ">
            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-cherry">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-id-card-clip"></i></div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Your Refer ID</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($data_m['refer_id'])){ 
                                    echo "0"; 
                                }else{
                                    echo $data_m['refer_id'];
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span>  <i class="fa-solid fa-id-card-clip"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-cyan" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-blue-dark">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-money-check-dollar"></i></div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Total Amount</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($data_m['total_amount'])){ 
                                    echo "0"; 
                                }else{
                                    echo $data_m['total_amount'];
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span><i class="fa-solid fa-money-check-dollar"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-green" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-green-dark">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-credit-card"></i></div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Deposit Amount</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($data_m['deposit_amount'])){ 
                                    echo "0"; 
                                }else{
                                    echo $data_m['deposit_amount'];
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span><i class="fa-solid fa-credit-card"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-orange" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-orange-dark">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-money-bill-transfer"></i></div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Withdraw Amount</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($data_m['withdraw_amount'])){ 
                                    echo "0"; 
                                }else{
                                    echo $data_m['withdraw_amount'];
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span><i class="fa-solid fa-money-bill-transfer"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-cyan" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
// Assuming $user_id is the unique identifier for the user
$last_run_sql = "SELECT last_login FROM sgin_up WHERE id = '$user_id'";
$last_run_result = mysqli_query($conn, $last_run_sql);

if ($last_run_result) {
    $last_run_row = mysqli_fetch_assoc($last_run_result);
    $last_run_date = strtotime($last_run_row['last_login']);
    $current_date = strtotime(date("Y-m-d"));

    if ($last_run_date < $current_date) {
        $plan_price = $data_m['buy_package_price'];
        $percentage = 0.53 / 100;
        $daily_re = $plan_price * $percentage;
        $daily_get = $data_m['daily_reward'];
        $daily_am = $daily_get + $daily_re;
        $totalamt = $data_m['total_amount'];
        $new_amt = $totalamt + $daily_re;

        // Update daily reward and total amount in database
        $update_sql = "UPDATE sgin_up SET daily_reward = '$daily_am', total_amount = '$new_amt', last_login = NOW() WHERE id = '$user_id'";
        $run_query = mysqli_query($conn, $update_sql);
    }
} else {
    // Error fetching last run datetime
    echo "Error fetching last run datetime: " . mysqli_error($conn);
}
?>

            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-cherry">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-users"></i></div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Refer Person</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($count)){ 
                                    echo "0"; 
                                }else{
                                    echo $count;
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span> <i class="fa-solid fa-users"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-cyan" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-blue-dark">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-gift"></i> </div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Refer Reward</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($data_m['refer_reward'])){ 
                                    echo "0"; 
                                }else{
                                    echo $data_m['refer_reward'];
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span><i class="fa-solid fa-gift"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-green" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-green-dark">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-paper-plane"></i></div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Plan Name</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($data_m['buy_package_name'])){ 
                                    echo "0"; 
                                }else{
                                    echo $data_m['buy_package_name'];
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span><?= $data_m['buy_package_price'];?><i class="fa-solid fa-paper-plane"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-orange" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-11">
                <div class="card l-bg-orange-dark">
                    <div class="card-statistic-3 p-4">
                        <div class="card-icon card-icon-large"><i class="fa-solid fa-calendar-days"></i></div>
                        <div class="mb-4">
                            <h5 class="card-title mb-0">Daily Revenue</h5>
                        </div>
                        <div class="row align-items-center mb-2 d-flex">
                            <div class="col-8">
                                <h2 class="d-flex align-items-center mb-0">
                                <?php if(empty($data_m['daily_reward'])){ 
                                    echo "0"; 
                                }else{
                                    echo $data_m['daily_reward'];
                                }?>
                                </h2>
                            </div>
                            <div class="col-4 text-right">
                                <span><?php$plan_price = $data_m['buy_package_price'];$pertage = 0.53 / 100;
                                $daily_re = $plan_price * $pertage;  echo $daily_re;?><i class="fa-solid fa-calendar-days"></i></span>
                            </div>
                        </div>
                        <div class="progress mt-1 " data-height="8" style="height: 8px;">
                            <div class="progress-bar l-bg-cyan" role="progressbar" data-width="25%" aria-valuenow="25"
                                aria-valuemin="0" aria-valuemax="100" style="width: 25%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('profile/footer.php'); ?>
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