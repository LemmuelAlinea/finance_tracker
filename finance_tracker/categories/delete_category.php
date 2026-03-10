<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: ../categories/categories.php");
exit();