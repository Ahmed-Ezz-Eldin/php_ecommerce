<?php

require "../connection.php";
$id = $_GET['id'];

$select_images = "select * from products where id=$id";
$run_images = mysqli_query($conn, $select_images);
$product = mysqli_fetch_assoc($run_images);
$images = $product['img'];

//  convert string to array
$images_arr = explode("+", $images);

foreach($images_arr as $key => $value) {
    unlink("../../images/$value");
}

$query = "delete from products where id = $id";
$run = mysqli_query($conn, $query);

if($run) {
    header("location:../../products.php");
}

?>