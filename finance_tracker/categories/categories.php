<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM categories WHERE user_id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$categories = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>

<title>Categories</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="layout">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/header.php"; ?>

<div class="content">

<h1>Categories</h1>

<h2>Add Category</h2>

<form action="../categories/add_category.php" method="POST">

<input type="text" name="name" placeholder="Category Name" required>

<select name="type">

<option value="income">Income</option>
<option value="expense">Expense</option>

</select>

<button>Add Category</button>

</form>


<h2>Your Categories</h2>

<table class="transactions-table">

<tr>
<th>Name</th>
<th>Type</th>
<th>Action</th>
</tr>

<?php while($row = $categories->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['type']; ?></td>

<td>

<a class="delete-btn" href="../categories/delete_category.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>