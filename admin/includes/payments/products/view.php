<?php include('../includes/auth.php'); include('../includes/db.php'); ?>

<h2>Products</h2>
<a href="add.php">Add New Product</a>
<table>
    <thead><tr><th>Name</th><th>Price</th><th>Action</th></tr></thead>
    <tbody>
        <?php
        $products = mysqli_query($con, "SELECT * FROM products");
        while ($row = mysqli_fetch_assoc($products)) {
            echo "<tr><td>{$row['product_title']}</td><td>{$row['product_price']}</td>
            <td><a href='delete.php?id={$row['product_id']}'>Delete</a></td></tr>";
        }
        ?>
    </tbody>
</table>
