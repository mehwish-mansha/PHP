<?php

// if(isset($_get["btn"])){
//     echo $_get["username"];
// }
   echo @$_POST["username"];
if(isset($_POST["btn"])){
    echo $_POST["username"];
    echo $_POST["email"];
    echo $_POST["phone"];
    echo $_POST["password"];
}


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
</head>
<body>

    <form action="" method='POST'>
        <label for="">Name</label>
        <input type="text" name='Name'><br><br>
        <label for="">Email</label>
        <input type="text" name='email'><br><br>
        <label for="">Phone</label>
        <input type="text" name='phone'><br><br>
          <label for="">password</label>
        <input type="text" name='password'><br><br>
        <input type="submit" value='Insert'><br><br>
    </form>

</body>
</html>