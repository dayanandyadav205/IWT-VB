<?php 
$hostname = 'localhost';
$user = 'root';
$password = 'Xyz@123';
$database = 'iwt-5b';

$conn = mysqli_connect($hostname, $user, $password, $database);

if($conn){
    // echo 'Connection OK';
}else{
    echo 'Connection failed';
}