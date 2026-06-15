<?php
include('../includes/auth.php');
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $price = $_POST['price'];
    $desc = $_POST['desc'];

    $query = "INSERT INTO products (product_title, product_price, product_desc) VALUES ('$title', '$price', '$desc')";
    mysqli_query($con, $query);

    header("Location: view.php");
}
?>

<form method="POST">
    <input type="text" name="title" placeholder="Title"><br>
    <input type="text" name="price" placeholder="Price"><br>
    <input type="text" name="category" placeholder="Category"><br>
    <textarea name="desc" placeholder="Description"></textarea><br>
    <button type="submit">Add Product</button>
</form>
