<?php

for($i =0; $i <= 10; $i++)
{
    echo "$i <br>";
}

echo "===========ARRAY==========<br>";

$numbers = [2,3,4,56.78,8,97,32];

foreach($numbers as $val){
    echo "$val <br>";
}

echo "===========ARRAY==========<br>";

    $person = [
      "username" => "mehwish",
      "age" => "20",
      "cnic" => 823653343321,
      "designation" => "software engineer"
    ];

    foreach($person as $key => $val){
    echo " $key =====> $val <br>";
}

