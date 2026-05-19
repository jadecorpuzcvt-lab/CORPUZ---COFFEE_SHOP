<?php

include '../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare(
    "SELECT * FROM categories WHERE id=?"
);

$stmt->execute([$id]);

$category = $stmt->fetch();

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql = "UPDATE categories
            SET name=?, description=?
            WHERE id=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $name,
        $description,
        $id
    ]);

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Category</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container-box">

<div class="card-box">

<h1 class="title">Edit Category</h1>

<form method="POST">

<label>Category Name</label>

<input type="text"
name="name"
value="<?= $category['name']; ?>"
class="input-box"
required>

<label>Description</label>

<textarea name="description"
class="input-box"><?= $category['description']; ?></textarea>

<button type="submit"
name="update"
class="btn btn-warning">
Update Category
</button>

<a href="index.php"
class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>