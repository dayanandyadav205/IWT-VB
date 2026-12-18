<?php 
$hostname = 'localhost';
$user = 'root';
$password = '12345';
$database = 'iwt-class';

$conn = mysqli_connect($hostname, $user, $password, $database);

if($conn){
    // echo 'Connection OK';
}else{
    echo 'Connection failed';
}