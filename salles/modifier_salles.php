<?php
// echo "OK fichier ouvert";
// exit();
session_start();
require_once __DIR__ . '/../connexion.php';

$id = $_GET['id'];

// récupérer salle
$sql = "SELECT * FROM salles WHERE id = ?";
$stmt = $conx->prepare($sql);
$stmt->execute([$id]);
$salle = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $capacite = $_POST['capacite'];

    $sql = "UPDATE salles SET nom = ?, capacite = ? WHERE id = ?";
    $stmt = $conx->prepare($sql);
    $stmt->execute([$nom, $capacite, $id]);

    header("Location: liste_salles.php");
    exit();
}
?>

<h2>Modifier salle</h2>

<form method="POST">
    Nom : <input type="text" name="nom" value="<?= $salle['nom'] ?>"><br>
    Capacité : <input type="number" name="capacite" value="<?= $salle['capacite'] ?>"><br>
    <button type="submit">Modifier</button>
</form>