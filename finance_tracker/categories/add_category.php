<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$name = $_POST['name'];
$type = $_POST['type'];

$stmt = $conn->prepare("
INSERT INTO categories (user_id,name,type)
VALUES (?,?,?)
");

$stmt->bind_param("iss",$user_id,$name,$type);
$stmt->execute();

header("Location: ../categories/categories.php");
exit();