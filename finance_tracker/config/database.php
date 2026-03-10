<?php

$host = "localhost";
$user = "root";
$password = "Yoyopogi2005";
$db = "finance_tracker";

$conn = new mysqli($host,$user,$password,$db);

if($conn->connect_error){
die("Database connection failed");
}

?>