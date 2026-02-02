<?php
require '../../db/database.php';

$cust_query = 'SELECT customerID, firstName, lastName FROM customers ORDER BY lastName';
$customers = $db->query($cust_query)->fetchAll();

$prod_query = 'SELECT productCode, name FROM products ORDER BY name';
$products = $db->query($prod_query)->fetchAll();

include '../header.php';
?>

<main class="container mt-4 mb-5 pt-5 mt-5">
    <h1>Register Product</h1>
    <div class="card p-4 shadow-sm">
        <form action="add_registration.php" method="post">
            
            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <?php foreach ($customers as $cust) : ?>
                        <option value="<?= $cust['customerID'] ?>">
                            <?= $cust['lastName'] . ', ' . $cust['firstName'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Product</label>
                <select name="product_code" class="form-select" required>
                    <?php foreach ($products as $prod) : ?>
                        <option value="<?= $prod['productCode'] ?>">
                            <?= $prod['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Register Product</button>
        </form>
    </div>
</main>

<?php include '../footer.php'; ?>