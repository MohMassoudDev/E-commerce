<?php



include ('../common.php');




if (empty($_POST['email']) || empty($_POST['password'])) {

  $err = 'please insert Email and password !';
  header('location: ../login.php?header='.$err);

  // check valid password
}

if(isset($_POST['submit']))
{
   if (empty($_POST['password'])){
  
      $err = 'please insert password !';
      header('location: ../login.php?header='.$err);
  
        // check valid email 
    } elseif (empty($_POST['email']) ){
  
      $err = 'please insert email !';
      header('location: ../login.php?header='.$err);
  
    } elseif (empty($_POST['email']) && empty($_POST['password'])){

      $err = 'please insert email and password !';
      header('location: ../login.php?header='.$err);
    }

    $email  = $_POST['email'];
    $password = $_POST['password'];
    
    // checking email and password
    $query = "SELECT * FROM `user` WHERE `email` = '" . $email ."' AND `password` = '" . $password ."'";
    $result= mysqli_query($conn, $query);
    if(mysqli_num_rows($result)> 0) {


        while($row = mysqli_fetch_assoc($result)) {
            if($row['status'] == 1) {
                session_start();
                $_SESSION['email']=$email;
                $_SESSION['f_name']=$row['f_name'];
                $_SESSION['l_name']=$row['l_name'];
                $_SESSION['password']=$row['password'];
                $_SESSION['image']=$row['user_img'];
                header("location: ../views/Admin/admin_index.php");
            } else {
                session_start();
                $_SESSION['email']=$email;
                $_SESSION['f_name']=$row['f_name'];
                $_SESSION['l_name']=$row['l_name'];
                $_SESSION['password']=$row['password'];
                $_SESSION['image']=$row['user_img'];
                $_SESSION['visa']=$row['visa_card'];
                $_SESSION['phone']=$row['phone'];
                $_SESSION['address']=$row['address'];
                header("location: ../views/home/user_home.php");
            }
        }

     } else {

     $err = 'Erorr Login ';
      header('Location: ../login.php?header='.$err);

    }
    
     mysqli_free_result($result);

   mysqli_close($conn);
    
}



?>

