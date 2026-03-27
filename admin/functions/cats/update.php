<?php

session_start();
require "../connection.php";

$id = $_POST['id'];
$name = trim($_POST['name']);

if(empty($name)){
    $_SESSION['errors']['name'] = "Category name is required";
    header("Location: ../../categories.php?id=".$id);
    exit;
} else {

    $query = "UPDATE `cats` SET `name`='$name' WHERE id=$id";
    $run = mysqli_query($conn, $query);
    if ($run) {
        header("location:../../categories.php");
    }
}

?>