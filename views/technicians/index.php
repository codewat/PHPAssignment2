<?php

require '../../db/database.php';

$query = 'SELECT * FROM technicians ORDER BY lastName';
$statement = $db->prepare($query);
$statement->execute();
$technicians = $statement->fetchAll();
$statement->closeCursor();

include '../header.php';
?>

<main class="container mt-4 mb-5 pt-5 mt-5">
    <h1>Technician List</h1>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($technicians as $tech) : ?>
            <tr>
                <td><?php echo $tech['firstName']; ?></td>
                <td><?php echo $tech['lastName']; ?></td>
                <td><?php echo $tech['email']; ?></td>
                <td><?php echo $tech['phone']; ?></td>
                <td><?php echo $tech['password']; ?></td>
                <td>
                    <form action="delete_technician.php" method="post">
                        <input type="hidden" name="technician_id" 
                               value="<?php echo $tech['technicianID']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="add_technician_form.php" class="btn btn-success">Add Technician</a></p>
</main>

<?php 
include '../footer.php';
?>