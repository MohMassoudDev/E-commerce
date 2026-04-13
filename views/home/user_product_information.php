<?php
require ('common.php');


if (isset($_POST['searching'])) {
    if ($_POST['search'] == "") {
        echo "<h6><div class='alert alert-danger'><strong>Warning!</strong> please write something !! </div></h6>" ;
    } else {
        if (isset($_POST['search'])) {
            header('Location: ../home/home_furnishings.php?name_cat="'.$_POST['searching'].'"');
        } 
        header('Location: ../home/home_furnishings.php?search='.$_POST['search'].'');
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
    <title>information - product</title>

    <!-- Favicon -->
    <link rel="icon" href="asset/image/logo.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="../../asset/css/style.css">
    <link rel="stylesheet" href="../../asset/css/scroll.css">
    <link rel="stylesheet" href="../../asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../asset/css/font-awesome.min.css">
</head>

<body>


<!-- start body-->
<div class="">
    
</div>
<!-- start navbar-->
<nav class="navbar navbar-expand-lg navbar-dark ">
      <div class="container">
      <div class="nav_logo"></div>
      <a href="user_home.php" class="navbar-brand"><img class="nav_logo" src="asset/image/logo.png" alt=""> Art Design Company</a>
     
      <button type="button" class="navbar-toggler" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent" style="margin-left: 60%;">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"><?php echo $_SESSION['f_name'] . " " . $_SESSION['l_name'] . " ";?><img class="nav_logo" src="<?php echo $_SESSION['image'] ;?>" alt=""></i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <a href="user_profile.php" class="dropdown-item">Profile <i class="fa fa-user fa-fw"></i></a>
              <a href="user_profile_update.php" class="dropdown-item">Setting <i class="fa fa-gear fa-fw"></i></a>
              <div class="dropdown-divider"></div>
              <a href="script/log_out.php" class="dropdown-item">Log out <i class="fa fa-sign-out fa-fw"></i></a>
            </div>
          </li>
        </ul>
      </div>
  </div>
</nav>
<!-- end navbar-->

<!-- start head body -->

<div class="header">
    <div class="container">
        <div class="row">
            <div class="col-md col-lg ">
                <ul class="ul_header">
                    <li><a class="links_header" href="user_cart.php" >Carts</a></li>
                    <li><a class="links_header" href="user_home.php" >Category</a></li>
                    <li><a class="links_header" href="user_orders.php" >Order</a></li>
                    <li><a href="user_cart.php" style="width: 220px;height:40px;color: white;background-color: #D87151;font-size:18px;" class="btn">Shoppings <i class="fa fa-shopping-cart fa-fw"></i> <span style="padding:3px;border-radius:25px;background-color:white;color:#D87151;font-weight:bold;font-size:15px;"><?php if(isset($_SESSION['cart'])){echo count($_SESSION['cart']);}else{echo "0";} ?></span></a></li>
                </ul>
            </div>
            <div class="col-md col-lg">
                <form action="../home/user_products.php?header=<?php echo $_POST['searching'] ?>" method="POST">
                     <div class="input-group mb-3">
                        <input name="searching" type="text" class="input_search form-control" placeholder="Search">
                        <input class="btn_search fa fa-search" type="submit" name="search" value="Search">
                     </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- end head body -->

<!-- start head body -->

<div class="head_body">
  <div class="container">
    <div class="row">
      <div class="col-md">
          <img class="img_head" src="asset/image/img-12.jpg" alt="">
      </div>
      <div class="col-md">
        <h2 style="color: #D87151;">Product Name</h2>
        <br>
        <h4 style="color: gray;">We Give you Easy Way to Shop Any Time and Any Where. <br> Just Register Or Login To Enjoin and Buy Amazing Products We Have.</h4>
        <h4 style="color: black;">Price: $5000</h4>
        
        <div class="footer_information">
            <div class="row">
                <div class="col-sm">
                    <button type="button" class="btn btn-primary">Insert To Cart</button>
                </div>
                <div class="col-sm">
                    <h5 style="color: gray;">Art Design Company</h5>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- end head body -->


<!-- start items1 body -->

<div class="items">
    <div class="container">
         <div class="title_items">
            <span class="span_title">Product Suggestions</span>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-14.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Rooms</h5>
                        <p class="card-text">Features a range of brilliant rooms including childrin's roomms and living roomms with tasteful that suit you .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-13.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sofa</h5>
                        <p class="card-text">Contains a rang of luxury and mmodern seating kits that are stained around and gives extra touches for you'r modern .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-19.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Dinner Table</h5>
                        <p class="card-text">Contains a Dinner Table set of trend that fit the mixe and totals of around the simplest designs of wonderful .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-14.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Rooms</h5>
                        <p class="card-text">Features a range of brilliant rooms including childrin's roomms and living roomms with tasteful that suit you .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-13.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sofa</h5>
                        <p class="card-text">Contains a rang of luxury and mmodern seating kits that are stained around and gives extra touches for you'r modern .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-19.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Dinner Table</h5>
                        <p class="card-text">Contains a Dinner Table set of trend that fit the mixe and totals of around the simplest designs of wonderful .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-14.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Rooms</h5>
                        <p class="card-text">Features a range of brilliant rooms including childrin's roomms and living roomms with tasteful that suit you .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-13.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sofa</h5>
                        <p class="card-text">Contains a rang of luxury and mmodern seating kits that are stained around and gives extra touches for you'r modern .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="asset/image/img-19.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Dinner Table</h5>
                        <p class="card-text">Contains a Dinner Table set of trend that fit the mixe and totals of around the simplest designs of wonderful .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- end items1 body -->



<!-- start footer -->
<div class="footer">
  <div class="container">
    <div class="row">
      <div class="col-xl-4">
        
        <h5 style="color: white;"> <img class="nav_logo" src="../../asset/image/logo.png" alt="..."> Art Design Company</h5>
        <h6 class="text-footer">Some Text example Some quick example text to build on the card title and make up the bulk of the card's content.</h6>
        <div class="lo-social">
          <a class="links_footer" href="#"><i class="fa fa-facebook"></i></a>
          <a href="#" class="links_footer"><i class="fa fa-google"></i></a>
          <a href="#" class="links_footer"><i class="fa fa-twitter"></i></a>
          <a href="#" class="links_footer"><i class="fa fa-instagram"></i></a>
        </div>
      </div>
      <div class="col-xl-4">
        <a class="links_footer" href="#" >links</a><br>
        <a class="links_footer" href="#" >links</a><br>
        <a class="links_footer" href="#" >links</a>
        
      </div>
    
    </div>
  </div>
  <div style="margin-top: 35px;" class="row">
    <div class="col">
    <p style="text-align: center;color:black;">Copyright © 2022 Art Design .Com, Ltd. All Rights Reserved.</p>

    </div>
    <div class="row">
    <div class="col-xl-3">
        <div id="back-to-top" class="back-to-top">
            <a class="links_footer" href="#top">
                <i class="fa fa-angle-up"></i>
              
            </a>
        </div>
      </div>
    </div>
  </div>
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
    $(document).ready(function(){

       
        $('div.alert').slideUp(7000, function(){

            $('.input_search.form-control').css(
               
               'box-shadow', '0px 0px 10px red'
           );
            
        });

        $('.input_search.form-control').css(
               'box-shadow', 'none'
           );

    });
</script>
</body>
</html>