<?php
session_start();
require_once "../connexion.php";


// sécurité
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit(); 
}

// stats
$nbSalles = $conx->query("SELECT COUNT(*) FROM salles")->fetchColumn();

$nbRes = $conx->query("
    SELECT COUNT(*) FROM reservations 
    WHERE date_reservation = CURDATE()
")->fetchColumn();

$nbOccupe = $conx->query("
    SELECT COUNT(DISTINCT salle_id)
    FROM reservations
    WHERE date_reservation = CURDATE()
    AND NOW() BETWEEN heure_debut AND heure_fin
")->fetchColumn();

// état des salles
$sql = "
SELECT s.nom,
CASE 
    WHEN EXISTS (
        SELECT 1 FROM reservations r
        WHERE r.salle_id = s.id
        AND r.date_reservation = CURDATE()
        AND NOW() BETWEEN r.heure_debut AND r.heure_fin
    )
    THEN 'Occupée'
    ELSE 'Disponible'
END AS statut
FROM salles s
";

$salles = $conx->query($sql)->fetchAll();
?>

<h1>Dashboard Admin</h1>

<p>Bienvenue <?= $_SESSION['nom'] ?></p>

<h3>Statistiques</h3>
<p>Salles : <?= $nbSalles ?></p>
<p>Réservations aujourd’hui : <?= $nbRes ?></p>
<p>Salles occupées : <?= $nbOccupe ?></p>

<h3>Etat des salles</h3>
<table border="1">
<tr><th>Salle</th><th>Statut</th></tr>
<?php foreach ($salles as $s) { ?>
<tr>
<td><?= $s['nom'] ?></td>
<td><?= $s['statut'] ?></td>
</tr>
<?php } ?>
</table>

<hr>

<ul>
<li><a href="../salles/liste_salles.php">Gérer les salles</a></li>
<li><a href="../reservations/admin_reservations.php">Valider les réservations</a></li>
<li><a href="../logout.php">Déconnexion</a></li>
<li><a href="../reservations/calendrier.php">Voir calendrier</a></li>
<li><a href="../admin/utilisateurs.php">Gérer les utilisateurs</a></li>
</ul>
<link rel="stylesheet" href="../css/style.css">