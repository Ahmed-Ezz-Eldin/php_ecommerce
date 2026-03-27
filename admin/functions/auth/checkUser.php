<?php
session_start();
require "../connection.php";
if($_SERVER['REQUEST_METHOD'] == 'GET') {
    header("location:../../../login.php");
    exit();
} else {
    $errors = [];
    extract($_POST); // password, email
    $query = "select * from users where `email`= '$email'";
    $run = mysqli_query($conn, $query);
    $num_of_users = mysqli_num_rows($run);
    if($num_of_users == 1){
        $user = mysqli_fetch_assoc($run);
        if(password_verify($password, $user['password'])){
            if($user['role'] == 'user'){
                $_SESSION['user'] = $user;
                header("location:../../../index.php");
            } else{

                $errors['error_login'] = 'Invalid Role';
            }
        } else {

            $errors['error_login'] = 'enter valid password';
        }
    } else {
        $errors['error_login'] = 'enter valid email';
    }

    if(! empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("location:../../../login.php");
    }
}


?>