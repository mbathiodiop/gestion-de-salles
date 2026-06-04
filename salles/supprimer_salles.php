<?php
session_start();
require_once __DIR__ . '/../connexion.php';

$id = $_GET['id'];

$sql = "DELETE FROM salles WHERE id = ?";
$stmt = $conx->prepare($sql);
$stmt->execute([$id]);

header("Location: liste_salles.php");
exit();
?>