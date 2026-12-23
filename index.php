<?php
require __DIR__ . '/db.php';

// Read all rows from exam_pets into an associative array
$stmt = $pdo->query("SELECT petID, petName, species FROM exam_pets");
$pets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pet Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Add a New Pet</h1>

    <form action="process.php" method="POST">
        <div>
            <label for="petName">Pet Name:</label>
            <input type="text" id="petName" name="petName" required>
        </div>
        <br>
        <div>
            <label for="species">Species:</label>
            <select id="species" name="species" required>
                <option value="Dog">Dog</option>
                <option value="Cat">Cat</option>
                <option value="Others">Others</option>
            </select>
        </div>
        <br>
        <button type="submit">Submit</button>
    </form>

    <hr>

    <h2>Registered Pets</h2>
    <?php if (count($pets) > 0): ?>
        <div class="card-container">
            <?php foreach ($pets as $pet): ?>
                <div class="card">
                    <p><strong>ID:</strong> <?= htmlspecialchars($pet['petID']) ?></p>
                    <p><strong>Name:</strong> <?= htmlspecialchars($pet['petName']) ?></p>
                    <p><strong>Species:</strong> <?= htmlspecialchars($pet['species']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No pets found in the database.</p>
    <?php endif; ?>

</body>
</html>
