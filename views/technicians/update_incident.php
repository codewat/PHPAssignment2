<?php
require '../../db/database.php';

if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $incident_id = filter_input(INPUT_POST, 'incident_id', FILTER_VALIDATE_INT);
    $title       = filter_input(INPUT_POST, 'title');
    $description = filter_input(INPUT_POST, 'description');

    if ($incident_id && $title && $description) {
        $query = 'UPDATE incidents SET title = :title, description = :description WHERE incidentID = :incident_id';
        $statement = $db->prepare($query);
        $statement->execute([':title' => $title, ':description' => $description, ':incident_id' => $incident_id]);
        $statement->closeCursor();

        header("Location: ../incidents/assign_incident.php");
        exit;
    }
}

$incident_id = filter_input(INPUT_GET, 'incident_id', FILTER_VALIDATE_INT);
$query = 'SELECT * FROM incidents WHERE incidentID = :incident_id';
$statement = $db->prepare($query);
$statement->bindValue(':incident_id', $incident_id);
$statement->execute();
$incident = $statement->fetch();
$statement->closeCursor();

include '../header.php';
?>

<main class="container mt-4 mb-5 pt-5 mt-5">
    <h1>Update Incident</h1>
    
    <form action="update_incident.php" method="post" class="card p-4 shadow-sm">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="incident_id" value="<?= $incident['incidentID'] ?>">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= $incident['title'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= $incident['description'] ?></textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="../incidents/assign_incident.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</main>

<?php include '../footer.php'; ?>