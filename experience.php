
<?php include('profile/navbar.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="main.css" />
    <noscript>
        <link rel="stylesheet" href="assets/css/noscript.css" />
    </noscript>
    <title>SMC Turbo</title>
</head>
<style>
    body {
        background-color: rgba(39, 40, 51, 0.965);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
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


    #main-content {
        margin: 0;
        padding: 0;
        background: url(images/bussinesdesbg.jpg) no-repeat fixed;
        background-size: cover;
        background-position: 100%;
        height: 78vh;
        overflow: hidden;
    }

    h1 {
        font-family: 'Dancing Script', cursive;
    }

    h1 span {
        color: rgb(52, 96, 226);
    }

    h5 {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: white;
    }

    .accordion-body {
        color: rgb(14, 14, 14);
        padding: 1rem 1.25rem;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 15px;
        text-align: start;
    }

    #height img {
        width: 100%;
        height: 35vh;
    }

    #carousel img {
        width: auto;
        height: 95vh;
    }

    #carousel-1 img {
        width: auto;
        height: 75vh;
    }

    #carousel-2 img {
        width: auto;
        height: 75vh;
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
        padding: 0px 0% 0% 10px;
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
        padding: 10px;
    }

    
    @media (max-width:950px) {

        .main-heading {
            height: calc(100% - 14%);
        }

        #main-content {
            background: url(images/bussinesbg.jpg) no-repeat;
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

        #carousel-1 img {
            width: auto;
            height: 39vh;
        }

        #carousel-2 img {
            width: auto;
            height: 39vh;
        }

        .horibreak {
            margin-top: 50%;
        }
    }
    .spotlight:before {
    height: 0% !important;
    }
</style>

