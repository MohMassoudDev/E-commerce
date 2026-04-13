<?php
require ('../../common.php');

$email_address = $_SESSION['email'];

if(empty($email_address))
{
  header("location: ../../index.php");
}

$query = "SELECT * FROM `categories`";
$result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}

if (isset($_GET['login'] )) {
    if ($_GET['login'] = "true") {
        echo '<script>alert("Sucessfully Register ")</script>';
    }
    
}

if (isset($_POST['searching'])) {
    if ($_POST['search'] == "") {
        echo "<h6><div class='alert alert-danger'><strong>Warning!</strong> please write something !! </div></h6>" ;
    } else {
        if (isset($_POST['search'])) {
            header('Location: ../home/user_products.php?header="'.$_POST['searching'].'"');
        } 
        header('Location: ../home/user_products.php?header='.$_POST['search'].'');
    }
    
}

if (isset($_GET['header'])) {
    echo '<script>alert("'. $_GET['header'] .'")</script>';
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
    <title>Home</title>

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
<?php include ('../home/layout/navbar.php')  ?>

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
                        <input name="search" type="text" class="input_search form-control" placeholder="Search...">
                        <input class="btn_search fa fa-search" type="submit" name="searching" value="Search">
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
        <?php 
        while($row = mysqli_fetch_array($result)) {
            // echo $row['cat_id'];
            ?> 
            <div style="margin-top: 20px;" class="title_items">
                <span class="span_title"><?php echo "". $row['cat_name'] . ' |'; ?></span>
                <a href="../home/home_furnishings.php?name_cat=<?php echo $row['cat_name']; ?>" class="span_see_more">See More</a>
            </div>
            <div class="row">
                <div class="col-sm">
                    <div  class="card">
                        <img style="height: 300px;" src="<?php echo "../../". $row['cat_img']; ?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?php $row['cat_name']; ?></h5>
                            <p class="card-text"><?php echo $row['cat_desc']; ?></p>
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