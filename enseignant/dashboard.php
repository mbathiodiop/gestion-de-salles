<?php
session_start();
require_once __DIR__ . "/../connexion.php";

// 🔐 Sécurité
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'enseignant') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['id'];
$nom = $_SESSION['nom'];

// 📊 statistiques
$total = $conx->prepare("SELECT COUNT(*) FROM reservations WHERE user_id=?");
$total->execute([$user_id]);
$total = $total->fetchColumn();

$valide = $conx->prepare("SELECT COUNT(*) FROM reservations WHERE user_id=? AND statut='validee'");
$valide->execute([$user_id]);
$valide = $valide->fetchColumn();

$refuse = $conx->prepare("SELECT COUNT(*) FROM reservations WHERE user_id=? AND statut='refusee'");
$refuse->execute([$user_id]);
$refuse = $refuse->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard Enseignant</title>

<style>
body { font-family: Arial; background:#f4f6f9; }

.container { width:90%; margin:auto; }

.header {
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.cards {
    display:flex;
    gap:20px;
    margin:20px 0;
}

.card {
    flex:1;
    padding:20px;
    border-radius:10px;
    color:white;
    text-align:center;
}

.total { background:#007bff; }
.valide { background:#28a745; }
.refuse { background:#dc3545; }

.btn {
    padding:10px 15px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin-right:10px;
}

.logout { background:red; }
</style>
</head>

<body>

<div class="container">

<div class="header">
    <h2>👨‍🏫 Bienvenue <?= htmlspecialchars($nom) ?></h2>

    <div>
        <a href="disponibilités.php" class="btn">📅 Disponibilités</a>
        <a href="reserver.php" class="btn">➕ Réserver</a>
        <a href="mes_reservations.php" class="btn">📋 Mes réservations</a>
        <a href="../logout.php" class="btn logout">Déconnexion</a>
    </div>
</div>

<!-- 📊 statistiques -->
<div class="cards">
    <div class="card total">
        <h3><?= $total ?></h3>
        <p>Total réservations</p>
    </div>

    <div class="card valide">
        <h3><?= $valide ?></h3>
        <p>Validées</p>
    </div>

    <div class="card refuse">
        <h3><?= $refuse ?></h3>
        <p>Refusées</p>
    </div>
</div>

</div>

</body>
</html>
<link rel="stylesheet" href="../css/style.css">