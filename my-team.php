<?php
include('profile/navbar.php');
?>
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
    <title>SMC Turbo</title>
</head>
<style>
    body{
        background-color: rgba(39, 40, 51, 0.965);
        width: 100%;
        height: 100%;
    }
    #main-content {
        margin: 0;
        padding: 0;
        background: url(images/teamimgforteam.jpeg) no-repeat fixed;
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
            background: url(images/teamimgforteam.jpeg) no-repeat center;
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
<style>
    @import url('https://fonts.googleapis.com/css?family=Krub:400,700');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .card-team {
    margin: auto;
    width: 250px;
    height: 400px;
    border-radius: 10px;
    box-shadow: 0 10px 25px 5px rgba(0, 0, 0, 0.2);
    background: #151515;
    overflow: hidden;
}

.card-team .ds-top {
    margin: auto;
    width: 300px;
    height: 80px;
    background: crimson;
    animation: dsTop 1.5s;
}

.card-team .avatar-holder {
    position: absolute;
    margin: auto;
    margin-top: -3%;
    margin-left: 5%;
    align-items: center;
    justify-content: center;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    box-shadow: 0 0 0 5px #151515,
        inset 0 0 0 5px #000000,
        inset 0 0 0 5px #000000,
        inset 0 0 0 5px #000000,
        inset 0 0 0 5px #000000;
    background: white;
    overflow: hidden;
    animation: mvTop 1.5s;
}

