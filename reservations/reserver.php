<?php
session_start();
require_once "../connexion.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

$salles = $conx->query("SELECT * FROM salles")->fetchAll();
?>

<h2>Réserver une salle</h2>

<form method="POST" action="traitement_reservations.php">

<label>Salle :</label>
<select name="salle_id" required>
<?php foreach ($salles as $s) { ?>
<option value="<?= $s['id'] ?>">
<?= htmlspecialchars($s['nom']) ?>
</option>
<?php } ?>
</select>

<br><br>

<label>Date :</label>
<input type="date" name="date_reservation" required>

<br><br>

<label>Heure début :</label>
<input type="time" name="heure_debut" required>

<br><br>

<label>Heure fin :</label>
<input type="time" name="heure_fin" required>

<br><br>

<button type="submit">Réserver</button>

</form>