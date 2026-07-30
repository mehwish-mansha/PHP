<?php

$percentage = 50;
if($percentage >= 90){
    echo "you got A1";
}
else if ($percentage >= 80){
   echo  "you got A+";
}
else if ($percentage >= 70){
    echo "you got A";
}
else if ($percentage >= 60){
    echo "you got B";
}
else if ($percentage >= 50){
   echo  "you got C";
}
else{
   echo "you are fail";
}