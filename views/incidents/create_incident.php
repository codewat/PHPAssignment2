<?php
require '../../db/database.php';

$customers_query = 'SELECT customerID, firstName, lastName FROM customers ORDER BY lastName';
$stmt_cust = $db->prepare($customers_query);
$stmt_cust->execute();
$customers = $stmt_cust->fetchAll();

include '../header.php';
?>

<main class="container mt-4 mb-5 pt-5 mt-5">
    <h1>Create Incident</h1>
    
    <form action="add_incident.php" method="post" class="card p-4 shadow-sm">
        
        <div class="mb-3">
            <label class="form-label">Customer</label>
            <select name="customer_id" class="form-select" required>
                <option value="">-- Select Customer --</option>
                <?php foreach ($customers as $cust) : ?>
                    <option value="<?php echo $cust['customerID']; ?>">
                        <?php echo $cust['lastName'] . ', ' . $cust['firstName']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="Short summary of the problem" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Detail of the incident..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create Incident</button>
    </form>
</main>

<?php include '../footer.php'; ?>