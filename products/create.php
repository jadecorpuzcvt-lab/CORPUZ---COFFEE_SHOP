<?php

include '../config/database.php';

$categories = $pdo->query(
    "SELECT * FROM categories"
)->fetchAll(PDO::FETCH_ASSOC);

if(isset($_POST['save'])){

    $product_name = trim($_POST['product_name']);
    $category_id = trim($_POST['category_id']);
    $price = trim($_POST['price']);

    if(
        !empty($product_name) &&
        !empty($category_id) &&
        !empty($price)
    ){

        try{

            $sql = "INSERT INTO products
                    (category_id, product_name, price)
                    VALUES(?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $category_id,
                $product_name,
                $price
            ]);

            header("Location: index.php");
            exit();

        }catch(PDOException $e){

            $error = "Database Error: " . $e->getMessage();

        }

    }else{

        $error = "Please complete all fields.";

    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Product</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container-box">

<div class="card-box">

<h1 class="title">Add Product</h1>

<p class="subtitle">
Create coffee shop products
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

<label>Product Name</label>

<input type="text"
name="product_name"
class="input-box"
placeholder="Enter product name"
required>

<label>Price</label>

<input type="number"
step="0.01"
name="price"
class="input-box"
placeholder="0.00"
required>

<div class="actions">

<button type="submit"
name="save"
class="btn btn-success">

Save Product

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