<?php

include("connection/connection.php");

if(isset($_POST["signupBtn"])){

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    $insertQuery = "INSERT INTO `users`(`userName`, `userEmail`, `userPassword`, `userRole`) VALUES (:userName, :userEmail, :userPassword, :userRole)";

    $insertPrepare = $connect->prepare($insertQuery);

    $insertPrepare->bindParam(':userName', $userName, PDO::PARAM_STR);
    $insertPrepare->bindParam(':userEmail', $user, PDO::PARAM_STR);
    $insertPrepare->bindParam(':userPassword', $password, PDO::PARAM_STR);
    $insertPrepare->bindParam(':userRole', $user, PDO::PARAM_STR);


    if ($password == $confirmPassword) {
        if ($insertPrepare->execute()) {
            echo "User created successfully!";
        }
    }
    else {
        echo "Password and confirm password not matched!";
    }

}

?>
