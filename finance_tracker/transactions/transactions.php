<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id=$_SESSION['user_id'];

/* USER CURRENCY */

$stmt=$conn->prepare("SELECT currency FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$user=$stmt->get_result()->fetch_assoc();
$currency=$user['currency'];

/* SEARCH */

$search="";

if(isset($_GET['search'])){
$search=$_GET['search'];
}

/* GET TRANSACTIONS */

$sql="
SELECT t.*, c.name AS category_name, w.title AS wallet_name
FROM transactions t
LEFT JOIN categories c ON t.category_id=c.id
LEFT JOIN wallets w ON t.wallet_id=w.id
WHERE t.user_id=?
AND (c.name LIKE ? OR w.title LIKE ?)
ORDER BY t.created_at DESC
";

$searchTerm="%$search%";

$stmt=$conn->prepare($sql);
$stmt->bind_param("iss",$user_id,$searchTerm,$searchTerm);
$stmt->execute();

$transactions=$stmt->get_result();

/* GET WALLETS */

$stmt=$conn->prepare("SELECT * FROM wallets WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$wallets=$stmt->get_result();

/* GET CATEGORIES */

$stmt=$conn->prepare("SELECT * FROM categories WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$categories=$stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

<title>Transactions</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/header.php"; ?>

<div class="content">

<h1>Transactions</h1>

<button type="button" onclick="openModal()" class="add-btn">
Add Transaction
</button>

<br><br>

<form method="GET">

<input type="text" name="search" placeholder="Search wallet or category">

<button>Search</button>

</form>

<br>

<table class="transactions-table">

<tr>
<th>Wallet</th>
<th>Category</th>
<th>Type</th>
<th>Amount</th>
<th>Description</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=$transactions->fetch_assoc()) { ?>

<tr>

<td><?php echo htmlspecialchars($row['wallet_name']); ?></td>

<td><?php echo htmlspecialchars($row['category_name']); ?></td>

<td><?php echo ucfirst($row['type']); ?></td>

<td><?php echo $currency.number_format($row['amount'],2); ?></td>

<td><?php echo htmlspecialchars($row['description']); ?></td>

<td><?php echo date("M d Y",strtotime($row['created_at'])); ?></td>

<td>

<a onclick="return confirm('Delete transaction?')" 
href="../transactions/delete_transaction.php?id=<?php echo $row['id']; ?>" 
class="delete-btn">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>


<!-- TRANSACTION MODAL -->

<div id="transactionModal" class="modal">

<div class="modal-box">

<div class="modal-header">

<h2>Add Transaction</h2>

<span class="modal-close" onclick="closeModal()">×</span>

</div>

<form action="../transactions/add_transaction.php" method="POST">

<label>Wallet</label>

<select name="wallet_id" required>

<option value="">Select Wallet</option>

<?php while($w=$wallets->fetch_assoc()) { ?>

<option value="<?php echo $w['id']; ?>">
<?php echo htmlspecialchars($w['title']); ?>
</option>

<?php } ?>

</select>

<label>Category</label>

<select name="category_id" id="categorySelect" required>

<option value="">Select Category</option>

<?php while($cat=$categories->fetch_assoc()) { ?>

<option value="<?php echo $cat['id']; ?>" data-type="<?php echo $cat['type']; ?>">
<?php echo htmlspecialchars($cat['name']); ?>
</option>

<?php } ?>

</select>

<label>Type</label>

<select name="type" id="typeSelect">

<option value="income">Income</option>
<option value="expense">Expense</option>

</select>

<label>Amount</label>

<input type="number" step="0.01" name="amount" required>

<label>Description</label>

<input type="text" name="description">

<button class="modal-btn">Add Transaction</button>

</form>

</div>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>