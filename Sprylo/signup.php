<?php

include("connection/connection.php");

if(isset($_POST["signupBtn"])){

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    $insertQuery = "INSERT INTO `users`"

}

?>