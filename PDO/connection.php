<?php
// WE USE 'NEW' TO MAKE NEW CONNECTION
// we can any other database in PDO

try {
    $connection = new PDO("mysql:localhost;dbname=2509G1", "root", "");
    echo "Database Connected Successfully";
    
} catch (\Throwable $th) {
    throw $th;
}


?>