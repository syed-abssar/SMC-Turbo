<?php 
    include('partials/header.php');
    include('partials/sidebar.php');

?>
<style>
    .bg-color-tablebody{
    background-color: rgb(157, 155, 155);
    color: black;
}
</style>

<div class="text-black text-center fs-lg-medium">
    <h1>Plans Details</h1>
</div>
<?php 
      if(isset($_SESSION['plansmessage'])){
    ?>
          <div class="alert bg-gradient-primary d-inline-flex text-center text-white ms-md-5 alert-warning fade show" role="alert">
               <?=$_SESSION['plansmessage']; ?>
        <button type="button" class="ms-3 btn-close btn-dark" data-bs-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span></button> 
         </div>
    <?php
      unset($_SESSION['plansmessage']);
      }  
    ?>
<div class="container-fluid py-4">
    <div class="container-fluid mt-5">
      
      <div class="row">
        <div class="col-md-12 col-lg-8 w-md-100">
            <table class="table justify-item-end"> 
             <thead class="text-white bg-gradient-primary my-5"> 
                 <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Package img</th>
                    <th scope="col">Package name</th>
                    <th scope="col">Weekly Earning</th>
                    <th scope="col">Total Earning</th>
                    <th scope="col">Update</th>
                    <th scope="col">Delete</th>
                 </tr>
            </thead>
            <tbody class="text-white">
            <?php 
                include('partials/connection.php');
                $selectdata ="SELECT * FROM `plans`";
                $resultdata = mysqli_query($conn, $selectdata);

                if(mysqli_num_rows($resultdata) > 0){
                    
                    foreach($resultdata as $item){
                        ?>
                        <tr class="bg-color-tablebody my-2">
                             <th scope="row"><?=$item['id'];  ?></th>
                             <td><img src="../uploads/<?=$item['package_img'];  ?>" width="60px" height="60px" alt="images"></td>
                             <td><?=$item['package_name'];  ?></td>
                             <td><?=$item['pkg_weekly'];  ?></td>
                             <td><?=$item['pkg_total'];  ?></td>
                             <td>
                                <button class="text-white bg-gradient-primary">
                                    <a class="text-white" href="update-plans.php?id=<?=$item['id'];?>">Update</a>
                                </button>
                            </td>
                             <td>
                             <form action="partials/code.php" enctype="multipart/form-data" method="post">
                                <input type="hidden" name="iddel" value="<?=$item['id'];  ?>">
                                <input type="hidden" name="old_image" value="<?=$item['package_img'];  ?>">
                                <button name="delete_plans" type="submit" class="text-white bg-gradient-primary">Delete</button>
                             </form>
                             </td>
                         
                         <?php
                    }
                }else{
                    ?>
                            <td class="text-center d-flex justify-content-center mx-auto mt-md-5 ms-md-5">
                                <div class="text-black text-center fs-lg-medium p-relative">
                                    <h3><?php echo "no result found";?></h3>
                                </div>
                            </td>
                    </tr>
                    <?php
                }?>
            </tbody>
        </div>
    </div>
</div>
<?php include('partials/footer.php'); ?>