<body>

    
    <div id="main-content">
        <div class="main-heading">
            <div class="horibreak"></div>
            <h1>Our <span>Experience</span></h1>
        </div>
        <div class="botom-content">
            <h1 class="mb-3">Our <span>Business</span></h1>
            <div class="linebreak">
            </div>
            <div class="h">
            </div>
        </div>
    </div>
    <section id="one" class="spotlight style1 bottom">
        <span class="image fit main"><img src="images/businescrypto.jpg" alt="trading" id="experiencesliderimages"></span>
        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-4">
                        <header>
                            <h2 data-aos="fade-up" data-aos-offset="180">Innovative Solutions for All Type of Bussines.</h2>
                            <p>Welcome to the exhilarating journey where bold decisions meet boundless possibilities</p>
                        </header>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <p data-aos="fade-up" data-aos-offset="180">Step into a realm of financial empowerment as you purchase our meticulously crafted
                            investment plans. Each plan is a strategic blueprint for wealth creation,
                            ensuring your money works diligently to yield substantial returns. </p>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <p data-aos="fade-up" data-aos-offset="180"> Seize the opportunity to secure a prosperous future by investing in our plans
                            the key to unlocking a world of financial abundance.</p>
                    </div>
                </div>
            </div>
        </div>
        <a href="#three" class="goto-next scrolly">Next</a>
    </section>
    <div id="section-two">
    </div>
    <section class="racingcar my-5" id="racingcar">
        <div class="container">
            <h1 class="text-center" data-aos="fade-up" data-aos-offset="180">Real <span>Estate</span></h1>
            <hr class="w-25 m-auto">

            <div class="row">
                <div class="col-12 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                    <h1 class="mt-5" data-aos="fade-up" data-aos-offset="180">What do you <span> want to know? </span>
                    </h1>
                    <p class="text-white">Explore a comprehensive guide
                        to real estate, covering buying, selling, and investing. Discover market trends, financing
                        options, and expert tips for a successful property journey. Your key to real estate mastery.</p>
                    <button type="button" class="btn btn-primary mb-3">Read More</button>
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"
                                    data-aos="fade-up" data-aos-offset="180">
                                    Navigating the Real Estate Landscape
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Embark on a seamless real estate journey with our comprehensive guide. From buying
                                    your dream home to strategic investment decisions, we navigate the intricate
                                    landscape, ensuring informed choices for success in every transaction.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"
                                    data-aos="fade-up" data-aos-offset="150">
                                    Essential Tips for Buyers and Sellers
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Unlock success in real estate transactions with our guide. For buyers, discover
                                    savvy purchasing strategies. Sellers, maximize your property's appeal and value.
                                    Essential tips tailored for both sides of the market.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree"
                                >
                                    Investing Wisely
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Empower your real estate investment journey with our guide. From identifying
                                    lucrative opportunities to risk management, we provide insights and strategies for
                                    investing wisely in a dynamic and evolving market.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-5 d-flex mx-auto mt-md-5">
                    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                                class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                                aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                                aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner mt-5" id="carousel-1">
                            <div class="carousel-item active" data-aos="fade-down-right" data-aos-offset="170">
                                <img src="images/realstate.jpg" class="d-block w-100" alt="racingcar">
                            </div data-aos="fade-down-right" data-aos-offset="170">
                            <div class="carousel-item">
                                <img src="images/realstate2.jpg" class="d-block w-100" alt="racingcar">
                            </div data-aos="fade-down-right" data-aos-offset="170">
                            <div class="carousel-item">
                                <img src="images/realstate3.jpg" class="d-block w-100" alt="racingcar">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sportsar my-5" id="sportcar">
        <div class="container">
            <h1 class="text-center">Crypto <span>Trading</span></h1>
            <hr class="w-25 m-auto">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                    <h1 class="mt-5">What do you <span> want to know? </span>
                    </h1>
                    <p class="text-white">Embark on a comprehensive
                        journey into the world of crypto trading. Our guide unveils essential strategies, risk
                        management techniques, and market insights, empowering you for confident and successful trading
                        endeavors.</p>
                    <button type="button" class="btn btn-primary mb-3">Read More</button>
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne">
                                <button class="accordion-button collapsed collapse show" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false"
                                    aria-controls="flush-collapseOne">
                                    Mastering Crypto Markets
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">Dive into the world of crypto trading mastery with our
                                    guide. From understanding market trends to executing strategic trades, empower
                                    yourself to navigate and capitalize on the dynamic crypto markets effectively.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                    aria-controls="flush-collapseTwo">
                                    A Comprehensive Guide to Profitable Trading
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">Unlock the secrets to successful crypto trading with our
                                    guide. From risk management to technical analysis, discover proven strategies that
                                    stand the test of market dynamics, paving the way for consistent success.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseThree" aria-expanded="false"
                                    aria-controls="flush-collapseThree">
                                    Proven Strategies for Successful Trading
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">Elevate your crypto trading game with our guide. Explore
                                    time-tested strategies, risk management techniques, and market insights to navigate
                                    the volatile landscape successfully. Harness proven methods for sustained trading
                                    success.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-12 col-md-5 d-flex mx-auto mt-md-5">
                    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner mt-5" id="carousel-2">
                            <div class="carousel-item active" data-aos="zoom-up-write" data-aos-offset="180">
                                <img src="images/bitconbussines.jpg" class="d-block w-100" alt="Cryptocar">
                            </div>
                            <div class="carousel-item" data-aos="zoom-out-left" data-aos-offset="150">
                                <img src="images/businescrypto.jpg" class="d-block w-100" alt="Cryptocar">
                            </div>
                            <div class="carousel-item" data-aos="zoom-in-write" data-aos-offset="150">
                                <img src="images/cryptobus.jpeg" class="d-block w-100" alt="Cryptocar">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
    </section>

    <?php include('profile/footer.php'); ?>

    <script>
        let image = document.getElementById('experiencesliderimages');
        let images = ['images/businescrypto.jpg', 'images/trading.jpeg', 'images/realstate2.jpg', 'images/crypto2.jpeg']
        let sequenceimg = 0;
        setInterval(function () {
            sequenceimg === images.length - 1 ? (sequenceimg = 0) : sequenceimg++;
            image.src = images[sequenceimg];
        }, 2800);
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