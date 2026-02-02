<?php
require '../../db/database.php';

$customer_id  = filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT);
$product_code = filter_input(INPUT_POST, 'product_code');
$date = date('Y-m-d');

if ($customer_id && $product_code) {
    try {
        $query = 'INSERT INTO registrations (customerID, productCode, registrationDate)
                  VALUES (:customer_id, :product_code, :reg_date)';
        
        $statement = $db->prepare($query);
        $statement->bindValue(':customer_id', $customer_id);
        $statement->bindValue(':product_code', $product_code);
        $statement->bindValue(':reg_date', $date);
        $statement->execute();
        $statement->closeCursor();

        header("Location: register_product.php?success=1");
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == "23000") {
            header("Location: register_product.php?error=duplicate");
            exit;
        } else {
            echo "Database Error: " . $e->getMessage();
        }
    }
}
?>