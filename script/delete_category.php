<?php 

include ('../common.php');


$query = "DELETE FROM categories WHERE cat_id =" . $_GET['id'];

$result = mysqli_query($conn, $query);

if ($result) {
    header('Location: ../admin_category.php');
}

?>