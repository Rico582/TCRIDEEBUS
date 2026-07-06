<?php
include "db.php";
include "functions.php";

$stmt = $pdo->query("SELECT * FROM ideeen ORDER BY datum DESC");
$ideeen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Ideeënbus</title>
</head>
<body>

<h1>💡 Ideeënbus</h1>
<a class="addbtn" href="add.php">Idee toevoegen</a>

<?php foreach ($ideeen as $i): ?>
<div class="idea">
    <h3><?= htmlspecialchars($i['titel']) ?></h3>
    <small>Door <?= htmlspecialchars($i['naam']) ?> op <?= $i['datum'] ?></small>
    <p><?= bbcode($i['bericht']) ?></p>
</div>
<?php endforeach; ?>

</body>
</html>
