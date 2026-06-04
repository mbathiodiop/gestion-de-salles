<?php
session_start();
require_once __DIR__ . "/../connexion.php";



// 🔐 sécurité
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'enseignant') {
    header("Location: ../login.php");
    exit();
}

// 🔥 récupérer uniquement les réservations validées
$sql = "SELECT r.*, s.nom AS salle_nom
        FROM reservations r
        LEFT JOIN salles s ON r.salle_id = s.id
        WHERE r.statut = 'validee'";

$reservations = $conx->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// 📌 transformer en événements
$events = [];

foreach ($reservations as $r) {

    if (!empty($r['heure_debut']) && !empty($r['heure_fin'])) {

        $events[] = [
            "title" => $r['salle_nom'] ?? 'Salle',
            "start" => $r['date_reservation'] . "T" . $r['heure_debut'],
            "end"   => $r['date_reservation'] . "T" . $r['heure_fin'],
            "color" => "#dc3545" // 🔴 occupé
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Disponibilités des salles</title>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<style>
#calendar {
    max-width: 1000px;
    margin: 40px auto;
}

.btn {
    display: inline-block;
    margin: 10px;
    padding: 10px 15px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
</style>
</head>

<body>

<h2 style="text-align:center;">📅 Disponibilités des salles</h2>

<div style="text-align:center;">
    <a href="dashboard_enseignant.php" class="btn">⬅ Retour</a>
    <a href="reserver.php" class="btn">➕ Réserver une salle</a>
</div>

<div id="calendar"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {

        initialView: 'timeGridWeek',
        locale: 'fr',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        events: <?php echo json_encode($events); ?>,

        eventClick: function(info) {
            alert(
                "Salle occupée : " + info.event.title + "\n" +
                "De " + info.event.start.toLocaleTimeString() +
                " à " + info.event.end.toLocaleTimeString()
            );
        }
    });

    calendar.render();
});
</script>

</body>
</html>
<link rel="stylesheet" href="../css/style.css">