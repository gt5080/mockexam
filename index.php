<?php
require __DIR__ . '/config.php';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Something went wrong. Please try again.');
}

// 1. Insert new row when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petName = trim($_POST['petName'] ?? '');
    $species = trim($_POST['species'] ?? '');

    if ($petName !== '' && $species !== '') {
        $nextId = (int) $pdo->query('SELECT COALESCE(MAX(petID), 0) + 1 FROM exam_pets')->fetchColumn();

        $sql = 'INSERT INTO exam_pets (petID, petName, species) VALUES (:petID, :petName, :species)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':petID' => $nextId,
            ':petName' => $petName,
            ':species' => $species,
        ]);
    }

    // Redirect back to index.php
    header('Location: index.php');
    exit();
}

// 2. Read all rows from exam_pets into an array
$stmt = $pdo->query('SELECT petID, petName, species FROM exam_pets ORDER BY petID DESC');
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

    <form action="" method="POST">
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
                    <p><strong>ID:</strong> <?= htmlspecialchars((string) $pet['petID'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    <p><strong>Name:</strong> <?= htmlspecialchars((string) $pet['petName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    <p><strong>Species:</strong> <?= htmlspecialchars((string) $pet['species'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No pets found in the database.</p>
    <?php endif; ?>

</body>
</html>