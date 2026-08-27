<?php

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $message = $_POST["message"];

    echo $name;
    echo $email;
    echo $phone;
    echo $message;

}

else {
    echo "Error";
    exit;
}
?>