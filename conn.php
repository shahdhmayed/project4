<?php
$host = 'localhost:3307';
$username = 'root';
$password = '';
$dbname = 'bg_db';
$port = 3307;

$conn = mysqli_connect($host , $username , $password , $dbname);
 
if (!$conn){
    die('connection failed:'. mysqli_connect_error());}
    // else{
    //     echo 'connected successfully';
    // }

?> 
