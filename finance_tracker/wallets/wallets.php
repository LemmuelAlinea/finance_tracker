<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];

/* USER CURRENCY */

$stmt=$conn->prepare("SELECT currency FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();

$currency=$user['currency'];

/* GET WALLETS */

$sql="
SELECT w.*,
COALESCE(SUM(
CASE
WHEN t.type='income' THEN t.amount
WHEN t.type='expense' THEN -t.amount
END
),0) AS balance
FROM wallets w
LEFT JOIN transactions t ON w.id=t.wallet_id
WHERE w.user_id=?
GROUP BY w.id
ORDER BY w.created_at DESC
";

$stmt=$conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();

$wallets=$stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

<title>Wallets</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/header.php"; ?>

<div class="content">

<h1>Wallets</h1>

<h2>Create Wallet</h2>

<form action="../wallets/create_wallet.php" method="POST">

<input type="text" name="title" placeholder="Wallet Name" required>

<select name="budget_type">

<option value="monthly">Monthly Budget</option>
<option value="fixed">Fixed Limit</option>

</select>

<input type="number" step="0.01" name="budget_amount" placeholder="Budget Amount">

<button>Create Wallet</button>

</form>

<br><br>

<div class="wallet-grid">

<?php while($wallet=$wallets->fetch_assoc()) { ?>

<?php

$balance=$wallet['balance'];
$budget=$wallet['budget_amount'];

$percent=0;

if($budget>0){
$percent=($balance/$budget)*100;
}

if($percent>100){
$percent=100;
}

?>

<div class="wallet-card">

<h3><?php echo htmlspecialchars($wallet['title']); ?></h3>

<p>Balance: <?php echo $currency.number_format($balance,2); ?></p>

<p>Budget: <?php echo $currency.number_format($budget,2); ?></p>

<div class="progress">

<div class="progress-bar" style="width:<?php echo $percent; ?>%"></div>

</div>

<br>

<a onclick="return confirmDeleteWallet()" 
href="delete_wallet.php?id=<?php echo $wallet['id']; ?>" 
class="delete-btn">

Delete Wallet

</a>

</div>

<?php } ?>

</div>

</div>

</div>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>