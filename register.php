<?php
require 'config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO volunteers (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')";

    if($conn->query($sql) === TRUE){
        header('Location: ../contact.html?success=1');
    }else{
        header('Location: ../contact.html?error=1');
    }
}
?>