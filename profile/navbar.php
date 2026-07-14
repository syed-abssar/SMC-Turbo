<?php
session_start();
include(__DIR__ . '/connection.php');
?>
    <section id="section-topnav">
        <div id="main">
            <div id="topnav" class="conatiner-fluid mt-1">
                <div id="buttontop">
                    <a class="btn ms-2 fs-4" data-bs-toggle="offcanvas" href="#navbar-main1" role="button"
                        aria-controls="navbar-main1">
                        <i class="fa-solid fa-bars-staggered" style="color: #fbfaff;"></i>
                    </a>
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="navbar-main1"
                        aria-labelledby="navbar-main1Label">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title" id="navbar-main1Label"><a data-bs-toggle="offcanvas"
                                    href="#offcanvasRight" data-bs-target="#offcanvasRight"
                                    aria-controls="offcanvasRight"><i id="profile1"
                                        class="fa-solid fa-circle-user me-3"></i></a><img class="canvaslogo logo"
                                    src="images/logomain.png" alt="SMC Turbo"></h5>
                            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="line"></div>
                        <div class="offcanvas-body">
                            <ul id="canvas-link">
                            <?php
                            $user_id = $_SESSION['user_id'];
                            $select = mysqli_query($conn, "SELECT * FROM `sgin_up` WHERE id = '$user_id'") or die('query failed');
                            if(mysqli_num_rows($select) > 0){
                               $fetch = mysqli_fetch_assoc($select);
                            }
                            if(!empty($fetch['buy_package_name'])){
                            ?>
                                <li class="canvas-link"><a href="dashboard.php">Dashboard</a></li>
                                <li class="canvas-link"><a href="my-team.php">My Team</a></li>
                        <?php }else{
                                ?>
                                <li class="canvas-link"><a href="index.php">Home</a></li>
                                <li class="canvas-link"><a href="experience.php">Experience</a></li><?php }?>
                                <li class="canvas-link"><a href="plans.php">Our Plans</a></li>
                                <li class="canvas-link"><a href="support.php">Support</a></li>
                                <?php if(isset($_SESSION['author-confirm'])){
                            ?>
                                <li class="canvas-link"><a href="wallet.php">Wallet</a></li>
                        <?php }
                                ?>
                                    <!--  <a class="dropdown-toggle"
                                    href="jewelleray.html" data-bs-toggle="dropdown" aria-expanded="false"></a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">chains</a></li>
                                    <li><a class="dropdown-item" href="#">Braselets</a></li>
                                </ul>-->
                            </ul>
                        <?php if(!isset($_SESSION['author-confirm'])){
                            ?>
                            <div id="main-icons">
                                <div class="col-md-3">
                                    <button type="button" class="white-sgin log-sgin btn btn-outline-primary me-5"><a
                                            href="profile/login.php">Login</a></button>
                                    <button type="button" class="log-sgin me-5 btn btn-primary"><a
                                            href="profile/sgin-up.php">Sign-up</a></button>
                                </div>
                            </div>
                    <?php }
                            ?>
                        </div>
                    </div>
                </div>
                <img class="logo ms-3 conatiner" src="images/logomain.png" alt="SMC Turbo">
                <ul id="links">
                <?php if(!empty($fetch['buy_package_name'])){
                            ?>
                                <li class="links"><a href="dashboard.php">Dashboard</a></li>
                                <li class="links"><a href="my-team.php">My Team</a></li>
                        <?php }else{
                                ?>
                    <li class="links"><a href="index.php">Home</a></li>
                    <li class="links clickherf"><a class="imp" href="experience.php">Experience</a></li><?php }?>
                    <li class="links"><a href="plans.php">Our Plans</a></li>
                    
                    <!--<li class="links clickherf"> <a class="imp dropdown-toggle" href="category.html"
                        data-bs-toggle="dropdown" aria-expanded="false"></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="women.html">Womens clothes</a></li>
                        <li><a class="dropdown-item" href="women.html">stich clothes</a></li>
                        <li><a class="dropdown-item" href="unstich.html">unstich clothes</a></li>
                    </ul>-->
                    <li class="links clickherf"><a class="imp" href="support.php">Support</a></li>
                    <?php if(isset($_SESSION['author-confirm'])){
                            ?>
                                <li class="links clickherf"><a class="imp" href="wallet.php">Wallet</a></li>
                        <?php }
                                ?>
                    <!--<li class="links clickherf"> <a class="imp dropdown-toggle" href="jewelleray.html"
                        data-bs-toggle="dropdown" aria-expanded="false"></a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">chains</a></li>
                        <li><a class="dropdown-item" href="#">Braselets</a></li>
                    </ul>-->
                </ul>
                <?php
                    if(isset($_SESSION['author-confirm'])){
                        ?>
                        <div id="main-icons">
                        <div id="profile-circle">
                        <?php
                           
                            if($fetch['images'] == ''){
                                echo '<img src="images/defaul-img.png">';
                            }else{
                                echo '<img src="uploads/'.$fetch['images'].'">';
                            }
                        ?>
                        </div>
                        <div id="hover-profile">
                            <p class="mx-2 my-1 text-dark">Welcome <span class="text-dark"> <?=$fetch['username'];?></span></p>
    
                            <div id="line-under" class="mx-1"></div>
                            <a class="text-dark ms-2 text-decoration-none" href="profile/edit-profile.php">Account</a><br>
                            <button  class="mx-md-4 mx-sm-2 mb-2 mt-3 py-1"><a class="text-white text-decoration-none"
                                    href="profile/logout.php">logout</a></button>
                        </div>
                    </div>
                    <?php
                    }else{
                ?>
                <div class="col-md-3 text-end" id="sigin-btn">
                    <button type="button" class="white-sgin-up log-sgin-up phns btn btn-outline-primary"><a href="profile/login.php">Login</a></button>
                    <button type="button" class="log-sgin-up phns phn-s btn btn-primary"><a href="profile/sgin-up.php">Sign-up</a></button>
                </div>
                <?php
                }
                ?>
                <style>
                    #profile-circle {
                        display: flex;
                        border: 3px white solid;
                        height: 40px;
                        width: 40px;
                        border-radius: 50%;
                    }

                    #profile-circle:hover {
                        border-color: rgb(52, 96, 226);
                    }

                    #profile-circle img {
                        border-radius: 50%;
                        overflow: hidden;
                    }

                    #hover-profile {
                        display: none;
                        margin-top: 200px;
                        margin-right: 0px !important;
                        background-color: rgb(255, 255, 255);
                        border: 2px solid rgb(220, 220, 220);
                        position: absolute;
                        display: inline-flexbox;
                    }

                    #hover-profile button {
                        background-color: rgb(52, 96, 226);
                        width: 160px;
                    }

                    #line-under {
                        background-color: rgb(195, 195, 195);
                        height: 2px;
                        width: auto;
                    }

                    @media (max-width:600px) {
                        #hover-profile button {
                            margin: 0px 8px;
                        }
                    }
                </style>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const profileCircle = document.getElementById('profile-circle');
                    const hoverProfile = document.getElementById('hover-profile');

                    profileCircle.addEventListener('mouseover', function() {
                        hoverProfile.style.display = 'block';
                    });

                    hoverProfile.addEventListener('mouseleave', function() {
                        hoverProfile.style.display = 'none';
                    });
                });
            </script>
            </div>
        </div>
    </section>