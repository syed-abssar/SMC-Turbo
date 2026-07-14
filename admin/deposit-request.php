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
    <h1>Deposit Request</h1>
</div>
<?php 
      if(isset($_SESSION['transaction_requests'])){
    ?>
          <div class="alert bg-gradient-primary d-inline-flex text-center text-white ms-md-5 alert-warning fade show" role="alert">
               <?=$_SESSION['transaction_requests']; ?>
        <button type="button" class="ms-3 btn-close btn-dark" data-bs-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span></button> 
         </div>
    <?php
      unset($_SESSION['transaction_requests']);
      }  
    ?>
<div class="container-fluid py-4">
    <div class="container-fluid mt-5">
      
      <div class="row">
        <div class="col-md-12 col-lg-8 w-md-100">
            <table class="table justify-item-end"> 
             <thead class="text-white bg-gradient-primary my-5"> 
                 <tr>
                    <th scope="col">Transaction Img</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">Deposit Amount</th>
                    <th scope="col">Reject</th>
                    <th scope="col">Accept</th>
                 </tr>
            </thead>
            <tbody class="text-white">
            <?php 
                include('partials/connection.php');
                $selectdata ="SELECT * FROM `trasaction_details`";
                $resultdata = mysqli_query($conn, $selectdata);

                if(mysqli_num_rows($resultdata) > 0){
                    $user_details = "SELECT * FROM trasaction_details WHERE proceed = '0' AND verfy_isset = '11'";

                    $result_det = mysqli_query($conn, $user_details);

                    if(mysqli_num_rows($result_det) > 0){
                      foreach($result_det as $item){
                        ?>
                        <style>
                            
                            .images-hover img:hover{
                                display: flex;
                                height: 100% !important;
                                width: 80%; 
                                justify-content: center;
                                align-items: start;
                                overflow: visible !important;
                            }
                        </style>
                        
                        <tr class="bg-color-tablebody my-2">
                             <td class="images-hover"><img src="../uploads/<?=$item['transaction_image'];  ?>" width="60px" height="60px" alt="images"></td>
                             <td><?=$item['username'];  ?></td>
                             <td><?=$item['email'];  ?></td>
                             <td><?=$item['deposit_price'];  ?></td>
                             <td>
                             <form action="partials/code.php" enctype="multipart/form-data" method="post">
                                <input type="hidden" name="dec_id" value="<?=$item['id'];  ?>">
                                <input type="hidden" name="decline_img" value="<?=$item['transaction_image'];  ?>">
                                <button name="decline_request" type="submit" class="text-white bg-gradient-primary">decline</button>
                             </form>
                            </td>
                             <td>
                             <form action="partials/code.php" enctype="multipart/form-data" method="post">
                                <input type="hidden" name="acp_price" value="<?=$item['deposit_price'];  ?>">
                                <input type="hidden" name="acp_id" value="<?=$item['id'];  ?>">
                                <input type="hidden" name="accept_username" value="<?=$item['username'];  ?>">
                                <input type="hidden" name="acp_img" value="<?=$item['transaction_image'];  ?>">
                                <button name="accept_request" type="submit" class="text-white bg-gradient-primary">Accept</button>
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