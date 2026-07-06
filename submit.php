<?php
include "db.php";
include "functions.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titel = $_POST['titel'];
    $naam = $_POST['naam'];
    $email = $_POST['email'];
    $bericht = filterScheldwoorden($_POST['bericht']);
    $datum = date("Y-m-d H:i:s");

    $stmt = $pdo->prepare("INSERT INTO ideeen (naam, email, titel, bericht, datum)
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$naam, $email, $titel, $bericht, $datum]);

    header("Location: index.php");
    exit;
}
?>
