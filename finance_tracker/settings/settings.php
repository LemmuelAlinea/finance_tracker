<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$type = "success"; // success or error


/* GET USER INFO */

$stmt = $conn->prepare("SELECT username,email,currency,password FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

/* SAFE DEFAULTS */

$username = $user['username'] ?? "";
$email = $user['email'] ?? "";
$currency = $user['currency'] ?? "₱";


/* UPDATE PROFILE */

if(isset($_POST['update_profile'])){

$username = $_POST['username'];
$email = $_POST['email'];
$currency = $_POST['currency'];

$stmt = $conn->prepare("
UPDATE users
SET username=?, email=?, currency=?
WHERE id=?
");

$stmt->bind_param("sssi",$username,$email,$currency,$user_id);
$stmt->execute();

$message="Profile updated.";
$type="success";

}


/* CHANGE PASSWORD */

if(isset($_POST['change_password'])){

$current = $_POST['current_password'];
$new = $_POST['new_password'];

$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$dbUser = $stmt->get_result()->fetch_assoc();

if(password_verify($current,$dbUser['password'])){

$newHash=password_hash($new,PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
$stmt->bind_param("si",$newHash,$user_id);
$stmt->execute();

$message="Password updated.";
$type="success";

}else{

$message="Current password incorrect.";
$type="error";

}

}


/* DELETE ACCOUNT */

if(isset($_POST['delete_account'])){

$stmt=$conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

session_destroy();

header("Location: ../auth/register.php");
exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Settings</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>

/* TOAST NOTIFICATION */

.toast{
position:fixed;
top:5%;
left:50%;
transform:translate(-50%,-50%);
padding:16px 28px;
border-radius:8px;
font-size:16px;
z-index:9999;
animation:fadein 0.3s;
}

.toast.success{
background:#22c55e;
color:white;
}

.toast.error{
background:#ef4444;
color:white;
}

@keyframes fadein{
from{opacity:0; transform:translate(-50%,-40%);}
to{opacity:1; transform:translate(-50%,-50%);}
}

</style>

</head>

<body>

<div class="layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/header.php"; ?>

<div class="content">

<h1>Settings</h1>

<?php if($message){ ?>

<div id="toast" class="toast <?php echo $type; ?>">
<?php echo $message; ?>
</div>

<?php } ?>


<!-- PROFILE -->

<h2>Profile</h2>

<form method="POST">

<input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>

<input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

<select name="currency">

<option value="₱" <?php if($currency=="₱") echo "selected"; ?>>₱ PHP</option>
<option value="$" <?php if($currency=="$") echo "selected"; ?>>$ USD</option>
<option value="€" <?php if($currency=="€") echo "selected"; ?>>€ Euro</option>

</select>

<button name="update_profile">Update Profile</button>

</form>



<!-- PASSWORD -->

<h2>Change Password</h2>

<form method="POST">

<input type="password" name="current_password" placeholder="Current Password" required>

<input type="password" name="new_password" placeholder="New Password" required>

<button name="change_password">Change Password</button>

</form>



<!-- DELETE ACCOUNT -->

<h2>Delete Account</h2>

<form method="POST" onsubmit="return confirm('Delete account permanently?');">

<button name="delete_account" style="background:red">

Delete Account

</button>

</form>


</div>

</div>

</div>


<script>

/* AUTO HIDE TOAST */

const toast = document.getElementById("toast");

if(toast){

setTimeout(()=>{

toast.style.display="none";

},3000);

}

</script>

</body>
</html>