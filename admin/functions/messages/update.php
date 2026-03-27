<?php
require "../connection.php";

if(isset($_POST['id'])){
    // Update view status to 1
    $id = $_POST['id'];
    $query = "UPDATE `messages` SET `view` = '1' WHERE `id` = '$id'";
    $run = mysqli_query($conn, $query);

    if($run){
        echo "success";
    }
}
?>