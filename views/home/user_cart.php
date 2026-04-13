<?php
require ('../../common.php');




if(isset($_GET['remove'])) {
    $id = $_GET['remove'];
    foreach($_SESSION['cart'] as $k => $part){
        if($id == $part['id']){
            unset($_SESSION['cart'][$k]);
        }
    }

}

if (isset($_GET['empty'])) {
    unset($_SESSION['cart']);
    $total = 0;
}

if(isset($_POST['submit2'])){
    unset($_SESSION['cart']);
    $total = 0;
    header('Location: ../home/user_home.php');
}

if(isset($_POST['submit1'])){
    $id_ = $_POST['id'];
    $email = $_SESSION['email'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $total_  = $_POST['total'];
    $payment = $_POST['payment'];
    $delivery = $_POST['delivery'];

    
    
    $num = '<sript>prompt("insert card number :");</sript>';

    echo $num ;

    $balance = "SELECT `card_balance` FROM `custom_card` WHERE `custom_email` = '".$_SESSION['email']."'";
    $result_1 = mysqli_query($conn, $balance);

    while ($row = mysqli_fetch_array($result_1)) {

        if ($row['card_balance'] <= $total_) {
            $err = 'please try again latter you dont have balance !';
            header("Location: ../home/user_home.php?header=" . $err);
        }

        $query_1 = "UPDATE `custom_card` SET `card_balance` = card_balance - ". $total_ ." WHERE `custom_card`.`custom_email` LIKE '".$email."'";
        $result = mysqli_query($conn, $query_1);
        if(! $result){
    
            echo '<script>alert("please try again !")</script>';
            die("erorr query !!");
            
        }
    }
 

    $sql = "INSERT INTO `orders` (`Id_order`, `Cart_id`, `Email`, `Delivery_type`, `Req_total`, `Payment_method`, `date_order`) VALUES (NULL, '". $id_ ."', '". $email ."', '". $delivery ."', '". $total_ ."', '". $payment ."', '". date('y-m-d') ."')";
    $excute = mysqli_query($conn, $sql);
    

    $query = "INSERT INTO `shopping` (`Cart_id`, `email`, `pro_name`, `pro_price`, `Cart_price`, `date`) VALUES ('". $id_ ."', '". $email ."', '". $name ."', '". $price ."', '". $total_ ."', '". date('y-m-d') ."')";
    $result = mysqli_query($conn, $query);
    if(! $result){
        die("erorr query !!");
        
    } else {
        unset($_SESSION['cart']);
        $total = 0;       
        $success = 'Success Order'; 
        header("Location: ../home/user_home.php?header=" . $success);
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
    <title>Cart</title>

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



<!-- start table cart -->

<div class="table_cart">
    <div class="container">
        <div style="margin-top: 20px;" class="row">
            <div class="col">
                <h3 style="color: #D87151; margin-bottom: 10p;">Cart</h3>
            </div>
            <div style="margin-right: 20%;" class="col">
                <a style="width: 200px;height:40px; margin-bottom: 10px;" href="../home/user_home.php" class="btn btn-primary">Continue Shopping</a>
                <a style="width: 120px;height:40px; margin-bottom: 10px;" href="../home/user_cart.php?empty=1" class="btn btn-danger">Delete All</a>
            </div>
        </div>
        <div class="container">
        <div class="row">
            <div class="col">
                <table class="table">
                    <thead class="table-dark">
                     <?php $id_cart = rand(100,10000); ?>
                        <th scope="col">Cart ID : <?php echo $id_cart; ?></th> 
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4">
                                <table style="color:black;" class="table">
                                    <thead>
                                        <th scope="col">Name</th> 
                                        <th scope="col">Price</th>
                                        <th scope="col">Delete</th>
                                    </thead>
                                    <tbody>
                                       <?php if(isset($_SESSION['cart'])){ $total = 0;?>
                                            <?php foreach($_SESSION['cart'] as $k => $item){ 
                                                $total = $total + $item['price'];
                                                ?>
                                                    <tr>
                                                        <td><?php echo $item['name']; ?></td>
                                                        <td><?php echo $item['price']; ?> $</td>
                                                        <td><a href="../home/user_cart.php?remove=<?php echo $item['id']; ?>"><i class="fa fa-close"></i></a></td>
                                                    </tr>
                                                    

                                                <?php 
                                               array_push($item['total'], $item['price']);
                                            } ?>
                                        <?php } else {
                                            ?>
                                            <tr>
                                                <td><?php echo "<h4>No Index</h4>" ?></td>
                                            </tr>
                                            <?php
                                        } ?>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                           <?php
                                                       
                            ?>
                            <td style="font-weight: bold;" class="table-dark">Total : <?php if(isset($_SESSION['cart'])){echo $total;}else{echo "0";} ?> $</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <form action="../home/user_cart.php" method="POST">
        <input name="name" value="<?php
        if(isset($_SESSION['cart'])) {
            foreach($_SESSION['cart'] as $k => $item){     
                echo $item['name'] . "\n" . ""; 
            }
        }
         ?>" type="hidden" class="inp2_contact form-control"  placeholder="Name">   
             <input name="price" value="<?php
            if(isset($_SESSION['cart'])) {
                foreach($_SESSION['cart'] as $k => $item){ 
                    echo $item['price'] . "$ \n" . ""; 
                    
                } 
            }
         ?>" type="hidden" class="inp2_contact form-control"  placeholder="Name">  
        <input name="id" value="<?php echo $id_cart ?>" style="width: 250px;" type="hidden" class="inp2_contact form-control"  placeholder="Name">
        <input name="total" value="<?php echo $total ?>" style="width: 250px;" type="hidden" class="inp2_contact form-control"  placeholder="Name">
        <div class="row">
            <div class="col-sm">
                <select name="payment" class="selection1 form-control">
                    <option>Payment</option>
                    <option>Cash</option>
                    <option>Visa Card</option>
                </select>
            </div>
            <div class="col-sm">
                <select name="delivery" class="selection2 form-control">
                    <option>Type Of Delivery</option>
                    <option>Local</option>
                    <option>International</option>
                </select>
            </div>
        </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <button name="submit1" style="margin-top: 20px;width: 120px;height:40px;" type="submit" class="btn btn-success">Buy</button>
                <button name="submit2" style="margin-top: 20px; margin-left: 30px;width: 120px;height:40px;" type="submit" class="btn btn-danger">Cancel</button>
            </div>
        </div>
    </form>
    </div>
</div>

<!-- end table cart -->


  </div>



<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../../asset/js/jquery-3.6.0.min.js"></script>
<!-- Popper -->
<!-- <script src="../../asset/js/popper.min.js'"></script> -->
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<!-- Active -->
<script src="asset/js/active.js"></script>
</body>
</html>