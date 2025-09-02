<?php
require_once 'Patient.php';
$patient = new patient();
$patients = $patient->readAll();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIEW Patient</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
</head>
<body class ="container mt-4">
    
    <h2>Patient List</h2>
    <a href="create.php" class="btn btn-success mb-3">Add New Patient</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($patients as $stu): ?>
            <tr>
                <td><?= $stu['id']; ?></td>
                <td><?= $stu['first_name']; ?></td>
                <td><?= $stu['last_name']; ?></td>
                <td><?= $stu['email']; ?></td>
                <td>
                    <a href="update.php?id=<?=$stu['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="delete.php?id=<?=$stu['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this patient?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>