<?php
require ('../../common.php');




$query = "SELECT * FROM `products`";
$result = mysqli_query($conn, $query);
if(! $result){
    die("erorr query !!");
    
}


//mysqli_free_result($result);

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Report Products</title>

    <!-- Favicon -->
    <link style="border-radius: 10px;" rel="icon" href="../../asset/image/logo.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="../../asset/css/style.css">
    <link rel="stylesheet" href="../../asset/css/scroll.css">
    <link rel="stylesheet" href="../../asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../asset/css/font-awesome.min.css">

    
</head>
<body>

    <!-- start navbar-->
<nav class="navbar navbar-expand-lg navbar-dark ">
      <div class="container">
      <div class="nav_logo"></div>
      <a href="../Admin/admin_index.php" class="navbar-brand"><img class="nav_logo" src="../../asset/image/logo.png" alt=""> Art Design Company</a>
      

      <button type="button" class="navbar-toggler" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent" style="margin-left: 60%;">

      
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
                </ul>
            </div>
            
        </div>
        
    </div>
</div>

<!-- start table cart -->

<div class="table_orders">
    <div class="container">
        <h3 style="color: #D87151; margin-bottom: 10p;">Sales report for each product</h3>
        <div class="row">
            <div class="col-sm">
                <table class="table ">
                    <thead>
                        <tr style="font-size: 17px;color:black;">
                        <th scope="col">Product Name</th>
                        <th scope="col">Product Image</th>
                        <th scope="col">Price</th>
                        <th scope="col">count sales</th>
                        <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                    <?php 
                                            // if record there or not 
                                            while($row = mysqli_fetch_array($result)) {
                                                    // echo $row['cat_id'];
                                                    ?>
                                                    <tr>                                              
                                                        <td><?php echo $row['Pro_name']; ?></td>
                                                        <td><img style='width: 150px; height: 150px; border-radius: 5px;' src="<?php echo '../../' . $row['Pro_img'] ?>"></td>
                                                        <td><?php echo $row['Pro_price'] . " $"; ?></td>
                                                        <?php 
                                                            $price = $row['Pro_price'];

                                                            $sql = "SELECT COUNT(pro_name) AS counts FROM `shopping` WHERE `pro_name` LIKE '%".$row['Pro_name']."%'";
                                                            $res = mysqli_query($conn, $sql);
                                                            if(! $res){
                                                                die("erorr query !!");
                                                                
                                                            }
                                                            while($item = mysqli_fetch_array($res)) {

                                                                $total = $item['counts'] * $price ;

                                                                ?>
                                                                    <td><?php echo $item['counts']; ?></td>

                                                                    
                                                                    <td><?php echo $total . " $";  ?></td>
                                                                <?php

                                                            }

                                                        ?>
                                                  
                                                    </tr>
                                                <?php  


                                            } 
                                        ?>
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