<?php
session_start();

require "../connection.php";

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    header("location:../../users.php");
    exit();
} else {
    extract($_POST);
    $errors = [];
    if (empty($name)) {
        $errors['name'] = "Please enter username";
    } elseif (strlen($name) < 3) {
        $errors['name'] = "Please enter valid username";
    }

    if (empty($email)) {
        $errors["email"] = "please enter email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "please enter valid email";
    }



    $allowed_roles = ['user', 'admin', 'owner'];
    $allowed_genders = ['male', 'female'];
    if (empty($gender)) {
        $errors['gender'] = 'Please select gender';
    } elseif (!in_array($gender, $allowed_genders)) {
        $errors["gender"] = "Please select gender (male | female)";
    }

    if (empty($role)) {
        $errors['role'] = 'Please select role';
    } elseif (!in_array($role, $allowed_roles)) {
        $errors["role"] = "Please select role (User | Admin | Owner)";

    }

    if (strlen($phone) != 11) {
        $errors['phone'] = "Please enter valid phone number";
    }

    if (empty($errors)) {

        $query = "UPDATE `users` SET `name`='$name',`email`='$email',`gender`='$gender',`phone`='$phone',`role`='$role' WHERE id = $id";

        $run = mysqli_query($conn, $query);
        if ($run) {
            header("location:../../users.php");
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("location:../../users.php?user=edit&id=$id");
    }
}




?>