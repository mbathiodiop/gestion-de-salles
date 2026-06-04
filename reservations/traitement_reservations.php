<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "../connexion.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['id'];

$salle_id = $_POST['salle_id'];
$date = $_POST['date_reservation'];
$debut = $_POST['heure_debut'];
$fin = $_POST['heure_fin'];

// vérifier heure
if ($debut >= $fin) {
    die("❌ Heure invalide");
}

// vérifier conflit (corrigé)
$sql = "SELECT * FROM reservations
        WHERE salle_id = ?
        AND date_reservation = ?
        AND statut = 'validee'
        AND (
            heure_debut < ? AND heure_fin > ?
        )";

$stmt = $conx->prepare($sql);
$stmt->execute([$salle_id, $date, $fin, $debut]);

if ($stmt->rowCount() > 0) {
    die("❌ Salle déjà réservée !");
}

// insertion
$sql = "INSERT INTO reservations 
(user_id, salle_id, date_reservation, heure_debut, heure_fin, statut)
VALUES (?, ?, ?, ?, ?, 'en_attente')";

$stmt = $conx->prepare($sql);
$stmt->execute([$user_id, $salle_id, $date, $debut, $fin]);

header("Location: liste_reservations.php");
exit();