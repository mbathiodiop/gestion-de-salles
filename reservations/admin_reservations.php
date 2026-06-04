<?php
require_once "../connexion.php";
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès refusé");
}

$sql = "SELECT r.*, s.nom AS salle_nom 
        FROM reservations r
        JOIN salles s ON r.salle_id = s.id
        ORDER BY r.id DESC";

$reservations = $conx->query($sql)->fetchAll();
?>

<h2>Gestion des réservations</h2>

<?php if (empty($reservations)) { ?>
    <p>Aucune réservation trouvée</p>
<?php } else { ?>

<table border="1">
<tr>
    <th>Salle</th>
    <th>Date</th>
    <th>Heure</th>
    <th>Statut</th>
    <th>Action</th>
</tr>

<?php foreach ($reservations as $r) { ?>
<tr>
    <td><?= htmlspecialchars($r['salle_nom']) ?></td>
    <td><?= $r['date_reservation'] ?></td>
    <td><?= $r['heure_debut'] ?> - <?= $r['heure_fin'] ?></td>
    <td><?= $r['statut'] ?></td>
    <td>
        <a href="valider_reservations.php?id=<?= $r['id'] ?>">Valider</a>
        <a href="refuser_reservations.php?id=<?= $r['id'] ?>">Refuser</a>
    </td>
</tr>
<?php } ?>

</table>

<?php } ?>