
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . "/../connexion.php";

<link rel="stylesheet" href="../css/style.css">

// Vérifier connexion
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
$role = $_SESSION['role'] ?? null;

try {

    if ($role === 'admin') {
        // 🔵 ADMIN → toutes les réservations
        $sql = "SELECT r.*, s.nom AS salle, u.nom AS utilisateur
                FROM reservations r
                LEFT JOIN salles s ON r.salle_id = s.id
                LEFT JOIN utilisateurs u ON r.user_id = u.id
                ORDER BY r.date_reservation DESC";

        $stmt = $conx->query($sql);
        $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } elseif ($role === 'enseignant') {
        // 🟢 ENSEIGNANT → ses réservations seulement
        $sql = "SELECT r.*, s.nom AS salle
                FROM reservations r
                LEFT JOIN salles s ON r.salle_id = s.id
                WHERE r.user_id = ?
                ORDER BY r.date_reservation DESC";

        $stmt = $conx->prepare($sql);
        $stmt->execute([$user_id]);
        $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } else {
        die("⛔ Accès refusé");
    }

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes réservations</title>
<style>
    body { font-family: Arial; }
    table { border-collapse: collapse; width: 80%; margin: auto; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
    th { background-color: #f4f4f4; }
</style>
</head>
<body>

<h2 style="text-align:center;">Mes réservations</h2>

<table>
<tr>
    <?php if ($role === 'admin') { ?>
        <th>Utilisateur</th>
    <?php } ?>
    <th>Salle</th>
    <th>Date</th>
    <th>Heure</th>
    <th>Statut</th>
</tr>

<?php if (!empty($reservations)) { ?>
    
    <?php foreach ($reservations as $r) { ?>
    <tr>
        <?php if ($role === 'admin') { ?>
            <td> <?= htmlspecialchars($r['utilisateur'] ?? '---') ?></td>
        <?php } ?>
        <td><?= htmlspecialchars($r['salle']) ?></td>
        <td><?= htmlspecialchars($r['date_reservation']) ?></td>
        <td><?= htmlspecialchars($r['heure_debut']) ?> - <?= htmlspecialchars($r['heure_fin']) ?></td>
        <td>
            <?php
            if ($r['statut'] == 'validee') {
                echo "<span style='color:green;'>Validée</span>";
            } elseif ($r['statut'] == 'refusee') {
                echo "<span style='color:red;'>Refusée</span>";
            } else {
                echo htmlspecialchars($r['statut']);
            }
            ?>
        </td>
    </tr>
    <?php } ?>

<?php } else { ?>
    <tr>
        <td colspan="5">Aucune réservation trouvée</td>
    </tr>
<?php } ?>

</table>

</body>
</html>