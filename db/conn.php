<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
$database = 'internship';
$localhost = 'localhost';
$username = 'root';
$password = '';
$conn = mysqli_connect($localhost,$username,$password,$database);
if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}
else{
    echo "Connection successful";
}
?>