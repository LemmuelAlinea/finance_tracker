<?php

session_start();
include "../config/database.php";

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

$user = $result->fetch_assoc();

if(password_verify($password,$user['password'])){

$_SESSION['user_id'] = $user['id'];

header("Location: ../dashboard/dashboard.php");
exit();

}else{
$error="Invalid password";
}

}else{
$error="User not found";
}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="auth-container">

<div class="auth-card">

<h2>Login</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<p>No account?</p>

<a href="register.php">Register</a>

</div>

</div>

</body>
</html>