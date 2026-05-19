<?php

include '../config/database.php';

$stmt = $pdo->query("SELECT * FROM categories");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

<title>Categories</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container-box">

<div class="card-box">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

<div>

<h1 class="title">Categories</h1>

<p class="subtitle">
Manage coffee categories
</p>

</div>

<a href="create.php" class="btn btn-success">
Add Category
</a>

</div>

<table class="table">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Action</th>
</tr>

<?php foreach($categories as $category): ?>

<tr>

<td><?= $category['id']; ?></td>

<td><?= $category['name']; ?></td>

<td><?= $category['description']; ?></td>

<td>

<div class="actions">

<a href="edit.php?id=<?= $category['id']; ?>"
class="btn btn-warning">
Edit
</a>

<a href="delete.php?id=<?= $category['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Delete this category?')">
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