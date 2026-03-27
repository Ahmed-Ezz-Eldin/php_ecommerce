<?php
session_start();
require "../connection.php";
$product_id = $_POST['product_id'];
$user_id = $_SESSION['user']['id'];
$query = "select * from cart where `user_id` = $user_id and `product_id`=$product_id"; 
$run = mysqli_query($conn, $query);
if(mysqli_num_rows($run) == 1) {
// update count

$cart = mysqli_fetch_assoc($run);
$id = $cart["id"];
$count = $cart['count'] + 1;
$query_update = "UPDATE `cart` SET `count`='$count' WHERE id = $id";
$run_update = mysqli_query($conn, $query_update);

} else {
    $query_insert = "INSERT INTO `cart`(`product_id`, `user_id`, `count`) VALUES ('$product_id',$user_id, 1)";
    $run_insert = mysqli_query($conn, $query_insert);
}

?>