<?php
session_start();
require_once __DIR__ . '/../connexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $capacite = $_POST['capacite'];

    $sql = "INSERT INTO salles (nom, capacite) VALUES (?, ?)";
    $stmt = $conx->prepare($sql);
    $stmt->execute([$nom, $capacite]);

    header("Location: liste_salles.php");
    exit();
}
?>

<h2>Ajouter une salle</h2>

<form method="POST">
    Nom : <input type="text" name="nom" required><br>
    Capacité : <input type="number" name="capacite" required><br>
    <button type="submit">Ajouter</button>
</form>