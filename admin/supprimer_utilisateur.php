<?php
require_once "../connexion.php";

$id = $_GET['id'];

$sql = "DELETE FROM utilisateurs WHERE id = ?";
$stmt = $conx->prepare($sql);
$stmt->execute([$id]);

header("Location: utilisateurs.php");