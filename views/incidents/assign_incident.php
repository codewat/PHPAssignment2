<?php


require '../../db/database.php';

$query = 'SELECT incidents.*, customers.firstName, customers.lastName 
          FROM incidents 
          JOIN customers ON incidents.customerID = customers.customerID 
          WHERE incidents.techID IS NULL';

$statement = $db->prepare($query);
$statement->execute();
$unassigned_incidents = $statement->fetchAll();
$statement->closeCursor();

$tech_query = 'SELECT * FROM technicians ORDER BY lastName';
$stmt_tech = $db->prepare($tech_query);
$stmt_tech->execute();
$technicians = $stmt_tech->fetchAll();

include '../header.php';
?>

<main class="container mt-4 mb-5 pt-5 mt-5">
    <h1>Assign Incident</h1>
    
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Customer</th>
                <th>Date Opened</th>
                <th>Title</th>
                <th>Assign To</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($unassigned_incidents as $incident) : ?>
            <tr>
                <td><?php echo $incident['firstName'] . ' ' . $incident['lastName']; ?></td>
                <td><?php echo $incident['dateOpened']; ?></td>
                <td><?php echo $incident['title']; ?></td>
                <td>
                    <form action="update_incident_assignment.php" method="post" class="d-flex">
                        <input type="hidden" name="incident_id" value="<?php echo $incident['incidentID']; ?>">
                        
                        <select name="tech_id" class="form-select form-select-sm me-2" required>
                            <option value="">-- Select Tech --</option>
                            <?php foreach ($technicians as $tech) : ?>
                                <option value="<?php echo $tech['techID']; ?>">
                                    <?php echo $tech['lastName'] . ', ' . $tech['firstName']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <button type="submit" class="btn btn-primary btn-sm">Assign</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../footer.php'; ?>