<?php

session_start();

include '../includes/db.php';

$email = $_POST['email'];
$password = md5($_POST['password']);


/* LOGIN QUERY */

$sql = "SELECT * FROM users
        WHERE email='$email'
        AND password='$password'";

$result = mysqli_query($conn, $sql);


/* CHECK USER */

if(mysqli_num_rows($result) > 0){

    $_SESSION['user'] = $email;

    header("Location: ../index.php");

}else{

    echo "Invalid Email or Password";

}

?>