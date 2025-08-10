<?php
$server = "localhost";
$username = "azure_haven_admin";
$password = "password";
$database = "azure_haven";
$conn = mysqli_connect($server,$username,$password,$database);
if(!$conn){
    die("<script>alert('connection Failed.')</script>");
}
?>