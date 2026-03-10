<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];

/* USER INFO */

$stmt = $conn->prepare("SELECT currency FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$currency = $user['currency'];


/* GET WALLETS */

$stmt = $conn->prepare("
SELECT *
FROM wallets
WHERE user_id=?
ORDER BY created_at DESC
");

$stmt->bind_param("i",$user_id);
$stmt->execute();

$wallets = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/header.php"; ?>

<div class="content">

<h1>Your Wallets</h1>

<div class="wallet-grid">

<?php while($wallet = $wallets->fetch_assoc()) { ?>

<?php

$wallet_id = $wallet['id'];
$budget = $wallet['budget_amount'];

/* GET TOTAL INCOME */

$stmt = $conn->prepare("
SELECT COALESCE(SUM(amount),0) as income
FROM transactions
WHERE wallet_id=? AND type='income'
");

$stmt->bind_param("i",$wallet_id);
$stmt->execute();

$income = $stmt->get_result()->fetch_assoc()['income'];

/* GET TOTAL EXPENSE */

$stmt = $conn->prepare("
SELECT COALESCE(SUM(amount),0) as expense
FROM transactions
WHERE wallet_id=? AND type='expense'
");

$stmt->bind_param("i",$wallet_id);
$stmt->execute();

$expense = $stmt->get_result()->fetch_assoc()['expense'];


/* CALCULATE BALANCE */

$balance = $budget - $expense + $income;

if($balance < 0){
$balance = 0;
}


/* PROGRESS BAR */

$percent = 0;

if($budget > 0){
$percent = ($balance/$budget)*100;
}

if($percent > 100){
$percent = 100;
}

?>

<div class="wallet-card">

<h3><?php echo htmlspecialchars($wallet['title']); ?></h3>

<p>
Balance:
<?php echo $currency . number_format($balance,2); ?>
</p>

<p>
Budget:
<?php echo $currency . number_format($budget,2); ?>
</p>

<div class="progress">
<div class="progress-bar" style="width:<?php echo $percent; ?>%"></div>
</div>

<br>

<a onclick="return confirmDeleteWallet()" 
href="../wallets/delete_wallet.php?id=<?php echo $wallet['id']; ?>" 
class="delete-btn">
Delete Wallet
</a>

<br><br>

<strong>Recent Transaction</strong>

<table class="mini-transactions">

<tr>
<th>Type</th>
<th>Amount</th>
</tr>

<?php

$stmt = $conn->prepare("
SELECT type, amount
FROM transactions
WHERE wallet_id=?
ORDER BY created_at DESC
LIMIT 1
");

$stmt->bind_param("i",$wallet_id);
$stmt->execute();

$recent = $stmt->get_result();

if($recent->num_rows > 0){

while($tx = $recent->fetch_assoc()){
?>

<tr>

<td><?php echo ucfirst($tx['type']); ?></td>

<td><?php echo $currency . number_format($tx['amount'],2); ?></td>

</tr>

<?php }

} else {

?>

<tr>
<td colspan="2">No transactions</td>
</tr>

<?php } ?>

</table>

</div>

<?php } ?>

</div>

</div>

</div>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>