<?php

include '../config/database.php';

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$categories = $pdo->query(
    "SELECT * FROM categories"
)->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare(
    "SELECT * FROM products WHERE id=?"
);

$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product){
    header("Location: index.php");
    exit();
}

if(isset($_POST['update'])){

    $category_id = $_POST['category_id'];
    $product_name = trim($_POST['product_name']);
    $price = trim($_POST['price']);

    $sql = "UPDATE products
            SET category_id=?,
                product_name=?,
                price=?
            WHERE id=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $category_id,
        $product_name,
        $price,
        $id
    ]);

    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Product</title>

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container-box">

<div class="card-box">

<h1 class="title">Edit Product</h1>

<form method="POST">

<label>Category</label>

<select name="category_id"
class="input-box"
required>

<?php foreach($categories as $category): ?>

<option value="<?= $category['id']; ?>"
<?= ($category['id'] == $product['category_id']) ? 'selected' : ''; ?>>

<?= $category['name']; ?>

</option>

<?php endforeach; ?>

</select>

<label>Product Name</label>

<input type="text"
name="product_name"
value="<?= $product['product_name']; ?>"
class="input-box"
required>

<label>Price</label>

<input type="number"
step="0.01"
name="price"
value="<?= $product['price']; ?>"
class="input-box"
required>

<div class="actions">

<button type="submit"
name="update"
class="btn btn-warning">

Update Product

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