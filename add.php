<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Idee indienen</title>
</head>
<body>

<h2>📝 Idee indienen</h2>

<form action="submit.php" method="post">
    <label>Titel *</label>
    <input type="text" name="titel" required>

    <label>Naam *</label>
    <input type="text" name="naam" required>

    <label>E-mail (optioneel)</label>
    <input type="email" name="email">

    <label>Bericht *</label>
    <textarea name="bericht" required></textarea>

    <button type="submit">Versturen</button>
</form>

</body>
</html>
