<?php
// WE USE 'NEW' TO MAKE NEW CONNECTION
// we can USE any other database in PDO

try {
    $connection = new PDO("mysql:host=localhost;dbname=2509g1", "root", "");
    // echo "Database Connected Successfully";
    
} catch (\Throwable $th) {
    throw $th;
}


?>