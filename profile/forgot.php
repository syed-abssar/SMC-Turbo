<?php session_start();
 include('connection.php');
?>

<!DOCTYPE html>
<!-- Created By CodingNepal -->
<html lang="en" dir="ltr">
   <head>
      <meta charset="utf-8">
      <title>Smc turbo Login</title>
      <link rel="stylesheet" href="style.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
       rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
   </head>

<?php
   if ($_SERVER["REQUEST_METHOD"] == "POST") {

       $username = mysqli_real_escape_string($conn, $_POST['name']);
       $select = mysqli_query($conn, "SELECT * FROM `sgin_up` WHERE (username = '$username' OR email = '$username')") or die('query failed');
       if(mysqli_num_rows($select) > 0){

         $row = mysqli_fetch_assoc($select);

         $old_pass = $row['password'];
         $user_id = $row['id'];

         $update_pass = mysqli_real_escape_string($conn, $_POST['old_pasword']);
         $new_pass = mysqli_real_escape_string($conn, $_POST['new_pasword']);
         $confirm_pass = mysqli_real_escape_string($conn, $_POST['c_pasword']);
        
         if(!empty($update_pass) && !empty($new_pass) && !empty($confirm_pass)){
            if($update_pass != $old_pass){
              $_SESSION['forgot_message'] = 'old password not matched!';
            }elseif($new_pass != $confirm_pass){
              $_SESSION['forgot_message'] = 'confirm password not matched!';
            }elseif(strlen($new_pass) < 8){
                $_SESSION['forgot_message'] = 'Password must contain Atleast 8 chracter!';
            }else{
               mysqli_query($conn, "UPDATE `sgin_up` SET password = '$confirm_pass' WHERE id = '$user_id'") or die('query failed');
              $_SESSION['message'] = 'password updated successfully!';
              header('location:login.php');
            }
         }
        }else{
            $_SESSION['forgot_message'] = 'Email Or Username Are Not Found!';
        }
   }
?>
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
        padding: 10px 30px 50px 30px;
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
        }
</style>

<body>
<?php 
        if(isset($_SESSION['forgot_message'])){
            ?>
            <div class="alert alert-color alert-dismissible fade show my-1" role="alert">
            <strong>Hey!</strong> <?=$_SESSION['forgot_message']; ?>.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php
            unset($_SESSION['forgot_message']);
         }  
            ?>
      <div class="wrapper">
         <div class="title">
            Change Password
         </div>
         <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
            <div class="field">
               <input type="text" name="name" required>
               <label>Enter Email or Username</label>
            </div>
            <div class="field">
               <input type="password" name="old_pasword" required>
               <label>Enter Perivious Password</label>
            </div>
            <div class="field">
               <input type="password" name="new_pasword" required>
               <label>Enter New Password</label>
            </div>
            <div class="field">
               <input type="password" name="c_pasword" required>
               <label>Enter Confirm Password</label>
            </div>
            <div class="content">
               <div class="pass-link">
                  <a href="sed-forget-pas.php">By email verification</a>
               </div>
            </div>
            <div class="field">
               <input type="submit" value="update">
            </div>
            <div class="signup-link">
               Back to <a href="login.php">Login</a>
            </div>
         </form>
      </div>
</body>
</html>