<?php

    $con = new mysqli("localhost","root","","tennisshop");

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    $con->set_charset("utf8");


 

?>