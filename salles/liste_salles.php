<?php
session_start();
require_once __DIR__ . '/../connexion.php';

$sql = "SELECT * FROM salles";
$stmt = $conx->query($sql);
?>

<h2>Liste des salles</h2>

<a href="ajouter_salles.php">Ajouter une salle</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Capacité</th>
        <th>Actions</th>
    </tr>

<?php while ($row = $stmt->fetch()) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nom'] ?></td>
        <td><?= $row['capacite'] ?></td>
        <td>
            <!-- <a href="modifier_salles.php?id=1">TEST MODIFIER</a> -->
            <a href="modifier_salles.php?id=<?= $row['id'] ?>">Modifier</a>
            <a href="supprimer_salles.php?id=<?= $row['id'] ?>">Supprimer</a>
        </td>
    </tr>
<?php } ?>

</table>