<?php
session_start();
require "../connection.php";

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    header("location:../../login.php");
    exit();
} else {
    extract($_POST);  //email, password
    $errors = [];
    $query = "select * from users where `email` = '$email'";

    $run = mysqli_query($conn, $query); // 1 or 0 

    $numOfUsers = mysqli_num_rows($run);

    if ($numOfUsers == 1) {
        $userData = mysqli_fetch_assoc($run);
        $role = $userData["role"];
        $pass_hash = $userData['password'];

        if (password_verify($password, $pass_hash)) {
            if ($role === "admin" || $role == "owner") {
                $_SESSION['login'] = $userData;
                header("location:../../dashboard.php");
            } else {
                $errors['role'] = "Invalid Role";
            }
        } else {
            $errors['password'] = "wrong password";
        }



    } else {
        $errors['email'] = "Email not found";
        // $_SESSION['error']
        // header("location:../../login.php");
    }

}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("location:../../login.php");
}

?>