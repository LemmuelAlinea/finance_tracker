<?php
include "../config/database.php";

if(isset($_POST['register'])){

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$currency = $_POST['currency'];

$stmt = $conn->prepare("INSERT INTO users (username,email,password,currency) VALUES (?,?,?,?)");
$stmt->bind_param("ssss",$username,$email,$password,$currency);
$stmt->execute();

header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="auth-container">

<div class="auth-card">

<h2>Create Account</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<select name="currency">

<option value="₱">Philippine Peso (₱)</option>
<option value="$">US Dollar ($)</option>
<option value="€">Euro (€)</option>
<option value="¥">Yen (¥)</option>

</select>

<button name="register">Register</button>

</form>

<p>Already have an account?</p>

<a href="login.php">Login</a>

</div>

</div>

</body>
</html>