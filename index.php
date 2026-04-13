<?php
require ('common.php');





if (isset($_COOKIE['Language'])) {
  //echo "cookies in enable";
}

if (isset($_POST['submit1'])) {

  if (empty($_POST['contact_name'])) {
    $err = "Write you name";
    header('Location: index.php?header='.$err."#contact");
  }
  else if (empty($_POST['contact_email'])) {
    $err = "Write you Email";
    header('Location: index.php?header='.$err);
  } 
  else if (empty($_POST['contact_text'])) {
    $err = "Write you Subject ";
    header('Location: index.php?header='.$err);
  } else {
    header('Location: script/mail.php');
  }
   
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Art Design Company</title>

    <!-- Favicon -->
    <link rel="icon" href="asset/image/logo.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="asset/css/style.css">
    <link rel="stylesheet" href="asset/css/scroll.css">
    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/font-awesome.min.css">
</head>

<style>

</style>

<body>


<!-- start body-->
<div class="">
    
</div>
<!-- start navbar-->
<nav class="navbar navbar-expand-lg navbar-dark ">
      <div class="container">
      <div class="nav_logo"></div>
      <a href="index.php" class="navbar-brand"><img class="nav_logo" src="asset/image/logo.png" alt=""> Art Design Company</a>
     
      <button type="button" class="navbar-toggler" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent" >
        <ul class="navbar-nav mr-auto">
          <li class="nav-item active">
            <a href="#" class="nav-link"><i class="fa fa-home"></i> Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a href="#about" class="nav-link">About Us</a>
          </li>
          <li class="nav-item">
            <a href="#contact" class="nav-link">Contact</a>
          </li>
          <li class="nav-item">
            <a href="#footer" class="nav-link">Social Media</a>
          </li>
        </ul>

      </div>
  </div>
</nav>
<!-- end navbar-->




<!-- start head body -->


<div class="head_body">
  <div class="container">
    <div class="row">
    <center>
      <div class="col-sm">
        <img class="img_head" src="asset/image/img-13.jpg" alt="">
      </div>
    </center>
      <div class="col-sm">
        <div class="head-text">
          <h3  style="color: black;">Art Design Company (ADC).</h3>
          <br>
          <h5 style="color: gray;margin-bottom:20px;font-weight: 300;padding:5px;line-height: 27px;">One of the leading companies that are interested in trading home , We Give you Easy Way to Shopping And Buy Any Time and Any Where . <br> Just Register Or Login To Enjoin and Buy Amazing Products We Have .</h5>
          <div class="bottons">
            <a href="register.php" class="btn btn-primary">Regiter </a>
            <a href="login.php" class="btn btn-success">Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- end head body -->

<!-- start main Category -->

<div class="main_category">
<center><h3 style="color: #D87151;">Category</h3></center>
  <div class="container">
    <div class="row" style="margin-top: 30px;">
      <div class="col-sm">
        <div class="card" id="c1">
          <img src="asset/image/img-14.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Home furnitures</h5>
            <p class="card-text">We offer you the nice bedrooms, seating and chairs and many home furniture made of high quality and accurately corresponds.</p>
          </div>
        </div>
      </div>
      <div class="col-sm">
        <div class="card" id="c2">
          <img src="asset/image/img-15.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">office furnishings</h5>
            <p class="card-text">Amazing the most beautiful designs with the culture of the civilized industry theat fit the companies and institutions.</p>
          </div>
        </div>
      </div>
      <div class="col-sm">
        <div class="card" id="c3">
          <img src="asset/image/img-5.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Internal design</h5>
            <p class="card-text">We provide you with finish your home or your company from the inside of the most vital designs that attract the right to you.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- end main Category -->
<div class="container">
  <div class="row">
    <div class="col">
    <hr>
    </div>
  </div>
</div>
<!-- start carosal -->
<!-- 
<div class="carosal">
  
    
</div> -->

<!-- end carosal -->

<!-- start about us -->
<div id="about" class="about_us">
<center>
  <h3 style="color: #D87151;">About Us</h3>
  <div class="container">
    <div class="row">
      <div class="col-sm">
        <h5 style="color: black;font-weight:200;">One of the leading companies that are interested in trading home , Office and dommestic furniture products,<br> were established in 2018 and the company is manufactured with products of the wood , iron, aluminum and gypsum amendments as well as to producs items to provide customer's need to facilitate the benhmoral . </h5>
        <hr>
      </div>
    </div>
  </div>
 
  </center>
</div>
<div class="container">
  <!-- /.row -->
  <div class="row">
                <div class="col-sm">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Interest's and the Company's Container :
                        </div>
                        <!-- .panel-heading -->
                        <div class="panel-bodys">
                            <div class="panel-group" id="accordion">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Home Furnitures</a>
                                        </h4>
                                    </div>
                                    <div id="collapseOne" class="panel-collapse collapse in">
                                        <div class="panel-body">
                                        We offer you the nice bedrooms, seating and chairs and many home furniture made of high quality and accurately corresponds.
                                        </div>
                                    </div>
                                </div>
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Office Furnishings</a>
                                        </h4>
                                    </div>
                                    <div id="collapseTwo" class="panel-collapse collapse">
                                        <div class="panel-body">
                                        Amazing the most beautiful designs with the culture of the civilized industry theat fit the companies and institutions.
                                        </div>
                                    </div>
                                </div>
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Internal Design</a>
                                        </h4>
                                    </div>
                                    <div id="collapseThree" class="panel-collapse collapse">
                                        <div class="panel-body">
                                        We provide you with finish your home or your company from the inside of the most vital designs that attract the right to you.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- .panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
</div>

<!-- end about us -->
<div class="container">
  <div class="row">
    <div class="col">
    <hr>
    </div>
  </div>
</div>
<!-- start contact -->
<div id="contact" class="contact">
  <div class="container">
    <div class="row">
      <div class="txt col-sm">
        <h4 style="color: #D87151;">Services</h4>
        <h5 style="color: gray;font-weight: 300;">Provide a more advanced roof of each household forniture and interior design .</h5>
        <h5 style="color: gray;font-weight: 300;">Provide after-sale services such as maintenance, installation and product renewal .</h5>
        <h5 style="color: gray;font-weight: 300;">The management of the construction of companies and emerging institutions and ensuring that you receive the best and efficiently need .</h5>

      </div>
      <div class="col-sm">
        <h4 style="color: #D87151;">Contact</h4>
        <h6 style="color: gray;font-weight: 300;">Write Name, Email and Subject To return Contact with you Again , Thank you for Contact Us.</h6>
        <div id="alerts" class="alerts">
        <?php if(isset($_GET['header'])){
     echo "<h6><div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div></h6> " ;
    }     
    ?> 
</div>
        <form action="" method="POST">
          <input name="contact_name" type="text" class="inp2_contact form-control" id="exampleFormControlInput1" placeholder="Name">
          <input name="contact_email" type="email" class="inp2_contact form-control" id="exampleFormControlInput1" placeholder="Email@example.com">
          <textarea name="contact_text" class="inp1_contact form-control" id="exampleFormControlTextarea1" rows="4" placeholder="Subject . . ."></textarea>
          <input name="submit1" type="submit" class="btn_cotact btn-primary" value="Send">
       </form>
      </div>
    </div>
  </div>
</div>
<!-- start contact -->

<!-- start Status -->
<div class="status">
  <div class="container">
  <div class="row">
    <div class="col-sm">
      <div class="feature-box">
      <img class="status_img" src="asset/image/logo.png" alt="">
      <h3 style="color: #D87151;">Discount's </h3>
      <p style="color: white;">discounts from 10% to 50% in public and private events and whene buying more than 4 products</p>
      </div>
    </div>
    <div class="col-sm">
      <div class="feature-box">
      <img class="status_img" src="asset/image/logo.png" alt="">
      <h3 style="color: #D87151;">Efficiency's</h3>
      <p style="color: white;">Provide appopriate design in quality, durability and unique of thier kind, Commitment and accuracy in final delivery .</p>
 
      </div>
    </div>
    <div class="col-sm">
      <div class="feature-box">
      <img class="status_img"src="asset/image/logo.png" alt="">
      <h3 style="color: #D87151;">Update's Every Year</h3>
      <p style="color: white;">Update's to provide the latest Cultural, Arab and Ottoman designs in  home furniture , office ane interior decoration .</p>
  
      </div>
    </div>
    <div class="col-sm">
      <div class="feature-box">
      <img class="status_img" src="asset/image/logo.png" alt="">
      <h3 style="color: #D87151;">After Sale</h3>
      <p style="color: white;">Provide or solling sevieces such as renovation of product, maintenance and product installation with accurate and eefficient customer .</p>
  
      </div>
    </div>
  </div>
  </div>
</div>
<!-- end Status -->

<!-- start footer -->
<div id="footer" class="footer">
  <div class="container">
    <div class="row">
      <div class="col-sm">
        <h5 style="color: white;"> <img class="nav_logo" src="asset/image/logo.png" alt="..."> Art Design Company</h5>
        <h6 class="text-footer">One of the leading companies that are interested in trading home , We Give you Easy Way to Shopping And Buy Any Time and Any Where .Just Register Or Login To Enjoin and Buy Amazing Products We Have .</h6>
        <div class="lo-social">
          <a class="links_footer" href="#"><i class="fa fa-facebook"></i></a>
          <a href="#" class="links_footer"><i class="fa fa-google"></i></a>
          <a href="#" class="links_footer"><i class="fa fa-twitter"></i></a>
          <a href="#" class="links_footer"><i class="fa fa-instagram"></i></a>
        </div>
      </div>
      <!-- <div class="col-sm">
        <a class="links_footer" href="#" >Facebook - Circle Company</a><br>
        <a class="links_footer" href="#" >Facebook - Dezone Company</a><br>
        <a class="links_footer" href="#" >Facebook - Art Design Company</a>
        
      </div> -->
      <div style="direction:rtl;" class="col-sm">
        <div  class="back-to-top">
            <a id="a_scroll" href="#top"><i class="fa fa-angle-up"></i></a>
        </div>
      </div>
    </div>
  </div>
    <h6 style="padding: 0;text-align: center;color:black;margin-top:20px;">Copyright © 2022 Art Design .Com, Ltd. All Rights Reserved.</h6>
</div>

<!-- end footer -->



<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="asset/js/active.js"></script>

<script>
          let a  = document.querySelector('#a_scroll') ;
                a.onclick = function () {
                    window.scrollTo({
                        top: 0,
                        behavior: "smooth",
                    });
                }
        </script>

<script>
  $(document).ready(function(){


  
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (xhttp.readyState == 4 && xhttp.status == 200) {
          console.log(xhttp.responseText);
        }
      };
   
  

    $('img.img_head').slideDown( function(){
      $('img.img_head').fadeOut(1000, function(){
        $('img.img_head').fadeIn(2000);  
      });
      $('div.head-text').fadeOut(2000, function(){
        $('div.head-text').fadeIn(1000);
      });
    });

   
    $('div.alerts').slideToggle(5000, function(){
      $('div.alerts').hide(5000);
    });
    
    $('div.main_category').fadeOut(1000, function(){

      $('h3').fadeOut(1000, function(){
        $('h3').fadeIn(2000, function(){
          $('h3').fadeOut(500, function(){
            $('h3').fadeIn(500);
          });
        });
      });
      $('div.card').fadeOut();
      $('div.main_category').slideDown(2000, function(){
        $('div.card').fadeIn(3000);
        $('div.card').css(
          'box-shadow' , '5px 5px 30px gray'
        )
      });
      
    });

    $('#c1').mouseover(function(){
        $('#c1').css(
          'box-shadow' , '0px 0px 50px gray' ,
          'transition' , '1s'
        );
    });

    $('#c1').mouseleave(function(){
        $('#c1').css(
          'box-shadow' , '5px 5px 30px gray' ,
          'transition' , '1s'

        );
    });

    $('#c2').mouseover(function(){
        $('#c2').css(
          'box-shadow' , '0px 0px 50px gray' ,
          'transition' , '1s' 
        );
    });

    $('#c2').mouseleave(function(){
        $('#c2').css(
          'box-shadow' , '5px 5px 30px gray' ,
          'transition' , '1s'


        );
    });


    $('#c3').mouseover(function(){
        $('#c3').css(
          'box-shadow' , '0px 0px 50px gray' ,
          'transition' , '1s'
        );
    });

    $('#c3').mouseleave(function(){
        $('#c3').css(
          'box-shadow' , '5px 5px 30px gray' ,
          'transition' , '1s'


        );
    });




  });
</script>
</body>
</html>