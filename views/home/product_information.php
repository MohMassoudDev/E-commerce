<?php
require ('../../common.php');

$query = "SELECT * FROM `products` WHERE `Pro_id` = '" . $_GET['id'] ."'";
$result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

if (isset($_POST['add_cart'])) {
//    session_destroy();

    $_SESSION['cart'][] = array(
        'id' => rand(100,10000),
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'total' => array(),
    );
    
    header('Location: ../home/user_cart.php');
}

if (isset($_POST['search'])) {
    header('Location: ../home/product_information.php?search='.$_POST['searching'].'');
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
    <link rel="icon" href="../../asset/image/logo.png">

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
<!-- start navbar-->
<?php include ('../home/layout/navbar.php')  ?>

<!-- end navbar-->
<!-- end navbar-->

<!-- start head body -->

<div class="header">
    <div class="container">
        <div class="row">
            <div class="col-md col-lg ">
                <ul class="ul_header">
                    <li><a class="links_header" href="../home/user_cart.php" >Carts</a></li>
                    <li><a class="links_header" href="../home/user_home.php" >Category</a></li>
                    <li><a class="links_header" href="../home/user_orders.php" >Order</a></li>
                    <li><a href="../home/user_cart.php" style="width: 220px;height:40px;color: white;background-color: #D87151;font-size:18px;" class="btn">Shoppings <i class="fa fa-shopping-cart fa-fw"></i> <span style="padding:3px;border-radius:25px;background-color:white;color:#D87151;font-weight:bold;font-size:15px;"><?php if(isset($_SESSION['cart'])){echo count($_SESSION['cart']);}else{echo "0";} ?></span></a></li>
                </ul>
            </div>
            <div class="col-md col-lg">
                <form action="" method="POST">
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

<div style="margin-top: 40px;margin-bottom: -70px;" class="head_body">
  <div class="container">
 
    <div class="row">
    <?php 
            // if record there or not 
            while($row = mysqli_fetch_array($result)) {
                    // echo $row['cat_id'];

                    $_SESSION['name'] = $row['cat_name'];
                    ?>
                  
                    <div class="col-md">
                        <img style="width: 100%;" name="image" class="img_head" src="<?php echo "../../" . $row['Pro_img'] ?>" alt="">
                    </div>
                    <div class="col-md">
                        <h2 style="color: #D87151;"><?php echo $row['Pro_name'] ?></h2>
                        <br>
                        <h6  style="color: gray;margin-bottom:10%;"><?php echo $row['Pro_desc'] ?></h6>
                        <h4  style="color: black;">Price : <?php echo $row['Pro_price'] ?> $</h4>
                        
                        <div class="footer_information">
                            <div class="row">
                                <div class="col-sm">
                                    <form action="../home/product_information.php" method="POST">
                                        <input name="name" value="<?php echo $row['Pro_name'] ?>" style="width: 250px;" type="hidden" class="inp2_contact form-control"  placeholder="Name">
                                        <input name="price" value="<?php echo $row['Pro_price'] ?>" style="width: 250px;" type="hidden" class="inp2_contact form-control"  placeholder="Name">
                                        <button name="add_cart" type="submit" class="btn btn-primary">Add To Cart</button>
                                    </form>
                                </div>
                                <div class="col-sm">
                                    <h5 style="color: gray;"><?php echo $row['Pro_trade_mark'] ?></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
      <?php 
            }
      ?>
    </div>
  
  </div>
</div>

<!-- end head body -->


<!-- start items1 body -->

<?php 



$sql = "SELECT * FROM `products` WHERE `cat_name` = '" . $_SESSION['name'] ."'";
$result = mysqli_query($conn, $sql);
if(! $result){
    die("erorr query !!");
    
}

?>

<div class="items">
    <div class="container">
         <div class="title_items">
            <span class="span_title">Products Suggestions</span>
        </div>
        <div class="row">
        <?php 
            // if record there or not 
            while($ro = mysqli_fetch_array($result)) {
                    // echo $row['cat_id'];
                    ?>
                    
                    <div class="col-sm">
                        <div class="card">
                          <form action="../home/product_information.php?id=<?php echo $ro['Pro_id']; ?>" method="POST">
                                <img name="img" src="<?php echo "../../". $ro['Pro_img'] ?>" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h5 name="name" class="card-title">Name : <?php echo $ro['Pro_name']; ?></h5>
                                    <h5 class="card-title">Description :</h5>
                                    <p style="height: 60px;" name="desc" class="card-text"><?php echo $ro['Pro_desc']; ?></p>
                                    <h5 name="price" class="card-title">Price : <?php echo $ro['Pro_price']; ?> $</h5>
                                    <input name="submit" type="submit" class="btn btn-primary" value="Show Details">
                                </div>
                          </form>
                        </div>
                    </div>
                    
                <?php  
            } 
        ?>
         <!--   <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-14.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Rooms</h5>
                        <p class="card-text">Features a range of brilliant rooms including childrin's roomms and living roomms with tasteful that suit you .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-13.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sofa</h5>
                        <p class="card-text">Contains a rang of luxury and mmodern seating kits that are stained around and gives extra touches for you'r modern .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-19.jpg" class="card-img-top" alt="...">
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
                    <img src="../../asset/image/img-14.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Rooms</h5>
                        <p class="card-text">Features a range of brilliant rooms including childrin's roomms and living roomms with tasteful that suit you .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-13.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sofa</h5>
                        <p class="card-text">Contains a rang of luxury and mmodern seating kits that are stained around and gives extra touches for you'r modern .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-19.jpg" class="card-img-top" alt="...">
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
                    <img src="../../asset/image/img-14.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Rooms</h5>
                        <p class="card-text">Features a range of brilliant rooms including childrin's roomms and living roomms with tasteful that suit you .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-13.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sofa</h5>
                        <p class="card-text">Contains a rang of luxury and mmodern seating kits that are stained around and gives extra touches for you'r modern .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-19.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Dinner Table</h5>
                        <p class="card-text">Contains a Dinner Table set of trend that fit the mixe and totals of around the simplest designs of wonderful .</p>
                        <a href="#" class="btn btn-primary">See More</a>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>

<!-- end items1 body -->



<?php include ('../home/layout/footer.php'); ?>




<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../../asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="../../asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="../../asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="../../asset/js/active.js"></script>
</body>
</html>