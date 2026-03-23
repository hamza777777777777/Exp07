<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "form";

$connection = new mysqli($host , $user , $password , $database , 3307);

if($connection->connect_error){
    die("connection failed".$connection->connect_error);
}


?>