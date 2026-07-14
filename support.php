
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
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <title>SMC Turbo</title>
</head>
<style>
    #main-content {
        margin: 0;
        padding: 0;
        background: url(images/contactdesk.jpg) no-repeat fixed;
        background-size: cover;
        height: 76vh;
        overflow: hidden;
    }
    #us-bg{
        background-color: rgba(0, 0, 0, 0.582);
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
      .contact_us * {
    font-family: Nunito, sans-serif;
  }

  .contact_us a {
    text-decoration-line: none;
    text-decoration-thickness: initial;
    text-decoration-style: initial;
    text-decoration-color: initial;
  }

  .contact_us .text-blk {
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
    line-height: 25px;
    padding-top: 0px;
    padding-right: 0px;
    padding-bottom: 0px;
    padding-left: 0px;
  }

  .contact_us input:focus {
    outline-color: initial;
    outline-style: none;
    outline-width: initial;
  }

  .contact_us textarea:focus {
    outline-color: initial;
    outline-style: none;
    outline-width: initial;
  }

  .contact_us .responsive-cell-block {
    min-height: 75px;
  }

  .contact_us .responsive-container-block {
    min-height: 75px;
    height: fit-content;
    width: 100%;
    padding-top: 10px;
    padding-right: 10px;
    padding-bottom: 10px;
    padding-left: 10px;
    display: flex;
    flex-wrap: wrap;
    margin-top: 0px;
    margin-right: auto;
    margin-bottom: 0px;
    margin-left: auto;
    justify-content: flex-start;
  }

  .contact_us .responsive-container-block.bigContainer {
    padding-top: 10px;
    padding-right: 30px;
    padding-bottom: 10px;
    padding-left: 30px;
  }

  .contact_us .responsive-container-block.Container {
    max-width: 1320px;
    margin-top: 50px;
    margin-right: auto;
    margin-bottom: 50px;
    margin-left: auto;
  }

  .contact_us .mainImg {
    width: 100%;
    object-fit: cover;
    height: 100%;
  }

  .contact_us .responsive-cell-block.wk-desk-7.wk-ipadp-8.wk-tab-12.wk-mobile-12 {
    background-color: #333333;
    padding-top: 30px;
    padding-right: 50px;
    padding-bottom: 30px;
    padding-left: 50px;
  }

  .contact_us .text-blk.heading {
    color: white;
    font-size: 35px;
    line-height: 48px;
    font-weight: 800;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 30px;
    margin-left: 0px;
  }

  .contact_us #message {
    width: 100%;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
    padding-top: 10px;
    padding-right: 10px;
    padding-bottom: 10px;
    padding-left: 10px;
  }

  .contact_us .emailArea {
    width: 49%;
  }

  .contact_us .firstRow {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    justify-content: space-between;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 30px;
    margin-left: 0px;
    width: 100%;
  }

  .contact_us .fullNameArea {
    width: 49%;
  }

  .contact_us .cardHead {
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 10px;
    margin-left: 0px;
    color: white;
  }

  .contact_us .submit {
    color: white;
    padding-top: 20px;
    padding-bottom: 20px;
    width: 100%;
    text-align: center;
    background-image: initial;
    background-position-x: initial;
    background-position-y: initial;
    background-size: initial;
    background-attachment: initial;
    background-origin: initial;
    background-clip: initial;
    background-color: #00b2eb;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    border-bottom-left-radius: 10px;
  }

  .contact_us .formTable {
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
    margin-left: 0px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  .contact_us .messageArea {
    width: 100%;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 30px;
    margin-left: 0px;
  }

  .contact_us .fullName {
    width: 100%;
    padding-top: 10px;
    padding-right: 10px;
    padding-bottom: 10px;
    padding-left: 10px;
  }

  .contact_us .email {
    width: 100%;
    padding-top: 10px;
    padding-right: 10px;
    padding-bottom: 10px;
    padding-left: 10px;
  }

  @media (max-width: 1024px) {
    .contact_us .firstRow {
      flex-direction: column;
    }

    .contact_us .fullNameArea {
      width: 100%;
      margin-top: 0px;
      margin-right: 0px;
      margin-bottom: 30px;
      margin-left: 0px;
    }

    .contact_us .emailArea {
      width: 100%;
    }
  }

  @media (max-width: 500px) {
    .contact_us .responsive-container-block.bigContainer {
      padding-top: 10px;
      padding-right: 20px;
      padding-bottom: 10px;
      padding-left: 20px;
    }

    .contact_us .responsive-container-block.Container {
      padding-top: 0px;
      padding-right: 0px;
      padding-bottom: 0px;
      padding-left: 0px;
    }

    .contact_us .responsive-cell-block.wk-desk-7.wk-ipadp-8.wk-tab-12.wk-mobile-12 {
      padding-top: 24px;
      padding-right: 36px;
      padding-bottom: 10px;
      padding-left: 30px;
    }
  }
      @media (max-width:950px) {

          .main-heading {
              height: calc(100% - 13%);
          }

          #main-content {
              background: url(images/contact2.jpg) no-repeat;
              background-size: cover;
              height: 64vh;
              width: 100%;
          }

          .horibreak {
              margin-top: 37%;
              margin-left: 6%;
              background-color:
              rgb(0, 64, 242);
              opacity: 1;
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
  
<div id="main-content">
    <div class="main-heading">
        <div class="horibreak"></div>
        <h1>Support</h1>
    </div>
    <div class="botom-content">
        <h1 class="mb-3">Contact <span>Us</span></h1>
        <div class="linebreak">
        </div>
        <div class="h">
        </div>
    </div>
</div>
<section id="us-bg">
    <div class="contact_us">
        <div class="responsive-container-block bigContainer">
          <div class="responsive-container-block Container">
            <div class="responsive-cell-block wk-desk-5 wk-ipadp-4 wk-tab-12 wk-mobile-12">
              <img class="mainImg" src="images/sport.svg">
            </div>
            <div class="responsive-cell-block wk-desk-7 wk-ipadp-8 wk-tab-12 wk-mobile-12">
              <p class="text-blk heading">
                Get in Touch
              </p>
              <form class="formTable" id="izml">
                <div class="firstRow">
                  <div class="fullNameArea">
                    <p class="cardHead">
                      Full Name
                    </p>
                    <input class="fullName" id="fullName" name="fullName" type="text">
                  </div>
                  <div class="emailArea">
                    <p class="cardHead">
                      Email Address
                    </p>
                    <input class="email" id="email" name="email" type="text">
                  </div>
                </div>
                <div class="messageArea">
                  <p class="cardHead">
                    Message
                  </p>
                  <textarea class="message" cols="30" id="message" name="message" rows="10"></textarea>
                </div>
                <a class="submit" href="#" id="w-c-s-bgc_p-1-dm-id-4">
                  Send Message
                </a>
              </form>
            </div>
          </div>
        </div>
      </div>
</section>
   
   <!-- footer -->
   <?php include('profile/footer.php'); ?>
</body>
<script>
        AOS.init();
    </script>
<script src="admin/assets/js/core/popper.min.js"></script>
  <script src="admin/assets/js/core/bootstrap.min.js"></script>
  <script src="admin/assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="admin/assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
   integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <script>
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

</html>