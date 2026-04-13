<?php

include ('../common.php');



    

    $name     = $_POST['contact_name'];
    $email    = $_POST['contact_email'];
    $subject  = $_POST['contact_text'];
    $date     = date('y-m-d h:i:s');

    $sql = "INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `date`) VALUES (NULL, '" . $name ."', '" . $email ."', '" . $subject ."', '" . $date ."')";
    
    $result = mysqli_query($conn, $sql);
    if(! $result){
        die("erorr query !!");
        
    } else {
        header('Location: ../index.php');
    }



// $email = "admin@gmail.com";

// if (isset($_POST['submit'])) {

//     if (empty($_POST['contact_name'])) {
//         echo "Write you name";
//     }
//     if (empty($_POST['contact_email'])) {
//         echo "Write you Email";
//     }
//     if (empty($_POST['contact_text'])) {
//         echo "Write you Subject ";
//     }
    
//     if(isset($_POST['contact_name']) && isset($_POST['contact_email']) && isset($_POST['contact_text'])) {
//         $contact_name   = $_POST['contact_name'];
//         $contact_email  = $_POST['contact_email'];
//         $contact_text   = $_POST['contact_text'];

//         if (!empty($contact_name) && !empty($contact_email) && !empty($contact_text) ) {
//             $to ='localhost:25';
//             $subject = 'contact form submitted' ;
//             $body = $contact_name . " .\n" . $contact_text ;
//             $headers = 'from: ' . $contact_email ;
//             if (@mail($to, $subject, $body, $headers)) {
//                 echo 'Thank you for contacting us' ; 
//             } else { 
//                 echo 'sorry, an error occured'; 
//             }
//         } else {
//             echo 'pleas fill the form below';
//         }
//     }
// }
?>