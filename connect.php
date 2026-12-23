<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petName = $_POST['petName'];
    $species = $_POST['species'];

    $sql = "INSERT INTO exam_pets (petName, species) VALUES (:petName, :species)";
    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':petName', $petName, PDO::PARAM_STR);
    $stmt->bindParam(':species', $species, PDO::PARAM_STR);
    $stmt->execute();
}

header("Location: index.php");
exit();
