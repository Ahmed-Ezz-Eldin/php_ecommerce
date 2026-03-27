<?php
session_start();
require "../connection.php";



if($_SERVER['REQUEST_METHOD'] === "GET") {
    header("location:../../products.php?product=add");
    exit();
}else {
    extract($_POST);
    $files = $_FILES['img']['name'];
    $number_of_files = sizeof($files);

    $errors = [];
     $all_images=  [];
     $all_tmps=  [];
    $allowed_ex = ['png', 'jpg'];
    for($x = 0; $x < $number_of_files; $x++) {
        $img_name = $_FILES['img']['name'][$x];
        $tmp =  $_FILES['img']['tmp_name'][$x];
        $extension = pathinfo($img_name, PATHINFO_EXTENSION);
        if(! in_array($extension, $allowed_ex)) {
            $errors['img'] = 'Enetr invalid img type';
        } 
        else {
            $img_name = uniqid() . "." . $extension;
            $all_images[] = $img_name;
            $all_tmps[] = $tmp;
                }
    }

    if(empty($name)) {
        $errors['name'] = "plz enter product name";
    } elseif(strlen($name) < 2) {
        
        $errors['name'] = "plz enter product nae";
    }
    
    if(empty($price)){
        
        $errors['price'] = "plz enter product price";
    }elseif(! is_numeric($price)) {
        $errors['price'] = "plz enter valid product price";
        
    }elseif($price < 1) {
        $errors['price'] = "plz enter valid product price";

    }

        if(empty($count)){
        
        $errors['count'] = "plz enter product count";
    }elseif(! is_numeric($count)) {
        $errors['count'] = "plz enter valid product count";
        
    }elseif($count < 0) {
        $errors['count'] = "plz enter valid product count";

    }

        if(empty($sale)){
        
        $errors['sale'] = "plz enter product sale";
    }elseif(! is_numeric($sale)) {
        $errors['sale'] = "plz enter valid product sale";
        
    }elseif($sale < 0 || $sale > 99) {
        $errors['sale'] = "plz enter valid product sale";
    }
    
    $select = "select * from cats where id = $cat_id";
    $res= mysqli_query($conn, $select);
    $num_of_cats = mysqli_num_rows($res); //  1 || 0 find or not
    
    if($num_of_cats != 1) {
        
        $errors['cat_id'] = "plz select valid category";
    }

    if(empty($errors)) {
        $images = implode("+", $all_images);
$query = "INSERT INTO `products`( `name`, `price`, `sale`, `img`, `count`, `cat_id`) VALUES ('$name','$price','$sale','$images','$count','$cat_id')";

$run = mysqli_query($conn, $query);
if($run) {
    for($i = 0; $i < $number_of_files; $i++) {
        move_uploaded_file($all_tmps[$i], "../../images/$all_images[$i]");
    }
    header("location:../../products.php");
}   

} else {
        $_SESSION['errors'] = $errors;
        header("location:../../products.php?product=add");
    }
}

?>