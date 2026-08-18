<?php

try {
    $connect = new PDO("mysql:host=localhost;dbname=sprylo", "root", "");
    echo "Database Connected Successfully!";

} catch (\Throwable $th) {
    throw $th;
}