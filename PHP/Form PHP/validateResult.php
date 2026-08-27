<?php

if(isset($_POST["btn"])){
  
    $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, "phone", FILTER_VALIDATE_INT);
    // $phone = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_NUMBER_INT);
    // ONLY REMOVES THE STRING, SPECIAL CHARS IF FILLED WITH NUMBER IN INPUT
    $message = filter_input(INPUT_POST, "message", FILTER_SANITIZE_SPECIAL_CHARS);

    echo "".$name."-----".$email."-----".$phone."----".$message."";
}

?>