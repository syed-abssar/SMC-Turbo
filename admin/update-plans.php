<?php 
    include('partials/header.php');
    include('partials/sidebar.php');
    include('partials/connection.php');
?>

<style>
    .card-body{
        background-color: ;
    }
    .errorphp{
   color: red;
   font-size: small;
   font-weight: 900;
 }
 .form-control {
    border: 1px solid black !important;
}
</style>
<?php 
      if(isset($_SESSION['updateplan'])){
    ?>
          <div class="alert bg-gradient-primary d-inline-flex text-center text-white ms-md-5 alert-warning fade show" role="alert">
               <?=$_SESSION['updateplan']; ?>
        <button type="button" class="ms-3 btn-close btn-dark" data-bs-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span></button> 
         </div>
    <?php
      unset($_SESSION['updateplan']);
      }  
    ?>
<div class="container">
    <div class="row">
        <div class="col-md-12 card border-dark">
            <div class="card-header text-center">
                <h1>Edit Plans</h1>
            </div>
<?php
include('partials/connection.php');

  if (isset($_GET['id'])){
    $idplan = mysqli_real_escape_string($conn , $_GET['id']);
    $selectdata ="SELECT * FROM `plans` WHERE `plans`.`id` = '$idplan'";
    $resultdata = mysqli_query($conn, $selectdata);

    if(mysqli_num_rows($resultdata) > 0){
        
        foreach($resultdata as $item){
            ?>
            <div class="card-body">
                    <form action="partials/code.php" enctype="multipart/form-data"  method="post" id="contactForm" name="contactForm" class="contactForm"
                                        novalidate="novalidate">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="hidden" name="id_update" value="<?=$item['id'];?>">
                                                    <label class="label" for="name">Enter New img</label>
                                                    <input type="file" class="form-control mb-2 ps-2" name="images_updates" id="img"
                                                        placeholder="Upload img">
                                                    <label class="label" for="name">Perivious img</label>
                                                    <input type="hidden" name="old" value="<?=$item['package_img'];?>">
                                                    <img src="../uploads/<?=$item['package_img'];?>" width="65px" height="65px" alt="">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="text">Enter Package Name</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="name" id="name"
                                                        value="<?=$item['package_name'];?>">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="text">Enter Package price</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="price" id="name"
                                                        value="<?=$item['package_price'];?>">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="subject">Enter Weekly Earning</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="pkg_weekly" id="subject"
                                                        value="<?=$item['pkg_weekly'];?>">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="subject">Enter Total Earning</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="pkg_total" id="subject"
                                                        value="<?=$item['pkg_total'];?>">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group d-flex justify-content-center">
                                                    <input name="update_value" type="submit" value="Save Details" class="btn btn-primary mt-5" id="submit-btn-blue">
                                                    <div class="submitting"></div>
                                                </div>
                                            </div>
                                        </div>
                    </form>
            </div>
            <?php
                }
        }
    }else{
        echo "id missing form url";
    }
            ?>
        </div>
    </div>
</div>
<?php include('partials/footer.php'); ?>