<?php
require 'connect.php';

$petName = '';
$species = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petname = trim($_POST['petName'] ?? '');
    $species = trim($_POST['species'] ?? '');


    $stmt = $pdo->prepare('INSERT INTO exam_pets (petName, species) VALUES (?, ?)');
    $stmt->execute([$petName, $species]);
    header('Location: index.php');
    exit;
    
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Pets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Pets</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label for="petName">petName:</label>
            <input type="text" id="petName" name="petName" value="<?= htmlspecialchars($petName) ?>">
        </p>
    
        <p>
            <label for="species">Species:</label>
            <select id="species" name="species">
                <option value="">-- Choose One --</option>
                <option value="Cat" <?= $species === 'Cat' ? 'selected' : '' ?>>Cat</option>
                <option value="Fish" <?= $species === 'Fish' ? 'selected' : '' ?>>Fish</option>
                <option value="Insect" <?= $species === 'Insect' ? 'selected' : '' ?>>Insect</option>
            </select>
        </p>

        <button type="submit">Add</button>
    </form>
    <p><a href="index.php">Back to Pets</a></p>
</body>
</html> 