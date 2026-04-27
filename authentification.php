<?php
session_start();
include "connexion.php";

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conx->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if ($password == $user['mot_de_passe']) {

        $_SESSION['id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role_id'] = $user['role_id'];

        if ($user['role_id'] == 1) {
            header("Location: admin.php");
            exit();
        } else {
            header("Location: enseignant.php");
            exit();
        }

    } else {
        echo "Mot de passe incorrect ❌";
    }

} else {
    echo "Utilisateur introuvable ❌";
}
?>