.card-team .avatar-holder img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
@media (max-width:1250px) {
    .card-team .avatar-holder {
        margin-top: -4%;
        margin-left: 7%;
    }
}
@media (max-width:800px) {
    .card-team .avatar-holder {
        margin-top: -13%;
        margin-left: 20%;
    }
}   

       .card-team .name {
            margin: auto;
            margin-top: 70px;
            width: inherit;
            height: 40px;
            text-align: center;
            animation: fadeIn 2s ease-in;

            a {
                color: white;
                text-decoration: none;
                font-weight: 700;
                font-size: 18px;

                &:hover {
                    color: crimson;
                }
            }

            h6 {
                margin: auto;
                left: 0;
                right: 0;
                bottom: 0;
                color: white;
                width: 40px;
            }
        }

        .button {
            margin: auto;
            padding: 8px;
            top: 20px;
            right: 0;
            bottom: 0;
            left: 0;
            width: inherit;
            height: 40px;
            text-align: center;
            animation: fadeIn 2s ease-in;
            outline: none;

            a {
                padding: 5px 20px;
                border-radius: 10px;
                color: white;
                letter-spacing: 0.05em;
                text-decoration: none;
                font-size: 10px;
                transition: all 1s;

                &:hover {
                    color: white;
                    background: crimson;
                    text-decoration: none;
                }
            }
        }

        .ds-info {

            margin: auto;
            top: 40px;
            bottom: 0;
            right: 0;
            left: 0;
            width: inherit;
            height: 40px;
            display: flex;

            .pens,
            .projects,
            .posts {
                position: relative;
                margin: auto;
                text-align: center;
                color: white;
                animation: fadeInMove 2s;
                animation-fill-mode: forwards;

                h6 {
                    text-transform: uppercase;
                    color: crimson;
                }

                p {
                    font-size: 12px;
                }
            }

            .ds {
                &:nth-of-type(2) {
                    animation-delay: .5s;
                }

                &:nth-of-type(1) {
                    animation-delay: 1s;
                }
            }
        }

        .ds-skill {
            margin: auto;
            margin-top: 30px;
            width: 200px;
            height: 100px;
            animation: mvBottom 1.5s;

            h6 {
                margin-bottom: 5px;
                font-weight: 700;
                text-transform: uppercase;
                color: crimson;
            }

            .skill {
                h6 {
                    font-weight: 400;
                    font-size: 8px;
                    letter-spacing: 0.05em;
                    margin: 4px 0;
                    color: white;
                }

                .fab {
                    color: crimson;
                    font-size: 14px;
                }

                .bar {
                    height: 5px;
                    background: crimson;
                    text-align: right;

                    p {
                        color: white;
                        font-size: 8px;
                        padding-top: 5px;
                        animation: fadeIn 5s;
                    }

                    &:hover {
                        background: white;
                    }
                }

                .bar-html {
                    width: 95%;
                    animation: htmlSkill 1s;
                    animation-delay: .4s;
                }

                .bar-css {
                    width: 90%;
                    animation: cssSkill 2s;
                    animation-delay: .4s;
                }

                .bar-js {
                    width: 75%;
                    animation: jsSkill 3s;
                    animation-delay: .4s;
                }
            }
        }

   
    @keyframes fadeInMove {
        0% {
            opacity: 0;
            left: -300px;
        }

        100% {
            opacity: 1;
            left: 0;
        }
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @keyframes htmlSkill {
        0% {
            width: 0;
        }

        100% {
            width: 95%;
        }
    }

    @keyframes cssSkill {
        0% {
            width: 0;
        }

        100% {
            width: 90%;
        }
    }

    @keyframes jsSkill {
        0% {
            width: 0;
        }

        100% {
            width: 75%;
        }
    }

    @keyframes mvBottom {
        0% {
            bottom: -150px;
        }

        100% {
            bottom: 10px;
        }
    }

    @keyframes mvTop {
        0% {
            top: -150px;
        }

        100% {
            top: 40px;
        }
    }

    @keyframes dsTop {
        0% {
            top: -150px;
        }

        100% {
            top: 0;
        }
    }

    .following {
        color: white;
        background: crimson;
    }

    .ds-info .pens h4 {
        margin-top: 1px;
        color: crimson;
    }
</style>
<?php
    include('profile/connection.php');    
    
    // Get user ID from session
    $user_id = $_SESSION['user_id'];

    // Select user data based on user ID
    $select_userdata = "SELECT * FROM `sgin_up` WHERE `sgin_up`.`id` = '$user_id'";
    $select_result = mysqli_query($conn, $select_userdata);
    if(mysqli_num_rows($select_result) > 0){
        $data_m = mysqli_fetch_assoc($select_result);
    }                       
?>
<body>
    <div id="main-content">
        <div class="main-heading">
            <div class="horibreak"></div>
            <h1>My <span>Team</span></h1>
        </div>
        <div class="botom-content">
            <h1 class="mb-1">Direct Refer <span>User</span></h1>
            <div class="linebreak"></div>
            <div class="h"></div>
        </div>
    </div>
    <div class="container my-5">
        <div class="row ">
            <?php
            $your_refer = $data_m['refer_id'];
            $selectdata ="SELECT * FROM `sgin_up` WHERE which_referyou = '$your_refer'";
            $resultdata = mysqli_query($conn, $selectdata);

            if(mysqli_num_rows($resultdata) > 0){
                foreach($resultdata as $item){
                    $sql_refer = "SELECT COUNT(*) AS count FROM sgin_up WHERE which_referyou = '$your_refer'";
                    $result_refer = mysqli_query($conn, $sql_refer);
                    
                    if ($result_refer) {
                        $row_d = mysqli_fetch_assoc($result_refer);
                        $count = $row_d["count"];
                    }
                    ?>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card-team my-5">
                            <div class="ds-top"></div>
                            <div class="avatar-holder">
                                <img <?php
                                if($item['images'] == ''){
                                    echo '<img src="images/defaul-img.png">';
                                }else{
                                    echo '<img src="uploads/'.$item['images'].'">';
                                }
                                ?>
                                alt="Albert Einstein">
                            </div>
                            <div class="name">
                                <a href="#" target="_blank"><?=$item['username'];?></a>
                            </div>

                            <div class="ds-info">
                                <div class="ds pens">
                                    <h4>Refer Direct</h4>
                                    <p><?php echo $count; ?></p>
                                </div>
                            </div>
                            <div class="ds-skill">
                                <h6>Plans Details <i class="fa fa-code" aria-hidden="true"></i></h6>
                                <div class="skill html">
                                    <h6><i class="fab fa-html5"></i><?=$item['buy_package_name'];?></h6>
                                    <div class="bar bar-html">
                                        <p>95%</p>
                                    </div>
                                </div>
                                <div class="skill css">
                                    <h6><i class="fab fa-css3-alt"></i><?=$item['buy_package_price'];?></h6>
                                    <div class="bar bar-css">
                                        <p>90%</p>
                                    </div>
                                </div>
                                <div class="skill javascript">
                                    <h6><i class="fab fa-js"></i>Refer reward</h6>
                                    <div class="bar bar-js">
                                        <p>0.8%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                ?>
                <h1 class="d-flex mx-auto text-white text-center my-5" >No Result found</h1>
                <?php
            }
            ?>
        </div>
    </div>
    <?php

include('profile/footer.php');
?>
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