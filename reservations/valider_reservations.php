<?php
session_start();
require_once "../connexion.php";

if ($_SESSION['role'] !== 'admin') {
    die("Accès refusé");
}
if (!isset($_GET['id'])) {
    die("ID manquant");
}
$id = $_GET['id'];

// vérifier réservation
$sql = "SELECT * FROM reservations WHERE id = ?";
$stmt = $conx->prepare($sql);
$stmt->execute([$id]);
$res = $stmt->fetch();

if (!$res) {
    die("Réservation introuvable");
}

// vérifier conflit avec autres validées
$sql = "SELECT * FROM reservations 
        WHERE salle_id = ?
        AND date_reservation = ?
        AND statut = 'validee'
        AND (
            heure_debut < ? AND heure_fin > ?
        )";

$stmt = $conx->prepare($sql);
$stmt->execute([
    $res['salle_id'],
    $res['date_reservation'],
    $res['heure_fin'],
    $res['heure_debut']
]);

if ($stmt->rowCount() > 0) {
    die("❌ Déjà Réservée !");
}

// valider
$sql = "UPDATE reservations SET statut = 'validee' WHERE id = ?";
$stmt = $conx->prepare($sql);
$stmt->execute([$id]);

header("Location: admin_reservations.php");
exit();