<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$title = $_POST['title'];
$budget_type = $_POST['budget_type'];
$budget_amount = $_POST['budget_amount'];

$stmt = $conn->prepare("
INSERT INTO wallets (user_id,title,budget_type,budget_amount)
VALUES (?,?,?,?)
");

$stmt->bind_param("issd",$user_id,$title,$budget_type,$budget_amount);
$stmt->execute();

header("Location: ../dashboard/dashboard.php");
exit();