<?php
session_start();
require_once __DIR__ . "/../connexion.php";

// 🔐 sécurité
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'enseignant') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['id'];

// 🔥 récupérer ses réservations
$sql = "SELECT r.*, s.nom AS salle
        FROM reservations r
        LEFT JOIN salles s ON r.salle_id = s.id
        WHERE r.user_id = ?
        ORDER BY r.date_reservation DESC";

$stmt = $conx->prepare($sql);
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mes réservations</title>

<style>
body { font-family: Arial; }

table {
    width: 80%;
    margin: 30px auto;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
}

th { background: #f4f4f4; }

.btn {
    display: inline-block;
    margin: 10px;
    padding: 10px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
</style>
</head>

<body>

<h2 style="text-align:center;">📋 Mes réservations</h2>

<div style="text-align:center;">
    <a href="dashboard.php" class="btn">⬅ Retour</a>
</div>

<table>
<tr>
    <th>Salle</th>
    <th>Date</th>
    <th>Heure</th>
    <th>Statut</th>
</tr>

<?php if (!empty($reservations)) { ?>
    
    <?php foreach ($reservations as $r) { ?>
    <tr>
        <td><?= htmlspecialchars($r['salle'] ?? '---') ?></td>
        <td><?= htmlspecialchars($r['date_reservation']) ?></td>
        <td><?= htmlspecialchars($r['heure_debut']) ?> - <?= htmlspecialchars($r['heure_fin']) ?></td>
        <td>
            <?php
            if ($r['statut'] == 'validee') {
                echo "<span style='color:green;'>Validée</span>";
            } elseif ($r['statut'] == 'refusee') {
                echo "<span style='color:red;'>Refusée</span>";
            } else {
                echo "<span style='color:orange;'>En attente</span>";
            }
            ?>
        </td>
    </tr>
    <?php } ?>

<?php } else { ?>
    <tr>
        <td colspan="4">Aucune réservation trouvée</td>
    </tr>
<?php } ?>

</table>

</body>
</html>