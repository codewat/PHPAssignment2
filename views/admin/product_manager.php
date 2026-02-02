<?php

require '../../db/database.php';

$query = 'SELECT * FROM products ORDER BY productCode';
$statement = $db->prepare($query);
$statement->execute();
$products = $statement->fetchAll();
$statement->closeCursor();

include '../header.php';
?>

<div class="container mt-4  mb-5 pt-5 mt-5">
    <h2>Product List</h2>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Version</th>
                <th>Release Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) : ?>
            <tr>
                <td><?php echo $product['productCode']; ?></td>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo $product['version']; ?></td>
                <td><?php echo $product['releaseDate']; ?></td>
                <td>
                    <form action="../../delete_product.php" method="post">
                        <input type="hidden" name="product_code" 
                               value="<?php echo $product['productCode']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="../../add_product.php" class="btn btn-success">Add Product</a>
</div>

<?php include '../footer.php'; ?>