<?php
require ('../../common.php');

 
if(isset($_GET['name_cat'])){
    $query = "SELECT * FROM `products` WHERE `cat_name` LIKE '" . $_GET['name_cat'] ."'";
    $result = mysqli_query($conn, $query);
    if(! $result){
        die("erorr query !!");
    }   
} 

if (isset($_GET['search'])) {
    $query = "SELECT * FROM `products` WHERE `Pro_name` LIKE '" . $_GET['search'] ."%'";
    $result = mysqli_query($conn, $query);
    if(! $result){
        die("erorr query !!");
    }else if (mysqli_fetch_array($result) == 0){
        $no_result = 'No Result Please Try Again !';
    }
} 

if (isset($_POST['submit'])) {
    $query = "SELECT * FROM `products` WHERE `Pro_name` LIKE '" . $_POST['searching'] ."%'";
    $result = mysqli_query($conn, $query);
    if(! $result){
        die("erorr query !!");
    } else if (mysqli_fetch_row($result) == 0){
        $no_result = 'No Result Please Try Again !';
    }
} 

if (isset($_POST['search'])) {
    header('Location: ../home/user_products.php?header=' . $_POST['searching']);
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
    <title><?php if (isset($_GET['search'])) {echo $_GET['search'];} elseif ($_GET['name_cat']) {echo $_GET['name_cat'];}?></title>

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
                    <li><a href="../home/user_cart.php" style="width: 220px;height:40px;color: white;background-color: #D87151;font-size:18px;" class="btn">Shopping <i class="fa fa-shopping-cart fa-fw"></i> <span style="padding:3px;border-radius:25px;background-color:white;color:#D87151;font-weight:bold;font-size:15px;"><?php if(isset($_SESSION['cart'])){echo count($_SESSION['cart']);}else{echo "0";} ?></span></a></li>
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


<!-- start items1 body -->

<div class="items">
    <div class="container">
         <div class="title_items">
            <span class="span_title"><?php if (isset($_GET['search'])){echo $_GET['search'];} else if(isset($_GET['name_cat'])){ echo $_GET['name_cat']; } else {echo "<h3>No Result !</h3>";}   ?></span>
        </div>
       
        <div class="row">
        <?php 
            // if record there or not 
            while($row = mysqli_fetch_array($result)) {
                    // echo $row['cat_id'];
                    
                    ?>
                    
                    <div class="col-sm-6 col-xl-4">
                        <div class="card">
                          <form action="../home/product_information.php?id=<?php echo $row['Pro_id']; ?>&category=<?php echo $row['cat_name']; ?>" method="POST">
                                <img name="img" src="<?php echo "../../". $row['Pro_img'] ?>" class="card-img-top" alt="...">
                                <div  class="card-body">
                                    <h5 name="name" class="card-title">Name : <?php echo $row['Pro_name']; ?></h5>
                                    <h5  class="card-title">Description :</h5>
                                    <p style="height: 60px;" name="desc" class="card-text"><?php echo $row['Pro_desc']; ?></p>
                                    <h5 name="price" class="card-title">Price : <?php echo $row['Pro_price']; ?> $</h5>
                                    <input name="submit" type="submit" class="btn btn-primary" value="Show Details">
                                </div>
                          </form>
                        </div>
                    </div>
                    
                <?php  
                
            } 
            
        ?>
        </div>
    </div>
</div>

<!-- end items1 body -->

<!-- start items1 body -->

<!-- <div class="items">
    <div class="container">
         <div class="title_items">
            <span class="span_title">Home furniture</span>
        </div>
        <div class="row">
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-14.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Rooms</h5>
                        <p class="card-text">Features a range of brilliant rooms including childrin's roomms and living roomms with tasteful that suit you .</p>
                        <a href="../../product_information.php" class="btn btn-primary">Show Details</a>
                    </div>
                </div>
            </div>
            <div class="col-sm">
                <div class="card">
                    <img src="../../asset/image/img-13.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sofa</h5>
                        <p class="card-text">Contains a rang of luxury and mmodern seating kits that are stained around and gives extra touches for you'r modern .</p>
                        <a href="../../product_information.php" class="btn btn-primary">Show Details</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div> -->

<!-- end items1 body -->

<!-- Start botton number -->

<!-- <div class="botton_number">
    <div class="container">
        <div class="row">
            <div class="col-sm">
                <center>
                <ul class="ul_header">
                    <li><a class="links_header" href="#" ><i class="fa fa-angle-left"></i> Previous</a></li>
                    <li><a class="links_header" href="#" >1</a></li>
                    <li><a class="links_header" href="#" >2</a></li>
                    <li><a class="links_header" href="#" >3</a></li>
                    <li><a class="links_header" href="#" >4</a></li>
                    <li><a class="links_header" href="#" >5</a></li>
                    <li><a class="links_header" href="#" >6</a></li>
                    <li><a class="links_header" href="#" >7</a></li>
                    <li><a class="links_header" href="#" >8</a></li>
                    <li><a class="links_header" href="#" >9</a></li>
                    <li><a class="links_header" href="#" >10</a></li>
                    <li><a class="links_header" href="#" >Next <i class="fa fa-angle-right"></i></a></li>
                </ul>
                </center>
            </div>
        </div>
    </div>
</div> -->

<!-- End botton number -->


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
<script>
    window.reload();
</script>
</body>
</html>