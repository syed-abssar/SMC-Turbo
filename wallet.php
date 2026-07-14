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
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <title>SMC Turbo</title>
</head>
<style>
  body {
    background-color: rgba(44, 46, 62, 0.965);
  }

  .noresult {
    margin-top: 10%;
  }

  .wallet-container {
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjOvSperRYjHH9-EHlKZJBfwvXy4rJpyerzHQsnp8DuuycYU5_);
    width: 100%;
    height: initial;
    color: #fff;
    font-size: 15px;
    padding: 20px 16px 27px;
  }

  .page-title {
    text-align: left;
  }

  .fa-user {
    float: right;
  }

  .fa-align-left {
    margin-right: 15px;
  }

  .amount-box img {
    width: 90px;
    margin-top: 10%;
  }

  .amount {
    font-size: 40px;
  }

  .amount-box p {
    margin-top: 16px;
    margin-bottom: -12px;
    font-size: 40px;
  }

  .btn-group {
    margin: 20px 0;
  }

  .btn-group .btn {
    margin: 8px;
    border-radius: 34px !important;
    font-size: 25px;
    padding: 7px 12px;
  }

  .my-self a {
    text-decoration: none !important;
  }

  .txn-history {
    text-align: left;
    background: rgba(44, 46, 62, 0.965);
    padding: 10px 30px;
    height: 300px;
    margin: 0% 10%;
    overflow: auto;
  }

  .txn-list {
    background-color: #fff;
    padding: 12px 23px;
    color: #777;
    font-size: 15px;
    margin: 10px 24px;
  }

  .debit-amount {
    color: red;
  }

  .credit-amount {
    color: green;

  }

  .footer-menu {
    margin: 20px -20px 0;
    bottom: 0;
    border-top: 1px solid #ccc;
    padding: 10px 10px 0;
  }

  .footer-menu p {
    font-size: 12px;
  }

  @media (max-width:1400px) {
    .amount-box img {
      width: 90px;
      margin-top: 13%;
    }

    .amount-box p {
      margin-top: 10px;
      margin-bottom: -10px;
      font-size: 33px;
    }

    .btn-group .btn {
      margin: 8px;
      border-radius: 36px !important;
      font-size: 25px;
      padding: 6px 10px;
    }
  }

  @media (max-width:1200px) {
    .amount-box img {
      width: 70px;
      margin-top: 15%;
    }

    .amount-box p {
      margin-top: 10px;
      margin-bottom: -10px;
      font-size: 29px;
    }

    .btn-group .btn {
      margin: 8px;
      border-radius: 30px !important;
      font-size: 20px;
      padding: 6px 9px;
    }
  }

  @media (max-width:700px) {

    .wallet-container {
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjOvSperRYjHH9-EHlKZJBfwvXy4rJpyerzHQsnp8DuuycYU5_);
      width: 100%;
      height: initial;
      color: #fff;
      font-size: 15px;
      padding: 20px 16px 27px;
    }

    .page-title {
      text-align: left;
    }

    .fa-user {
      float: right;
    }

    .fa-align-left {
      margin-right: 15px;
    }

    .amount-box img {
      width: 50px;
      margin-top: 24%;
    }

    .amount {
      font-size: 35px;
    }

    .amount-box p {
      margin-top: 10px;
      margin-bottom: -10px;
      font-size: 23px;
    }

    .btn-group {
      margin: 20px 0;
    }

    .btn-group .btn {
      margin: 8px;
      border-radius: 20px !important;
      font-size: 12px;
      padding: 6px 8px;
    }

    .btn-group .btn a {
      text-decoration: none;
    }

    .txn-history {
      text-align: left;
      background: rgba(44, 46, 62, 0.965);
      padding: 10px 10px;
      height: 275px;
      overflow: auto;
      margin: 0% 1%;
    }

    .txn-list {
      background-color: #fff;
      padding: 12px 10px;
      color: #777;
      font-size: 14px;
      margin: 7px 0;
    }

    .debit-amount {
      color: red;
    }

    .credit-amount {
      color: green;
    }

    .footer-menu {
      margin: 20px -20px 0;
      bottom: 0;
      border-top: 1px solid #ccc;
      padding: 10px 10px 0;
    }

    .footer-menu p {
      font-size: 12px;
    }
  }

  .alert-color {
    background: linear-gradient(-135deg, #c850c0, #4158d0);
    color: white;
    width: max-content;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    margin-top: 5%;
  }
</style>
<body>
<?php
// Include database connection file
include('profile/connection.php');

// Get user ID from session
$user_id = $_SESSION['user_id'];

// Select user data based on user ID
$select_userdata = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`id` = '$user_id'";
$select_result = mysqli_query($conn, $select_userdata);
if(mysqli_num_rows($select_result) > 0){
  $userdata = mysqli_fetch_assoc($select_result);
}
?>
<div id="wallet-main">
  <div class="wallet-container text-center">
    <!-- Display success message if set in session -->
    <?php 
       if(isset($_SESSION['inform-user'])){
         ?>
         <div class="alert alert-color alert-dismissible fade show" role="alert">
         <strong>Hey!</strong> <?=$_SESSION['inform-user']; ?>.
         <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
         </div>
         <?php
         unset($_SESSION['inform-user']);
      }  
         ?>
    <!-- Display total balance -->
    <div class="amount-box text-center">
      <img src="images/default-wallet.png" alt="wallet">
      <p>Total Balance</p>
      <p class="amount fs-sm-5">$<?=$userdata['total_amount']; ?></p>
    </div>

    <!-- Buttons for adding money and withdrawing -->
    <div class="btn-group text-center">
      <button  type="button" class="btn my-self btn-outline-light"><a href="partials/deposit.php">Deposit Money</a></button>
      <button type="button" class="btn my-self btn-outline-light"><a href="partials/withdrawl.php">Withdraw Money</a></button>
    </div>

    <!-- Transaction history -->
    <?php
// Retrieve username from user data
$user_name = $userdata['username'];

// Select withdraw details with proceed value of 11
$withdraw_details_query = "SELECT * FROM `withdrwa_details` WHERE `username` = '$user_name' AND `proceed` = '11' AND `verfy_isset` = '11'";
$withdraw_details_result = mysqli_query($conn, $withdraw_details_query);
$withdraw_details_data = mysqli_fetch_all($withdraw_details_result, MYSQLI_ASSOC);

// Select transaction details with proceed value of 11
$transaction_details_query = "SELECT * FROM `trasaction_details` WHERE `username` = '$user_name' AND `proceed` = '11' AND `verfy_isset` = '11'";
$transaction_details_result = mysqli_query($conn, $transaction_details_query);
$transaction_details_data = mysqli_fetch_all($transaction_details_result, MYSQLI_ASSOC);
?>

<div class="txn-history md-container">
    <p class="fs-5 text-md-center mb-md-4"><b>History</b></p>
    <!-- Display transaction history if available -->
    <?php
    if (!empty($withdraw_details_data) || !empty($transaction_details_data)) {
        foreach ($withdraw_details_data as $withdraw_detail) {
    ?>
            <p class="txn-list">You withdrawa of<span class="debit-amount">-$<?= $withdraw_detail['withdraw_price']; ?></span> on <?= $withdraw_detail['dateandtime']; ?></p>
    <?php
        }
        foreach ($transaction_details_data as $transaction_detail) {
    ?>
            <p class="txn-list">You deposit of<span class="credit-amount">+$
            <?= $transaction_detail['deposit_price']; ?></span> on <?= $transaction_detail['date_and_time']; ?></p>
    <?php
        }
    } else {
    ?>
        <h2 class="noresult text-center"><?php echo "No result Found"; ?></h2>
    <?php
    }
    ?>
</div>

<!-- Deposit and Withdraw request section -->

    <?php
    // Select withdraw request details with proceed value of 0
    $withdraw_request_query = "SELECT * FROM `withdrwa_details` WHERE `username` = '$user_name' AND `proceed` = '0' AND `verfy_isset` = '11'";
    $withdraw_request_result = mysqli_query($conn, $withdraw_request_query);
    $withdraw_request_data = mysqli_fetch_all($withdraw_request_result, MYSQLI_ASSOC);

    // Select transaction request details with proceed value of 0
    $transaction_request_query = "SELECT * FROM `trasaction_details` WHERE `username` = '$user_name' AND `proceed` = '0' AND `verfy_isset` = '11'";
    $transaction_request_result = mysqli_query($conn, $transaction_request_query);
    $transaction_request_data = mysqli_fetch_all($transaction_request_result, MYSQLI_ASSOC);

    // Display deposit and withdraw request details if available
    if (!empty($withdraw_request_data) || !empty($transaction_request_data)) {
        foreach ($withdraw_request_data as $withdraw_request) {
    ?>
    <div class="txn-history md-container mt-5">
    <p class="fs-5 text-md-center mb-md-4 py-4"><b>Transaction Request</b></p>
    <p class="txn-list">Your withdrawa of<span class="debit-amount">-$<?= $withdraw_request['withdraw_price']; ?></span>
    on <?= $withdraw_request['dateandtime']; ?> is currently in processing.
          </p>
    <?php
        }
        foreach ($transaction_request_data as $transaction_request) {
    ?>
    <p class="txn-list">Your deposit of<span class="credit-amount">-$<?= $transaction_request['deposit_price']; ?></span>
    on <?= $transaction_request['date_and_time']; ?> is currently in processing.
          </p>
    <?php
        }
    }
    ?>
</div>



</div>
</div>
<?php include('profile/footer.php');?>
</body>
<script>
        AOS.init();
    </script>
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