<?php 
    include('partials/header.php');
    include('partials/sidebar.php');
    include('partials/connection.php');
?>
<?php
  $nameErr = $priceErr = $pkgwErr = $pkgtErr = $querryerror = "";
  $name = $img = $pkgprice = $pkgweekly = $pkgtotal = "";

  if($_SERVER["REQUEST_METHOD"] == "POST"){

    //username validation
    if(empty($_POST["name"])){
        $nameErr = "Name is required";
    }else {
        $name = $_POST["name"];
    }
    if(empty($_POST["pkg_weekly"])){
        $pkgwErr = "weekly earning is required";
    }else{
        $pkgweekly = $_POST["pkg_weekly"];

    }
    if(empty($_POST["pkg_total"])){
        $pkgtErr = "total earning is required";
    }else{
        $pkgtotal = $_POST["pkg_total"];

    }
    if(empty($_POST["price"])){
        $priceErr = "package price is required";
    }else{
        $pkgprice = $_POST["price"];

    }
    // Check if there are no errors before inserting into the database
    if (empty($nameErr) && empty($pkgwErr) && empty($pkgtErr) && empty($priceErr)) {
        // Insert into the database
        $images = $_FILES["package_img"]["name"];
        $path = "../uploads/";
        $image_ext = pathinfo($images, PATHINFO_EXTENSION);
        $filename = time().'.'.$image_ext;
        $sqlplan = "INSERT INTO plans (package_img, package_name, package_price, pkg_weekly, pkg_total)
                VALUES ('$filename', '$name', '$pkgprice', '$pkgweekly', '$pkgtotal')";
        $planqueery = mysqli_query($conn, $sqlplan);
        if ($planqueery) {
            move_uploaded_file($_FILES["package_img"]["tmp_name"], $path.'/'.$filename);
            $_SESSION['creatplan'] = "Plans information Added successfully!";
            
        } else {
            $querryerror = "Error: " . $sql . "<br>" . $conn->error;
        }
    }

}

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
      if(isset($_SESSION['creatplan'])){
    ?>
          <div class="alert bg-gradient-primary d-inline-flex text-center text-white ms-md-5 alert-warning fade show" role="alert">
               <?=$_SESSION['creatplan']; ?>
        <button type="button" class="ms-3 btn-close btn-dark" data-bs-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span></button> 
         </div>
    <?php
      unset($_SESSION['creatplan']);
      }  
    ?>
<div class="container">
    <div class="row">
        <div class="col-md-12 card border-dark">
            <div class="card-header text-center">
                <div class="errorphp">  <?php echo $querryerror ?></div>
                <h1>Create Plans</h1>
            </div>

            <div class="card-body">
            <form method="post" enctype="multipart/form-data" id="contactForm" name="contactForm" class="contactForm"
                                        novalidate="novalidate">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="name">Upload img</label>
                                                    <input type="file" class="form-control mb-2 ps-2" name="package_img" id="img"
                                                        placeholder="Upload img">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="text">Enter Package Name</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="name" id="name"
                                                        placeholder="Package name">
                                                        <div class="errorphp">  <?php echo $nameErr ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="text">Enter Package price</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="price" id="name"
                                                        placeholder="Package price">
                                                        <div class="errorphp">  <?php echo $priceErr ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="subject">Enter Weekly Earning</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="pkg_weekly" id="subject"
                                                        placeholder="Weekly Earning">
                                                      <div class="errorphp">  <?php echo $pkgwErr ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="subject">Enter Total Earning</label>
                                                    <input type="text" class="form-control mb-2 ps-2" name="pkg_total" id="subject"
                                                        placeholder="Total Earning">
                                                        <div class="errorphp">  <?php echo $pkgtErr ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group d-flex justify-content-center">
                                                    <input type="submit" value="Submit Details" class="btn btn-primary mt-5" id="submit-btn-blue">
                                                    <div class="submitting"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
            </div>
        </div>
    </div>
</div>
<?php include('partials/footer.php'); ?>