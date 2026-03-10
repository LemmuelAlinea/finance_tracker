<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$wallet_id = $_POST['wallet_id'];
$category_id = $_POST['category_id'];
$type = $_POST['type'];
$amount = $_POST['amount'];
$description = $_POST['description'];

$stmt = $conn->prepare("
INSERT INTO transactions
(user_id,wallet_id,category_id,type,amount,description)
VALUES (?,?,?,?,?,?)
");

$stmt->bind_param("iiisss",$user_id,$wallet_id,$category_id,$type,$amount,$description);
$stmt->execute();

header("Location: ../dashboard/dashboard.php");
exit();