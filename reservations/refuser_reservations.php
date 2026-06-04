<?php
session_start();
require_once "../connexion.php";

if ($_SESSION['role'] !== 'admin') {
    die("Accès refusé");
}

$id = $_GET['id'];

$sql = "UPDATE reservations SET statut = 'refusee' WHERE id = ?";
$stmt = $conx->prepare($sql);
$stmt->execute([$id]);

header("Location: admin_reservations.php");
exit();