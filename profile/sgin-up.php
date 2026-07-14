<?php
session_start();
$nameErr = $emailErr = $passwordErr = $cpasswordErr = $bothpasErr = $querryerror = "";
$name = $email = $password = $cpassword = "";
include 'connection.php';
require_once __DIR__ . '/../src/mail.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //username validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["name"]);

        $nameselect = " SELECT * FROM `sgin_up` WHERE `username`= '$name'";
        $nameresult = mysqli_query($conn, $nameselect);
    }
    if (mysqli_num_rows($nameresult) > 0) {
        $nameErr = "Username already exists";
    } elseif (strlen($name) < 6) {
        $nameErr = "Enter Atleast 6 alphabets";
    } elseif (strlen($name) > 20) {
        $nameErr = "Only 20 alphabets are allowed";
    }

    //email validation
    if (empty($_POST["email"])) {
        $emailErr = "email is required";
    } else {
        $email = test_input($_POST["email"]);

        $emailselect = " SELECT * FROM `sgin_up` WHERE `email`= '$email'";
        $emailmain2 = mysqli_query($conn, $emailselect);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        } elseif (mysqli_num_rows($emailmain2) > 0) {
            $emailErr = "Email is already exist";
        }
    }

    // password encrypt and validation
    if (empty($_POST["password"])) {

        $passwordErr = "Plzz Enter password";
    } elseif (empty($_POST["cpassword"])) {

        $cpasswordErr = "Enter confirm password";
    } else {

        $password = $_POST["password"];
        $cpassword = $_POST["cpassword"];

        if (strlen($password) < 8) {

            if (empty($_POST["cpassword"])) {
                $passwordErr = "Password must contain Atleast 8 Chracter";
            } else {
                $bothpasErr = "Password must contain Atleast 8 Chracter";
            }
        } elseif ($password !== $cpassword) {
            $bothpasErr = "Passwords do not match.";
        }
    }

    // Check if there are no errors before inserting into the database
    if (empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($cpasswordErr) && empty($bothpasErr)) {
        // Insert into the database
        $referid = strtoupper(bin2hex(random_bytes(5)));
        $referidselect = " SELECT * FROM `sgin_up` WHERE `refer_id`= '$referid'";
        $referidquerry =  mysqli_query($conn, $emailselect);

        if (mysqli_num_rows($referidquerry) > 0) {
            $referid = strtoupper(bin2hex(random_bytes(5)));
        }
        $verfi_code = rand(000000, 999999);
        $sql = "INSERT INTO sgin_up (username, email, password, refer_id, verification_code)
                VALUES ('$name', '$email', '$password', '$referid', '$verfi_code')";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['email_verf'] = $email;

            $subject = 'Verification Code from SMC Turbo';
            $body = buildEmailBody('Your 6 Digit Verification Code Will be', $verfi_code, "You're almost ready to get started. Please enter the six digit code below to verify your email address and enjoy exclusive cleaning services with us!");
            if (sendMail($email, $subject, $body)) {
                header('location: verification-check.php');
            } else {
                $querryerror = "Message could not be sent";
            }
        } else {
            $querryerror = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Contact US</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,700" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="contact.css">
  </head>
<body>
<div class="errorphp">  <?php echo $querryerror;
if(isset($_SESSION['sgin-up-info-delet'])){
    ?>
    
    <?=$_SESSION['sgin-up-info-delet']; ?>.

    <?php
    unset($_SESSION['sgin-up-info-delet']);
 }  
    ?></div>
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center mb-5">
                    <h2 class="heading-section">Register</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="wrapper">
                        <div class="row mb-5">
                            <div class="col-md-3">
                                <div class="dbox w-100 text-center">
                                    <div class="icon d-flex align-items-center justify-content-center">
                                        <span class="fa fa-map-marker"></span>
                                    </div>
                                    <div class="text">
                                        <p><span>Address:</span>Landon</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="dbox w-100 text-center">
                                    <div class="icon d-flex align-items-center justify-content-center">
                                        <span class="fa fa-phone"></span>
                                    </div>
                                    <div class="text">
                                        <p><span>Phone:</span>+92 305 4217320 <a href="tel://1234567920"></a></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="dbox w-100 text-center">
                                    <div class="icon d-flex align-items-center justify-content-center">
                                        <span class="fa fa-paper-plane"></span>
                                    </div>
                                    <div class="text">
                                        <p><span>Email:</span> <a href="mailto:info@yoursite.com">SmcTurbo@gmail.com</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="dbox w-100 text-center">
                                    <div class="icon d-flex align-items-center justify-content-center">
                                        <span class="fa fa-globe"></span>
                                    </div>
                                    <div class="text">
                                        <p><span>Website</span> <a href="#">SMCTurbo.com</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row no-gutters">
                            <div class="col-md-7">
                                <div class="contact-wrap w-100 p-md-5 p-4">
                                    <h3 class="mb-4">Contact Us</h3>
                                    <div id="form-message-warning" class="mb-4"></div>
                                    <div id="form-message-success" class="mb-4">
                                        Your message was sent, thank you!
                                    </div>
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" id="contactForm" name="contactForm" class="contactForm"
                                        novalidate="novalidate">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="name">Username</label>
                                                    <input type="text" class="form-control" name="name" id="name"
                                                        placeholder="Username">
                                                        <div class="errorphp">  <?php echo $nameErr ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="email">Email Address</label>
                                                    <input type="email" class="form-control" name="email" id="email"
                                                        placeholder="Email">
                                                        <div class="errorphp">  <?php echo $emailErr ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="subject">Password</label>
                                                    <input type="password" class="form-control" name="password" id="subject"
                                                        placeholder="password">
                                                      <div class="errorphp">  <?php echo $passwordErr ?></div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label" for="subject">Confirm Password</label>
                                                    <input type="password" class="form-control" name="cpassword" id="subject"
                                                        placeholder="confirm password">
                                                        <div class="errorphp">  <?php echo $cpasswordErr ?></div>
                                                </div>
                                            </div>
                                            <div class="errorphp">  <?php echo $bothpasErr;
                                            ?></div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="submit" value="Send Message" class="btn btn-primary mt-5" id="submit-btn-blue">
                                                    <div class="submitting"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-5 d-flex align-items-stretch">
                                <div class="w-100 p-5 img" style="background-image: url(../images/sginup.webp);">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="goback"><a href="../index.php"><button>Goback</button></a></div>
    </section>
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


</body>

</html>