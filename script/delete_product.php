<?php 

include ('../common.php');


$query = "DELETE FROM products WHERE Pro_id =" . $_GET['id'];

$result = mysqli_query($conn, $query);

if ($result) {
    header('Location: ../admin_products.php');
}

?>