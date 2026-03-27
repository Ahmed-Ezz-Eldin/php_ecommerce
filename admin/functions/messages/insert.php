<?php

require "../connection.php";
extract($_POST);
$query = "INSERT INTO `messages`(`name`, `email`, `phone`, `message`, `view`) VALUES ('$name','$email','$phone','$message','0')";

$run = mysqli_query($conn, $query);

if($run){
    echo "<div class='p-3 bg-success rounded-2 text-center'>
            Your Message send Successfully 🥳
    </div>";
}

?>

