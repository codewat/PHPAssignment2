<?php
require '../../db/database.php';


$query = 'SELECT i.title, i.dateOpened, 
                 c.firstName AS custFS, c.lastName AS custLS,
                 t.firstName AS techFS, t.lastName AS techLS
          FROM incidents i
          JOIN customers c ON i.customerID = c.customerID
          LEFT JOIN technicians t ON i.techID = t.techID
          ORDER BY i.dateOpened DESC';

$statement = $db->prepare($query);
$statement->execute();
$incidents = $statement->fetchAll();
$statement->closeCursor();

include '../header.php';
?>

<main class="container mt-4 mb-5 pt-5 mt-5">
    <h1>Incident List</h1>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Customer</th>
                <th>Product Title</th>
                <th>Date Opened</th>
                <th>Technician</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($incidents as $incident) : ?>
            <tr>
                <td><?php echo $incident['custFS'] . ' ' . $incident['custLS']; ?></td>
                <td><?php echo $incident['title']; ?></td>
                <td><?php echo $incident['dateOpened']; ?></td>
                <td>
                    <?php 
                        echo ($incident['techFS']) ? $incident['techFS'] . ' ' . $incident['techLS'] : '<span class="text-danger">Unassigned</span>'; 
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../footer.php'; ?>