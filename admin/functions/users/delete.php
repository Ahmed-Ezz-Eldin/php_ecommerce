<?php

$id = $_GET["id"];
require "../connection.php";
$query = "delete from users where id=$id";
$run = mysqli_query($conn, $query);
if ($run) {
    header("location:../../users.php");
}


?>