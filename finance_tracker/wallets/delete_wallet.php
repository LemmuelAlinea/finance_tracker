<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM wallets WHERE id=? AND user_id=?");
$stmt->bind_param("ii",$id,$user_id);
$stmt->execute();

header("Location: ../dashboard/dashboard.php");
exit();