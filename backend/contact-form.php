<?php

include '../includes/db.php';


$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];


/* INSERT MESSAGE */

$sql = "INSERT INTO contacts(
        name,
        email,
        message
        )

        VALUES(
        '$name',
        '$email',
        '$message'
        )";


mysqli_query($conn, $sql);


/* REDIRECT */

header("Location: ../contact.php");

?>