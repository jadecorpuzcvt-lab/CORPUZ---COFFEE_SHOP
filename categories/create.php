<?php

include '../config/database.php';

if(isset($_POST['save'])){

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if(!empty($name)){

        $sql = "INSERT INTO categories(name, description)
                VALUES(?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $name,
            $description
        ]);

        header("Location: index.php");
        exit();

    } else {

        $error = "Please select a category.";

    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Create Category</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container-box">

<div class="card-box">

<h1 class="title">Add Category</h1>

<p class="subtitle">
Create coffee shop categories
</p>

<?php if(isset($error)): ?>

<div style="
background:#fee2e2;
color:#991b1b;
padding:12px;
border-radius:10px;
margin-bottom:20px;
">

<?= $error; ?>

</div>

<?php endif; ?>

<form method="POST">

<label>Category Name</label>

<select name="name"
class="input-box"
required>

<option value="">
-- Select Category --
</option>

<option value="Espresso Drinks">
Espresso Drinks
</option>

<option value="Iced Coffee">
Iced Coffee
</option>

<option value="Milk Tea">
Milk Tea
</option>

<option value="Pastries">
Pastries
</option>

<option value="Non-Coffee Drinks">
Non-Coffee Drinks
</option>

</select>

<label>Description</label>

<textarea name="description"
class="input-box"
placeholder="Enter category description"></textarea>

<div class="actions">

<button type="submit"
name="save"
class="btn btn-success">

Save Category

</button>

<a href="index.php"
class="btn btn-secondary">

Back

</a>

</div>

</form>

</div>

</div>

</body>
</html>