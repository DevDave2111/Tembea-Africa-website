<?php

include '../includes/db.php';


$name = $_POST['name'];
$email = $_POST['email'];
$destination = $_POST['destination'];
$travel_date = $_POST['travel_date'];


/* INSERT BOOKING */

$sql = "INSERT INTO bookings(
        name,
        email,
        destination,
        travel_date
        )

        VALUES(
        '$name',
        '$email',
        '$destination',
        '$travel_date'
        )";


mysqli_query($conn, $sql);


/* REDIRECT */

header("Location: ../index.php");

?>