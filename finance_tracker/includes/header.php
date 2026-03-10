<?php
include "../config/database.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT username FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<div class="topbar">

<div class="logo">
Finance Tracker
</div>

<div class="user-info">

<span>Welcome, <?php echo $user['username']; ?></span>

<a class="logout-btn" href="../auth/logout.php">Logout</a>

</div>

</div>