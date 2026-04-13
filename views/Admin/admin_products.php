<?php
include ('../../common.php');


if (isset($_POST['update'])) {
    header('Location: ../Admin/admin_product_update.php');
}


$query = "SELECT * FROM `products`";
$result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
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
    <title>Products</title>

    <!-- Favicon -->
    <link style="border-radius: 10px;" rel="icon" href="../../asset/image/logo.png">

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
      <a href="../Admin/admin_index.php" class="navbar-brand"><img class="nav_logo" src="../../asset/image/logo.png" alt=""> Art Design Company</a>
      

      <button type="button" class="navbar-toggler" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent" style="margin-left: 60%;">
      <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="../Admin/admin_index.php" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown">Message <span class="fa fa-envelope fa-fw"></span> </i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <?php 
                // if record there or not 
                include ('../../script/mails.php');
                while($row = mysqli_fetch_array($contact)) {
                        // echo $row['cat_id'];
                        ?>
                    <a href="../Admin/admin_message_details.php?id=<?php echo $row['id']; ?>" class="dropdown-item"><?php echo "<i style='color: #D87151;' class='fa fa-envelope fa-fw'></i> " . $row['date'] . " <br>From : " . $row['name'] . " <br>" . $row['email']  ?></a>
              <?php  
                }
              ?>
            
          </li>
        </ul>
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="../Admin/admin_index.php" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"> <?php echo $_SESSION['f_name'] . " " . $_SESSION['l_name'];?> <img class="nav_logo" src="<?php echo '../../' .  $_SESSION['image'] ;?>" alt=""></i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <a href="../Admin/admin_profile.php" class="dropdown-item">Profile <i class="fa fa-user fa-fw"></i></a>
              <a href="../Admin/admin_profile_update.php" class="dropdown-item">Setting <i class="fa fa-gear fa-fw"></i></a>
              <div class="dropdown-divider"></div>
              <a href="../../script/log_out.php" class="dropdown-item">Log out <i class="fa fa-sign-out fa-fw"></i></a>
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
                <li><a class="links_header" href="../Admin/admin_index.php" ><i class="fa fa-home"></i> Dashbaord</a></li>
                    <li><a class="links_header" href="../Admin/admin_category.php" >Category</a></li>
                    <li><a class="links_header" href="../Admin/admin_products.php" >Products</a></li>
                    <li><a class="links_header" href="../Admin/admin_orders.php" >Orders</a></li>
                    <li><a class="links_header" href="../Admin/admin_report_pro.php" >Report Products</a></li> 
                </ul>
            </div>
            
        </div>
        
    </div>
</div>
<!-- end head body -->

<!-- start table cart -->

<div class="table">
    <div class="container">
    <div class="row">
            <div class="col-sm">
                <a href="../Admin/admin_product_insert.php" style="margin-top: 20px;" type="button" class="btn btn-success">Insert</a>   
            </div>
        </div>
        <div class="row">
    
            <div class="col">
                <table class="table">
                    <thead class="table">
                        <th style="color: #D87151; margin-bottom: 10p; margin-top: 5%;" scope="col">Products</th>  
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4">
                                <table class="table mb-0">
                                    <thead style="text-align: center;">
                                        <th scope="col">ID</th> 
                                        <th scope="col">Name</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Picture</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Trade Mark</th>
                                        <th scope="col">Operations</th>
                                    </thead>
                                    <tbody> 
                                        <?php 
                                            // if record there or not 
                                            while($row = mysqli_fetch_array($result)) {
                                                    // echo $row['cat_id'];
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $row['Pro_id']; ?></td>
                                                        <td><?php echo $row['Pro_name']; ?></td>
                                                        <td><?php echo $row['Pro_desc']; ?></td>
                                                        <td><?php echo $row['Pro_price']; ?></td>
                                                        <td><img style='width: 150px; height: 150px; border-radius: 5px;' src="<?php echo '../../' . $row['Pro_img'] ?>"></td>
                                                        <td><?php echo $row['cat_name']; ?></td>
                                                        <td><?php echo $row['Pro_trade_mark']; ?></td>
                                                        <td>
                                                            <center>
                                                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                                                                    <input name="update" style="margin-top: 5%;" type="submit" class="btn btn-primary" value="Update">
                                                                </form>
                                                                <a href="../../script/delete_product.php?id='<?php echo $row['Pro_id']; ?>'" style="margin-top: 5%;cursor:pointer;"  class="btn btn-danger">Delete</a>

                                                            </center>
                                                        </td>
                                                    </tr>
                                                <?php  


                                            } 
                                        ?>
                                       
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
      
    </div>
</div>

<!-- end table cart -->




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