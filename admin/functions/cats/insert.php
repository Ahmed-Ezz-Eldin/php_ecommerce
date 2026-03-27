<?php

session_start();

require "../connection.php";

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    header("location:../../categories.php");
    exit();
} else {
    extract($_POST); // name
    $errors = [];
    if (empty($name)) {
        $errors['name'] = "Please enter category";
    } elseif (strlen($name) < 3) {
        $errors['name'] = "Please enter valid category";
    }

    if (empty($errors)) {
        $query = "INSERT INTO cats (`name`) VALUES ('$name')";
        $run = mysqli_query($conn, $query);
        if ($run) {
            header("location:../../categories.php");
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("location:../../categories.php");
    }


}







?>