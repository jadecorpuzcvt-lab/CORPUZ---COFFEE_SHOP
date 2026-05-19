<?php

include '../config/database.php';

$sql = "SELECT products.*, categories.name AS category_name
        FROM products
        INNER JOIN categories
        ON products.category_id = categories.id";

$stmt = $pdo->query($sql);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

<title>Products</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container-box">

<div class="card-box">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

<div>

<h1 class="title">Products</h1>

<p class="subtitle">
Manage coffee shop products
</p>

</div>

<a href="create.php" class="btn btn-primary">
Add Product
</a>

</div>

<table class="table">

<tr>
    <th>ID</th>
    <th>Category</th>
    <th>Product</th>
    <th>Price</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php foreach($products as $product): ?>

<tr>

<td><?= $product['id']; ?></td>

<td><?= $product['category_name']; ?>

<td><?= $product['product_name']; ?></td>

<td>₱<?= $product['price']; ?></td>

<td><?= $product['created_at']; ?></td>

<td>

<div class="actions">

<a href="edit.php?id=<?= $product['id']; ?>"
class="btn btn-warning">
Edit
</a>

<a href="delete.php?id=<?= $product['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Delete this product?')">
Delete
</a>

</div>

</td>

</tr>

<?php endforeach; ?>

</table>

<br>

<a href="../index.php" class="btn btn-secondary">
Back
</a>

</div>

</div>

</body>
</html>