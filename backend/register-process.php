<?php

include '../includes/db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = md5($_POST['password']);


/* CHECK IF EMAIL EXISTS */

$checkEmail = "SELECT * FROM users WHERE email='$email'";

$result = mysqli_query($conn, $checkEmail);

if(mysqli_num_rows($result) > 0){

    echo "Email already exists";

}else{

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    mysqli_query($conn, $sql);

    header("Location: ../login.php");
}

?>