<?php
include ('../../common.php');

$sql = "SELECT * FROM `orders` WHERE email = '".$_SESSION['email']."'";

$result = mysqli_query($conn, $sql);

if(! $result){
    die("erorr query !!");
    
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>Orders</title>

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
<nav class="navbar navbar-expand-lg navbar-dark ">
      <div class="container">
      <div class="nav_logo"></div>
      <a href="../home/user_home.php" class="navbar-brand"><img class="nav_logo" src="../../asset/image/logo.png" alt=""> Art Design Company</a>
     
      <button type="button" class="navbar-toggler" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" data-toggle="collapse" data-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent" style="margin-left: 60%;">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item dropdown">
            <a href="../home/user_home.php" class="nav-link dropdown-toggle" id="navbarDropdown" aria-expanded="false" aria-haspopup="true" role="button" data-toggle="dropdown"><?php echo $_SESSION['f_name'] . " " . $_SESSION['l_name'] . " ";?><img class="nav_logo" src="<?php echo '../../' . $_SESSION['image'] ;?>" alt=""></i></a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
              <a href="../home/user_profile.php" class="dropdown-item">Profile <i class="fa fa-user fa-fw"></i></a>
              <a href="../home/user_profile_update.php" class="dropdown-item">Setting <i class="fa fa-gear fa-fw"></i></a>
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
                    <li><a class="links_header" href="../home/user_cart.php" >Carts</a></li>
                    <li><a class="links_header" href="../home/user_home.php" >Category</a></li>
                    <li><a class="links_header" href="../home/user_orders.php" >Order</a></li>
                    <li><a href="user_cart.php" style="width: 220px;height:40px;color: white;background-color: #D87151;font-size:18px;" class="btn">Shoppings <i class="fa fa-shopping-cart fa-fw"></i> <span style="padding:3px;border-radius:25px;background-color:white;color:#D87151;font-weight:bold;font-size:15px;"><?php if(isset($_SESSION['cart'])){echo count($_SESSION['cart']);}else{echo "0";} ?></span></a></li>
                </ul>
            </div>
            <div class="col-md col-lg">
                <form action="" method="POST">
                     <div class="input-group mb-3">
                        <input name="search" type="text" class="input_search form-control" placeholder="Search">
                        <input class="btn_search fa fa-search" type="submit" name="searching" value="Search">
                     </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- end head body -->

<!-- start table cart -->

<div class="table_orders">
    <div class="container">
        <h3 style="color: #D87151; margin-bottom: 10p;">Orders</h3>
        <div class="row">
            <div class="col-sm">
                <table class="table table-dark">
                    <thead>
                        <tr style="font-size: 17px;color:#ddd;">
                        <th scope="col">Cart ID</th>
                        <th scope="col">Total</th>
                        <th scope="col">Type Delivery</th>
                        <th scope="col">Payment</th>
                        <th scope="col">Date</th>
                        <th style="text-align: center;" scope="col">Operations</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">

                        
                     
                    <?php  

                    if (isset($result)) {
                        while($row = mysqli_fetch_array($result)) {
                            ?>
                        <tr>
                            <td><?php echo $row['Cart_id']; ?></td>
                            <td><?php echo $row['Req_total'] . " $"; ?></td>
                            <td><?php echo $row['Delivery_type']; ?></td>
                            <td><?php echo $row['Payment_method']; ?></td>
                            <td><?php echo $row['date_order']; ?></td>
                            <td><?php if($row['Cart_id'] === 0) {echo 'No Index '; }?></td>
                            <td>
                                <center>
                                    <form action="../home/user_information_order.php?detail='<?php echo  $row['Cart_id'];?>'&Delivery=<?php echo  $row['Delivery_type'];?>&Payment=<?php echo  $row['Payment_method'];?>" method="POST">
                                        <input name="update" style="margin-top: 5%;" type="submit" class="btn btn-primary" value="Show Detail">
                                    </form>

                                </center>
                            </td>
                        </tr>
                        <?php 
                        } 
                          
                            
                           
                                ?>
                                
                                
                                <?php

                            
                            } else {
                              ?>
                                    <td><?php echo 'No Index '; ?></td>

                                <?php
                            }

                        ?>
                        <!-- <tr>
                        <th scope="row">2</th>
                            <td>Jacob</td>
                            <td>Thornton</td>
                            <td>@fat</td>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td>@mdo</td>
                            <td>
                                <button type="button" class="btn_operation btn-primary">Show</button>
                                <button type="button" class="btn_operation btn-danger">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">3</th>
                            <td>Jacob</td>
                            <td>Thornton</td>
                            <td>@fat</td>
                            <td>Mark</td>
                            <td>Otto</td>
                            <td>@mdo</td>
                            <td>
                                <button type="button" class="btn_operation btn-primary">Show</button>
                                <button type="button" class="btn_operation btn-danger">Delete</button>
                            </td>             
                        </tr> -->
                    </tbody>
                    </table>
            </div>
        </div>
        <a href="../home/user_home.php" style="margin-top: 20px;" class="btn btn-secondary">Back</a>
    </div>
</div>
<!-- end table cart -->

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