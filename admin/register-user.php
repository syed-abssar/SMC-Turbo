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
    <h1>Register User Details</h1>
</div>
<?php 
      if(isset($_SESSION['registermessage'])){
    ?>
          <div class="alert bg-gradient-primary d-inline-flex text-center text-white ms-md-5 alert-warning fade show" role="alert">
               <?=$_SESSION['registermessage']; ?>
        <button type="button" class="ms-3 btn-close btn-dark" data-bs-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span></button> 
         </div>
    <?php
      unset($_SESSION['registermessage']);
      }  
    ?>
<div class="container-fluid py-4">
    <div class="container-fluid mt-5">
      
      <div class="row">
        <div class="col-md-12 col-lg-8 w-md-100">
            <table class="table justify-item-end"> 
             <thead class="text-white bg-gradient-primary mb-5"> 
                 <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">Password</th>
                    <th scope="col">Purchase plan name</th>
                    <th scope="col">Delete</th>
                 </tr>
            </thead>
            <tbody class="text-white">
            <?php 
                include('partials/connection.php');
                $selectdata ="SELECT * FROM `sgin_up` WHERE `sgin_up`.`verfy_isset` = '11'";
                $resultdata = mysqli_query($conn, $selectdata);

                if(mysqli_num_rows($resultdata) > 0){
                    
                    foreach($resultdata as $item){
                        ?>
                        <tr class="bg-color-tablebody">
                             <th scope="row"><?=$item['id'];  ?></th>
                             <td><?=$item['username'];  ?></td>
                             <td><?=$item['email'];  ?></td>
                             <td>••••••••</td>
                             <td><?php
                                if(empty($item['buy_package_name'])){
                                    echo "No Package Buy";
                                }else{                        
                                  echo $item['buy_package_name'];
                                  }  ?></td>
                             <td>
                             <form action="partials/code.php" method="post">
                                <input type="hidden" name="iddel" value="<?=$item['id'];  ?>">
                                <button name="delete" type="submit" class="text-white bg-gradient-primary">Delete</button>
                             </form>
                             </td>
                         </tr>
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