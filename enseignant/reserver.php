<?php
session_start();
require_once __DIR__ . "/../connexion.php";



// 🔐 sécurité
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'enseignant') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['id'];

// 🔥 récupérer les salles
$salles = $conx->query("SELECT * FROM salles")->fetchAll(PDO::FETCH_ASSOC);

// 🔥 traitement formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $salle_id = $_POST['salle_id'];
    $date = $_POST['date'];
    $debut = $_POST['heure_debut'];
    $fin = $_POST['heure_fin'];

    // 🔴 Vérifier conflit
    $sql = "SELECT * FROM reservations 
            WHERE salle_id = ?
            AND date_reservation = ?
            AND statut = 'validee'
            AND (
                (? BETWEEN heure_debut AND heure_fin)
                OR
                (? BETWEEN heure_debut AND heure_fin)
            )";

    $stmt = $conx->prepare($sql);
    $stmt->execute([$salle_id, $date, $debut, $fin]);

    if ($stmt->rowCount() > 0) {
        $erreur = "❌ Salle déjà réservée à ce créneau";
    } else {

        // ✅ insertion
        $sql = "INSERT INTO reservations (user_id, salle_id, date_reservation, heure_debut, heure_fin, statut)
                VALUES (?, ?, ?, ?, ?, 'en_attente')";

        $stmt = $conx->prepare($sql);
        $stmt->execute([$user_id, $salle_id, $date, $debut, $fin]);

        $success = "✅ Réservation envoyée (en attente)";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Réserver une salle</title>

<style>
body { font-family: Arial; }

form {
    width: 400px;
    margin: 40px auto;
}

input, select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}

button {
    padding: 10px;
    width: 100%;
    background: #28a745;
    color: white;
    border: none;
}

.msg {
    text-align: center;
    margin-top: 10px;
}
</style>
</head>

<body>

<h2 style="text-align:center;">➕ Réserver une salle</h2>

<form method="POST">

    <label>Salle :</label>
    <select name="salle_id" required>
        <option value="">-- Choisir une salle --</option>
        <?php foreach ($salles as $s) { ?>
            <option value="<?= $s['id'] ?>">
                <?= htmlspecialchars($s['nom']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Date :</label>
    <input type="date" name="date" required>

    <label>Heure début :</label>
    <input type="time" name="heure_debut" required>

    <label>Heure fin :</label>
    <input type="time" name="heure_fin" required>

    <button type="submit">Réserver</button>

</form>

<?php if (!empty($erreur)) { ?>
    <div class="msg" style="color:red;"><?= $erreur ?></div>
<?php } ?>

<?php if (!empty($success)) { ?>
    <div class="msg" style="color:green;"><?= $success ?></div>
<?php } ?>

<div style="text-align:center;">
    <a href="dashboard.php">⬅ Retour</a>
</div>

</body>
</html>
<link rel="stylesheet" href="../css/style.css">