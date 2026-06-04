<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "connexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // rechercher utilisateur
    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $stmt = $conx->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // utilisateur introuvable
    if (!$user) {
        die("❌ Email incorrect");
    }

    // vérification mot de passe
    if (!password_verify($password, $user['mot_de_passe'])) {
        die("❌ Mot de passe incorrect");
    }

    // création session
    $_SESSION['id'] = $user['id'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['email'] = $user['email'];

    // rôle
    if ($user['role_id'] == 1) {

        $_SESSION['role'] = 'admin';

        header("Location: admin/dashboard.php");
        exit();

    } else {

        $_SESSION['role'] = 'enseignant';

        header("Location: enseignant/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

<h2>Connexion</h2>

<form method="POST" action="authentification.php">

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Mot de passe" required>
    <br><br>

    <button type="submit">Connexion</button>

</form>

</body>
</html>