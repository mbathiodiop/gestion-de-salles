<?php
session_start();
require_once "../connexion.php";

if ($_SESSION['role'] !== 'admin') {
    die("Accès refusé");
}

$users = $conx->query("SELECT * FROM utilisateurs")->fetchAll();
?>

<h2>Gestion des utilisateurs</h2>

<a href="ajouter_utilisateur.php">+ Ajouter utilisateur</a>

<table border="1">
<tr>
    <th>Nom</th>
    <th>Email</th>
    <th>Rôle</th>
    <th>Action</th>
</tr>

<?php foreach ($users as $u) { ?>
<tr>
    <td><?= htmlspecialchars($u['nom']) ?></td>
    <td><?= $u['email'] ?></td>

    <td><?= ($u['role_id'] == 1) ? 'Admin' : 'Enseignant' ?></td>

    <td>
        <a href="supprimer_utilisateur.php?id=<?= $u['id'] ?>">Supprimer</a>
    </td>
</tr>
<?php } ?>
</table>