<?php

session_start();
require "../connection.php";

if(!isset($_GET['id'])){
    header("Location: ../../categories.php");
    exit;
}

$id = $_GET['id'];

$query = "DELETE FROM cats WHERE id = $id";
$run = mysqli_query($conn, $query);

if($run){
    header("Location: ../../categories.php");
    exit;
}else{
    $_SESSION['errors']['delete'] = "Delete failed";
    header("Location: ../../categories.php");
    exit;
}

?>
