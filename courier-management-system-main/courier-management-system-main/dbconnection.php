<?php

    $dbcon = mysqli_connect('localhost','root','','couriermanagement');

    if($dbcon==false)
    {
        echo "Database is not Connected!";
    }
   
?>