<?php
session_start();

require "../connection.php";

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    header("location:../../users.php?user=add");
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

    if (empty($password)) {
        $errors["password"] = "Enter password";
    } elseif (strlen($password) < 4) {
        $errors["password"] = "Password must be 4 at least";
    } elseif ($password !== $confirm) {
        $errors["password"] = "Password must match confirm";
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

        // Hash password
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO `users`( `name`, `email`, `gender`, `password`, `phone`, `role`) VALUES ('$name','$email','$gender','$password','$phone','$role')";
        $run = mysqli_query($conn, $query);
        if ($run) {
            header("location:../../users.php");
        }
    } else {
        $_SESSION['errors'] = $errors;
        header("location:../../users.php?user=add");
    }
}




?>