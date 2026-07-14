<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="main.css" />
    <noscript>
        <link rel="stylesheet" href="assets/css/noscript.css" />
    </noscript>
    <link rel="stylesheet" href="card.css">
    <title>SMC Turbo</title>
</head>
<style>
    #main-content {
        margin: 0;
        padding: 0;
        background: url(images/backgroundbig.webp) no-repeat fixed;
        background-size: cover;
        height: 76vh;
        overflow: hidden;
        
    }

    .main-heading {
        margin-top: 0;
        height: calc(100% - 14%);
        background-color: rgba(0, 0, 0, 0.582);
        font-size: xx-large;
        font-family: "Times New Roman", Times, serif;
    }

    .main-heading h1 {
        margin: 0% 0 7% 10%;
        padding-top: 16%;
        color: white;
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

    #main-content h1 span {
        color: rgb(52, 96, 226);
    }

    .h {
        content: '';
        width: 25%;
        height: 20px;
        margin: auto;
        opacity: .50;
    }

    .horibreak {
        position: absolute;
        content: '';
        width: 8px;
        height: 10%;
        background-color:
            rgb(25 84 252);
        margin: 15% 0% 0% 8%;
        opacity: .50;
    }

    @media (max-width:950px) {

        .main-heading {
            height: calc(100% - 13%);
        }

        #main-content {
            background: url(images/phonebackground.jpg) no-repeat center;
            background-size: cover;
            height: 64vh;
            width: 100%;
        }

        .horibreak {
            margin-top: 37%;
            margin-left: 6%;
        }

        .botom-content h1 {
            padding: 8px 0px;
        }

        .linebreak {
            width: 67%;
        }

        .main-heading h1 {
            margin: 0% 0 40% 10%;
            padding-top: 40%;
        }
    }

    @media (max-width:500px) {
        .botom-content h1 {
            padding: 6px 0px;
        }

        .main-heading h1 {
            padding-top: 54%;
        }

        .linebreak {
            width: 67%;
        }

        .horibreak {
            margin-top: 50%;
        }
    }
</style>

<body>
<?php include('profile/navbar.php'); ?>
    
    <div id="main-content">
        <div class="main-heading">
            <div class="horibreak"></div>
            <h1>Our <span>Plans</span></h1>
        </div>
        <div class="botom-content">
            <h1 class="mb-1">Purcahse <span>Plans</span></h1>
            <div class="linebreak">
            </div>
            <div class="h">
            </div>
        </div>
    </div>
    <section id="one" class="spotlight style1 bottom">
        <span class="image fit main"><img src="images/investplan.jpg" alt="team" /></span>
        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-4">
                        <header>
                            <h2>Elevate Wealth, Purchase Plans, Harvest Profits.</h2>
                            <p>Welcome to the exhilarating journey where bold decisions meet boundless possibilities</p>
                        </header>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <p>Step into a realm of financial empowerment as you purchase our meticulously crafted
                            investment plans. Each plan is a strategic blueprint for wealth creation,
                            ensuring your money works diligently to yield substantial returns. </p>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <p>Seize the opportunity to secure a prosperous future by investing in our plans
                            the key to unlocking a world of financial abundance.</p>
                    </div>
                </div>
            </div>
        </div>
        <a href="#three" class="goto-next scrolly">Next</a>
    </section>
    <section  id="cards">
        <div class="conatiner mx-5">
            <div class="row d-flex row-my">
            <?php 
                include('partials/connection.php');
                $selectdata ="SELECT * FROM `plans`";
                $resultdata = mysqli_query($conn, $selectdata);

                if(mysqli_num_rows($resultdata) > 0){
                    
                    foreach($resultdata as $item){
             ?>
                <div class="col-md-8 col-sm-10 col-12 col-lg-6 my-4">
                    <div class="container-card">
                        <div class="card">
                            <div class="wrapper">
                                <img src="uploads/<?=$item['package_img'];?>" class="cover-image" />
                            </div>
                            <!-- <img src="https://ggayane.github.io/css-experiments/cards/dark_rider-title.png" class="title" /> -->
                            <img src="uploads/<?=$item['package_img'];?>" class="character" />
                        </div>
                        <div class="card-body">
                            <h1 style="margin: 4% 0%;"><?=$item['package_name'];?></h1>
                            <h3 style="margin: 0%;"><?=$item['package_price'];?></h3>
                            <p><?=$item['pkg_weekly'];?><br />
                            <?=$item['pkg_total'];?></p>
                        </div>
                        <div class="button-wrapper">
                            <form action="purchaseplan.php" method="GET">
                                <input type="hidden" name="purchase_name" value="<?=$item['package_name'];?>">
                            <button class="btn btn-outline-primary text-white fill px-5" type="submit" name="plan_submit">
                                   Buy Now</button>
                            </form>
                        </div>
                    </div>
                </div>
        <?php
            }
        }?>
            </div>
        </div>
    </section>

    <?php include('profile/footer.php'); ?>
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
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/jquery.scrolly.min.js"></script>
    <script src="assets/js/jquery.dropotron.min.js"></script>
    <script src="assets/js/jquery.scrollex.min.js"></script>
    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/util.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>