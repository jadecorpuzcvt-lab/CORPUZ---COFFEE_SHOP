<?php

include '../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare(
    "DELETE FROM categories WHERE id=?"
);

$stmt->execute([$id]);

/* RESET AUTO INCREMENT */

$count = $pdo->query(
    "SELECT COUNT(*) FROM categories"
)->fetchColumn();

if($count == 0){

    $pdo->exec(
        "ALTER TABLE categories AUTO_INCREMENT = 1"
    );
}

header("Location: index.php");

?>