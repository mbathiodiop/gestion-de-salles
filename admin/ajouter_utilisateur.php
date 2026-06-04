<?php
require_once "../connexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // convertir role en ID
    $role = $_POST['role'];
    $role_id = ($role == 'admin') ? 1 : 2;

    $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role_id)
            VALUES (?, ?, ?, ?)";

    $stmt = $conx->prepare($sql);
    $stmt->execute([$nom, $email, $password, $role_id]);

    header("Location: utilisateurs.php");
    exit();
}
?>

<h2>Ajouter utilisateur</h2>

<form method="POST">

<input type="text" name="nom" placeholder="Nom" required><br><br>

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="password" name="password" placeholder="Mot de passe" required><br><br>

<select name="role">
    <option value="enseignant">Enseignant</option>
    <option value="admin">Admin</option>
</select>

<br><br>

<button type="submit">Ajouter</button>

</form>