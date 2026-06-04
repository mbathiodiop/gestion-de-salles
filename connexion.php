<?php
$serveur = 'localhost';
$db = 'projetstage';
$username = 'root'; // ou ton user
$password = '';     // ou ton password

try {
    $conx = new PDO("mysql:host=$serveur;dbname=$db;charset=utf8", $username, $password);
    $conx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Echec de connexion : " . $e->getMessage());
}
?>