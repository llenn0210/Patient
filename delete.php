<?php
//delete method


require_once 'Patient.php';
$patient = new patient();

$id = $_GET['id'] ?? null;
if ($id){
    $patient->delete($id);
}

header("Location: index.php");


?>