<?php 


$query = "SELECT * FROM `contact`";
$contact = mysqli_query($conn, $query);

// $result = mysqli_query($conn, $query);
if(! $contact){
    die("erorr query !!");
    
}

?>

     