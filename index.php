<?php
require 'connect.php';
$pets = $pdo->query('SELECT * FROM exam_pets ORDER BY petID')->fetchAll();
?>
<!DOCTYPE html>
<html> 
<head>
    <meta charset="utf-8">
    <title>Pets</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Pets</h1>
    <p><a href="add.php">Add Pets</a></p>

    <?php foreach ($pets as $pet): ?>
        <div class="card">
            <h3><?= htmlspecialchars($pet['petName']) ?></h3>
            <p>Species: <?= htmlspecialchars($pet['species']) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>


<h1>Pets</h1>
    <p><a href="add.php">Add Pets</a></p>
    <table>
        <tr><th>Pet Name</th><th>Species</th></tr>
        <?php foreach ($pets as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['petName']) ?></td>
                <td><?= htmlspecialchars($row['species']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>



    